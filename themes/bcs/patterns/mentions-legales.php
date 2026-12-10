<?php
/**
 * Title: Mentions légales
 * Slug: bcs/mentions-legales
 * Categories: bcs
 * Description: Contenu modifiable de la page Mentions légales : éditeur, hébergeur, propriété intellectuelle, données personnelles.
 * Keywords: mentions légales, RGPD, données personnelles
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"bcs-article","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bcs-article" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-chapeau","fontSize":"x-large"} -->
<p class="bcs-chapeau has-x-large-font-size"><?php esc_html_e( 'Les informations légales du site du Billard Club Sottevillais, conformément à la loi pour la confiance dans l\'économie numérique (LCEN) et au règlement général sur la protection des données (RGPD).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Éditeur du site', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Billard Club Sottevillais (BCS), association régie par la loi du 1er juillet 1901, affiliée à la Fédération Française de Billard.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Siège : 123 rue Pierre-Jean de Béranger, 76300 Sotteville-lès-Rouen.', 'bcs' ); ?><br><?php esc_html_e( 'Téléphone :', 'bcs' ); ?> <a href="tel:+33964441397">09 64 44 13 97</a><br><?php esc_html_e( 'E-mail :', 'bcs' ); ?> <a href="mailto:76300bcs@gmail.com">76300bcs@gmail.com</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Numéro RNA :', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'à confirmer', 'bcs' ); ?></mark><br><?php esc_html_e( 'Numéro SIRET :', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Directeur de la publication', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bruno Pierrel, président de l\'association.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hébergeur', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'OVH SAS, 2 rue Kellermann, 59100 Roubaix, France.', 'bcs' ); ?><br><a href="https://www.ovhcloud.com/fr/"><?php esc_html_e( 'www.ovhcloud.com', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Propriété intellectuelle', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Les textes, photos et documents de ce site appartiennent au Billard Club Sottevillais ou à leurs auteurs. Ils ne peuvent pas être reproduits sans autorisation, sauf pour un usage strictement personnel.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Crédits photos : Billard Club Sottevillais et ses membres ; Ville de Sotteville-lès-Rouen pour certaines photos de la journée découverte. Les logos des partenaires appartiennent à leurs titulaires respectifs.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Données personnelles', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Le formulaire de contact recueille votre nom, votre adresse e-mail, votre numéro de téléphone si vous le donnez, et votre message. Ces données servent uniquement à vous répondre. Elles ne sont ni vendues, ni cédées, ni utilisées à des fins commerciales.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Responsable du traitement : le Billard Club Sottevillais. Base légale : votre demande (intérêt légitime à vous répondre). Durée de conservation : le temps de traiter votre demande, puis trois ans au plus.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Vous disposez d\'un droit d\'accès, de rectification, d\'effacement, de limitation et d\'opposition sur vos données. Pour l\'exercer, écrivez au club :', 'bcs' ); ?> <a href="mailto:76300bcs@gmail.com">76300bcs@gmail.com</a>. <?php esc_html_e( 'Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL', 'bcs' ); ?> (<a href="https://www.cnil.fr/">www.cnil.fr</a>).</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cookies', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Le site ne dépose aucun cookie de mesure d\'audience ni de publicité. Le fil Facebook et la carte Google Maps ne se chargent qu\'avec votre accord.', 'bcs' ); ?> <a href="<?php echo esc_url( bcs_url_par_chemin( 'politique-de-cookies' ) ? bcs_url_par_chemin( 'politique-de-cookies' ) : home_url( '/politique-de-cookies/' ) ); ?>"><?php esc_html_e( 'Lire la politique de cookies', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Liens vers d\'autres sites', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Le site propose des liens vers d\'autres sites (Fédération, Ligue, partenaires). Le club n\'est pas responsable de leur contenu.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
