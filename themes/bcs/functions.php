<?php
/**
 * Fonctions du thème BCS, thème enfant de Twenty Twenty-Five.
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Charge la feuille de style du thème enfant sur le site.
 *
 * Un thème à blocs ne charge pas automatiquement le style.css du thème enfant.
 */
function bcs_enqueue_styles(): void {
	wp_enqueue_style(
		'bcs-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bcs_enqueue_styles' );

/**
 * Applique la même feuille de style dans l'éditeur de blocs.
 */
function bcs_setup(): void {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'bcs_setup' );

/**
 * Catégorie « Billard Club Sottevillais » pour les compositions du thème.
 */
function bcs_register_pattern_categories(): void {
	register_block_pattern_category(
		'bcs',
		array(
			'label'       => __( 'Billard Club Sottevillais', 'bcs' ),
			'description' => __( 'Compositions du thème BCS.', 'bcs' ),
		)
	);
}
add_action( 'init', 'bcs_register_pattern_categories' );

/*
 * ---------------------------------------------------------------------------
 * Adresses des pages
 *
 * Les IDs des pages du site ne changent jamais (docs/adresses-des-pages.md) :
 * tous les liens du thème partent de l'ID, et suivent donc l'adresse réelle
 * de la page, quel que soit le réglage des permaliens. Si la page n'existe pas
 * (thème installé sur un autre site), le lien prend l'adresse claire prévue.
 * ---------------------------------------------------------------------------
 */

/**
 * Pages du site auxquelles le thème renvoie : clé => array( ID, adresse claire ).
 *
 * @return array<string, array{0: int, 1: string}>
 */
function bcs_pages(): array {
	$pages = array(
		'accueil'      => array( 12321, '/' ),
		'jouer'        => array( 3510, '/jouer-au-bcs/' ),
		'formation'    => array( 5, '/formation/' ),
		'competitions' => array( 43, '/competitions/' ),
		'club'         => array( 75, '/le-club/' ),
		'vie'          => array( 35, '/vie-du-club/' ),
		'contact'      => array( 520, '/contact/' ),
		'resultats'    => array( 14916, '/resultats/' ),
		'agenda'       => array( 140, '/agenda/' ),
	);

	/**
	 * Filtre la liste des pages auxquelles le thème renvoie.
	 *
	 * @param array $pages Clé => array( ID, adresse claire ).
	 */
	return (array) apply_filters( 'bcs_pages', $pages );
}

/**
 * ID d'une page du site si elle est publiée, sinon 0.
 *
 * @param string $cle Clé de bcs_pages().
 */
function bcs_page_id( string $cle ): int {
	$pages = bcs_pages();
	$id    = isset( $pages[ $cle ] ) ? (int) $pages[ $cle ][0] : 0;

	return ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

/**
 * Adresse d'une page du site, avec une ancre éventuelle (« Voir les tarifs » → #tarifs).
 *
 * @param string $cle   Clé de bcs_pages().
 * @param string $ancre Ancre, sans le #.
 */
function bcs_url( string $cle, string $ancre = '' ): string {
	$id  = bcs_page_id( $cle );
	$url = $id ? (string) get_permalink( $id ) : '';

	if ( '' === $url ) {
		$pages = bcs_pages();
		$url   = home_url( $pages[ $cle ][1] ?? '/' );
	}

	return '' === $ancre ? $url : $url . '#' . $ancre;
}

/**
 * Adresse d'une page repérée par son chemin (« mentions-legales »), ou chaîne vide si elle n'existe pas.
 *
 * @param string $chemin Chemin de la page.
 */
function bcs_url_par_chemin( string $chemin ): string {
	$page = get_page_by_path( $chemin );

	return ( $page && 'publish' === $page->post_status ) ? (string) get_permalink( $page ) : '';
}

/**
 * Adresse de la page Facebook du club, ou chaîne vide tant qu'elle n'est pas connue.
 *
 * [À CONFIRMER] avec le club, puis à renseigner ici ou par le filtre bcs_facebook_url.
 */
function bcs_facebook_url(): string {
	return (string) apply_filters( 'bcs_facebook_url', '' );
}

/**
 * Balisage d'un lien du menu principal (bloc Lien de navigation) vers une page du site.
 *
 * L'ID de la page permet à WordPress de marquer la page en cours (aria-current).
 *
 * @param string $cle     Clé de bcs_pages().
 * @param string $libelle Libellé du lien, déjà traduit.
 * @param string $classe  Classe CSS supplémentaire.
 * @param bool   $marquer Marquer le lien quand on est sur la page (faux pour un doublon, comme « Venir essayer »).
 */
function bcs_lien_menu( string $cle, string $libelle, string $classe = '', bool $marquer = true ): string {
	$attributs = array(
		'label' => $libelle,
		'url'   => bcs_url( $cle ),
	);

	$id = $marquer ? bcs_page_id( $cle ) : 0;
	if ( $id ) {
		$attributs += array(
			'type' => 'page',
			'id'   => $id,
			'kind' => 'post-type',
		);
	}

	if ( '' !== $classe ) {
		$attributs['className'] = $classe;
	}

	return '<!-- wp:navigation-link ' . wp_json_encode( $attributs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . ' /-->';
}

/**
 * Marque aussi la rubrique de la page en cours dans le menu : sur « Le bureau directeur »,
 * « Le club » est souligné (classe current-menu-ancestor).
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 */
function bcs_menu_rubrique_active( string $html, array $block ): string {
	if ( empty( $block['attrs']['id'] ) || ! is_page() ) {
		return $html;
	}

	$ancetres = array_map( 'intval', get_post_ancestors( get_queried_object_id() ) );
	if ( ! in_array( (int) $block['attrs']['id'], $ancetres, true ) ) {
		return $html;
	}

	$balises = new WP_HTML_Tag_Processor( $html );
	if ( $balises->next_tag( 'li' ) ) {
		$balises->add_class( 'current-menu-ancestor' );
	}
	if ( $balises->next_tag( 'a' ) ) {
		$balises->set_attribute( 'aria-current', 'true' );
	}

	return $balises->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'bcs_menu_rubrique_active', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Derniers résultats (zone AUTO de l'accueil)
 *
 * La boucle de requête de la composition bcs/accueil-agenda-resultats porte
 * l'indicateur "bcsResultats". Dès que l'extension BCS Core publie des fiches
 * Résultat, la boucle les affiche. D'ici là, elle reprend les pages de résultats
 * dans l'ordre de la liste tenue par le club (page « Résultats sportifs »).
 * ---------------------------------------------------------------------------
 */

/**
 * IDs des pages de résultats les plus récentes, dans l'ordre de la page « Résultats sportifs ».
 *
 * @param int $nombre Nombre de pages voulues.
 * @return int[]
 */
function bcs_resultats_recents( int $nombre ): array {
	$liste_id = bcs_page_id( 'resultats' );
	if ( ! $liste_id ) {
		return array();
	}

	preg_match_all( '/href=["\']([^"\']+)["\']/i', (string) get_post_field( 'post_content', $liste_id ), $liens );

	$ids = array();
	foreach ( $liens[1] as $lien ) {
		$lien = html_entity_decode( $lien, ENT_QUOTES );
		$id   = preg_match( '/[?&](?:page_id|p)=(\d+)/', $lien, $n ) ? (int) $n[1] : url_to_postid( $lien );

		if ( $id && $id !== $liste_id && ! in_array( $id, $ids, true ) && 'publish' === get_post_status( $id ) ) {
			$ids[] = $id;
		}
		if ( count( $ids ) >= $nombre ) {
			break;
		}
	}

	return $ids;
}

/**
 * Oriente la boucle « Derniers résultats » vers les fiches Résultat, ou à défaut vers les pages de résultats.
 *
 * @param array    $query Arguments de WP_Query.
 * @param WP_Block $block Bloc Modèle de publication.
 */
function bcs_requete_resultats( array $query, WP_Block $block ): array {
	if ( empty( $block->context['query']['bcsResultats'] ) ) {
		return $query;
	}

	$nombre = max( 1, (int) ( $query['posts_per_page'] ?? 3 ) );

	if ( post_type_exists( 'bcs_resultat' ) && (int) wp_count_posts( 'bcs_resultat' )->publish > 0 ) {
		$query['post_type'] = 'bcs_resultat';
		return $query;
	}

	$ids = bcs_resultats_recents( $nombre );

	$query['post_type']           = 'page';
	$query['post__in']            = $ids ? $ids : array( 0 );
	$query['orderby']             = 'post__in';
	$query['ignore_sticky_posts'] = true;

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'bcs_requete_resultats', 10, 2 );
