<?php
/**
 * Title: Bandeau de la recherche
 * Slug: bcs/recherche-bandeau
 * Categories: bcs
 * Description: Haut de la page des résultats de recherche : titre avec les mots cherchés et champ de recherche. Zone fixe.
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
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Recherche', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"search","className":"bcs-page-titre"} /-->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Rechercher sur le site', 'bcs' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Rechercher', 'bcs' ); ?>","className":"bcs-recherche"} /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
