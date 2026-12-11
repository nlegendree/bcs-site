<?php
/**
 * Écran « Infos du club » : adresse, horaires, téléphone, e-mail et réseaux du club, écrits une seule fois.
 *
 * Les infos sont enregistrées dans l'option bcs_infos. Le thème du club les affiche partout où elles reviennent
 * (pied de page, accueil, Jouer au BCS, Contact, mentions légales) par la liaison de blocs « bcs/infos » :
 * une modification ici change tout le site. L'option reste si l'on change de thème.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Droit d'utiliser l'écran : celui de modifier les pages des autres (éditeurs et administrateurs).
 */
function bcs_core_droit_infos(): string {
	return 'edit_others_pages';
}

/**
 * Champs de l'écran : clé => libellé, type de champ, aide.
 *
 * @return array<string, array{0: string, 1: string, 2: string}>
 */
function bcs_core_champs_infos(): array {
	return array(
		'adresse'         => array( __( 'Adresse', 'bcs-core' ), 'text', __( 'Numéro et rue.', 'bcs-core' ) ),
		'ville'           => array( __( 'Code postal et ville', 'bcs-core' ), 'text', '' ),
		'horaires'        => array( __( 'Horaires d’ouverture', 'bcs-core' ), 'text', __( 'Une ligne, comme « Tous les jours, de 14 h à 20 h » : pied de page et accueil.', 'bcs-core' ) ),
		'horaires_courts' => array( __( 'Horaires en bref', 'bcs-core' ), 'text', __( 'Le grand chiffre de la page Jouer au BCS, comme « 14 h – 20 h ». Le détail des horaires (créneaux, vacances) se modifie dans cette page.', 'bcs-core' ) ),
		'telephone'       => array( __( 'Téléphone', 'bcs-core' ), 'tel', '' ),
		'email'           => array( __( 'E-mail', 'bcs-core' ), 'email', '' ),
		'facebook'        => array( __( 'Page Facebook', 'bcs-core' ), 'url', __( 'Adresse complète de la page. Vide : le fil et le bouton Facebook ne s’affichent plus.', 'bcs-core' ) ),
		'instagram'       => array( __( 'Compte Instagram', 'bcs-core' ), 'url', __( 'Adresse complète du compte. Vide : le logo Instagram ne s’affiche plus.', 'bcs-core' ) ),
	);
}

/**
 * Valeurs affichées dans l'écran : celles du site (thème du club), sinon celles enregistrées.
 *
 * @return array<string, string>
 */
function bcs_core_infos_actuelles(): array {
	$infos = function_exists( 'bcs_infos' ) ? bcs_infos() : get_option( 'bcs_infos', array() );
	$infos = is_array( $infos ) ? $infos : array();
	$out   = array();
	foreach ( array_keys( bcs_core_champs_infos() ) as $cle ) {
		$out[ $cle ] = isset( $infos[ $cle ] ) && is_string( $infos[ $cle ] ) ? $infos[ $cle ] : '';
	}
	return $out;
}

/**
 * Menu « Infos du club », sous « Pages du site ».
 */
function bcs_core_menu_infos(): void {
	add_menu_page(
		__( 'Infos du club', 'bcs-core' ),
		__( 'Infos du club', 'bcs-core' ),
		bcs_core_droit_infos(),
		'bcs-infos',
		'bcs_core_page_infos',
		'dashicons-location',
		21
	);
}
add_action( 'admin_menu', 'bcs_core_menu_infos' );

/**
 * Feuille de style de l'écran.
 *
 * @param string $ecran Écran courant.
 */
function bcs_core_styles_infos( string $ecran ): void {
	if ( 'toplevel_page_bcs-infos' === $ecran ) {
		wp_enqueue_style( 'bcs-core-admin', BCS_CORE_URL . 'assets/admin.css', array(), BCS_CORE_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'bcs_core_styles_infos' );

/**
 * Écran « Infos du club ».
 */
function bcs_core_page_infos(): void {
	if ( ! current_user_can( bcs_core_droit_infos() ) ) {
		return;
	}
	$valeurs = bcs_core_infos_actuelles();

	echo '<div class="wrap bcs-infos">';
	echo '<h1>' . esc_html__( 'Infos du club', 'bcs-core' ) . '</h1>';
	echo '<p class="bcs-aide">' . esc_html__( 'Écrites une seule fois ici, ces infos s’affichent partout sur le site : pied de page, accueil, Jouer au BCS, Contact et mentions légales. Un champ vide ne s’affiche pas.', 'bcs-core' ) . '</p>';
	if ( isset( $_GET['enregistre'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple message après enregistrement.
		wp_admin_notice(
			esc_html__( 'Infos du club enregistrées : le site est à jour.', 'bcs-core' ) . ' <a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Voir le site', 'bcs-core' ) . '</a>',
			array(
				'type'        => 'success',
				'dismissible' => true,
			)
		);
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="bcs_infos">';
	wp_nonce_field( 'bcs_infos', 'bcs_core_jeton' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( bcs_core_champs_infos() as $cle => $champ ) {
		$id = 'bcs-info-' . $cle;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $champ[0] ) . '</label></th><td>';
		printf(
			'<input type="%1$s" id="%2$s" name="bcs_infos[%3$s]" value="%4$s" class="large-text"%5$s>',
			esc_attr( $champ[1] ),
			esc_attr( $id ),
			esc_attr( $cle ),
			esc_attr( $valeurs[ $cle ] ),
			'' !== $champ[2] ? ' aria-describedby="' . esc_attr( $id . '-aide' ) . '"' : ''
		);
		if ( '' !== $champ[2] ) {
			echo '<p class="description" id="' . esc_attr( $id . '-aide' ) . '">' . esc_html( $champ[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	submit_button( __( 'Enregistrer les infos du club', 'bcs-core' ) );
	echo '</form></div>';
}

/**
 * Enregistrement de l'écran « Infos du club ».
 */
function bcs_core_enregistrer_infos(): void {
	if ( ! current_user_can( bcs_core_droit_infos() ) ) {
		wp_die( esc_html__( 'Vous n’avez pas le droit de modifier les infos du club.', 'bcs-core' ), 403 );
	}
	check_admin_referer( 'bcs_infos', 'bcs_core_jeton' );

	$recues = isset( $_POST['bcs_infos'] ) && is_array( $_POST['bcs_infos'] ) ? wp_unslash( $_POST['bcs_infos'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé champ par champ ci-dessous.
	$infos  = array();
	foreach ( bcs_core_champs_infos() as $cle => $champ ) {
		$valeur = isset( $recues[ $cle ] ) ? (string) $recues[ $cle ] : '';
		switch ( $champ[1] ) {
			case 'email':
				$infos[ $cle ] = sanitize_email( $valeur );
				break;
			case 'url':
				$infos[ $cle ] = esc_url_raw( trim( $valeur ), array( 'https', 'http' ) );
				break;
			default:
				$infos[ $cle ] = sanitize_text_field( $valeur );
		}
	}
	update_option( 'bcs_infos', $infos );

	wp_safe_redirect( add_query_arg( 'enregistre', '1', admin_url( 'admin.php?page=bcs-infos' ) ) );
	exit;
}
add_action( 'admin_post_bcs_infos', 'bcs_core_enregistrer_infos' );
