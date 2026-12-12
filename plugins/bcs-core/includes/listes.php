<?php
/**
 * Écran Agenda › Listes : les listes proposées dans les formulaires, modifiables par le club sans toucher
 * au code (tours et journées, groupes de formation et leurs horaires, lieux).
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Droit nécessaire pour modifier les listes (éditeurs et administrateurs).
 */
function bcs_core_droit_listes(): string {
	return 'edit_others_posts';
}

/**
 * Sous-menu « Listes » de l'agenda.
 */
function bcs_core_menu_listes(): void {
	add_submenu_page(
		'edit.php?post_type=bcs_agenda',
		__( 'Listes proposées à la saisie', 'bcs-core' ),
		__( 'Listes', 'bcs-core' ),
		bcs_core_droit_listes(),
		'bcs-listes',
		'bcs_core_page_listes'
	);
}
add_action( 'admin_menu', 'bcs_core_menu_listes' );

/**
 * Adresse de l'écran des listes.
 *
 * @param string $ancre Partie de l'écran (tours, groupes, lieux).
 */
function bcs_core_url_listes( string $ancre = '' ): string {
	return admin_url( 'edit.php?post_type=bcs_agenda&page=bcs-listes' ) . ( $ancre ? '#bcs-listes-' . $ancre : '' );
}

/**
 * Ligne d'un tour : libellé et abréviation.
 *
 * @param string $i     Index.
 * @param array  $ligne Valeurs.
 */
function bcs_core_ligne_liste_tour( string $i, array $ligne ): void {
	echo '<div class="bcs-ligne">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-liste-tour-' . $i,
			'nom'     => 'bcs_listes[tours][' . $i . '][libelle]',
			'libelle' => __( 'Tour ou journée', 'bcs-core' ),
			'valeur'  => (string) ( $ligne['libelle'] ?? '' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-liste-tour-' . $i . '-abrege',
			'nom'     => 'bcs_listes[tours][' . $i . '][abrege]',
			'libelle' => __( 'Dans le titre', 'bcs-core' ),
			'valeur'  => (string) ( $ligne['abrege'] ?? '' ),
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce tour', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne d'un groupe de formation : nom et horaire habituel.
 *
 * @param string $i     Index.
 * @param array  $ligne Valeurs.
 */
function bcs_core_ligne_liste_groupe( string $i, array $ligne ): void {
	echo '<div class="bcs-ligne">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-liste-groupe-' . $i,
			'nom'     => 'bcs_listes[groupes][' . $i . '][libelle]',
			'libelle' => __( 'Groupe', 'bcs-core' ),
			'valeur'  => (string) ( $ligne['libelle'] ?? '' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-liste-groupe-' . $i . '-horaire',
			'nom'     => 'bcs_listes[groupes][' . $i . '][horaire]',
			'libelle' => __( 'Horaire habituel', 'bcs-core' ),
			'valeur'  => (string) ( $ligne['horaire'] ?? '' ),
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce groupe', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne d'un lieu.
 *
 * @param string $i     Index.
 * @param array  $ligne Valeurs (clé nom).
 */
function bcs_core_ligne_liste_lieu( string $i, array $ligne ): void {
	echo '<div class="bcs-ligne">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-liste-lieu-' . $i,
			'nom'     => 'bcs_listes[lieux][' . $i . '][nom]',
			'libelle' => __( 'Lieu', 'bcs-core' ),
			'valeur'  => (string) ( $ligne['nom'] ?? '' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce lieu', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Écran des listes.
 */
function bcs_core_page_listes(): void {
	if ( ! current_user_can( bcs_core_droit_listes() ) ) {
		return;
	}
	$listes = bcs_core_listes();
	$lieux  = array_map( static fn( $nom ) => array( 'nom' => $nom ), $listes['lieux'] );

	echo '<div class="wrap"><h1>' . esc_html__( 'Listes proposées à la saisie', 'bcs-core' ) . '</h1>';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple message après enregistrement.
	if ( isset( $_GET['bcs-enregistre'] ) ) {
		wp_admin_notice(
			esc_html__( 'Listes enregistrées. Elles sont proposées dès maintenant dans les formulaires.', 'bcs-core' ),
			array(
				'type'        => 'success',
				'dismissible' => true,
			)
		);
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="bcs_core_listes">';
	wp_nonce_field( 'bcs_core_listes', 'bcs_core_jeton_listes' );
	echo '<div' . bcs_core_attributs_formulaire( 'listes' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.

	echo '<div class="bcs-bloc" id="bcs-listes-tours"><h2 class="bcs-bloc__titre">' . esc_html__( 'Tours et journées', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Proposés dans « Tour ou journée » (résultats et agenda), dans cet ordre. « Dans le titre » est l’abréviation du titre automatique : « Libre R4 T2 – 6 décembre 2026 ». « Autre » est toujours proposé. Un tour retiré reste affiché sur les résultats déjà saisis.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'tours', $listes['tours'], 'bcs_core_ligne_liste_tour', __( '+ Ajouter un tour ou une journée', 'bcs-core' ), false );
	echo '</div>';

	echo '<div class="bcs-bloc" id="bcs-listes-groupes"><h2 class="bcs-bloc__titre">' . esc_html__( 'Groupes de formation', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Proposés pour une séance de formation, avec leur horaire habituel (modifiable à chaque séance). Le nom sert aussi au titre : « Formation débutants et initiés ».', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'groupes', $listes['groupes'], 'bcs_core_ligne_liste_groupe', __( '+ Ajouter un groupe', 'bcs-core' ), false );
	echo '</div>';

	echo '<div class="bcs-bloc" id="bcs-listes-lieux"><h2 class="bcs-bloc__titre">' . esc_html__( 'Lieux', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Proposés pendant la frappe dans les champs « Lieu », en plus des lieux déjà saisis. Liste remplie d’après les anciens résultats du site.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'lieux', $lieux, 'bcs_core_ligne_liste_lieu', __( '+ Ajouter un lieu', 'bcs-core' ), false );
	echo '</div>';

	echo '</div>';
	submit_button( __( 'Enregistrer les listes', 'bcs-core' ) );
	echo '</form></div>';
}

/**
 * Enregistre les listes (lignes vides ignorées, doublons retirés).
 */
function bcs_core_enregistrer_listes(): void {
	$jeton = isset( $_POST['bcs_core_jeton_listes'] ) ? sanitize_text_field( wp_unslash( $_POST['bcs_core_jeton_listes'] ) ) : '';
	if ( ! current_user_can( bcs_core_droit_listes() ) || ! $jeton || ! wp_verify_nonce( $jeton, 'bcs_core_listes' ) ) {
		wp_die( esc_html__( 'Vous n’avez pas le droit de modifier ces listes.', 'bcs-core' ), 403 );
	}
	$brut = isset( $_POST['bcs_listes'] ) && is_array( $_POST['bcs_listes'] ) ? (array) wp_unslash( $_POST['bcs_listes'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé ci-dessous.
	update_option( 'bcs_core_listes', bcs_core_nettoyer_listes( $brut ), false );
	delete_transient( 'bcs_core_suggestions' );
	wp_safe_redirect( add_query_arg( 'bcs-enregistre', '1', bcs_core_url_listes() ) );
	exit;
}
add_action( 'admin_post_bcs_core_listes', 'bcs_core_enregistrer_listes' );

/**
 * Nettoie les listes envoyées.
 *
 * @param array $brut Listes envoyées (tours, groupes, lieux).
 * @return array{tours: array, groupes: array, lieux: string[]}
 */
function bcs_core_nettoyer_listes( array $brut ): array {
	$propre = array(
		'tours'   => array(),
		'groupes' => array(),
		'lieux'   => array(),
	);
	$vus    = array();
	foreach ( (array) ( $brut['tours'] ?? array() ) as $ligne ) {
		$libelle = mb_substr( bcs_core_texte( is_array( $ligne ) ? ( $ligne['libelle'] ?? '' ) : '' ), 0, 60 );
		if ( '' === $libelle || 'Autre' === $libelle || isset( $vus[ 't' . $libelle ] ) ) {
			continue;
		}
		$vus[ 't' . $libelle ] = true;
		$abrege                = mb_substr( bcs_core_texte( $ligne['abrege'] ?? '' ), 0, 60 );
		$propre['tours'][]     = array(
			'libelle' => $libelle,
			'abrege'  => '' === $abrege ? $libelle : $abrege,
		);
	}
	foreach ( (array) ( $brut['groupes'] ?? array() ) as $ligne ) {
		$libelle = mb_substr( bcs_core_texte( is_array( $ligne ) ? ( $ligne['libelle'] ?? '' ) : '' ), 0, 60 );
		$cle     = sanitize_title( $libelle );
		if ( '' === $cle || isset( $vus[ 'g' . $cle ] ) ) {
			continue;
		}
		$vus[ 'g' . $cle ]   = true;
		$propre['groupes'][] = array(
			'libelle' => $libelle,
			'horaire' => mb_substr( bcs_core_texte( $ligne['horaire'] ?? '' ), 0, 40 ),
		);
	}
	foreach ( (array) ( $brut['lieux'] ?? array() ) as $ligne ) {
		$nom = mb_substr( bcs_core_texte( is_array( $ligne ) ? ( $ligne['nom'] ?? '' ) : $ligne ), 0, 80 );
		$cle = sanitize_title( $nom );
		if ( '' === $cle || isset( $vus[ 'l' . $cle ] ) ) {
			continue;
		}
		$vus[ 'l' . $cle ] = true;
		$propre['lieux'][] = $nom;
	}
	return $propre;
}
