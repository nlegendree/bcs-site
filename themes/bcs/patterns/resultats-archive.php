<?php
/**
 * Title: Résultats : archive
 * Slug: bcs/resultats-archive
 * Categories: bcs
 * Description: Archive des résultats : bandeau, filtres (saison, type, discipline, équipe), liste par mois et liens des classements officiels. Zones fixes et automatiques.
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
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Compétitions', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"bcs-page-titre"} -->
<h1 class="wp-block-heading bcs-page-titre"><?php esc_html_e( 'Résultats du club', 'bcs' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure bcs-page-chapeau","fontSize":"large"} -->
<p class="bcs-mesure bcs-page-chapeau has-large-font-size"><?php esc_html_e( 'Tous les résultats des joueurs et des équipes du BCS, saison par saison.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"bcs-section-resultats","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bcs-section-resultats" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultats-filtres /-->
<!-- wp:bcs/resultats-liste /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"bcs-liens-officiels"} -->
<p class="bcs-liens-officiels"><?php esc_html_e( 'Classements officiels :', 'bcs' ); ?> <a href="https://www.telemat.org/FFBI/sif/?cs=4.5a8be83e40351471a63c1856ddc03102deeb"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></a>, <a href="https://drive.google.com/drive/folders/1KDvKAubY0ZIYtU3E8UT1RYxdpnpHAay4"><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
