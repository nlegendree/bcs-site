<?php
/**
 * Title: Page introuvable (404)
 * Slug: bcs/erreur-404
 * Categories: bcs
 * Description: Page d'erreur 404 : titre, recherche, retour à l'accueil et raccourcis vers les rubriques. Zone fixe.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"lock":{"move":true,"remove":true},"className":"bcs-erreur","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-erreur">
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-5 bcs-404","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-5 bcs-404" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"40px","left":"56px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"55%","verticalAlignment":"center","style":{"spacing":{"blockGap":"24px"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Erreur 404', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"bcs-404-titre"} -->
<h1 class="wp-block-heading bcs-404-titre"><?php esc_html_e( 'Fausse queue !', 'bcs' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Cette page n\'existe pas, ou elle a changé d\'adresse avec le nouveau site. Reprenez la partie depuis l\'accueil, ou cherchez ce qu\'il vous faut.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l\'accueil', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'contact' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Rechercher sur le site', 'bcs' ); ?>","buttonText":"<?php echo esc_attr__( 'Rechercher', 'bcs' ); ?>","className":"bcs-recherche"} /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:html -->
<div class="bcs-404-billard" aria-hidden="true"><svg viewBox="0 0 480 340" focusable="false" xmlns="http://www.w3.org/2000/svg">
<rect class="bcs-404-cadre" x="0" y="0" width="480" height="290" rx="26"/>
<rect class="bcs-404-tapis" x="24" y="24" width="432" height="242" rx="6"/>
<g class="bcs-404-mouches"><circle cx="78" cy="12" r="2.5"/><circle cx="78" cy="278" r="2.5"/><circle cx="132" cy="12" r="2.5"/><circle cx="132" cy="278" r="2.5"/><circle cx="186" cy="12" r="2.5"/><circle cx="186" cy="278" r="2.5"/><circle cx="294" cy="12" r="2.5"/><circle cx="294" cy="278" r="2.5"/><circle cx="348" cy="12" r="2.5"/><circle cx="348" cy="278" r="2.5"/><circle cx="402" cy="12" r="2.5"/><circle cx="402" cy="278" r="2.5"/><circle cx="12" cy="84" r="2.5"/><circle cx="468" cy="84" r="2.5"/><circle cx="12" cy="145" r="2.5"/><circle cx="468" cy="145" r="2.5"/><circle cx="12" cy="206" r="2.5"/><circle cx="468" cy="206" r="2.5"/></g>
<path class="bcs-404-trajet" pathLength="1" d="M110 200 L205 46 L434 140 L345 244 L264 171"/>
<circle class="bcs-404-fantome" cx="264" cy="171" r="16"/>
<line class="bcs-404-queue" x1="97" y1="220" x2="26" y2="335"/>
<g class="bcs-404-bille bcs-404-bille-blanche"><circle cx="110" cy="200" r="16"/><text x="110" y="205.5">4</text></g>
<g class="bcs-404-bille bcs-404-bille-rouge"><circle cx="240" cy="150" r="16"/><text x="240" y="155.5">0</text></g>
<g class="bcs-404-bille bcs-404-bille-jaune"><circle cx="395" cy="70" r="16"/><text x="395" y="75.5">4</text></g>
</svg></div>
<!-- /wp:html -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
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
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Peut-être cherchiez-vous', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les pages les plus consultées', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Jouer au BCS', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Horaires, tarifs et inscription pour jouer en loisir.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'jouer' ) ); ?>"><?php esc_html_e( 'Venir jouer', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Formation', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'L\'école de billard, les cours et le label club-école.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'formation' ) ); ?>"><?php esc_html_e( 'Apprendre', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Compétitions', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Les équipes, le calendrier et les classements.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'competitions' ) ); ?>"><?php esc_html_e( 'Suivre les compétitions', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Résultats', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Tous les résultats des joueurs du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Voir les résultats', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Le club', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Notre histoire, le bureau et nos partenaires.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'club' ) ); ?>"><?php esc_html_e( 'Découvrir le club', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Contact & accès', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Adresse, téléphone, plan d\'accès et formulaire.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'contact' ) ); ?>"><?php esc_html_e( 'Nous trouver', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
