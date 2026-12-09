<?php
/**
 * Title: En-tête du site
 * Slug: bcs/entete
 * Categories: bcs
 * Description: En-tête du site : logo, nom du club, menu principal et bouton « Venir essayer ». Zone fixe.
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"lock":{"move":true,"remove":true},"align":"full","className":"bcs-entete","backgroundColor":"accent-3","textColor":"base","style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"clamp(20px, 4vw, 56px)","right":"clamp(20px, 4vw, 56px)"},"blockGap":"28px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull bcs-entete has-base-color has-text-color has-accent-3-background-color has-background" style="padding-top:12px;padding-right:clamp(20px, 4vw, 56px);padding-bottom:12px;padding-left:clamp(20px, 4vw, 56px)">
<!-- wp:group {"className":"bcs-marque","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-marque">
<!-- wp:image {"width":"64px","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-logo bcs-marque-logo"} -->
<figure class="wp-block-image size-full is-resized bcs-logo bcs-marque-logo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-bcs.jpg' ) ); ?>" alt="" style="width:64px"/></figure>
<!-- /wp:image -->
<!-- wp:site-title {"level":0,"className":"bcs-marque-nom"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-entete-actions","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group bcs-entete-actions">
<!-- wp:navigation {"overlayMenu":"always","overlayBackgroundColor":"accent-3","overlayTextColor":"base","className":"bcs-menu","ariaLabel":"<?php echo esc_attr__( 'Navigation principale', 'bcs' ); ?>","layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"}} -->
<?php echo bcs_lien_menu( 'accueil', __( 'Accueil', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'jouer', __( 'Jouer au BCS', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'formation', __( 'Formation', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'competitions', __( 'Compétitions', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'club', __( 'Le club', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'vie', __( 'Vie du club', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'contact', __( 'Contact', 'bcs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de bloc, échappé au rendu. ?>
<?php echo bcs_lien_menu( 'contact', __( 'Venir essayer', 'bcs' ), 'bcs-menu-essai', false, bcs_url_contact( 'Essai' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<!-- /wp:navigation -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Essai' ) ); ?>"><?php esc_html_e( 'Venir essayer', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
