<?php
/**
 * Title: Plan du site : contenu de la page
 * Slug: bcs/plan-du-site
 * Categories: bcs
 * Description: Contenu modifiable de la page Plan du site : les rubriques et leurs pages.
 * Keywords: plan, site, rubriques
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'jouer' ) ); ?>"><?php esc_html_e( 'Jouer au BCS', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'jouer', 'tarifs' ) ); ?>"><?php esc_html_e( 'Tarifs et adhésion', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'jouer', 'horaires' ) ); ?>"><?php esc_html_e( 'Horaires d\'ouverture', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'jouer', 'inscription' ) ); ?>"><?php esc_html_e( 'S\'inscrire', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'formation' ) ); ?>"><?php esc_html_e( 'Formation', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'formation', 'label' ) ); ?>"><?php esc_html_e( 'Le label Club-école', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'fiches' ) ); ?>"><?php esc_html_e( 'Fiches techniques', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'quilles' ) ); ?>"><?php esc_html_e( 'Les 5 quilles', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'bandes' ) ); ?>"><?php esc_html_e( 'Les 3 bandes', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'jean-noel' ) ); ?>"><?php esc_html_e( 'La page de Jean-Noël Mary', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'jean-sancho' ) ); ?>"><?php esc_html_e( 'La page de Jean Sancho', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'competitions' ) ); ?>"><?php esc_html_e( 'Compétitions', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Résultats de la saison', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'competitions' ) ); ?>"><?php esc_html_e( 'Les équipes du club', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'calendriers' ) ); ?>"><?php esc_html_e( 'Calendriers et classements', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'archives' ) ); ?>"><?php esc_html_e( 'Archives des saisons passées', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'ancien-site' ) ); ?>"><?php esc_html_e( 'Archives de l\'ancien site (2010-2011)', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'club' ) ); ?>"><?php esc_html_e( 'Le club', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'histoire' ) ); ?>"><?php esc_html_e( 'Notre histoire', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'club', 'salle' ) ); ?>"><?php esc_html_e( 'La salle en images', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'club', 'bureau' ) ); ?>"><?php esc_html_e( 'Le bureau directeur', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'club', 'partenaires' ) ); ?>"><?php esc_html_e( 'Partenaires', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'billard' ) ); ?>"><?php esc_html_e( 'L\'histoire du billard', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'vie' ) ); ?>"><?php esc_html_e( 'Vie du club', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Agenda', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'vie', 'temps-forts' ) ); ?>"><?php esc_html_e( 'Temps forts de l\'année', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'animations' ) ); ?>"><?php esc_html_e( 'Archives des animations', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-plan-rubrique","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-plan-rubrique">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( bcs_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact & accès', 'bcs' ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"bcs-plan-liens"} -->
<ul class="wp-block-list bcs-plan-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'contact' ) ); ?>"><?php esc_html_e( 'Coordonnées', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'contact', 'acces' ) ); ?>"><?php esc_html_e( 'Venir au club', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( bcs_url( 'contact', 'formulaire' ) ); ?>"><?php esc_html_e( 'Nous écrire', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
