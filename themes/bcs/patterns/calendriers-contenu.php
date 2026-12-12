<?php
/**
 * Title: Compétitions : calendriers
 * Slug: bcs/calendriers-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Calendriers : le calendrier de la Ligue, les calendriers du championnat Pierre Lescaut et les classements officiels. À mettre à jour chaque saison.
 * Keywords: calendrier, ligue, Pierre Lescaut, classements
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
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Compétitions individuelles', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Calendrier de la Ligue 2026/2027', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Toutes les dates des compétitions individuelles de la Ligue de Normandie, dans tous les modes de jeu.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/09/Calendrier-V06-24-09-2026.pdf"><?php esc_html_e( 'Ouvrir le calendrier', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Agenda du club', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Version du 24 septembre 2026.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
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
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Compétition par équipes', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Championnat Pierre Lescaut', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les rencontres de nos trois équipes, à domicile et à l\'extérieur. Touchez un calendrier pour l\'agrandir.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"24px","left":"24px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true},"className":"bcs-calendrier"} -->
<figure class="wp-block-image size-full bcs-calendrier"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/D1.jpg" alt="<?php esc_attr_e( 'Calendrier du championnat Pierre Lescaut, division 1 : rencontres à domicile et à l\'extérieur, avec leurs dates', 'bcs' ); ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Division 1', 'bcs' ); ?></figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true},"className":"bcs-calendrier"} -->
<figure class="wp-block-image size-full bcs-calendrier"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/D4-.jpg" alt="<?php esc_attr_e( 'Calendrier du championnat Pierre Lescaut, division 4 : rencontres à domicile et à l\'extérieur, avec leurs dates', 'bcs' ); ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Division 4', 'bcs' ); ?></figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":true},"className":"bcs-calendrier"} -->
<figure class="wp-block-image size-full bcs-calendrier"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/D6.jpg" alt="<?php esc_attr_e( 'Calendrier du championnat Pierre Lescaut, division 6 : rencontres à domicile et à l\'extérieur, avec leurs dates', 'bcs' ); ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Division 6', 'bcs' ); ?></figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'competitions' ) ); ?>"><?php esc_html_e( 'Les équipes et leurs joueurs', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Où en sont nos joueurs ?', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les classements officiels', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Classements officiels', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Classements nationaux et moyennes des joueurs, sur le système d\'information de la FFB.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://www.telemat.org/FFBI/sif/?cs=4.5a8be83e40351471a63c1856ddc03102deeb"><?php esc_html_e( 'Voir les classements de la FFB', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Classements officiels', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Classements régionaux de la saison, publiés par la Ligue dans son dossier partagé.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-lien-externe"} -->
<p class="bcs-lien-externe"><a href="https://drive.google.com/drive/folders/1KDvKAubY0ZIYtU3E8UT1RYxdpnpHAay4"><?php esc_html_e( 'Voir les classements de la Ligue', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
