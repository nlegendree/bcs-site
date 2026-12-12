<?php
/**
 * Title: Archives des compétitions : toutes les saisons
 * Slug: bcs/archives-competitions
 * Categories: bcs
 * Description: Contenu de la page Archives des compétitions (ID 7193) : une carte par saison qui a des résultats, de la plus récente à la plus ancienne (bloc « Résultats : toutes les saisons » de BCS Core), qui mène aux résultats de la saison. Les titres et textes se modifient dans la page, la galerie reste automatique. Sans l'extension, la galerie n'apparaît pas.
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
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Archives', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les résultats, saison par saison', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Tous les résultats du club depuis 2012 : choisissez une saison pour retrouver ses tournois individuels et ses rencontres par équipes.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:bcs/saisons-resultats /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
