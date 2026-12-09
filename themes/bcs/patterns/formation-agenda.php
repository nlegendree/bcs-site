<?php
/**
 * Title: Formation : prochaines séances
 * Slug: bcs/formation-agenda
 * Categories: bcs
 * Description: Prochaines dates, tirées du Google Agenda du club. Zone automatique.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Agenda', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Prochaines séances', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les dates des séances, dont celles des confirmés, viennent du Google Agenda du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"bcs-vide"} -->
<p class="bcs-vide"><?php esc_html_e( 'Les prochaines séances de formation s\'afficheront ici automatiquement. S\'il n\'y en a aucune : « Pas de séance programmée pour le moment. Contactez le club. »', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'Adresse du calendrier à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Voir tout le calendrier', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
