<?php
/**
 * Plugin Name:       BCS Core
 * Plugin URI:        https://www.billard-club-sottevillais.com/
 * Description:       Fonctions du Billard Club Sottevillais indépendantes du thème : résultats et agenda du club (types de contenu, taxonomies, formulaires de saisie), liste des joueurs, comptes rendus écrits depuis l’agenda, infos du club, redirection des pages retirées.
 * Version:           0.21.4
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

define( 'BCS_CORE_VERSION', '0.21.4' );
define( 'BCS_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BCS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BCS_CORE_DIR . 'includes/donnees.php';
require_once BCS_CORE_DIR . 'includes/types.php';
require_once BCS_CORE_DIR . 'includes/enregistrement.php';
require_once BCS_CORE_DIR . 'includes/joueurs.php';
require_once BCS_CORE_DIR . 'includes/comptes-rendus.php';
require_once BCS_CORE_DIR . 'includes/affichage.php';
require_once BCS_CORE_DIR . 'includes/flux-agenda.php';
require_once BCS_CORE_DIR . 'includes/anciens-contenus.php';
require_once BCS_CORE_DIR . 'includes/simplification.php';
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once BCS_CORE_DIR . 'includes/cli.php';
}
if ( is_admin() ) {
	require_once BCS_CORE_DIR . 'includes/formulaires.php';
	require_once BCS_CORE_DIR . 'includes/formulaire-compte-rendu.php';
	require_once BCS_CORE_DIR . 'includes/admin.php';
	require_once BCS_CORE_DIR . 'includes/liste-agenda.php';
	require_once BCS_CORE_DIR . 'includes/listes.php';
	require_once BCS_CORE_DIR . 'includes/tableau-de-bord.php';
	require_once BCS_CORE_DIR . 'includes/infos.php';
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
		127  => array( 14916, '' ),    // Archives de l'ancien site (liens vers bcs76.free.fr) : Résultats.
		7193 => array( 14916, '' ),    // Archives des compétitions (une carte par saison) : Résultats, qui a la liste des saisons.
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
 * Sommaires de saison tenus à la main jusqu'en 2026, remplacés par l'archive des résultats filtrée par saison.
 * La migration (« wp bcs resultats migrer ») les dépublie ; leurs adresses mènent alors à leur saison.
 * La page Résultats (14916) devient l'archive elle-même ; la page Archives des compétitions (7193), qui faisait
 * doublon avec sa liste des saisons, est retirée et redirigée vers elle.
 *
 * @return array<int, string> ID du sommaire => saison.
 */
function bcs_core_sommaires_saison(): array {
	return array(
		3331  => '2012/2013',
		4668  => '2013/2014',
		5937  => '2014/2015',
		7114  => '2015/2016',
		8296  => '2016/2017',
		9728  => '2017/2018',
		11450 => '2018/2019',
		12374 => '2019/2020',
		12726 => '2020/2021',
		13375 => '2021/2022',
		14237 => '2022/2023',
		14875 => '2023/2024',
		15797 => '2024/2025',
		16734 => '2025/2026',
	);
}

/**
 * Anciennes pages « Archives saison… » de la vie du club, listes de comptes rendus tenues à la main, remplacées par
 * la galerie de la page Archives des animations (7188). La migration des comptes rendus
 * (« wp bcs comptes-rendus migrer ») les dépublie ; leurs adresses mènent alors à la galerie.
 *
 * @return array<int, string> ID de la page => saison (« 2024-2025 »).
 */
function bcs_core_archives_animations(): array {
	return array(
		2035  => '2011-2012',
		3217  => '2012-2013',
		4693  => '2013-2014',
		5950  => '2014-2015',
		7121  => '2015-2016',
		8306  => '2016-2017',
		9734  => '2017-2018',
		11477 => '2018-2019',
		12443 => '2019-2020',
		12672 => '2020-2021',
		13350 => '2021-2022',
		14184 => '2022-2023',
		14844 => '2023-2024',
		15811 => '2024-2025',
	);
}

/**
 * Adresses claires des pages retirées (celles de l'aperçu, ou d'un site déjà passé aux permaliens « Nom de
 * l'article ») : chemin => ID de la page retirée.
 *
 * @return array<string, int>
 */
function bcs_core_adresses_retirees(): array {
	return array(
		'competitions/archives'             => 7193,
		'competitions/archives/ancien-site' => 127,
	);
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

	$id        = 0;
	$parametre = '';
	foreach ( array( 'page_id', 'p' ) as $nom ) {
		if ( isset( $_GET[ $nom ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple lecture d'une adresse.
			$id        = absint( wp_unslash( $_GET[ $nom ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$parametre = $nom;
			break;
		}
	}
	if ( ! $id ) {
		// Adresse claire d'une page retirée : WordPress y devinerait sinon une autre page (au nom voisin, ou l'accueil).
		$chemin = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- comparé à une liste fixe.
		$id     = bcs_core_adresses_retirees()[ $chemin ] ?? 0;
	}
	if ( ! $id && is_singular() ) {
		$id = (int) get_queried_object_id();
	}

	$redirections = bcs_core_redirections();
	if ( ! $id ) {
		return;
	}
	$sommaires = bcs_core_sommaires_saison();
	if ( isset( $sommaires[ $id ] ) && 'publish' !== get_post_status( $id ) && post_type_exists( 'bcs_resultat' ) ) {
		$saison  = get_term_by( 'name', $sommaires[ $id ], 'bcs_saison' );
		$archive = get_post_type_archive_link( 'bcs_resultat' );
		if ( $archive ) {
			wp_safe_redirect( ( $saison ? add_query_arg( 'bcs_saison', $saison->slug, $archive ) : $archive ) . '#resultats', 301, 'BCS Core' );
			exit;
		}
	}
	$animations = bcs_core_archives_animations();
	if ( isset( $animations[ $id ] ) && 'publish' !== get_post_status( $id ) && 'publish' === get_post_status( 7188 ) ) {
		wp_safe_redirect( (string) get_permalink( 7188 ), 301, 'BCS Core' );
		exit;
	}
	if ( ! isset( $redirections[ $id ] ) ) {
		bcs_core_rediriger_contenu_migre( $id, $parametre );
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

/**
 * Une ancienne page devenue fiche Résultat (ou article) garde son ID mais change de type :
 * son ancienne adresse (?page_id=, ?p=) mène à sa nouvelle adresse (301). De même pour une page disparue
 * dont la migration a fait une fiche légère.
 *
 * @param int    $id        ID demandé.
 * @param string $parametre page_id ou p (vide pour une adresse claire).
 */
function bcs_core_rediriger_contenu_migre( int $id, string $parametre ): void {
	if ( '' === $parametre ) {
		return;
	}
	$cible = 0;
	if ( get_post_meta( $id, 'bcs_origine', true ) || get_post_meta( $id, 'bcs_ancien_id', true ) ) {
		$cible = $id;
	} elseif ( is_404() ) {
		// Page disparue dont un sommaire de saison gardait la trace : sa fiche légère, si elle a dû prendre un autre ID.
		$ids   = get_posts(
			array(
				'post_type'      => 'bcs_resultat',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => 'bcs_ancien_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'no_found_rows'  => true,
			)
		);
		$cible = $ids ? (int) $ids[0] : 0;
	}
	$type = get_post_type( $cible );
	if ( ! $cible || ( 'page_id' === $parametre && 'page' === $type ) || 'publish' !== get_post_status( $cible ) || ! is_post_type_viewable( (string) $type ) ) {
		return;
	}
	$adresse = get_permalink( $cible );
	if ( $adresse ) {
		wp_safe_redirect( $adresse, 301, 'BCS Core' );
		exit;
	}
}

register_activation_hook( __FILE__, 'bcs_core_activation' );
