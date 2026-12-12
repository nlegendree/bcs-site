<?php
/**
 * Title: Formation : fiches techniques
 * Slug: bcs/fiches-techniques
 * Categories: bcs
 * Description: Contenu modifiable de la page Fiches techniques : les quatre séries de fiches et un appel à contributions.
 * Keywords: fiches, techniques, 5 quilles, 3 bandes
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '15 fiches', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Les 5 quilles', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Par Didier Mollet', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bricoles, traversino, filotto : les systèmes du jeu italien, figure par figure.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'quilles' ) ); ?>"><?php esc_html_e( 'Voir les fiches', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '11 fiches', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Les 3 bandes', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Par Didier Mollet', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Diamond System, système plus, 3-6-9 : calculer ses trajectoires à trois bandes.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'bandes' ) ); ?>"><?php esc_html_e( 'Voir les fiches', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '8 fiches', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'La page de Jean-Noël Mary', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Moniteur diplômé d\'État, ami du club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Points de rappel, rejet naturel, point de départ : les conseils d\'un moniteur.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'jean-noel' ) ); ?>"><?php esc_html_e( 'Voir les fiches', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '3 fiches', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'La page de Jean Sancho', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Joueur de Pau', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Direction de la 2 dans les points d\'échelle, deux bandes avant dans la longueur et dans le tiers.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'jean-sancho' ) ); ?>"><?php esc_html_e( 'Voir les fiches', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"56px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Bon à savoir', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Des fiches à travailler sur le billard', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Chaque fiche décrit une figure ou un système : position des billes, point de visée, effet à donner. Les dates sont celles de leur première parution sur le site du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-lien","layout":{"type":"default"},"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-lien">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Un système à partager ?', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Envoyez-nous vos astuces et systèmes inédits, ceux qui augmentent vraiment les chances de réussite.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Proposer une fiche technique' ) ); ?>"><?php esc_html_e( 'Écrire au club', 'bcs' ); ?></a></div>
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
