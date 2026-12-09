<?php
/**
 * Title: Partenaires du club
 * Slug: bcs/partenaires
 * Categories: bcs
 * Description: Bandeau des partenaires : logos et lien vers la page du club. Modifiable dans l'éditeur du site (partie de modèle « Partenaires »).
 * Keywords: partenaires, logos, sponsors
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"56px","bottom":"56px"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:56px;padding-bottom:56px;margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Ils soutiennent le club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2013/11/mairie.png" alt="<?php esc_attr_e( 'Mairie de Sotteville-lès-Rouen', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Autre partenaire à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'club', 'partenaires' ) ); ?>"><?php esc_html_e( 'Tous les partenaires et devenir partenaire', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
