<?php
/**
 * Title: Résultat : bandeau
 * Slug: bcs/resultat-bandeau
 * Categories: bcs
 * Description: Haut d'une fiche Résultat : fil d'Ariane, titre lisible, date, lieu et étiquettes. Zone automatique, remplie par le formulaire du résultat.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1 bcs-page-bandeau bcs-resultat-bandeau","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1 bcs-page-bandeau bcs-resultat-bandeau" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/resultat-entete {"partie":"fil"} /-->
<!-- wp:post-title {"level":1,"className":"bcs-page-titre"} /-->
<!-- wp:bcs/resultat-entete {"partie":"infos"} /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
