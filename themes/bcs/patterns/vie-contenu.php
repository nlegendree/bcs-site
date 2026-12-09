<?php
/**
 * Title: Vie du club : contenu de la page
 * Slug: bcs/vie-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Vie du club : comptes rendus récents et galerie de photos.
 * Keywords: vie du club, animations, galerie, photos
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
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Comptes rendus', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les dernières animations', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"bcs-liste-liens"} -->
<ul class="wp-block-list bcs-liste-liens">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/?page_id=16453' ) ); ?>"><strong><?php esc_html_e( 'Soirée 5 Quilles', 'bcs' ); ?></strong></a> : <?php esc_html_e( 'une soirée sous le signe de la bonne humeur', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/?page_id=16234' ) ); ?>"><strong><?php esc_html_e( 'Galette des rois 2026', 'bcs' ); ?></strong></a> : <?php esc_html_e( 'la galette des rois fait toujours recette', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/?page_id=16005' ) ); ?>"><strong><?php esc_html_e( 'Soirée Beaujolais 2025', 'bcs' ); ?></strong></a> : <?php esc_html_e( 'encore un bon cru', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/?page_id=15818' ) ); ?>"><strong><?php esc_html_e( 'Une rentrée vitaminée', 'bcs' ); ?></strong></a> : <?php esc_html_e( 'début septembre 2025, le club se fait connaître', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/?page_id=15761' ) ); ?>"><strong><?php esc_html_e( 'Assemblée générale 2025', 'bcs' ); ?></strong></a> : <?php esc_html_e( 'le samedi 21 juin 2025', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/?page_id=7188' ) ); ?>"><?php esc_html_e( 'Toutes les animations des saisons passées', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Galerie', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Le club en images', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:gallery {"columns":4,"linkTo":"none","className":"bcs-galerie"} -->
<figure class="wp-block-gallery has-nested-images columns-4 is-cropped bcs-galerie"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-0104-1024x576.jpg" alt="<?php esc_attr_e( 'Soirée 5 Quilles 2026 : une partie en cours', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-6-1.jpg" alt="<?php esc_attr_e( 'Galette des rois 2026 : un joueur au billard', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2025/06/A35.jpg" alt="<?php esc_attr_e( 'Assemblée générale 2025 : remise de récompenses', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-056-1024x576.jpg" alt="<?php esc_attr_e( 'Soirée 5 Quilles 2026 : des joueurs autour du billard', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2025/09/Porte-ouverteW-1024x576.jpg" alt="<?php esc_attr_e( 'Portes ouvertes de septembre 2025', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-8-1.jpg" alt="<?php esc_attr_e( 'Galette des rois 2026 : un joueur prépare son coup', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-070-1024x576.jpg" alt="<?php esc_attr_e( 'Soirée 5 Quilles 2026 : discussion entre joueurs', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-10-1.jpg" alt="<?php esc_attr_e( 'Galette des rois 2026 : la salle pleine de joueurs', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
