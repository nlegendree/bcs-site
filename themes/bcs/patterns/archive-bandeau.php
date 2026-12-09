<?php
/**
 * Title: Bandeau d'une liste d'articles
 * Slug: bcs/archive-bandeau
 * Categories: bcs
 * Description: Haut d'une archive (catégorie, mois...) : titre de l'archive et sa description. Zone fixe, sans texte figé.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1 bcs-page-bandeau","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1 bcs-page-bandeau" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Articles', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"bcs-page-titre"} /-->
<!-- wp:term-description {"className":"bcs-mesure bcs-page-chapeau","fontSize":"large"} /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
