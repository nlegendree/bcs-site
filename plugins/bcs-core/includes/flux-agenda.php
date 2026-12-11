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
 * formation=0 retire la formation ; equipes=d1,d4 ou disciplines=libre,5-quilles ne gardent que ces compétitions
 * (« aucune » : aucune). Une liste absente vaut « toutes », y compris les équipes et disciplines à venir.
 *
 * @return array{formation: bool, equipes: ?string[], disciplines: ?string[]}
 */
function bcs_core_choix_flux(): array {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- lecture publique, sans effet.
	$choix = array(
		'formation'   => ! isset( $_GET['formation'] ) || '0' !== sanitize_key( wp_unslash( $_GET['formation'] ) ),
		'equipes'     => null,
		'disciplines' => null,
	);
	foreach ( array( 'equipes', 'disciplines' ) as $cle ) {
		if ( isset( $_GET[ $cle ] ) && is_string( $_GET[ $cle ] ) ) {
			$valeur        = sanitize_text_field( wp_unslash( $_GET[ $cle ] ) );
			$choix[ $cle ] = 'aucune' === $valeur ? array() : array_values( array_filter( array_map( 'sanitize_title', explode( ',', $valeur ) ) ) );
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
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
 * Vrai si une date entre dans le flux de cet abonné.
 *
 * @param WP_Post $date  Date de l'agenda.
 * @param array   $choix Choix de l'abonné (bcs_core_choix_flux()).
 */
function bcs_core_date_dans_flux( WP_Post $date, array $choix ): bool {
	$genre = (string) bcs_core_terme( $date->ID, 'bcs_genre', 'slug' );
	if ( 'formation' === $genre ) {
		return $choix['formation'];
	}
	$listes = array(
		'equipe'     => array( 'equipes', 'bcs_equipe' ),
		'individuel' => array( 'disciplines', 'bcs_discipline' ),
	);
	if ( ! isset( $listes[ $genre ] ) ) {
		return true; // Vie du club : toujours.
	}
	list( $cle, $taxonomie ) = $listes[ $genre ];
	if ( null === $choix[ $cle ] ) {
		return true;
	}
	$termes = wp_get_post_terms( $date->ID, $taxonomie, array( 'fields' => 'slugs' ) );
	return ! is_wp_error( $termes ) && (bool) array_intersect( $termes, $choix[ $cle ] );
}

/**
 * Équipes et disciplines qui ont des dates cette saison, à proposer dans le choix de l'abonnement.
 *
 * @return array{equipes: array<string, string>, disciplines: array<string, string>}
 */
function bcs_core_choix_flux_proposes(): array {
	$proposes = array(
		'equipes'     => array(),
		'disciplines' => array(),
	);
	foreach ( bcs_core_dates_du_flux() as $date ) {
		foreach ( wp_get_post_terms( $date->ID, 'bcs_equipe' ) as $terme ) {
			if ( $terme->parent ) {
				$proposes['equipes'][ $terme->slug ] = bcs_core_libelle_equipe( $terme );
			}
		}
		foreach ( wp_get_post_terms( $date->ID, 'bcs_discipline' ) as $terme ) {
			$proposes['disciplines'][ $terme->slug ] = $terme->name;
		}
	}
	natcasesort( $proposes['equipes'] );
	natcasesort( $proposes['disciplines'] );
	return $proposes;
}

/**
 * Le flux iCalendar complet.
 *
 * @param array $choix Choix de l'abonné (bcs_core_choix_flux()) ; vide pour toutes les dates.
 */
function bcs_core_flux_agenda( array $choix = array() ): string {
	$choix  = array_merge(
		array(
			'formation'   => true,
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
			$lignes = array_merge( $lignes, bcs_core_ics_evenement( $date ) );
		}
	}
	$lignes[] = 'END:VCALENDAR';
	return implode( "\r\n", array_map( 'bcs_core_ics_plier', $lignes ) ) . "\r\n";
}

/**
 * Un évènement du flux : titre, jour (et heures quand l'agenda les donne), lieu, détails et lien.
 *
 * @param WP_Post $date Date de l'agenda.
 * @return string[] Lignes iCalendar.
 */
function bcs_core_ics_evenement( WP_Post $date ): array {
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
		$liste = bcs_core_groupes_formation();
		foreach ( (array) get_post_meta( $date->ID, 'bcs_groupes', true ) as $g ) {
			$cle = (string) ( $g['groupe'] ?? '' );
			if ( ! isset( $liste[ $cle ] ) ) {
				continue;
			}
			$horaire   = trim( (string) ( $g['horaire'] ?? '' ) );
			$horaire   = '' !== $horaire ? $horaire : trim( (string) $liste[ $cle ]['horaire'] );
			$details[] = trim( $liste[ $cle ]['libelle'] . ' ' . $horaire );
			$heures    = array_merge( $heures, bcs_core_ics_heures( $horaire ) );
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
	$lignes[] = 'SUMMARY:' . bcs_core_ics_texte( bcs_core_ics_titre( $date, $genre ) );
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
 * Case à cocher de la fenêtre d'abonnement.
 *
 * @param string $nom     Nom du champ (vide : case toujours cochée, qu'on ne peut pas décocher).
 * @param string $valeur  Valeur.
 * @param string $libelle Libellé.
 * @param string $aide    Précision affichée après le libellé.
 */
function bcs_core_case_abonnement( string $nom, string $valeur, string $libelle, string $aide = '' ): string {
	$champ = '' === $nom
		? '<input type="checkbox" checked disabled>'
		: '<input type="checkbox" name="' . esc_attr( $nom ) . '" value="' . esc_attr( $valeur ) . '" checked>';
	$aide  = '' !== $aide ? ' <span class="bcs-abonnement__aide">' . esc_html( $aide ) . '</span>' : '';
	return '<li><label class="bcs-abonnement__case">' . $champ . '<span>' . esc_html( $libelle ) . $aide . '</span></label></li>';
}

/**
 * Bloc bcs/agenda-abonnement : bouton « S'abonner à l'agenda », qui ouvre une fenêtre (attribut popover, sans
 * JavaScript) : boutons iPhone et Google Agenda, adresse à copier. Avec JavaScript, l'abonné choisit aussi ses dates
 * (vie du club toujours, formation, équipes, disciplines) et les liens suivent ses choix (assets/abonnement.js).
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
	$choix    = '<fieldset class="bcs-abonnement__choix" hidden><legend class="bcs-abonnement__etape">' . esc_html__( 'Les dates que vous recevrez', 'bcs-core' ) . '</legend><ul>';
	$choix   .= bcs_core_case_abonnement( '', '', __( 'Vie du club', 'bcs-core' ), __( '(toujours incluse)', 'bcs-core' ) );
	$choix   .= bcs_core_case_abonnement( 'formation', '1', __( 'Formation', 'bcs-core' ), __( '(séances et stages)', 'bcs-core' ) );
	$choix   .= '</ul>';
	$groupes  = array(
		'equipes'     => __( 'Compétitions par équipes', 'bcs-core' ),
		'disciplines' => __( 'Compétitions individuelles', 'bcs-core' ),
	);
	foreach ( $groupes as $cle => $titre ) {
		if ( ! $proposes[ $cle ] ) {
			continue;
		}
		$choix .= '<p class="bcs-abonnement__groupe">' . esc_html( $titre ) . '</p><ul class="bcs-abonnement__liste">';
		foreach ( $proposes[ $cle ] as $slug => $libelle ) {
			$choix .= bcs_core_case_abonnement( $cle, $slug, $libelle );
		}
		$choix .= '</ul>';
	}
	$choix .= '</fieldset>';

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
	$html .= '<p class="bcs-abonnement__note">' . esc_html__( 'Un changement de date arrive dans votre agenda en quelques heures. Pour vous désabonner, supprimez l’agenda dans votre application.', 'bcs-core' ) . '</p>';
	$html .= '</div>';

	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-abonner' ) ) . '>' . $html . '</div>';
}
