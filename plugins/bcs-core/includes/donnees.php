<?php
/**
 * Données communes aux résultats et à l'agenda : listes de valeurs, saisons, dates en français,
 * titres générés et nettoyage des champs.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tours et journées proposés dans les formulaires : libellé => abréviation utilisée dans le titre enregistré
 * (« Libre R4 T2 – 6 décembre 2026 », au format des titres existants).
 *
 * @return array<string, string>
 */
function bcs_core_tours(): array {
	return array(
		'1er tour'              => 'T1',
		'2e tour'               => 'T2',
		'3e tour'               => 'T3',
		'4e tour'               => 'T4',
		'Prologue'              => 'Prologue',
		'Journée 1'             => 'J1',
		'Journée 2'             => 'J2',
		'Journée 3'             => 'J3',
		'Finale départementale' => 'Finale départementale',
		'Finale de ligue'       => 'Finale de ligue',
		'Finale de France'      => 'Finale de France',
		'Autre'                 => '',
	);
}

/**
 * Précisions possibles d'un classement individuel (« 1er de poule »).
 *
 * @return string[]
 */
function bcs_core_precisions(): array {
	return array( 'de poule', 'du tour', 'de la finale' );
}

/**
 * Résultats possibles d'un joueur pour un match par équipes.
 *
 * @return array<string, string> Valeur enregistrée => libellé.
 */
function bcs_core_issues(): array {
	return array(
		'victoire' => __( 'Victoire', 'bcs-core' ),
		'nul'      => __( 'Nul', 'bcs-core' ),
		'defaite'  => __( 'Défaite', 'bcs-core' ),
	);
}

/**
 * Valeurs pré-remplies des taxonomies. Les équipes sont rangées par famille (taxonomie hiérarchique).
 *
 * @return array<string, array>
 */
function bcs_core_termes_par_defaut(): array {
	$saisons = array();
	for ( $annee = 2012; $annee <= 2026; $annee++ ) {
		$saisons[] = $annee . '/' . ( $annee + 1 );
	}

	return array(
		'bcs_type'       => array(
			'individuel' => __( 'Individuel', 'bcs-core' ),
			'equipe'     => __( 'Équipe', 'bcs-core' ),
		),
		'bcs_genre'      => array(
			'individuel'  => __( 'Individuel', 'bcs-core' ),
			'equipe'      => __( 'Équipe', 'bcs-core' ),
			'formation'   => __( 'Formation', 'bcs-core' ),
			'vie-du-club' => __( 'Vie du club', 'bcs-core' ),
		),
		'bcs_discipline' => array(
			'libre'     => 'Libre',
			'bande'     => 'Bande',
			'3-bandes'  => '3 Bandes',
			'cadre'     => 'Cadre',
			'4-billes'  => '4 Billes',
			'5-quilles' => '5 Quilles',
		),
		'bcs_niveau'     => array(
			'r1'        => 'R1',
			'r2'        => 'R2',
			'r3'        => 'R3',
			'r4'        => 'R4',
			'r'         => 'R',
			'n1'        => 'N1',
			'n2'        => 'N2',
			'n3'        => 'N3',
			'promotion' => 'Promotion',
		),
		'bcs_equipe'     => array(
			'pierre-lescaut' => array(
				'nom'         => 'Championnat Pierre Lescaut',
				'description' => __( 'Championnat de Normandie par équipes (Ligue de Normandie).', 'bcs-core' ),
				'enfants'     => array(
					'd1' => 'D1',
					'd2' => 'D2',
					'd3' => 'D3',
					'd4' => 'D4',
					'd5' => 'D5',
					'd6' => 'D6',
					'd7' => 'D7',
				),
			),
			'ffb'            => array(
				'nom'         => 'Championnats de France par équipes',
				'description' => __( 'Équipes engagées en championnat de la FFB, qualificatif pour la finale de France.', 'bcs-core' ),
				'enfants'     => array(
					'jds-f3'      => 'JDS F3',
					'jds-f4'      => 'JDS F4',
					'3-bandes-d4' => '3 Bandes D4',
				),
			),
		),
		'bcs_saison'     => array_combine( array_map( 'sanitize_title', $saisons ), $saisons ),
	);
}

/**
 * Saison sportive d'une date (du 1er septembre au 31 août) : « 2026/2027 ».
 *
 * @param string $date Date AAAA-MM-JJ.
 */
function bcs_core_saison( string $date ): string {
	if ( ! bcs_core_date_valide( $date ) ) {
		return '';
	}
	$annee = (int) substr( $date, 0, 4 );
	$mois  = (int) substr( $date, 5, 2 );
	$debut = $mois >= 9 ? $annee : $annee - 1;
	return $debut . '/' . ( $debut + 1 );
}

/**
 * Vrai si la chaîne est une date AAAA-MM-JJ existante.
 *
 * @param string $date Date à vérifier.
 */
function bcs_core_date_valide( string $date ): bool {
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) ) {
		return false;
	}
	return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
}

/**
 * Noms des mois en français, indépendants de la langue de l'utilisateur connecté :
 * les titres enregistrés sont toujours en français.
 *
 * @return string[] Index 1 à 12.
 */
function bcs_core_mois(): array {
	return array( 1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre' );
}

/**
 * Date en toutes lettres : « 6 décembre 2026 » (« 1er » pour le premier du mois).
 *
 * @param string $date Date AAAA-MM-JJ.
 */
function bcs_core_date_longue( string $date ): string {
	if ( ! bcs_core_date_valide( $date ) ) {
		return '';
	}
	list( $annee, $mois, $jour ) = array_map( 'intval', explode( '-', $date ) );
	return ( 1 === $jour ? '1er' : (string) $jour ) . ' ' . bcs_core_mois()[ $mois ] . ' ' . $annee;
}

/**
 * Titre enregistré d'un résultat, au format des titres existants :
 * « Libre R4 T2 – 6 décembre 2026 », « Équipe D1 – 1er décembre 2026 ».
 *
 * @param array $d Clés type, discipline, niveau, equipe (noms), tour (libellé), date.
 */
function bcs_core_titre_resultat( array $d ): string {
	$date = bcs_core_date_longue( (string) ( $d['date'] ?? '' ) );
	if ( 'equipe' === ( $d['type'] ?? '' ) ) {
		$debut = trim( 'Équipe ' . ( $d['equipe'] ?? '' ) );
	} else {
		$tours = bcs_core_tours();
		$tour  = (string) ( $d['tour'] ?? '' );
		$debut = implode( ' ', array_filter( array( $d['discipline'] ?? '', $d['niveau'] ?? '', $tours[ $tour ] ?? '' ) ) );
	}
	return implode( ' – ', array_filter( array( trim( $debut ), $date ) ) );
}

/**
 * Titre généré d'une date d'agenda : « 2e tour de Libre R4 », « La D1 reçoit Lisieux », « D1 à Cormelles-le-Royal ».
 * Formation et vie du club n'ont pas de titre généré : l'intitulé est saisi.
 *
 * @param array $d Clés genre, discipline, niveau, equipe (noms), tour, lieu, adversaire, domicile.
 */
function bcs_core_titre_agenda( array $d ): string {
	$genre = (string) ( $d['genre'] ?? '' );
	if ( 'individuel' === $genre ) {
		$competition = trim( ( $d['discipline'] ?? '' ) . ' ' . ( $d['niveau'] ?? '' ) );
		$tour        = (string) ( $d['tour'] ?? '' );
		if ( '' === $tour || 'Autre' === $tour ) {
			return $competition;
		}
		return '' === $competition ? $tour : $tour . ' de ' . $competition;
	}
	if ( 'equipe' === $genre ) {
		$equipe     = (string) ( $d['equipe'] ?? '' );
		$adversaire = (string) ( $d['adversaire'] ?? '' );
		$lieu       = (string) ( $d['lieu'] ?? '' );
		if ( '' === $equipe ) {
			return '';
		}
		if ( ! empty( $d['domicile'] ) ) {
			return '' === $adversaire ? sprintf( 'La %s reçoit', $equipe ) : sprintf( 'La %s reçoit %s', $equipe, $adversaire );
		}
		if ( '' !== $lieu ) {
			return sprintf( '%s à %s', $equipe, $lieu );
		}
		return '' === $adversaire ? $equipe : sprintf( '%s contre %s', $equipe, $adversaire );
	}
	return '';
}

/**
 * Nombre décimal saisi à la française (« 4,25 ») ou à l'anglaise, arrondi au centième.
 *
 * @param mixed $valeur Valeur saisie.
 */
function bcs_core_decimal( $valeur ): float {
	$valeur = str_replace( array( ',', ' ', "\u{00A0}" ), array( '.', '', '' ), (string) $valeur );
	return is_numeric( $valeur ) ? round( max( 0, (float) $valeur ), 2 ) : 0.0;
}

/**
 * Texte d'une ligne, nettoyé.
 *
 * @param mixed $valeur Valeur saisie.
 */
function bcs_core_texte( $valeur ): string {
	return is_scalar( $valeur ) ? sanitize_text_field( (string) $valeur ) : '';
}

/**
 * Nettoie la liste des joueurs d'un résultat individuel. Une ligne sans nom est ignorée.
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_joueurs( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne = (array) $ligne;
		$nom   = bcs_core_texte( $ligne['nom'] ?? '' );
		if ( '' === $nom ) {
			continue;
		}
		$precision = bcs_core_texte( $ligne['precision'] ?? '' );
		$propres[] = array(
			'nom'       => $nom,
			'place'     => absint( $ligne['place'] ?? 0 ),
			'precision' => in_array( $precision, bcs_core_precisions(), true ) ? $precision : 'de poule',
			'points'    => absint( $ligne['points'] ?? 0 ),
			'moyenne'   => bcs_core_decimal( $ligne['moyenne'] ?? 0 ),
			'serie'     => absint( $ligne['serie'] ?? 0 ),
			'note'      => bcs_core_texte( $ligne['note'] ?? '' ),
		);
	}
	return $propres;
}

/**
 * Nettoie les matchs d'une rencontre par équipes. Une ligne sans aucun score est ignorée.
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_matchs( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne = (array) $ligne;
		if ( '' === trim( (string) ( $ligne['bcs'] ?? '' ) ) && '' === trim( (string) ( $ligne['adverse'] ?? '' ) ) ) {
			continue;
		}
		$propres[] = array(
			'libelle' => bcs_core_texte( $ligne['libelle'] ?? '' ),
			'bcs'     => absint( $ligne['bcs'] ?? 0 ),
			'adverse' => absint( $ligne['adverse'] ?? 0 ),
		);
	}
	return $propres;
}

/**
 * Nettoie les joueurs d'une rencontre par équipes : un nom et un résultat par match.
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_joueurs_equipe( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne = (array) $ligne;
		$nom   = bcs_core_texte( $ligne['nom'] ?? '' );
		if ( '' === $nom ) {
			continue;
		}
		$resultats = array();
		foreach ( array_values( (array) ( $ligne['resultats'] ?? array() ) ) as $issue ) {
			$issue       = bcs_core_texte( $issue );
			$resultats[] = isset( bcs_core_issues()[ $issue ] ) ? $issue : '';
		}
		$propres[] = array(
			'nom'       => $nom,
			'resultats' => $resultats,
		);
	}
	return $propres;
}

/**
 * Nettoie les feuilles de match. Une feuille sans fichier ni adresse est « en attente ».
 * Une ligne entièrement vide est ignorée.
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_feuilles( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne   = (array) $ligne;
		$feuille = array(
			'libelle'    => bcs_core_texte( $ligne['libelle'] ?? '' ),
			'fichier'    => absint( $ligne['fichier'] ?? 0 ),
			'apercu'     => absint( $ligne['apercu'] ?? 0 ),
			'url'        => esc_url_raw( (string) ( $ligne['url'] ?? '' ) ),
			'apercu_url' => esc_url_raw( (string) ( $ligne['apercu_url'] ?? '' ) ),
		);
		if ( ! array_filter( $feuille ) ) {
			continue;
		}
		$feuille['attente'] = ! $feuille['fichier'] && '' === $feuille['url'];
		$propres[]          = $feuille;
	}
	return $propres;
}

/**
 * Nettoie les joueurs engagés d'une date d'agenda.
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_engages( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne = (array) $ligne;
		$nom   = bcs_core_texte( $ligne['nom'] ?? '' );
		if ( '' === $nom ) {
			continue;
		}
		$propres[] = array(
			'nom'   => $nom,
			'poule' => bcs_core_texte( $ligne['poule'] ?? '' ),
			'lieu'  => bcs_core_texte( $ligne['lieu'] ?? '' ),
		);
	}
	return $propres;
}

/**
 * Total et issue d'une rencontre par équipes, calculés depuis les matchs.
 *
 * @param array $matchs Matchs nettoyés.
 * @return array{bcs: int, adverse: int, issue: string} Issue vide s'il n'y a aucun match.
 */
function bcs_core_total_rencontre( array $matchs ): array {
	$bcs     = 0;
	$adverse = 0;
	foreach ( $matchs as $match ) {
		$bcs     += (int) ( $match['bcs'] ?? 0 );
		$adverse += (int) ( $match['adverse'] ?? 0 );
	}
	$issue = '';
	if ( $matchs ) {
		$issue = $bcs > $adverse ? 'victoire' : ( $bcs < $adverse ? 'defaite' : 'nul' );
	}
	return array(
		'bcs'     => $bcs,
		'adverse' => $adverse,
		'issue'   => $issue,
	);
}

/**
 * Nom du premier terme d'une taxonomie attaché à un contenu.
 *
 * @param int    $post_id  Contenu.
 * @param string $taxonomy Taxonomie.
 * @param string $champ    'name', 'slug' ou 'term_id'.
 * @return string|int
 */
function bcs_core_terme( int $post_id, string $taxonomy, string $champ = 'name' ) {
	$termes = get_the_terms( $post_id, $taxonomy );
	if ( ! $termes || is_wp_error( $termes ) ) {
		return 'term_id' === $champ ? 0 : '';
	}
	return $termes[0]->$champ;
}
