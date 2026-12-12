<?php
/**
 * Title: Archives des compétitions : toutes les saisons
 * Slug: bcs/archives-competitions
 * Categories: bcs
 * Description: Contenu de la page Archives des compétitions (ID 7193) : une carte par saison qui a des résultats, de la plus récente à la plus ancienne (bloc « Résultats : toutes les saisons » de BCS Core), qui mène aux résultats de la saison. Le titre et le chapeau sont ceux du bandeau de la page ; la galerie est automatique. Sans l'extension, la galerie n'apparaît pas.
 * Keywords: archives, compétitions, résultats, saisons, galerie
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","lock":{"move":true,"remove":true},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="saisons" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/saisons-resultats /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
