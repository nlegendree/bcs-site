<?php
/**
 * Title: Fiches techniques : La page de Jean Sancho
 * Slug: bcs/fiches-jean-sancho
 * Categories: bcs
 * Description: Contenu modifiable de la page « La page de Jean Sancho » (ID 222) : les 3 fiches, chacune avec son schéma, sa date et le lien vers le PDF, puis les autres séries.
 * Keywords: fiches, techniques, la page de jean sancho
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Une rubrique à l\'initiative de Jean Sancho, joueur de Pau, qui partage ses connaissances du billard à travers ses fiches techniques.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"templateLock":false,"allowedBlocks":["core/group"],"metadata":{"name":"<?php echo esc_attr_x( 'Liste des fiches', 'nom de bloc', 'bcs' ); ?>"},"className":"bcs-fiches","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"26rem"}} -->
<div class="wp-block-group bcs-fiches">
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"<?php echo esc_attr_x( 'Fiche', 'nom de bloc', 'bcs' ); ?>"},"className":"is-style-bcs-carte bcs-fiche","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-fiche">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-fiche-vignette"} -->
<figure class="wp-block-image size-full bcs-fiche-vignette"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/th_san02.gif" alt="<?php esc_attr_e( 'Schéma de la fiche « Direction de la 2 dans les points d\'échelle »', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-fiche-repere","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-fiche-repere has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fiche 1 · parue le 28 mars 2003', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Direction de la 2 dans les points d\'échelle', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'En deux parties', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/Direction-de-la-2.pdf"><?php esc_html_e( 'Ouvrir la fiche', 'bcs' ); ?><span class="bcs-pour-lecteur"> <?php esc_html_e( '« Direction de la 2 dans les points d\'échelle »', 'bcs' ); ?></span> <?php esc_html_e( '(PDF)', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"<?php echo esc_attr_x( 'Fiche', 'nom de bloc', 'bcs' ); ?>"},"className":"is-style-bcs-carte bcs-fiche","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-fiche">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-fiche-vignette"} -->
<figure class="wp-block-image size-full bcs-fiche-vignette"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/th_3b09.gif" alt="<?php esc_attr_e( 'Schéma de la fiche « 2 bandes avant dans le tiers »', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-fiche-repere","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-fiche-repere has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fiche 2 · parue le 20 janvier 2003', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( '2 bandes avant dans le tiers', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/08-2bandesavantdansletiers.pdf"><?php esc_html_e( 'Ouvrir la fiche', 'bcs' ); ?><span class="bcs-pour-lecteur"> <?php esc_html_e( '« 2 bandes avant dans le tiers »', 'bcs' ); ?></span> <?php esc_html_e( '(PDF)', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"<?php echo esc_attr_x( 'Fiche', 'nom de bloc', 'bcs' ); ?>"},"className":"is-style-bcs-carte bcs-fiche","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-fiche">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-fiche-vignette"} -->
<figure class="wp-block-image size-full bcs-fiche-vignette"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/th_3b10.gif" alt="<?php esc_attr_e( 'Schéma de la fiche « 2 bandes avant dans la longueur »', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-fiche-repere","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-fiche-repere has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fiche 3 · parue le 21 janvier 2003', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( '2 bandes avant dans la longueur', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/09-2bandesavantdanslalongueur.pdf"><?php esc_html_e( 'Ouvrir la fiche', 'bcs' ); ?><span class="bcs-pour-lecteur"> <?php esc_html_e( '« 2 bandes avant dans la longueur »', 'bcs' ); ?></span> <?php esc_html_e( '(PDF)', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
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
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Pour aller plus loin', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les autres séries de fiches', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-carrousel-mobile","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group bcs-carrousel-mobile">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '15 fiches', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Les 5 quilles', 'bcs' ); ?></h3>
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
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Les 3 bandes', 'bcs' ); ?></h3>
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
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'La page de Jean-Noël Mary', 'bcs' ); ?></h3>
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
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Proposer une fiche technique' ) ); ?>"><?php esc_html_e( 'Proposer une fiche', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
