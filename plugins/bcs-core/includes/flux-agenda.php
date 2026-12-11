<?php
/**
 * Flux iCalendar de l'agenda (/agenda.ics) : les membres s'y abonnent depuis l'application Agenda de leur téléphone
 * ou de leur ordinateur, et les dates du club s'y ajoutent et s'y mettent à jour toutes seules.
 *
 * Le flux reprend les dates de l'agenda (type bcs_agenda) d'un an en arrière à toutes celles à venir :
 * un abonnement remplace tout le calendrier à chaque mise à jour, les dates passées récentes y restent donc.
 * ?genre=formation (ou equipe, individuel, vie-du-club) ne garde qu'un type de dates.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adresse du flux de l'agenda : /agenda.ics avec des permaliens lisibles, sinon /?bcs_flux=agenda.
 *
 * @param string $genre Type de dates à garder (formation, equipe, individuel, vie-du-club), ou vide pour toutes.
 */
function bcs_core_url_flux_agenda( string $genre = '' ): string {
	$url = get_option( 'permalink_structure' ) ? home_url( '/agenda.ics' ) : add_query_arg( 'bcs_flux', 'agenda', home_url( '/' ) );
	return isset( bcs_core_genres_agenda()[ $genre ] ) ? add_query_arg( 'genre', $genre, $url ) : $url;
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
	$genre = bcs_core_genre_filtre();
	header( 'Content-Type: text/calendar; charset=utf-8' );
	header( 'Content-Disposition: inline; filename="agenda-bcs' . ( '' !== $genre ? '-' . $genre : '' ) . '.ics"' );
	header( 'Cache-Control: public, max-age=3600' );
	echo bcs_core_flux_agenda( $genre ); // phpcs:ignore WordPress.Security.EscapeOutput -- texte iCalendar, échappé ligne par ligne.
	exit;
}
add_action( 'parse_request', 'bcs_core_servir_flux_agenda', 0 );

/**
 * Le flux iCalendar complet.
 *
 * @param string $genre Type de dates à garder, ou vide pour toutes.
 */
function bcs_core_flux_agenda( string $genre = '' ): string {
	$genres = bcs_core_genres_agenda();
	$nom    = get_bloginfo( 'name' );
	if ( isset( $genres[ $genre ] ) ) {
		/* translators: 1: nom du site, 2: type de dates (Formation). */
		$nom = sprintf( __( '%1$s : %2$s', 'bcs-core' ), $nom, $genres[ $genre ] );
	}
	$lignes = array(
		'BEGIN:VCALENDAR',
		'VERSION:2.0',
		'PRODID:-//Billard Club Sottevillais//BCS Core ' . BCS_CORE_VERSION . '//FR',
		'CALSCALE:GREGORIAN',
		'METHOD:PUBLISH',
		'X-WR-CALNAME:' . bcs_core_ics_texte( $nom ),
		'X-WR-CALDESC:' . bcs_core_ics_texte( __( 'Compétitions, formation et vie du club, tenues à jour par le club.', 'bcs-core' ) ),
		'X-WR-TIMEZONE:' . wp_timezone_string(),
		'REFRESH-INTERVAL;VALUE=DURATION:PT6H',
		'X-PUBLISHED-TTL:PT6H',
	);
	$dates = bcs_core_dates(
		array(
			'genres' => isset( $genres[ $genre ] ) ? array( $genre ) : array(),
			'depuis' => wp_date( 'Y-m-d', strtotime( '-1 year' ) ),
			'nombre' => 1000,
		)
	);
	update_meta_cache( 'post', wp_list_pluck( $dates, 'ID' ) );
	foreach ( $dates as $date ) {
		$lignes = array_merge( $lignes, bcs_core_ics_evenement( $date ) );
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
	$lignes[] = 'SUMMARY:' . bcs_core_ics_texte( html_entity_decode( get_the_title( $date ), ENT_QUOTES, 'UTF-8' ) );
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
 * Bloc bcs/agenda-abonnement : s'abonner à l'agenda depuis son téléphone ou son ordinateur. Garde le type de dates
 * choisi dans les filtres de l'agenda (?genre=formation).
 */
function bcs_core_bloc_agenda_abonnement(): string {
	$genre   = bcs_core_genre_filtre();
	$genres  = bcs_core_genres_agenda();
	$adresse = bcs_core_url_flux_agenda( $genre );
	$webcal  = preg_replace( '#^https?://#', 'webcal://', $adresse );
	$google  = 'https://calendar.google.com/calendar/render?cid=' . rawurlencode( $webcal );

	$html  = '<div class="bcs-abonnement__texte"><h2 class="bcs-abonnement__titre">' . esc_html__( 'L’agenda du club dans votre téléphone', 'bcs-core' ) . '</h2>';
	$html .= '<p>' . esc_html__( 'Abonnez-vous une fois : les dates du club s’ajoutent toutes seules à l’agenda de votre téléphone ou de votre ordinateur, et suivent chaque changement.', 'bcs-core' ) . '</p>';
	if ( isset( $genres[ $genre ] ) ) {
		/* translators: %s: type de dates (Formation). */
		$html .= '<p class="bcs-abonnement__filtre">' . esc_html( sprintf( __( "Seulement les dates «\u{00a0}%s\u{00a0}», comme le filtre choisi.", 'bcs-core' ), $genres[ $genre ] ) ) . '</p>';
	}
	$html .= '</div><div class="bcs-abonnement__actions"><div class="wp-block-buttons">';
	$html .= '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $webcal ) . '">' . esc_html__( 'iPhone, iPad ou Mac', 'bcs-core' ) . '</a></div>';
	$html .= '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $google ) . '" rel="noopener">' . esc_html__( 'Google Agenda (Android)', 'bcs-core' ) . '</a></div>';
	$html .= '</div><p class="bcs-abonnement__adresse">' . esc_html__( 'Autre application (Outlook…) : ajoutez un agenda par son adresse internet, et collez celle-ci :', 'bcs-core' ) . ' <code>' . esc_html( $adresse ) . '</code></p></div>';

	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto bcs-abonnement' ) ) . '>' . $html . '</div>';
}
