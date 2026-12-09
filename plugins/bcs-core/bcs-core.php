<?php
/**
 * Plugin Name:       BCS Core
 * Plugin URI:        https://www.billard-club-sottevillais.com/
 * Description:       Fonctions du Billard Club Sottevillais indépendantes du thème : redirection des pages retirées (doublons) ; type de contenu Résultat et ses taxonomies (à venir).
 * Version:           0.1.0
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

/**
 * Pages retirées (doublons) : ID de la page retirée => ID de la page qui la remplace, et ancre éventuelle.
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
		127  => array( 7193, '' ),     // Archives de 2011 (ancien site fermé) : Compétitions › Archives.
	);

	/**
	 * Filtre la liste des pages retirées et de leurs remplaçantes.
	 *
	 * @param array<int, array{0: int, 1: string}> $redirections ID retiré => array( ID de remplacement, ancre ).
	 */
	return (array) apply_filters( 'bcs_core_redirections', $redirections );
}

/**
 * Redirige (301) une page retirée vers sa remplaçante, qu'on la demande par ?page_id=, ?p=
 * ou par son adresse, même si elle n'est plus publiée.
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
