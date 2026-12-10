<?php
/**
 * Title: Accueil : contenu de la page
 * Slug: bcs/accueil-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page d'accueil : infos pratiques, première visite en 3 étapes, trois portes d'entrée.
 * Keywords: accueil, page d'accueil, infos pratiques, première visite
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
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
<!-- wp:paragraph -->
<p><?php esc_html_e( '123 rue Pierre-Jean de Béranger, 76300 Sotteville-lès-Rouen', 'bcs' ); ?></p>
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
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tous les jours, de 14 h à 20 h', 'bcs' ); ?></p>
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
<!-- wp:paragraph {"fontSize":"x-large","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-x-large-font-size" style="font-weight:700"><a href="tel:+33964441397">09 64 44 13 97</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'E-mail', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><a href="mailto:76300bcs@gmail.com">76300bcs@gmail.com</a></p>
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
<!-- wp:columns -->
<div class="wp-block-columns">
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
<!-- wp:columns -->
<div class="wp-block-columns">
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
