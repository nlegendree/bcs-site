<?php
/**
 * Title: Pied de page du site
 * Slug: bcs/pied-de-page
 * Categories: bcs
 * Description: Pied de page : coordonnées, horaires, liens utiles et mentions légales. Zone fixe.
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"lock":{"move":true,"remove":true},"align":"full","className":"bcs-pied","backgroundColor":"accent-3","textColor":"base","style":{"spacing":{"padding":{"top":"56px","bottom":"28px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bcs-pied has-base-color has-text-color has-accent-3-background-color has-background" style="padding-top:56px;padding-bottom:28px">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"36px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"className":"bcs-pied-colonnes","style":{"spacing":{"blockGap":{"top":"36px","left":"36px"}}}} -->
<div class="wp-block-columns bcs-pied-colonnes">
<!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%">
<!-- wp:paragraph {"textColor":"gris-sur-sombre","className":"bcs-pied-accroche"} -->
<p class="bcs-pied-accroche has-gris-sur-sombre-color has-text-color"><?php esc_html_e( 'Le billard français à Sotteville-lès-Rouen : loisir, formation et compétition.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"bcs-pied-titre"} -->
<h2 class="wp-block-heading bcs-pied-titre"><?php esc_html_e( 'Nous trouver', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"adresse_lignes"}}}}} -->
<p><?php echo bcs_info( 'adresse_lignes' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"telephone_lien"}}}}} -->
<p><?php echo bcs_info( 'telephone_lien' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'contact', 'acces' ) ); ?>"><?php esc_html_e( 'Itinéraire et accès', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"bcs-pied-titre"} -->
<h2 class="wp-block-heading bcs-pied-titre"><?php esc_html_e( 'Horaires', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"horaires"}}}}} -->
<p><?php echo bcs_info( 'horaires' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'jouer', 'horaires' ) ); ?>"><?php esc_html_e( 'Voir les horaires', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'jouer', 'tarifs' ) ); ?>"><?php esc_html_e( 'Tarifs et adhésion', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Calendrier', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"bcs-pied-titre"} -->
<h2 class="wp-block-heading bcs-pied-titre"><?php esc_html_e( 'Suivre le club', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:html -->
<?php echo bcs_reseaux(); // phpcs:ignore WordPress.Security.EscapeOutput -- parties échappées dans bcs_reseaux(). ?>
<!-- /wp:html -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"bcs-pied-legal","style":{"spacing":{"blockGap":{"top":"4px","left":"24px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group bcs-pied-legal">
<!-- wp:paragraph {"className":"bcs-pied-copyright"} -->
<p class="bcs-pied-copyright">© <?php esc_html_e( 'Billard Club Sottevillais', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php $bcs_url = bcs_url_par_chemin( 'mentions-legales' ); if ( $bcs_url ) : ?><a href="<?php echo esc_url( $bcs_url ); ?>"><?php esc_html_e( 'Mentions légales', 'bcs' ); ?></a><?php else : ?><?php esc_html_e( 'Mentions légales', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'page à créer', 'bcs' ); ?></mark><?php endif; ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php $bcs_url = bcs_url_par_chemin( 'politique-de-cookies' ); if ( $bcs_url ) : ?><a href="<?php echo esc_url( $bcs_url ); ?>"><?php esc_html_e( 'Politique de cookies', 'bcs' ); ?></a><?php else : ?><?php esc_html_e( 'Politique de cookies', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'page à créer', 'bcs' ); ?></mark><?php endif; ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a class="bcs-gerer-cookies" href="<?php echo esc_url( bcs_url_par_chemin( 'politique-de-cookies' ) ? bcs_url_par_chemin( 'politique-de-cookies' ) : home_url( '/politique-de-cookies/' ) ); ?>"><?php esc_html_e( 'Gérer les cookies', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'plan' ) ); ?>"><?php esc_html_e( 'Plan du site', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
