<?php
/**
 * Title: Vie du club : actualités
 * Slug: bcs/vie-actualites
 * Categories: bcs
 * Description: Les nouvelles du club, depuis sa page Facebook (chargée seulement après accord), avec le bouton « Suivre le club ». Les titres et textes se modifient dans la page, la liste reste automatique. Incluse dans bcs/vie-contenu.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","lock":{"move":true,"remove":true},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"56px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Actualités', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les nouvelles du club, en direct', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Résultats du week-end, photos des soirées, annonces : tout est publié sur la page Facebook du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-mesure"} -->
<p class="bcs-mesure"><?php esc_html_e( 'Vous êtes membre ? Les annonces du jour (soirées, changements d\'horaires, covoiturage pour les compétitions…) passent aussi par le groupe WhatsApp interne du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"bcs/infos","args":{"cle":"facebook"}}}},"className":"is-style-bcs-bouton-facebook"} -->
<div class="wp-block-button is-style-bcs-bouton-facebook"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_facebook_url() ? bcs_facebook_url() : '#facebook' ); ?>"><?php esc_html_e( 'Suivre le club sur Facebook', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<?php if ( ! bcs_facebook_url() ) : ?>
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><mark class="bcs-a-confirmer"><?php esc_html_e( 'Adresse de la page Facebook à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
<?php endif; ?>
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Le fil ne s\'affiche pas ? Il dépend des cookies de Facebook : le bouton « Suivre le club sur Facebook » fonctionne toujours.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"className":"bcs-facebook","layout":{"type":"default"}} -->
<div class="wp-block-group bcs-facebook">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Fil Facebook du club', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-consentement-texte","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-consentement-texte has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Les dernières publications du club s\'affichent ici si vous acceptez les cookies de Facebook.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
