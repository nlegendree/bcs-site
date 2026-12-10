<?php
/**
 * Title: Résultat : score, joueurs, mot du club, feuilles, prochaine date
 * Slug: bcs/resultat-sections
 * Categories: bcs
 * Description: Corps d'une fiche Résultat. Zones automatiques : chaque section disparaît quand le formulaire ne l'a pas remplie.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-5 bcs-section-score bcs-si-rempli","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-5 bcs-section-score bcs-si-rempli" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultat-score /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"bcs-section-joueurs bcs-si-rempli","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bcs-section-joueurs bcs-si-rempli" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultat-joueurs /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1 bcs-section-mot bcs-si-rempli","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1 bcs-section-mot bcs-si-rempli" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultat-mot /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"bcs-section-feuilles bcs-si-rempli","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bcs-section-feuilles bcs-si-rempli" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultat-feuilles /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1 bcs-section-suite","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1 bcs-section-suite" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/prochaine-date /-->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Tous les résultats', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Tout l\'agenda', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"bcs-liens-officiels"} -->
<p class="bcs-liens-officiels"><?php esc_html_e( 'Classements officiels :', 'bcs' ); ?> <a href="https://www.telemat.org/FFBI/sif/?cs=4.5a8be83e40351471a63c1856ddc03102deeb"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></a>, <a href="https://drive.google.com/drive/folders/1KDvKAubY0ZIYtU3E8UT1RYxdpnpHAay4"><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
