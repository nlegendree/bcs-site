<?php
/**
 * Title: Agenda : bandeau
 * Slug: bcs/agenda-bandeau
 * Categories: bcs
 * Description: Haut de la page Agenda, construit comme celui des résultats : rubrique, titre, chapeau et bouton « S'abonner à l'agenda ». Zone fixe.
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
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Calendrier', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"bcs-page-titre"} -->
<h1 class="wp-block-heading bcs-page-titre"><?php esc_html_e( 'Agenda du club', 'bcs' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure bcs-page-chapeau","fontSize":"large"} -->
<p class="bcs-mesure bcs-page-chapeau has-large-font-size"><?php esc_html_e( 'Formation, compétitions et vie du club : toutes les dates de la saison, mois par mois.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:bcs/agenda-abonnement /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
