<?php
/**
 * Données communes aux résultats et à l'agenda : listes de valeurs, saisons, dates en français,
 * titres générés et nettoyage des champs.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Listes modifiables par le club (écran Agenda › Listes) : tours et journées, groupes de formation, lieux.
 * Valeurs d'origine tant que rien n'a été enregistré, ou si une liste a été vidée.
 *
 * @return array{tours: array<int, array{libelle: string, abrege: string}>, groupes: array<int, array{libelle: string, horaire: string}>, lieux: string[]}
 */
function bcs_core_listes(): array {
	$defaut = array(
		'tours'   => array(
			array( 'libelle' => 'Tour 1', 'abrege' => 'T1' ),
			array( 'libelle' => 'Tour 2', 'abrege' => 'T2' ),
			array( 'libelle' => 'Tour 3', 'abrege' => 'T3' ),
			array( 'libelle' => 'Tour 4', 'abrege' => 'T4' ),
			array( 'libelle' => 'Prologue', 'abrege' => 'Prologue' ),
			array( 'libelle' => 'Journée 1', 'abrege' => 'J1' ),
			array( 'libelle' => 'Journée 2', 'abrege' => 'J2' ),
			array( 'libelle' => 'Journée 3', 'abrege' => 'J3' ),
			array( 'libelle' => 'Journée 4', 'abrege' => 'J4' ),
			array( 'libelle' => 'Journée 5', 'abrege' => 'J5' ),
			array( 'libelle' => 'Journée 6', 'abrege' => 'J6' ),
			array( 'libelle' => 'Finale départementale', 'abrege' => 'Finale départementale' ),
			array( 'libelle' => 'Finale de ligue', 'abrege' => 'Finale de ligue' ),
			array( 'libelle' => 'Finale de France', 'abrege' => 'Finale de France' ),
		),
		// Groupes et horaires habituels (agenda du club, décembre 2026).
		'groupes' => array(
			array( 'libelle' => 'Débutants', 'horaire' => '18 h – 19 h' ),
			array( 'libelle' => 'Initiés', 'horaire' => '19 h – 20 h' ),
			array( 'libelle' => 'Confirmés', 'horaire' => '18 h – 20 h' ),
		),
		'lieux'   => array(),
	);
	$listes = get_option( 'bcs_core_listes', array() );
	$listes = is_array( $listes ) ? $listes : array();
	foreach ( $defaut as $cle => $valeurs ) {
		if ( empty( $listes[ $cle ] ) || ! is_array( $listes[ $cle ] ) ) {
			$listes[ $cle ] = $valeurs;
		}
	}
	return $listes;
}

/**
 * Tours et journées proposés dans les formulaires : libellé => abréviation utilisée dans le titre enregistré
 * (« Libre R4 T2 – 6 décembre 2026 », au format des titres existants). « Autre » est toujours proposé.
 *
 * @return array<string, string>
 */
function bcs_core_tours(): array {
	$tours = array();
	foreach ( bcs_core_listes()['tours'] as $tour ) {
		$tours[ (string) $tour['libelle'] ] = (string) $tour['abrege'];
	}
	unset( $tours['Autre'] );
	return $tours + array( 'Autre' => '' );
}

/**
 * Tour envoyé par un formulaire : un libellé de la liste, ou un ancien libellé retiré de la liste depuis
 * (le résultat garde son tour). « Autre » ne s'enregistre pas.
 *
 * @param mixed $valeur Valeur envoyée.
 */
function bcs_core_tour( $valeur ): string {
	$valeur = mb_substr( bcs_core_texte( $valeur ), 0, 60 );
	return 'Autre' === $valeur ? '' : $valeur;
}

/**
 * Abréviation d'un tour pour les noms de fichiers (« Tour 2 » => T2) ; un tour retiré de la liste garde son libellé.
 *
 * @param string $tour Libellé.
 */
function bcs_core_abreviation_tour( string $tour ): string {
	return bcs_core_tours()[ $tour ] ?? $tour;
}

/**
 * Options de la liste « Tour ou journée », avec le tour déjà enregistré s'il a été retiré de la liste.
 *
 * @param string $courant Tour enregistré.
 * @return array<string, string>
 */
function bcs_core_options_tours( string $courant = '' ): array {
	$libelles = array_keys( bcs_core_tours() );
	$options  = array( '' => '—' ) + array_combine( $libelles, $libelles );
	if ( '' !== $courant && ! isset( $options[ $courant ] ) ) {
		$options[ $courant ] = $courant;
	}
	return $options;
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
 * Distinctions d'un joueur (compétition individuelle). Libellés de l'administration ;
 * l'affichage sur le site accorde au féminin d'après la fiche du joueur.
 *
 * @return array<string, string>
 */
function bcs_core_distinctions(): array {
	return array(
		'qualifie-departementale' => __( 'Qualifié(e) pour la finale départementale', 'bcs-core' ),
		'qualifie-normandie'      => __( 'Qualifié(e) pour la finale de Normandie', 'bcs-core' ),
		'qualifie-france'         => __( 'Qualifié(e) pour la finale de France', 'bcs-core' ),
		'champion-departemental'  => __( 'Champion(ne) départemental(e)', 'bcs-core' ),
		'vice-champion-normandie' => __( 'Vice-champion(ne) de Normandie', 'bcs-core' ),
		'champion-normandie'      => __( 'Champion(ne) de Normandie', 'bcs-core' ),
		'vice-champion-france'    => __( 'Vice-champion(ne) de France', 'bcs-core' ),
		'champion-france'         => __( 'Champion(ne) de France', 'bcs-core' ),
	);
}

/**
 * Distinctions d'une équipe (fin de championnat).
 *
 * @return array<string, string>
 */
function bcs_core_distinctions_equipe(): array {
	return array(
		'championne-normandie'      => __( 'Championne de Normandie', 'bcs-core' ),
		'vice-championne-normandie' => __( 'Vice-championne de Normandie', 'bcs-core' ),
		'qualifiee-france'          => __( 'Qualifiée pour la finale de France', 'bcs-core' ),
		'championne-france'         => __( 'Championne de France', 'bcs-core' ),
	);
}

/**
 * Groupes de la formation et horaires habituels (liste modifiable, voir bcs_core_listes()).
 * La clé est tirée du libellé : « Débutants » => debutants.
 *
 * @return array<string, array{libelle: string, horaire: string}>
 */
function bcs_core_groupes_formation(): array {
	$groupes = array();
	foreach ( bcs_core_listes()['groupes'] as $groupe ) {
		$groupes[ sanitize_title( (string) $groupe['libelle'] ) ] = array(
			'libelle' => (string) $groupe['libelle'],
			'horaire' => (string) $groupe['horaire'],
		);
	}
	return $groupes;
}

/**
 * Lieux proposés à la saisie (liste modifiable, remplie d'après les anciens résultats).
 *
 * @return string[]
 */
function bcs_core_lieux(): array {
	return array_values( array_map( 'strval', bcs_core_listes()['lieux'] ) );
}

/**
 * Mises en page proposées pour un compte rendu (compositions bcs/compte-rendu-… du thème).
 * Elles suivent le déroulé de l'évènement, pas son nom : 5 formats couvrent les comptes rendus du site
 * depuis 2011 (voir docs/analyse-resultats.md).
 *
 * @return array<string, string>
 */
function bcs_core_modeles_compte_rendu(): array {
	return array(
		'jeu'       => __( 'Tournoi ou soirée de jeu', 'bcs-core' ),
		'festive'   => __( 'Soirée festive', 'bcs-core' ),
		'galette'   => __( 'Galette des rois', 'bcs-core' ),
		'assemblee' => __( 'Assemblée générale', 'bcs-core' ),
		'autre'     => __( 'Autre', 'bcs-core' ),
	);
}

/**
 * Mise en page de compte rendu reconnue ; les anciens noms (tournoi, evenement) sont repris.
 *
 * @param mixed $valeur Valeur envoyée ou enregistrée.
 */
function bcs_core_modele_cr( $valeur ): string {
	$anciens = array(
		'tournoi'   => 'jeu',
		'evenement' => 'festive',
	);
	$valeur  = bcs_core_texte( $valeur );
	return bcs_core_parmi( $anciens[ $valeur ] ?? $valeur, array_keys( bcs_core_modeles_compte_rendu() ) );
}

/**
 * Jeux des tournois et soirées de jeu de la vie du club.
 *
 * @return array<string, string>
 */
function bcs_core_jeux(): array {
	return array(
		'5-quilles' => __( '5 quilles', 'bcs-core' ),
		'tac-tac'   => __( 'Tac-Tac', 'bcs-core' ),
		'petanque'  => __( 'Pétanque', 'bcs-core' ),
		'casin'     => __( 'Casin', 'bcs-core' ),
		'4-billes'  => __( '4 billes', 'bcs-core' ),
		'3-bandes'  => __( '3 bandes', 'bcs-core' ),
		'autre'     => __( 'Autre jeu', 'bcs-core' ),
	);
}

/**
 * Club par défaut d'un joueur.
 */
function bcs_core_club_defaut(): string {
	return 'Billard Club Sottevillais';
}

/**
 * Dossier en ligne de la Ligue de Normandie de Billard, où sont publiées toutes les feuilles de match :
 * proposé quand une feuille n'a pas encore été déposée sur le site. Filtre « bcs_core_lien_feuilles_ligue ».
 */
function bcs_core_lien_feuilles_ligue(): string {
	return (string) apply_filters( 'bcs_core_lien_feuilles_ligue', 'https://drive.google.com/drive/folders/1KDvKAubY0ZIYtU3E8UT1RYxdpnpHAay4' );
}

/**
 * Clubs proposés pendant la frappe (en plus de ceux déjà saisis dans la liste des joueurs).
 *
 * @return string[]
 */
function bcs_core_clubs_connus(): array {
	return array( bcs_core_club_defaut(), 'Argences', 'Bernay', 'Cany-Barville', 'Cormelles-le-Royal', 'Évreux', 'Fécamp', 'Gaillon', 'La Saussaye', 'Le Havre', 'Les Andelys', 'Lisieux', 'Louviers', 'Maromme', 'Oissel', 'Pacy-sur-Eure', 'Rouen', 'Saint-Marcel', 'Saint-Nicolas-d’Aliermont' );
}

/**
 * Écrit un nom de joueur proprement : « jean-pierre DUPONT » devient « Jean-Pierre Dupont ».
 * Un mot déjà écrit avec majuscules et minuscules est laissé tel quel (« McCain », « Van Gasse »).
 *
 * @param string $nom Nom saisi.
 */
function bcs_core_nom_propre( string $nom ): string {
	$nom = trim( preg_replace( '/\s+/u', ' ', $nom ) );
	return (string) preg_replace_callback(
		'/[\p{L}’\']+/u',
		static function ( array $m ): string {
			$mot = $m[0];
			if ( mb_strtoupper( $mot ) !== $mot && mb_strtolower( $mot ) !== $mot ) {
				return $mot;
			}
			if ( in_array( mb_strtolower( $mot ), array( 'de', 'du', 'des', 'la', 'le', 'van', 'von', 'der', 'den' ), true ) && mb_strlen( $mot ) > 1 && mb_strtolower( $mot ) === $mot ) {
				return $mot;
			}
			return mb_strtoupper( mb_substr( $mot, 0, 1 ) ) . mb_strtolower( mb_substr( $mot, 1 ) );
		},
		$nom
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
			'casin'     => 'Casin',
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
 * Nom affiché d'une équipe : les équipes du championnat Pierre Lescaut sont précédées de « PL » (PL D1) ;
 * celles des championnats de France gardent leur nom, qui dit déjà le mode de jeu (JDS F3, 3 Bandes D4).
 *
 * @param WP_Term|int|null $equipe Terme de la taxonomie bcs_equipe.
 */
function bcs_core_libelle_equipe( $equipe ): string {
	$terme = $equipe instanceof WP_Term ? $equipe : ( $equipe ? get_term( (int) $equipe, 'bcs_equipe' ) : null );
	if ( ! $terme instanceof WP_Term ) {
		return '';
	}
	return bcs_core_sigle_famille( (int) $terme->parent ) . $terme->name;
}

/**
 * Sigle placé devant le nom d'une équipe, d'après son championnat (« PL » pour Pierre Lescaut).
 *
 * @param int $famille Terme parent (championnat).
 */
function bcs_core_sigle_famille( int $famille ): string {
	$terme = $famille ? get_term( $famille, 'bcs_equipe' ) : null;
	return $terme instanceof WP_Term && 'pierre-lescaut' === $terme->slug ? 'PL ' : '';
}

/**
 * Titre standard d'une compétition, le même partout (agenda, résultats, fiche) : mode de jeu, catégorie, phase.
 * « Libre R4 – Tour 2 », « PL D1 – Journée 3 », « JDS F3 – Finale de ligue ».
 *
 * @param array $d Clés type (ou genre), discipline, niveau, equipe (noms affichés), tour.
 */
function bcs_core_titre_competition( array $d ): string {
	$equipe = 'equipe' === ( $d['type'] ?? ( $d['genre'] ?? '' ) );
	$debut  = $equipe ? (string) ( $d['equipe'] ?? '' ) : trim( ( $d['discipline'] ?? '' ) . ' ' . ( $d['niveau'] ?? '' ) );
	$phase  = (string) ( $d['tour'] ?? '' );
	return implode( ' – ', array_filter( array( trim( $debut ), 'Autre' === $phase ? '' : $phase ) ) );
}

/**
 * Titre généré d'un résultat : le titre standard de la compétition.
 *
 * @param array $d Données normalisées.
 */
function bcs_core_titre_resultat( array $d ): string {
	return bcs_core_titre_competition( $d );
}

/**
 * Titre généré d'une date d'agenda : titre standard des compétitions (« Libre R4 – Tour 2 », « PL D1 – Journée 3 »),
 * « Formation débutants et initiés ». La vie du club n'a pas de titre généré : l'intitulé est saisi.
 *
 * @param array $d Clés genre, discipline, niveau, equipe (noms), tour, lieu, adversaire, domicile, groupes.
 */
function bcs_core_titre_agenda( array $d ): string {
	$genre = (string) ( $d['genre'] ?? '' );
	if ( 'formation' === $genre && 'stage' === ( $d['seance'] ?? '' ) ) {
		return 'Stage de formation';
	}
	if ( 'formation' === $genre ) {
		$groupes = bcs_core_groupes_formation();
		$noms    = array();
		foreach ( (array) ( $d['groupes'] ?? array() ) as $g ) {
			if ( isset( $groupes[ $g['groupe'] ?? '' ] ) ) {
				$noms[] = mb_strtolower( $groupes[ $g['groupe'] ]['libelle'] );
			}
		}
		if ( ! $noms ) {
			return 'Formation';
		}
		$dernier = array_pop( $noms );
		return 'Formation ' . ( $noms ? implode( ', ', $noms ) . ' et ' . $dernier : $dernier );
	}
	if ( 'individuel' === $genre || 'equipe' === $genre ) {
		return bcs_core_titre_competition( $d );
	}
	if ( 'vie-du-club' === $genre ) {
		return bcs_core_titre_evenement_annuel( (string) ( $d['modele_cr'] ?? '' ), (string) ( $d['date'] ?? '' ) );
	}
	return '';
}

/**
 * Titre d'un évènement qui revient chaque année : son type et sa date (« Galette des rois – 10 janvier 2027 »,
 * « Assemblée générale – 21 juin 2027 »). Vide pour les autres évènements, qui ont leur propre intitulé.
 *
 * @param string $modele Mise en page du compte rendu (galette, assemblee…).
 * @param string $date   Jour (AAAA-MM-JJ).
 */
function bcs_core_titre_evenement_annuel( string $modele, string $date ): string {
	if ( ! in_array( $modele, bcs_core_evenements_annuels(), true ) || ! bcs_core_date_valide( $date ) ) {
		return '';
	}
	/* translators: 1: type d'évènement, 2: date. */
	return sprintf( __( '%1$s – %2$s', 'bcs-core' ), bcs_core_modeles_compte_rendu()[ $modele ], bcs_core_date_longue( $date ) );
}

/**
 * Évènements de la vie du club qui reviennent chaque année et prennent un titre automatique.
 *
 * @return string[]
 */
function bcs_core_evenements_annuels(): array {
	return array( 'galette', 'assemblee' );
}

/**
 * Nombre décimal saisi à la française (« 1,843 ») ou à l'anglaise, arrondi au millième
 * (les moyennes du billard s'écrivent avec trois décimales).
 *
 * @param mixed $valeur Valeur saisie.
 */
function bcs_core_decimal( $valeur ): float {
	$valeur = str_replace( array( ',', ' ', "\u{00A0}" ), array( '.', '', '' ), (string) $valeur );
	return is_numeric( $valeur ) ? round( max( 0, (float) $valeur ), 3 ) : 0.0;
}

/**
 * Moyenne affichée dans un champ : « 1,843 » (vide si nulle).
 *
 * @param mixed $valeur Moyenne enregistrée.
 */
function bcs_core_moyenne_saisie( $valeur ): string {
	return (float) $valeur > 0 ? number_format( (float) $valeur, 3, ',', '' ) : '';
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
 * Valeur d'une liste fermée, ou chaîne vide.
 *
 * @param mixed    $valeur  Valeur saisie.
 * @param string[] $permises Valeurs permises.
 */
function bcs_core_parmi( $valeur, array $permises ): string {
	$valeur = bcs_core_texte( $valeur );
	return in_array( $valeur, $permises, true ) ? $valeur : '';
}

/**
 * Nettoie la liste des joueurs d'un résultat individuel. Une ligne sans nom est ignorée.
 * Chaque ligne garde le nom tel qu'affiché et l'identifiant du joueur dans la liste des joueurs.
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
			'joueur'      => absint( $ligne['joueur'] ?? 0 ),
			'nom'         => $nom,
			'poule'       => bcs_core_libelle_poule( bcs_core_texte( $ligne['poule'] ?? '' ) ),
			'place'       => absint( $ligne['place'] ?? 0 ),
			'precision'   => in_array( $precision, bcs_core_precisions(), true ) ? $precision : 'de poule',
			'victoires'   => absint( $ligne['victoires'] ?? 0 ),
			'nuls'        => absint( $ligne['nuls'] ?? 0 ),
			'defaites'    => absint( $ligne['defaites'] ?? 0 ),
			'distinction' => bcs_core_parmi( $ligne['distinction'] ?? '', array_keys( bcs_core_distinctions() ) ),
			'forfait'     => ! empty( $ligne['forfait'] ),
			'mg'          => bcs_core_decimal( $ligne['mg'] ?? 0 ),
			'mp'          => bcs_core_decimal( $ligne['mp'] ?? 0 ),
			'serie'       => absint( $ligne['serie'] ?? 0 ),
			'points'      => absint( $ligne['points'] ?? 0 ),
			'note'        => bcs_core_texte( $ligne['note'] ?? '' ),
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
			'adversaire' => bcs_core_texte( $ligne['adversaire'] ?? '' ),
			'libelle'    => bcs_core_texte( $ligne['libelle'] ?? '' ),
			'bcs'        => absint( $ligne['bcs'] ?? 0 ),
			'adverse'    => absint( $ligne['adverse'] ?? 0 ),
		);
	}
	return $propres;
}

/**
 * Nettoie les joueurs d'une rencontre par équipes : mode de jeu, bilan (victoires, nuls, défaites),
 * chiffres facultatifs et « belle performance » cochée à la main.
 * Les anciennes saisies « un résultat par match » sont converties en bilan.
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
		$bilan = array(
			'victoires' => absint( $ligne['victoires'] ?? 0 ),
			'nuls'      => absint( $ligne['nuls'] ?? 0 ),
			'defaites'  => absint( $ligne['defaites'] ?? 0 ),
		);
		if ( ! array_filter( $bilan ) && ! empty( $ligne['resultats'] ) ) {
			$cles = array(
				'victoire' => 'victoires',
				'nul'      => 'nuls',
				'defaite'  => 'defaites',
			);
			foreach ( (array) $ligne['resultats'] as $issue ) {
				if ( isset( $cles[ (string) $issue ] ) ) {
					++$bilan[ $cles[ (string) $issue ] ];
				}
			}
		}
		$propres[] = array(
			'joueur'    => absint( $ligne['joueur'] ?? 0 ),
			'nom'       => $nom,
			'mode'      => absint( $ligne['mode'] ?? 0 ),
			'victoires' => $bilan['victoires'],
			'nuls'      => $bilan['nuls'],
			'defaites'  => $bilan['defaites'],
			'mg'        => bcs_core_decimal( $ligne['mg'] ?? 0 ),
			'mp'        => bcs_core_decimal( $ligne['mp'] ?? 0 ),
			'serie'     => absint( $ligne['serie'] ?? 0 ),
			'avant'     => ! empty( $ligne['avant'] ),
			'note'      => bcs_core_texte( $ligne['note'] ?? '' ),
		);
	}
	return $propres;
}

/**
 * Une lettre ou un numéro écrit seul désigne une poule : « B » devient « Poule B », « 2 » « Poule 2 ».
 *
 * @param string $texte Poule saisie.
 */
function bcs_core_libelle_poule( string $texte ): string {
	return preg_match( '/^([a-z]|\d{1,2})$/i', $texte ) ? 'Poule ' . strtoupper( $texte ) : $texte;
}

/**
 * Lieux des poules d'une compétition, quand elles se jouent dans plusieurs salles (« Fécamp et Rouen »).
 *
 * @param array $feuilles Poules et feuilles de match.
 */
function bcs_core_lieux_des_poules( array $feuilles ): string {
	$lieux = array_values( array_unique( array_filter( array_map( 'trim', array_column( $feuilles, 'lieu' ) ) ) ) );
	if ( count( $lieux ) < 2 ) {
		return (string) ( $lieux[0] ?? '' );
	}
	$dernier = array_pop( $lieux );
	return implode( ', ', $lieux ) . ' et ' . $dernier;
}

/**
 * Nettoie les poules et feuilles de match. Une feuille sans fichier ni adresse est « à déposer » :
 * elle n’apparaît pas sur le site (seule reste la poule, si son lieu ou ses joueurs sont connus).
 * Pour une compétition individuelle, chaque ligne décrit aussi la poule : lieu, nombre de joueurs, vainqueur.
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
			'libelle'       => bcs_core_libelle_poule( bcs_core_texte( $ligne['libelle'] ?? '' ) ),
			'lieu'          => bcs_core_texte( $ligne['lieu'] ?? '' ),
			'joueurs'       => absint( $ligne['joueurs'] ?? 0 ),
			'vainqueur'     => absint( $ligne['vainqueur'] ?? 0 ),
			'vainqueur_nom' => bcs_core_texte( $ligne['vainqueur_nom'] ?? '' ),
			'fichier'       => absint( $ligne['fichier'] ?? 0 ),
			'apercu'        => absint( $ligne['apercu'] ?? 0 ),
			'url'           => esc_url_raw( (string) ( $ligne['url'] ?? '' ) ),
			'apercu_url'    => esc_url_raw( (string) ( $ligne['apercu_url'] ?? '' ) ),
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
 * Nettoie les poules prévues d'une date d'agenda (compétition individuelle).
 *
 * @param mixed $lignes Lignes saisies.
 * @return array<int, array>
 */
function bcs_core_nettoyer_poules( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne = (array) $ligne;
		$poule = array(
			'nom'     => bcs_core_libelle_poule( bcs_core_texte( $ligne['nom'] ?? '' ) ),
			'lieu'    => bcs_core_texte( $ligne['lieu'] ?? '' ),
			'joueurs' => absint( $ligne['joueurs'] ?? 0 ),
		);
		if ( array_filter( $poule ) ) {
			$propres[] = $poule;
		}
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
			'joueur' => absint( $ligne['joueur'] ?? 0 ),
			'nom'    => $nom,
			'poule'  => bcs_core_libelle_poule( bcs_core_texte( $ligne['poule'] ?? '' ) ),
		);
	}
	return $propres;
}

/**
 * Nettoie les groupes d'une séance de formation : seuls les groupes cochés sont gardés, avec leur horaire.
 *
 * @param mixed $lignes Groupes envoyés (clé du groupe => [ coche, horaire ]) ou déjà enregistrés.
 * @return array<int, array{groupe: string, horaire: string}>
 */
function bcs_core_nettoyer_groupes( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $cle => $ligne ) {
		$ligne  = (array) $ligne;
		$groupe = isset( $ligne['groupe'] ) ? (string) $ligne['groupe'] : (string) $cle;
		if ( ! isset( bcs_core_groupes_formation()[ $groupe ] ) || ( ! isset( $ligne['groupe'] ) && empty( $ligne['coche'] ) ) ) {
			continue;
		}
		$propres[] = array(
			'groupe'  => $groupe,
			'horaire' => bcs_core_texte( $ligne['horaire'] ?? '' ),
		);
	}
	return $propres;
}

/**
 * Nettoie l'effectif d'une équipe : joueur et mode de jeu habituel.
 *
 * @param mixed $lignes Lignes.
 * @return array<int, array{joueur: int, mode: int}>
 */
function bcs_core_nettoyer_effectif( $lignes ): array {
	$propres = array();
	foreach ( is_array( $lignes ) ? $lignes : array() as $ligne ) {
		$ligne  = (array) $ligne;
		$joueur = absint( $ligne['joueur'] ?? 0 );
		if ( $joueur ) {
			$propres[] = array(
				'joueur' => $joueur,
				'mode'   => absint( $ligne['mode'] ?? 0 ),
			);
		}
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
 * Rencontres d'une journée par équipes : les matchs regroupés par club adverse, dans l'ordre de saisie.
 * Un match sans adversaire est joué contre l'adversaire de la rencontre. Chaque rencontre a son total et son issue.
 *
 * @param array  $matchs     Matchs nettoyés.
 * @param string $adversaire Adversaire de la rencontre.
 * @return array<int, array{adversaire: string, matchs: array, bcs: int, adverse: int, issue: string}>
 */
function bcs_core_rencontres( array $matchs, string $adversaire = '' ): array {
	$groupes = array();
	foreach ( $matchs as $match ) {
		$nom = trim( (string) ( $match['adversaire'] ?? '' ) );
		$nom = '' === $nom ? $adversaire : $nom;
		$cle = mb_strtolower( $nom );
		if ( ! isset( $groupes[ $cle ] ) ) {
			$groupes[ $cle ] = array(
				'adversaire' => $nom,
				'matchs'     => array(),
			);
		}
		$groupes[ $cle ]['matchs'][] = $match;
	}
	return array_values(
		array_map(
			static fn( $g ) => $g + bcs_core_total_rencontre( $g['matchs'] ),
			$groupes
		)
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

/**
 * Fichiers acceptés pour une feuille de match, en plus des photos : PDF et tableurs (Excel, LibreOffice).
 *
 * @return array<string, string> Extensions => type MIME.
 */
function bcs_core_types_feuilles(): array {
	return array(
		'pdf'  => 'application/pdf',
		'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		'xls'  => 'application/vnd.ms-excel',
		'ods'  => 'application/vnd.oasis.opendocument.spreadsheet',
	);
}
