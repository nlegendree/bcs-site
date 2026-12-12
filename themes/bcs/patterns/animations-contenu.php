<?php
/**
 * Title: Toutes les animations (archives de la vie du club)
 * Slug: bcs/animations-contenu
 * Categories: bcs
 * Description: Contenu de la page Archives des animations (ID 7188) : tous les comptes rendus du club, en galerie de cartes (photo, date, titre, début du texte), douze par page, avec « Précédent » et « Suivant », et le choix d'une saison (/vie-du-club/archives/?saison=2024-2025). Les titres et textes se modifient dans la page, la galerie reste automatique. Les anciennes pages « Archives saison… » y mènent, filtrée sur leur saison.
 * Keywords: archives, animations, comptes rendus, galerie, vie du club
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","lock":{"move":true,"remove":true},"align":"full","className":"bcs-temps-forts","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="animations" class="wp-block-group alignfull bcs-temps-forts" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Archives', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Toutes les animations du club', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Soirées de jeu, galettes des rois, Beaujolais, assemblées générales : les comptes rendus du club depuis 2011, du plus récent au plus ancien.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":41,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"bcs-galerie-animations bcs-temps-forts-liste"} -->
<div class="wp-block-query bcs-galerie-animations bcs-temps-forts-liste"><!-- wp:post-template {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-recit","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-recit">
<!-- wp:post-featured-image {"aspectRatio":"3/2","sizeSlug":"large"} /-->
<!-- wp:post-date {"format":"j F Y","className":"is-style-bcs-etiquette"} /-->
<!-- wp:post-title {"level":3,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"excerptLength":22,"textColor":"accent-4"} /-->
<!-- wp:read-more {"content":"<?php echo esc_attr__( 'Lire le compte rendu', 'bcs' ); ?>","className":"is-style-bcs-suite"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"paginationArrow":"arrow","className":"bcs-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Précédent', 'bcs' ); ?>"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Suivant', 'bcs' ); ?>"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
