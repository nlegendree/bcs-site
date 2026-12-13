<?php
/**
 * Title: Le club : contenu de la page
 * Slug: bcs/club-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Le club : histoire, la salle en images, bureau directeur (une fois par an), partenaires, devenir partenaire.
 * Keywords: club, histoire, salle, photos, bureau, partenaires
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="histoire" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Notre histoire', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Le BCS en quelques dates', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","columnCount":5,"minimumColumnWidth":"11rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '1973', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Création du club au café « la Française », à Sotteville', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '1993', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Installation dans la salle actuelle, une ancienne chemiserie de 180 m²', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '2025', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Label « Club-école » de la Fédération Française de Billard', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( 'Aujourd\'hui', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Environ 70 adhérents', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '[Année]', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Date clé à préciser', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'histoire' ) ); ?>"><?php esc_html_e( 'Lire l\'histoire du club', 'bcs' ); ?></a> · <a href="<?php echo esc_url( bcs_url( 'billard' ) ); ?>"><?php esc_html_e( 'L\'histoire du billard', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="salle" class="wp-block-group alignfull" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Photos d\'archives', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'La salle en images', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'La salle de la rue Pierre-Jean de Béranger, une ancienne chemiserie, et ceux qui la font vivre : quelques photos tirées des archives du site.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:gallery {"columns":3,"linkTo":"none","className":"bcs-galerie"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped bcs-galerie"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF0460.jpg" alt="<?php esc_attr_e( 'Les billards de la salle, des joueurs en pleine partie', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF0431.jpg" alt="<?php esc_attr_e( 'Un joueur prépare son coup, d\'autres parties en arrière-plan', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF6340.jpg" alt="<?php esc_attr_e( 'Une partie suivie par plusieurs membres du club', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF0455.jpg" alt="<?php esc_attr_e( 'Des membres assis autour d\'un billard', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF0452.jpg" alt="<?php esc_attr_e( 'Des membres du club discutent près du bar', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/DSCF0414.jpg" alt="<?php esc_attr_e( 'Un repas entre membres du club', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="bureau" class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Saison 2026/2027', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Le bureau directeur', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les membres du bureau et les commissions dont ils s\'occupent.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/Pierrel-B.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Bruno Pierrel</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Président', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Communication, sportive, sponsors, formation et jeunesse, site internet', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2020/09/Sauvage-Xavier.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Xavier Sauvage</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Secrétaire', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Formation et jeunesse', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/Pollet-D.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Didier Pollet</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Trésorier', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Communication, animation, site internet, sponsors', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/eric.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Eric Violette</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Trésorier adjoint', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Sponsors', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2023/06/C-Ponthieux00.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Christian Ponthieux</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Secrétaire sportif', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Commission sportive', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2022/07/JP-Megnan.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Jean-Pierre Megnan</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Membre du bureau', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Commission sportive', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/09/Cedric-web.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Cédric Legendre</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Membre du bureau', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Sponsors, formation et jeunesse', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2024/06/Guy-Grenu.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Guy Grenu</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Membre du bureau', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-membre","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"96px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/09/S-Hidee.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:96px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Sébastien Hidée</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Membre du bureau', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-membre-commissions","fontSize":"small"} -->
<p class="bcs-membre-commissions has-small-font-size"><?php esc_html_e( 'Gestion du bar', 'bcs' ); ?></p>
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
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="partenaires" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Partenaires et institutions', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ils accompagnent le club', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-carrousel-mobile","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group bcs-carrousel-mobile">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-ffb' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt=""/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Le club lui est affilié : licences, compétitions et label école.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://www.ffbillard.com/"><?php esc_html_e( 'Site de la FFB', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-ligue-normandie' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt=""/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Elle organise les compétitions régionales et les classements.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://billardnormandie.fr/"><?php esc_html_e( 'Site de la Ligue', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2013/11/mairie.png" alt=""/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Mairie de Sotteville-lès-Rouen', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'La ville soutient le club et la vie associative sottevillaise.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://www.sotteville-les-rouen.fr/"><?php esc_html_e( 'Site de la ville', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-kozoom' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt=""/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Kozoom', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Kozoom', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Le média du billard : compétitions en direct et vidéos.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://www.kozoom.com/"><?php esc_html_e( 'Site de Kozoom', 'bcs' ); ?></a></p>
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
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Devenir partenaire', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Soutenez un club associatif de votre ville', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Formation des jeunes, compétitions, vie locale : parlons de ce que nous pouvons construire ensemble.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Partenariat' ) ); ?>"><?php esc_html_e( 'Contacter le club', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
