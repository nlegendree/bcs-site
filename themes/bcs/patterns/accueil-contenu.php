<?php
/**
 * Title: Accueil : contenu de la page
 * Slug: bcs/accueil-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page d'accueil : bandeau (photo, titre, chapeau, boutons), infos pratiques, première visite en 3 étapes, trois portes d'entrée.
 * Keywords: accueil, page d'accueil, infos pratiques, première visite
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"templateLock":"contentOnly","url":"https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-03.jpg","alt":"<?php echo esc_attr__( 'La salle du club et ses billards', 'bcs' ); ?>","dimRatio":100,"customGradient":"linear-gradient(0deg,rgba(10,10,11,0.94) 0%,rgba(10,10,11,0.72) 50%,rgba(10,10,11,0.45) 100%)","focalPoint":{"x":0.5,"y":0.4},"minHeight":620,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"sizeSlug":"full","tagName":"section","align":"full","className":"bcs-bandeau","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left bcs-bandeau" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:620px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'La salle du club et ses billards', 'bcs' ); ?>" src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-03.jpg" style="object-position:50% 40%" data-object-fit="cover" data-object-position="50% 40%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(0deg,rgba(10,10,11,0.94) 0%,rgba(10,10,11,0.72) 50%,rgba(10,10,11,0.45) 100%)"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"level":1,"className":"bcs-bandeau-titre"} -->
<h1 class="wp-block-heading bcs-bandeau-titre"><?php esc_html_e( 'Le billard français, à deux pas de chez vous', 'bcs' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure bcs-bandeau-chapeau","fontSize":"large"} -->
<p class="bcs-mesure bcs-bandeau-chapeau has-large-font-size"><?php esc_html_e( 'Un club associatif, des tapis et des billes changés à chaque saison et des passionnés pour vous accueillir.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Essai' ) ); ?>"><?php esc_html_e( 'Venir essayer', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'jouer', 'tarifs' ) ); ?>"><?php esc_html_e( 'Voir les tarifs', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></section>
<!-- /wp:cover -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:48px;padding-bottom:48px;margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"className":"is-style-bcs-infos"} -->
<div class="wp-block-columns is-style-bcs-infos">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Adresse', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"adresse_complete"}}}}} -->
<p><?php echo bcs_info( 'adresse_complete' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'contact', 'acces' ) ); ?>"><?php esc_html_e( 'Voir l\'itinéraire', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Horaires d\'ouverture', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"horaires"}}}}} -->
<p><?php echo bcs_info( 'horaires' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'jouer', 'horaires' ) ); ?>"><?php esc_html_e( 'Voir les horaires', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Téléphone', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"telephone_lien"}}}},"fontSize":"x-large","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-x-large-font-size" style="font-weight:700"><?php echo bcs_info( 'telephone_lien' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'E-mail', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"email_lien"}}}},"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><?php echo bcs_info( 'email_lien' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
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
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Du virtuel au réel', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Votre première visite en 3 étapes', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Aucun matériel, aucun niveau requis, et la séance découverte est gratuite.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"bcs-carrousel-mobile"} -->
<div class="wp-block-columns bcs-carrousel-mobile">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'On vous accueille', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Un membre du club vous fait visiter la salle et vous prête une queue.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'On vous montre les bases', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'La position, le coup de queue, le premier point : dix minutes suffisent pour commencer.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">3</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Vous jouez', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Seul, à deux ou avec un habitué, à votre rythme.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Essai' ) ); ?>"><?php esc_html_e( 'Prévenir de ma venue', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Trois façons de pratiquer', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Choisissez votre porte d\'entrée', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"bcs-carrousel-mobile"} -->
<div class="wp-block-columns bcs-carrousel-mobile">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-19-1.jpg" alt="<?php esc_attr_e( 'Une partie de billard entre membres du club', 'bcs' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Jouer en loisir', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Venez quand vous voulez, à l\'heure ou au forfait annuel.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'jouer' ) ); ?>"><?php esc_html_e( 'Tarifs, adhésion, horaires', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-052.jpg" alt="<?php esc_attr_e( 'Des joueurs échangent autour d\'un billard', 'bcs' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Apprendre', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Des cours le jeudi soir avec un entraîneur fédéral, du débutant au confirmé.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'formation' ) ); ?>"><?php esc_html_e( 'La formation au BCS', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/05/20260518_075909-scaled.jpg" alt="<?php esc_attr_e( 'Une équipe du club en polo, autour d\'un billard', 'bcs' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Compétition', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Trois équipes engagées et des tournois individuels toute la saison.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'competitions' ) ); ?>"><?php esc_html_e( 'Équipes et agenda', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<?php echo bcs_composition( 'bcs/accueil-agenda-resultats' ); // phpcs:ignore WordPress.Security.EscapeOutput -- composition du thème. ?>
<?php echo bcs_composition( 'bcs/accueil-actualites' ); // phpcs:ignore WordPress.Security.EscapeOutput -- composition du thème. ?>
