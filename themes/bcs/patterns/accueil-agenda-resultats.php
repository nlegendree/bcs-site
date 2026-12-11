<?php
/**
 * Title: Accueil : agenda et résultats
 * Slug: bcs/accueil-agenda-resultats
 * Categories: bcs
 * Description: Prochaines dates de l'agenda du club et derniers résultats. Les titres et textes se modifient dans la page, la liste reste automatique. Incluse dans bcs/accueil-contenu.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"56px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Agenda', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Prochaines dates', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:bcs/agenda {"nombre":4} /-->
<!-- wp:paragraph {"className":"bcs-vide bcs-repli-agenda"} -->
<p class="bcs-vide bcs-repli-agenda"><?php esc_html_e( 'Les prochaines dates du club s\'afficheront ici automatiquement.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"bcs-actions-agenda","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group bcs-actions-agenda">
<!-- wp:bcs/agenda-abonnement /-->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Voir tout le calendrier', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Résultats', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Derniers résultats', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"page","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"bcsResultats":true},"className":"bcs-derniers-resultats"} -->
<div class="wp-block-query bcs-derniers-resultats"><!-- wp:post-template {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-resultat","style":{"spacing":{"blockGap":"8px","padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-resultat" style="padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"bcs-vide"} -->
<p class="bcs-vide"><?php esc_html_e( 'Aucun résultat publié pour le moment.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Tous les résultats', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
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
