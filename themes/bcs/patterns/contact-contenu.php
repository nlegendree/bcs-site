<?php
/**
 * Title: Contact : contenu de la page
 * Slug: bcs/contact-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Contact : coordonnées, accès et formulaire (Contact Form 7).
 * Keywords: contact, adresse, accès, formulaire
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
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"56px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Nous trouver', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Adresse et téléphone', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( '123 rue Pierre-Jean de Béranger', 'bcs' ); ?><br><?php esc_html_e( '76300 Sotteville-lès-Rouen', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-telephone"} -->
<p class="bcs-telephone"><a href="tel:+33964441397">09 64 44 13 97</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-email"} -->
<p class="bcs-email"><?php esc_html_e( 'E-mail :', 'bcs' ); ?> <a href="mailto:76300bcs@gmail.com">76300bcs@gmail.com</a></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.google.com/maps/dir/?api=1&amp;destination=123%20rue%20Pierre-Jean%20de%20B%C3%A9ranger%2C%2076300%20Sotteville-l%C3%A8s-Rouen"><?php esc_html_e( 'Calculer mon itinéraire', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+33964441397"><?php esc_html_e( 'Appeler le club', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'jouer', 'horaires' ) ); ?>"><?php esc_html_e( 'Voir les horaires d\'ouverture', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Repérer le club', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/facade-bcs.jpg" alt="<?php esc_attr_e( 'La façade bleue du club, bordée de bouleaux', 'bcs' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Une façade bleue, au 123 rue Pierre-Jean de Béranger.', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'Photo de 2014 : à mettre à jour ?', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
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
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="acces" class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Venir au club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Accès', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-carte-google","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-carte-google">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Le club sur la carte', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-consentement-texte","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-consentement-texte has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'La carte est fournie par Google Maps, qui dépose ses propres cookies : elle ne s\'affiche qu\'avec votre accord.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.google.com/maps/search/?api=1&amp;query=123%20rue%20Pierre-Jean%20de%20B%C3%A9ranger%2C%2076300%20Sotteville-l%C3%A8s-Rouen"><?php esc_html_e( 'Ouvrir le plan dans Google Maps', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Transports en commun', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Lignes et arrêts à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Stationnement', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'À confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Accessibilité PMR', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'À confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="formulaire" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Nous écrire', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Un essai, une inscription, une question ?', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:shortcode -->
[contact-form-7 id="12353" title="Formulaire de contact"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
