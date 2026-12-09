<?php
/**
 * Title: Formation : bandeau
 * Slug: bcs/formation-bandeau
 * Categories: bcs
 * Description: Bandeau de la page Formation, avec le bouton « Réserver un essai ». Zone fixe.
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
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/rubrique"}}},"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Rubrique', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"bcs-page-titre"} /-->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/chapeau"}}},"className":"bcs-mesure bcs-page-chapeau","fontSize":"large"} -->
<p class="bcs-mesure bcs-page-chapeau has-large-font-size"><?php esc_html_e( 'Extrait de la page', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'contact', 'formulaire' ) ); ?>"><?php esc_html_e( 'Réserver un essai', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
