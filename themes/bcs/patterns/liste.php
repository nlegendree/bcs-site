<?php
/**
 * Title: Liste d'articles et de pages
 * Slug: bcs/liste
 * Categories: bcs
 * Description: Liste de la page demandée (archive, recherche) : cartes avec titre, date et extrait, puis pages suivantes. Zone automatique.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:query {"queryId":20,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"bcs-liste"} -->
<div class="wp-block-query alignwide bcs-liste"><!-- wp:post-template {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-liste","style":{"spacing":{"blockGap":"10px","padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-liste" style="padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">
<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"large"} /-->
<!-- wp:post-date {"format":"j F Y","textColor":"accent-4","fontSize":"small"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"textColor":"accent-4"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"paginationArrow":"arrow","className":"bcs-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Précédents', 'bcs' ); ?>"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Suivants', 'bcs' ); ?>"} /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"bcs-vide"} -->
<p class="bcs-vide"><?php esc_html_e( 'Rien trouvé.', 'bcs' ); ?> <a href="<?php echo esc_url( bcs_url( 'plan' ) ); ?>"><?php esc_html_e( 'Le plan du site', 'bcs' ); ?></a> <?php esc_html_e( 'montre toutes les rubriques.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
