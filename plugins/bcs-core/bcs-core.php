<?php
/**
 * Plugin Name:       BCS Core
 * Plugin URI:        https://www.billard-club-sottevillais.com/
 * Description:       Fonctions du Billard Club Sottevillais indépendantes du thème : résultats et agenda du club (types de contenu, taxonomies, formulaires de saisie), liste des joueurs, comptes rendus écrits depuis l’agenda, redirection des pages retirées.
 * Version:           0.8.0
 * Requires at least: 7.1
 * Requires PHP:      8.1
 * Author:            Billard Club Sottevillais
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bcs-core
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'BCS_CORE_VERSION', '0.8.0' );
define( 'BCS_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BCS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BCS_CORE_DIR . 'includes/donnees.php';
require_once BCS_CORE_DIR . 'includes/types.php';
require_once BCS_CORE_DIR . 'includes/enregistrement.php';
require_once BCS_CORE_DIR . 'includes/joueurs.php';
require_once BCS_CORE_DIR . 'includes/comptes-rendus.php';
require_once BCS_CORE_DIR . 'includes/affichage.php';
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once BCS_CORE_DIR . 'includes/cli.php';
}
if ( is_admin() ) {
	require_once BCS_CORE_DIR . 'includes/formulaires.php';
	require_once BCS_CORE_DIR . 'includes/admin.php';
	require_once BCS_CORE_DIR . 'includes/listes.php';
}

/**
 * Pages et articles retirés : ID retiré => ID de la page qui le remplace, et ancre éventuelle.
 *
 * Même liste que la clé « retirer » de tools/export/adresses.json (voir docs/adresses-des-pages.md).
 * Les pages retirées sont dépubliées (brouillon ou corbeille) : leurs anciennes adresses, en particulier
 * les liens ?page_id= écrits dans le contenu et dans les moteurs de recherche, mènent à leur remplaçante.
 *
 * @return array<int, array{0: int, 1: string}>
 */
function bcs_core_redirections(): array {
	$redirections = array(
		3455 => array( 5, '' ),        // La formation au BCS (doublon exact) : Formation.
		181  => array( 75, 'bureau' ), // Le bureau directeur : section « Le bureau directeur » de Le club.
		1681 => array( 140, '' ),      // Ancienne page d'agenda (2019-2020) : Agenda.
	);

	// Anciens articles de blog (2011-2015), tous retirés : diapositives de l'ancien thème, mois d'agenda vides,
	// articles publicitaires. Leurs photos sont reprises dans « La salle en images » (Le club).
	foreach ( array( 472, 468, 123, 121, 119, 117, 114, 112, 110, 100, 82, 80, 78 ) as $diapositive ) {
		$redirections[ $diapositive ] = array( 75, 'salle' );
	}
	foreach ( array( 1949, 1951, 1679 ) as $mois_agenda ) {
		$redirections[ $mois_agenda ] = array( 140, '' );
	}
	foreach ( array( 7099, 6361, 5967, 5942 ) as $publicite ) {
		$redirections[ $publicite ] = array( 12321, '' );
	}

	/**
	 * Filtre la liste des pages retirées et de leurs remplaçantes.
	 *
	 * @param array<int, array{0: int, 1: string}> $redirections ID retiré => array( ID de remplacement, ancre ).
	 */
	return (array) apply_filters( 'bcs_core_redirections', $redirections );
}

/**
 * Redirige (301) une page ou un article retiré vers sa remplaçante, qu'on le demande par ?page_id=, ?p=
 * ou par son adresse, même s'il n'est plus publié.
 *
 * Passe avant la redirection canonique de WordPress (priorité 1).
 */
function bcs_core_rediriger_pages_retirees(): void {
	if ( is_admin() || is_preview() ) {
		return;
	}

	$id = 0;
	foreach ( array( 'page_id', 'p' ) as $parametre ) {
		if ( isset( $_GET[ $parametre ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple lecture d'une adresse.
			$id = absint( wp_unslash( $_GET[ $parametre ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			break;
		}
	}
	if ( ! $id && is_singular() ) {
		$id = (int) get_queried_object_id();
	}

	$redirections = bcs_core_redirections();
	if ( ! $id || ! isset( $redirections[ $id ] ) ) {
		return;
	}

	list( $cible, $ancre ) = array_pad( (array) $redirections[ $id ], 2, '' );
	$cible = (int) $cible;
	if ( $cible === $id || 'publish' !== get_post_status( $cible ) ) {
		return;
	}

	$adresse = get_permalink( $cible );
	if ( ! $adresse ) {
		return;
	}
	if ( '' !== $ancre ) {
		$adresse .= '#' . rawurlencode( (string) $ancre );
	}

	wp_safe_redirect( $adresse, 301, 'BCS Core' );
	exit;
}
add_action( 'template_redirect', 'bcs_core_rediriger_pages_retirees', 1 );

register_activation_hook( __FILE__, 'bcs_core_activation' );
