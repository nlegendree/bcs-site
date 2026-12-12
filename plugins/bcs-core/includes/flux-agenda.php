<?php
/**
 * Flux iCalendar de l'agenda (/agenda.ics) : les membres s'y abonnent depuis l'application Agenda de leur téléphone
 * ou de leur ordinateur, et les dates du club s'y ajoutent et s'y mettent à jour toutes seules.
 *
 * Le flux reprend les dates de l'agenda (type bcs_agenda) depuis le début de la saison (1er septembre), comme
 * l'agenda du site, puis toutes celles à venir. Chacun choisit ses dates (bcs_core_choix_flux()) : la vie du club
 * toujours, la formation ou non, et les équipes et disciplines de compétition qui l'intéressent.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Premier jour de la saison en cours (1er septembre) : le flux commence là, comme l'agenda du site.
 */
function bcs_core_debut_saison_en_cours(): string {
	return substr( bcs_core_saison( current_time( 'Y-m-d' ) ), 0, 4 ) . '-09-01';
}

/**
 * Choix d'un abonné, lus dans l'adresse du flux. La vie du club est toujours incluse ; sans paramètre, tout l'est.
 * - formation=debutants,stages : ces groupes de la formation (bcs_core_groupes_formation()) et les stages ;
 * - equipes=d1,pierre-lescaut : ces équipes, ou toutes celles d'une famille ;
 * - disciplines=libre-r4,5-quilles : ces catégories (discipline-niveau), ou toute une discipline.
 * « aucune » (ou 0) : rien de cette liste. Une liste absente vaut « tout », y compris ce qui s'ajoutera.
 *
 * @return array{formation: ?string[], equipes: ?string[], disciplines: ?string[]}
 */
function bcs_core_choix_flux(): array {
	$choix = array(
		'formation'   => null,
		'equipes'     => null,
		'disciplines' => null,
	);
	foreach ( array_keys( $choix ) as $cle ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- lecture publique, sans effet.
		$valeur = isset( $_GET[ $cle ] ) && is_string( $_GET[ $cle ] ) ? sanitize_text_field( wp_unslash( $_GET[ $cle ] ) ) : '';
		if ( '' === $valeur || '1' === $valeur ) {
			continue;
		}
		$choix[ $cle ] = in_array( $valeur, array( 'aucune', '0' ), true ) ? array() : array_values( array_filter( array_map( 'sanitize_title', explode( ',', $valeur ) ) ) );
	}
	return $choix;
}

/**
 * Adresse du flux de l'agenda : /agenda.ics avec des permaliens lisibles, sinon /?bcs_flux=agenda.
 */
function bcs_core_url_flux_agenda(): string {
	return get_option( 'permalink_structure' ) ? home_url( '/agenda.ics' ) : add_query_arg( 'bcs_flux', 'agenda', home_url( '/' ) );
}

/**
 * Sert le flux quand il est demandé, avant que WordPress ne cherche une page à cette adresse.
 *
 * @param WP $wp Requête.
 */
function bcs_core_servir_flux_agenda( WP $wp ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- lecture publique, sans effet.
	$demande = 'agenda.ics' === $wp->request || ( isset( $_GET['bcs_flux'] ) && 'agenda' === sanitize_key( wp_unslash( $_GET['bcs_flux'] ) ) );
	if ( ! $demande ) {
		return;
	}
	header( 'Content-Type: text/calendar; charset=utf-8' );
	header( 'Content-Disposition: inline; filename="agenda-bcs.ics"' );
	header( 'Cache-Control: public, max-age=3600' );
	echo bcs_core_flux_agenda( bcs_core_choix_flux() ); // phpcs:ignore WordPress.Security.EscapeOutput -- texte iCalendar, échappé ligne par ligne.
	exit;
}
add_action( 'parse_request', 'bcs_core_servir_flux_agenda', 0 );

/**
 * Dates de l'agenda depuis le début de la saison en cours, avec leurs métadonnées.
 *
 * @return WP_Post[]
 */
function bcs_core_dates_du_flux(): array {
	static $dates = null;
	if ( null === $dates ) {
		$dates = bcs_core_dates(
			array(
				'depuis' => bcs_core_debut_saison_en_cours(),
				'nombre' => 1000,
			)
		);
		update_meta_cache( 'post', wp_list_pluck( $dates, 'ID' ) );
		update_object_term_cache( wp_list_pluck( $dates, 'ID' ), 'bcs_agenda' );
	}
	return $dates;
}

/**
 * « a », « a et b », « a, b et c ».
 *
 * @param string[] $mots Mots.
 */
function bcs_core_enumerer( array $mots ): string {
	$dernier = array_pop( $mots );
	/* translators: 1: premiers éléments d'une liste, 2: dernier élément. */
	return $mots ? sprintf( __( '%1$s et %2$s', 'bcs-core' ), implode( ', ', $mots ), $dernier ) : (string) $dernier;
}

/**
 * Groupes de formation d'une date (clés de bcs_core_groupes_formation()).
 *
 * @param WP_Post $date Date de l'agenda.
 * @return string[]
 */
function bcs_core_groupes_de_la_date( WP_Post $date ): array {
	$groupes = array();
	foreach ( (array) get_post_meta( $date->ID, 'bcs_groupes', true ) as $g ) {
		if ( is_array( $g ) && '' !== (string) ( $g['groupe'] ?? '' ) ) {
			$groupes[] = (string) $g['groupe'];
		}
	}
	return $groupes;
}

/**
 * Ce qui désigne une date de compétition dans les choix de l'abonné : l'équipe et sa famille (d1, pierre-lescaut),
 * ou la discipline et sa catégorie (libre, libre-r4 ; libre-sans quand la date n'a pas de catégorie).
 *
 * @param WP_Post $date  Date de l'agenda.
 * @param string  $genre equipe ou individuel.
 * @return string[]
 */
function bcs_core_cles_du_flux( WP_Post $date, string $genre ): array {
	$cles = array();
	if ( 'equipe' === $genre ) {
		foreach ( wp_get_post_terms( $date->ID, 'bcs_equipe' ) as $terme ) {
			$cles[] = $terme->slug;
			$parent = $terme->parent ? get_term( $terme->parent, 'bcs_equipe' ) : null;
			if ( $parent instanceof WP_Term ) {
				$cles[] = $parent->slug;
			}
		}
		return $cles;
	}
	$niveau = (string) bcs_core_terme( $date->ID, 'bcs_niveau', 'slug' );
	foreach ( wp_get_post_terms( $date->ID, 'bcs_discipline', array( 'fields' => 'slugs' ) ) as $discipline ) {
		$cles[] = $discipline;
		$cles[] = $discipline . '-' . ( '' !== $niveau ? $niveau : 'sans' );
	}
	return $cles;
}

/**
 * Vrai si une date entre dans le flux de cet abonné.
 *
 * @param WP_Post $date  Date de l'agenda.
 * @param array   $choix Choix de l'abonné (bcs_core_choix_flux()).
 */
function bcs_core_date_dans_flux( WP_Post $date, array $choix ): bool {
	$genre = (string) bcs_core_terme( $date->ID, 'bcs_genre', 'slug' );
	if ( 'formation' === $genre ) {
		if ( null === $choix['formation'] ) {
			return true;
		}
		if ( 'stage' === get_post_meta( $date->ID, 'bcs_seance', true ) ) {
			return in_array( 'stages', $choix['formation'], true );
		}
		$seances = array_diff( $choix['formation'], array( 'stages' ) );
		$groupes = bcs_core_groupes_de_la_date( $date );
		return $groupes ? (bool) array_intersect( $groupes, $seances ) : (bool) $seances;
	}
	$listes = array(
		'equipe'     => 'equipes',
		'individuel' => 'disciplines',
	);
	if ( ! isset( $listes[ $genre ] ) ) {
		return true; // Vie du club : toujours.
	}
	$retenus = $choix[ $listes[ $genre ] ];
	return null === $retenus || (bool) array_intersect( bcs_core_cles_du_flux( $date, $genre ), $retenus );
}

/**
 * Groupes de formation à garder dans l'évènement d'une séance (null : tous) : l'abonné du groupe de 19 h
 * ne reçoit que son horaire.
 *
 * @param WP_Post $date  Date de l'agenda.
 * @param array   $choix Choix de l'abonné.
 * @return ?string[]
 */
function bcs_core_groupes_du_flux( WP_Post $date, array $choix ): ?array {
	if ( null === $choix['formation'] || 'formation' !== bcs_core_terme( $date->ID, 'bcs_genre', 'slug' ) || 'stage' === get_post_meta( $date->ID, 'bcs_seance', true ) ) {
		return null;
	}
	return array_values( array_intersect( bcs_core_groupes_de_la_date( $date ), $choix['formation'] ) );
}

/**
 * Listes à cocher de la fenêtre d'abonnement : groupes de la formation et stages, équipes rangées par famille,
 * compétitions individuelles rangées par discipline. Les compétitions sont celles que le club joue
 * (bcs_core_competitions_connues()).
 *
 * @return array{formation: array, equipes: array, disciplines: array} Entrées : option (valeur, libelle, court,
 *                                                                     aide) ou groupe (valeur, libelle, options).
 */
function bcs_core_choix_flux_proposes(): array {
	$formation = array();
	foreach ( bcs_core_groupes_formation() as $cle => $groupe ) {
		$formation[] = array(
			'valeur'  => $cle,
			'libelle' => $groupe['libelle'],
			'aide'    => $groupe['horaire'],
		);
	}
	$formation[] = array(
		'valeur'  => 'stages',
		'libelle' => __( 'Stages', 'bcs-core' ),
	);

	$equipes     = array();
	$disciplines = array();
	foreach ( bcs_core_competitions_connues() as $post_id => $de_l_agenda ) {
		$termes_equipe = wp_get_post_terms( $post_id, 'bcs_equipe' );
		foreach ( $termes_equipe as $terme ) {
			$parent = $terme->parent ? get_term( $terme->parent, 'bcs_equipe' ) : null;
			$cle    = $parent instanceof WP_Term ? $parent->slug : $terme->slug;
			$equipes[ $cle ] ??= array(
				'valeur'  => $cle,
				'libelle' => $parent instanceof WP_Term ? $parent->name : $terme->name,
				'options' => array(),
			);
			$equipes[ $cle ]['options'][ $terme->slug ] = array(
				'valeur'  => $terme->slug,
				'libelle' => bcs_core_libelle_equipe( $terme ),
				'court'   => $terme->name,
			);
		}
		if ( $termes_equipe ) {
			continue;
		}
		$niveau = get_term_by( 'slug', (string) bcs_core_terme( $post_id, 'bcs_niveau', 'slug' ), 'bcs_niveau' );
		if ( ! $niveau && ! $de_l_agenda ) {
			continue; // Ancien résultat sans catégorie : rien à proposer de plus que la discipline.
		}
		foreach ( wp_get_post_terms( $post_id, 'bcs_discipline' ) as $terme ) {
			$disciplines[ $terme->slug ] ??= array(
				'valeur'  => $terme->slug,
				'libelle' => $terme->name,
				'options' => array(),
			);
			$cle = $terme->slug . '-' . ( $niveau ? $niveau->slug : 'sans' );
			$disciplines[ $terme->slug ]['options'][ $cle ] = array(
				'valeur'  => $cle,
				'libelle' => $niveau ? $terme->name . ' ' . $niveau->name : $terme->name,
				'court'   => $niveau ? $niveau->name : __( 'Sans catégorie', 'bcs-core' ),
			);
		}
	}
	return array(
		'formation'   => $formation,
		'equipes'     => bcs_core_ranger_choix( $equipes ),
		'disciplines' => bcs_core_ranger_choix( $disciplines ),
	);
}

/**
 * Compétitions que le club joue : les dates de l'agenda de la saison, et les résultats de cette saison et de la
 * précédente (un joueur de Libre R3 s'abonne avant que la première date de sa catégorie soit saisie).
 *
 * @return array<int, bool> ID => vrai pour une date de l'agenda, faux pour un résultat.
 */
function bcs_core_competitions_connues(): array {
	static $connues = null;
	if ( null !== $connues ) {
		return $connues;
	}
	$annee     = (int) substr( bcs_core_debut_saison_en_cours(), 0, 4 );
	$resultats = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- liste courte, une fois par page.
				array(
					'taxonomy' => 'bcs_saison',
					'field'    => 'slug',
					'terms'    => array( $annee . '-' . ( $annee + 1 ), ( $annee - 1 ) . '-' . $annee ),
				),
			),
		)
	);
	update_object_term_cache( $resultats, 'bcs_resultat' );
	$connues = array_fill_keys( $resultats, false );
	foreach ( bcs_core_dates_du_flux() as $date ) {
		$connues[ $date->ID ] = true;
	}
	return $connues;
}

/**
 * Range les groupes et leurs options par ordre alphabétique ; un groupe d'une seule option devient cette option.
 *
 * @param array $groupes Groupes (valeur, libelle, options).
 */
function bcs_core_ranger_choix( array $groupes ): array {
	$par_nom = static fn( $a, $b ) => strnatcasecmp( $a['libelle'], $b['libelle'] );
	uasort( $groupes, $par_nom );
	$entrees = array();
	foreach ( $groupes as $groupe ) {
		$options = array_values( $groupe['options'] );
		usort( $options, $par_nom );
		if ( 1 === count( $options ) ) {
			unset( $options[0]['court'] );
			$entrees[] = $options[0];
		} else {
			$groupe['options'] = $options;
			$entrees[]         = $groupe;
		}
	}
	return $entrees;
}

/**
 * Le flux iCalendar complet.
 *
 * @param array $choix Choix de l'abonné (bcs_core_choix_flux()) ; vide pour toutes les dates.
 */
function bcs_core_flux_agenda( array $choix = array() ): string {
	$choix  = array_merge(
		array(
			'formation'   => null,
			'equipes'     => null,
			'disciplines' => null,
		),
		$choix
	);
	$lignes = array(
		'BEGIN:VCALENDAR',
		'VERSION:2.0',
		'PRODID:-//Billard Club Sottevillais//BCS Core ' . BCS_CORE_VERSION . '//FR',
		'CALSCALE:GREGORIAN',
		'METHOD:PUBLISH',
		'X-WR-CALNAME:' . bcs_core_ics_texte( get_bloginfo( 'name' ) ),
		'X-WR-CALDESC:' . bcs_core_ics_texte( __( 'Compétitions, formation et vie du club, tenues à jour par le club.', 'bcs-core' ) ),
		'X-WR-TIMEZONE:' . wp_timezone_string(),
		'REFRESH-INTERVAL;VALUE=DURATION:PT6H',
		'X-PUBLISHED-TTL:PT6H',
	);
	foreach ( bcs_core_dates_du_flux() as $date ) {
		if ( bcs_core_date_dans_flux( $date, $choix ) ) {
			$lignes = array_merge( $lignes, bcs_core_ics_evenement( $date, bcs_core_groupes_du_flux( $date, $choix ) ) );
		}
	}
	$lignes[] = 'END:VCALENDAR';
	return implode( "\r\n", array_map( 'bcs_core_ics_plier', $lignes ) ) . "\r\n";
}

/**
 * Un évènement du flux : titre, jour (et heures quand l'agenda les donne), lieu, détails et lien.
 *
 * @param WP_Post   $date    Date de l'agenda.
 * @param ?string[] $retenus Séance de formation : groupes à garder (null : tous).
 * @return string[] Lignes iCalendar.
 */
function bcs_core_ics_evenement( WP_Post $date, ?array $retenus = null ): array {
	$jour = (string) get_post_meta( $date->ID, 'bcs_date', true );
	if ( ! bcs_core_date_valide( $jour ) ) {
		return array();
	}
	$genre   = (string) bcs_core_terme( $date->ID, 'bcs_genre', 'slug' );
	$genres  = bcs_core_genres_agenda();
	$lieu    = trim( (string) get_post_meta( $date->ID, 'bcs_lieu', true ) );
	$heure   = trim( (string) get_post_meta( $date->ID, 'bcs_heure', true ) );
	$details = array();
	$heures  = array();
	$titre   = bcs_core_ics_titre( $date, $genre );

	if ( 'individuel' === $genre ) {
		$engages = array_filter( array_map( static fn( $e ) => (string) ( $e['nom'] ?? '' ), (array) get_post_meta( $date->ID, 'bcs_engages', true ) ) );
		if ( $engages ) {
			/* translators: %s: joueurs engagés. */
			$details[] = sprintf( __( 'Joueurs : %s', 'bcs-core' ), implode( ', ', $engages ) );
		}
		$poules = array();
		$villes = array();
		foreach ( (array) get_post_meta( $date->ID, 'bcs_poules', true ) as $poule ) {
			$nom = trim( (string) ( $poule['nom'] ?? '' ) );
			$ou  = trim( (string) ( $poule['lieu'] ?? '' ) );
			if ( '' !== $nom && '' !== $ou ) {
				/* translators: 1: poule (Poule B), 2: ville. */
				$poules[] = sprintf( __( '%1$s à %2$s', 'bcs-core' ), $nom, $ou );
				$villes[] = $ou;
			}
		}
		if ( $poules ) {
			$lieu      = '' !== $lieu ? $lieu : implode( ', ', array_unique( $villes ) );
			$details[] = implode( ' · ', $poules );
		}
	} elseif ( 'equipe' === $genre ) {
		$adversaire = trim( (string) get_post_meta( $date->ID, 'bcs_adversaire', true ) );
		$domicile   = (bool) get_post_meta( $date->ID, 'bcs_domicile', true );
		if ( '' !== $adversaire ) {
			/* translators: %s: club ou équipe adverse. */
			$details[] = sprintf( __( 'Contre %s', 'bcs-core' ), $adversaire ) . ' · ' . bcs_core_lieu_rencontre( $lieu, $adversaire, $domicile );
		}
		if ( $domicile && ( '' === $lieu || __( 'Au club', 'bcs-core' ) === $lieu ) ) {
			$lieu = bcs_core_adresse_du_club();
		}
	} elseif ( 'formation' === $genre ) {
		$liste  = bcs_core_groupes_formation();
		$gardes = array();
		foreach ( (array) get_post_meta( $date->ID, 'bcs_groupes', true ) as $g ) {
			$cle = (string) ( $g['groupe'] ?? '' );
			if ( ! isset( $liste[ $cle ] ) || ( null !== $retenus && ! in_array( $cle, $retenus, true ) ) ) {
				continue;
			}
			$gardes[] = mb_strtolower( $liste[ $cle ]['libelle'] );
			$horaire   = trim( (string) ( $g['horaire'] ?? '' ) );
			$horaire   = '' !== $horaire ? $horaire : trim( (string) $liste[ $cle ]['horaire'] );
			$details[] = trim( $liste[ $cle ]['libelle'] . ' ' . $horaire );
			$heures    = array_merge( $heures, bcs_core_ics_heures( $horaire ) );
		}
		if ( null !== $retenus && $gardes && count( $gardes ) < count( bcs_core_groupes_de_la_date( $date ) ) ) {
			/* translators: %s: groupes gardés par l'abonné (« initiés », « débutants et initiés »). */
			$titre = sprintf( __( 'Formation %s', 'bcs-core' ), bcs_core_enumerer( $gardes ) );
		}
		$animateur = trim( (string) get_post_meta( $date->ID, 'bcs_animateur', true ) );
		if ( '' !== $animateur ) {
			/* translators: %s: prénom de l'animateur. */
			$details[] = sprintf( __( 'Avec %s', 'bcs-core' ), $animateur );
		}
		if ( '' === $lieu || __( 'Au club', 'bcs-core' ) === $lieu ) {
			$lieu = bcs_core_adresse_du_club();
		}
	}
	$note = trim( (string) get_post_meta( $date->ID, 'bcs_note', true ) );
	if ( '' !== $note ) {
		$details[] = $note;
	}
	$heures = array_merge( bcs_core_ics_heures( $heure ), $heures );

	// Le lien : le résultat ou le compte rendu publiés, sinon l'agenda du club.
	$fiche = bcs_core_lien_publie( $date->ID, 'bcs_resultat_id' );
	$fiche = $fiche ? $fiche : bcs_core_lien_publie( $date->ID, 'bcs_compte_rendu_id' );
	$url   = $fiche ? (string) get_permalink( $fiche ) : bcs_core_url_agenda();
	if ( '' !== $url ) {
		$details[] = $url;
	}

	$modifie = (string) $date->post_modified_gmt;
	$modifie = '0000-00-00 00:00:00' !== $modifie ? gmdate( 'Ymd\THis\Z', (int) strtotime( $modifie . ' UTC' ) ) : gmdate( 'Ymd\THis\Z' );
	$lignes  = array(
		'BEGIN:VEVENT',
		'UID:bcs-agenda-' . $date->ID . '@' . wp_parse_url( home_url(), PHP_URL_HOST ),
		'DTSTAMP:' . $modifie,
		'LAST-MODIFIED:' . $modifie,
	);
	if ( $heures ) {
		// Heures du club (fuseau du site), écrites en temps universel : aucun fuseau à décrire dans le flux.
		sort( $heures );
		$debut    = $heures[0];
		$fin      = count( $heures ) > 1 ? $heures[ count( $heures ) - 1 ] : '';
		$lignes[] = 'DTSTART:' . bcs_core_ics_moment( $jour, $debut );
		if ( '' !== $fin && $fin > $debut ) {
			$lignes[] = 'DTEND:' . bcs_core_ics_moment( $jour, $fin );
		}
	} else {
		$lignes[] = 'DTSTART;VALUE=DATE:' . str_replace( '-', '', $jour );
		$lignes[] = 'DTEND;VALUE=DATE:' . gmdate( 'Ymd', (int) strtotime( $jour . ' +1 day UTC' ) );
	}
	$lignes[] = 'SUMMARY:' . bcs_core_ics_texte( $titre );
	if ( '' !== $lieu ) {
		$lignes[] = 'LOCATION:' . bcs_core_ics_texte( $lieu );
	}
	if ( $details ) {
		$lignes[] = 'DESCRIPTION:' . bcs_core_ics_texte( implode( "\n", $details ) );
	}
	if ( isset( $genres[ $genre ] ) ) {
		$lignes[] = 'CATEGORIES:' . bcs_core_ics_texte( $genres[ $genre ] );
	}
	if ( '' !== $url ) {
		$lignes[] = 'URL:' . esc_url_raw( $url );
	}
	$lignes[] = 'END:VEVENT';
	return $lignes;
}

/**
 * Titre de l'évènement dans l'agenda de l'abonné : celui de la date, avec l'affiche d'une rencontre par équipes,
 * club qui reçoit en premier (« PL D1 : La Saussaye – BCS »).
 *
 * @param WP_Post $date  Date de l'agenda.
 * @param string  $genre Genre de la date.
 */
function bcs_core_ics_titre( WP_Post $date, string $genre ): string {
	$titre      = html_entity_decode( get_the_title( $date ), ENT_QUOTES, 'UTF-8' );
	$adversaire = trim( (string) get_post_meta( $date->ID, 'bcs_adversaire', true ) );
	if ( 'equipe' !== $genre || '' === $adversaire ) {
		return $titre;
	}
	$club = 'BCS';
	/* translators: 1: titre de la rencontre (PL D1), 2: équipe qui reçoit, 3: équipe qui se déplace. */
	$modele = __( '%1$s : %2$s – %3$s', 'bcs-core' );
	return get_post_meta( $date->ID, 'bcs_domicile', true ) ? sprintf( $modele, $titre, $club, $adversaire ) : sprintf( $modele, $titre, $adversaire, $club );
}

/**
 * Heures citées dans un horaire libre (« 14 h », « 18 h – 19 h », « 9h30 »), au format HH:MM.
 *
 * @param string $texte Horaire.
 * @return string[]
 */
function bcs_core_ics_heures( string $texte ): array {
	$heures = array();
	if ( preg_match_all( '/\b([01]?\d|2[0-3])\s*(?:h|:)\s*([0-5]\d)?/iu', $texte, $trouves, PREG_SET_ORDER ) ) {
		foreach ( $trouves as $t ) {
			$heures[] = sprintf( '%02d:%02d', (int) $t[1], (int) ( $t[2] ?? 0 ) );
		}
	}
	return $heures;
}

/**
 * Un moment de l'agenda (jour et heure du club) en temps universel iCalendar (20261206T130000Z).
 *
 * @param string $jour  AAAA-MM-JJ.
 * @param string $heure HH:MM.
 */
function bcs_core_ics_moment( string $jour, string $heure ): string {
	$moment = new DateTimeImmutable( $jour . ' ' . $heure, wp_timezone() );
	return $moment->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Ymd\THis\Z' );
}

/**
 * Adresse du club (infos du club du thème), sinon son nom.
 */
function bcs_core_adresse_du_club(): string {
	if ( function_exists( 'bcs_info' ) ) {
		$adresse = html_entity_decode( (string) bcs_info( 'adresse_complete' ), ENT_QUOTES, 'UTF-8' );
		if ( '' !== $adresse ) {
			return 'Billard Club Sottevillais, ' . $adresse;
		}
	}
	return 'Billard Club Sottevillais';
}

/**
 * Texte iCalendar : barres obliques inverses, points-virgules, virgules et retours à la ligne échappés.
 *
 * @param string $texte Texte.
 */
function bcs_core_ics_texte( string $texte ): string {
	$texte = str_replace( array( '\\', ';', ',', "\r\n", "\r", "\n" ), array( '\\\\', '\;', '\,', '\n', '\n', '\n' ), $texte );
	return wp_strip_all_tags( $texte, false );
}

/**
 * Plie une ligne iCalendar à 75 octets (suite précédée d'un espace), sans couper un caractère.
 *
 * @param string $ligne Ligne.
 */
function bcs_core_ics_plier( string $ligne ): string {
	if ( strlen( $ligne ) <= 75 ) {
		return $ligne;
	}
	$morceaux = array();
	$courant  = '';
	$limite   = 75;
	foreach ( preg_split( '//u', $ligne, -1, PREG_SPLIT_NO_EMPTY ) as $caractere ) {
		if ( strlen( $courant ) + strlen( $caractere ) > $limite ) {
			$morceaux[] = $courant;
			$courant    = '';
			$limite     = 74;
		}
		$courant .= $caractere;
	}
	$morceaux[] = $courant;
	return implode( "\r\n ", $morceaux );
}

/**
 * Petit module de la fenêtre d'abonnement : choix des dates, adresse à copier (chargé par le bloc).
 */
function bcs_core_module_abonnement(): void {
	wp_register_script_module( 'bcs-core-abonnement', BCS_CORE_URL . 'assets/abonnement.js', array(), BCS_CORE_VERSION );
}
add_action( 'init', 'bcs_core_module_abonnement' );

/**
 * Case à cocher d'une liste à cocher.
 *
 * @param string $attributs Attributs de la case, déjà échappés.
 * @param string $libelle   Libellé.
 * @param string $aide      Précision affichée après le libellé.
 * @param string $classe    Classe en plus.
 */
function bcs_core_case_a_cocher( string $attributs, string $libelle, string $aide = '', string $classe = '' ): string {
	$aide = '' !== $aide ? ' <span class="bcs-choix-multiple__aide">' . esc_html( $aide ) . '</span>' : '';
	return '<label class="bcs-choix-multiple__case' . ( '' !== $classe ? ' ' . esc_attr( $classe ) : '' ) . '"><input type="checkbox" checked ' . $attributs . '><span>' . esc_html( $libelle ) . $aide . '</span></label>';
}

/**
 * Liste à cocher du thème (composant bcs-choix-multiple du design system) : un champ qui se déplie
 * (details/summary, sans JavaScript), une case « Tout », des groupes qui se cochent d'un coup.
 * Le module choix-multiple.js du thème tient à jour « Tout », les groupes et le résumé du champ.
 *
 * @param string $param    Nom des cases (paramètre du flux).
 * @param string $nom      Nom du champ.
 * @param string $tout     Résumé quand tout est coché.
 * @param array  $entrees  Options (valeur, libelle, court, aide) et groupes (valeur, libelle, options).
 * @param string $exclusif Nom commun des listes dont une seule reste ouverte.
 */
function bcs_core_liste_a_cocher( string $param, string $nom, string $tout, array $entrees, string $exclusif ): string {
	$option = static fn( array $o ) => '<li>' . bcs_core_case_a_cocher(
		'name="' . esc_attr( $param ) . '" value="' . esc_attr( $o['valeur'] ) . '" data-bcs-libelle="' . esc_attr( $o['libelle'] ) . '"',
		$o['court'] ?? $o['libelle'],
		$o['aide'] ?? ''
	) . '</li>';

	$html  = '<details class="bcs-choix-multiple" name="' . esc_attr( $exclusif ) . '" data-bcs-param="' . esc_attr( $param ) . '">';
	$html .= '<summary class="bcs-choix-multiple__champ"><span class="bcs-choix-multiple__nom">' . esc_html( $nom ) . '</span>';
	$html .= '<span class="bcs-choix-multiple__valeur" data-bcs-tout="' . esc_attr( $tout ) . '" data-bcs-rien="' . esc_attr__( 'Aucune', 'bcs-core' ) . '">' . esc_html( $tout ) . '</span></summary>';
	$html .= '<div class="bcs-choix-multiple__choix">' . bcs_core_case_a_cocher( 'data-bcs-tout', __( 'Tout', 'bcs-core' ), '', 'bcs-choix-multiple__case--tout' ) . '<ul>';
	foreach ( $entrees as $entree ) {
		if ( empty( $entree['options'] ) ) {
			$html .= $option( $entree );
			continue;
		}
		$html .= '<li class="bcs-choix-multiple__groupe">' . bcs_core_case_a_cocher( 'data-bcs-groupe value="' . esc_attr( $entree['valeur'] ) . '" data-bcs-libelle="' . esc_attr( $entree['libelle'] ) . '"', $entree['libelle'], __( '(tout)', 'bcs-core' ), 'bcs-choix-multiple__case--groupe' ) . '<ul>';
		$html .= implode( '', array_map( $option, $entree['options'] ) ) . '</ul></li>';
	}
	return $html . '</ul></div></details>';
}

/**
 * Bloc bcs/agenda-abonnement : bouton « S'abonner à l'agenda », qui ouvre une fenêtre (attribut popover, sans
 * JavaScript) : boutons iPhone et Google Agenda, adresse à copier. Avec JavaScript, l'abonné choisit aussi ses dates
 * dans des listes à cocher (vie du club toujours ; groupes de formation et stages, équipes, catégories) et les liens
 * suivent ses choix (assets/abonnement.js).
 * Placé partout où l'agenda s'affiche.
 */
function bcs_core_bloc_agenda_abonnement(): string {
	$id      = wp_unique_id( 'bcs-abonnement-' );
	$adresse = bcs_core_url_flux_agenda();
	$webcal  = (string) preg_replace( '#^https?://#', 'webcal://', $adresse );
	$google  = 'https://calendar.google.com/calendar/render?cid=' . rawurlencode( $webcal );
	$icone   = '<svg class="bcs-abonner__icone" aria-hidden="true" focusable="false" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="17" rx="2.5"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4M12 13v5M9.5 15.5h5"/></svg>';

	wp_enqueue_script_module( 'bcs-core-abonnement' );

	$proposes = bcs_core_choix_flux_proposes();
	$listes   = array(
		'formation'   => array( __( 'Formation', 'bcs-core' ), __( 'Toutes les séances et les stages', 'bcs-core' ) ),
		'equipes'     => array( __( 'Compétitions par équipes', 'bcs-core' ), __( 'Toutes les équipes', 'bcs-core' ) ),
		'disciplines' => array( __( 'Compétitions individuelles', 'bcs-core' ), __( 'Toutes les catégories', 'bcs-core' ) ),
	);
	$choix    = '<div class="bcs-abonnement__choix" role="group" aria-labelledby="' . esc_attr( $id . '-choix' ) . '" hidden><p class="bcs-abonnement__etape" id="' . esc_attr( $id . '-choix' ) . '">' . esc_html__( 'Les dates que vous recevrez', 'bcs-core' ) . '</p>';
	$choix   .= '<p class="bcs-abonnement__fixe">' . bcs_core_case_a_cocher( 'disabled', __( 'Vie du club', 'bcs-core' ), __( '(toujours incluse)', 'bcs-core' ) ) . '</p>';
	foreach ( $listes as $cle => list( $nom, $tout ) ) {
		if ( $proposes[ $cle ] ) {
			$choix .= bcs_core_liste_a_cocher( $cle, $nom, $tout, $proposes[ $cle ], $id . '-listes' );
		}
	}
	$choix .= '</div>';

	$html  = '<button type="button" class="wp-element-button bcs-abonner__bouton" popovertarget="' . esc_attr( $id ) . '" aria-haspopup="dialog">' . $icone . esc_html__( 'S’abonner à l’agenda', 'bcs-core' ) . '</button>';
	$html .= '<div id="' . esc_attr( $id ) . '" class="bcs-abonnement" popover role="dialog" aria-labelledby="' . esc_attr( $id . '-titre' ) . '" data-bcs-flux="' . esc_url( $adresse ) . '">';
	$html .= '<div class="bcs-abonnement__tete"><p class="bcs-abonnement__titre" id="' . esc_attr( $id . '-titre' ) . '">' . esc_html__( 'L’agenda du club dans votre téléphone', 'bcs-core' ) . '</p>';
	$html .= '<button type="button" class="bcs-abonnement__fermer" popovertarget="' . esc_attr( $id ) . '" popovertargetaction="hide"><span aria-hidden="true">×</span><span class="screen-reader-text">' . esc_html__( 'Fermer', 'bcs-core' ) . '</span></button></div>';
	$html .= '<p class="bcs-abonnement__intro">' . esc_html__( 'Abonnez-vous une fois : les dates du club s’ajoutent toutes seules à l’agenda de votre téléphone ou de votre ordinateur, et suivent chaque changement.', 'bcs-core' ) . '</p>';
	$html .= $choix;
	$html .= '<p class="bcs-abonnement__etape">' . esc_html__( 'Ajoutez-les à votre agenda', 'bcs-core' ) . '</p>';
	$html .= '<div class="bcs-abonnement__actions">';
	$html .= '<a class="wp-element-button bcs-abonnement__lien" data-bcs-lien="webcal" href="' . esc_url( $webcal ) . '">' . esc_html__( 'iPhone, iPad ou Mac', 'bcs-core' ) . '</a>';
	$html .= '<a class="wp-element-button bcs-abonnement__lien is-style-outline" data-bcs-lien="google" href="' . esc_url( $google ) . '" target="_blank" rel="noopener">' . esc_html__( 'Google Agenda (Android)', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'bcs-core' ) . '</span></a>';
	$html .= '</div>';
	$html .= '<p class="bcs-abonnement__adresse">' . esc_html__( 'Autre application (Outlook…) : ajoutez un agenda « par adresse internet » et collez celle-ci :', 'bcs-core' ) . ' <code data-bcs-lien="adresse">' . esc_html( $adresse ) . '</code></p>';
	$html .= '<p class="bcs-abonnement__copie" hidden><button type="button" class="bcs-lien-bouton" data-bcs-copier data-bcs-copie="' . esc_attr__( 'Adresse copiée', 'bcs-core' ) . '">' . esc_html__( 'Copier l’adresse', 'bcs-core' ) . '</button></p>';
	$html .= '<p class="bcs-abonnement__note">' . esc_html__( 'Pour vous désabonner, supprimez l’agenda dans votre application.', 'bcs-core' ) . '</p>';
	$html .= '</div>';

	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-abonner' ) ) . '>' . $html . '</div>';
}
