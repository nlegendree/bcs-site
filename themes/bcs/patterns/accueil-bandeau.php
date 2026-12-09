<?php
/**
 * Title: Accueil : bandeau
 * Slug: bcs/accueil-bandeau
 * Categories: bcs
 * Description: Bandeau d'accueil : photo de la salle en plein cadre, titre, chapeau et deux boutons. Zone fixe.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"lock":{"move":true,"remove":true},"url":"https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-03.jpg","alt":"<?php echo esc_attr__( 'La salle du club et ses billards', 'bcs' ); ?>","dimRatio":100,"customGradient":"linear-gradient(0deg,rgba(10,10,11,0.94) 0%,rgba(10,10,11,0.72) 50%,rgba(10,10,11,0.45) 100%)","focalPoint":{"x":0.5,"y":0.4},"minHeight":620,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"sizeSlug":"full","tagName":"section","align":"full","className":"bcs-bandeau","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left bcs-bandeau" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:620px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'La salle du club et ses billards', 'bcs' ); ?>" src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-03.jpg" style="object-position:50% 40%" data-object-fit="cover" data-object-position="50% 40%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(0deg,rgba(10,10,11,0.94) 0%,rgba(10,10,11,0.72) 50%,rgba(10,10,11,0.45) 100%)"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"level":1,"className":"bcs-bandeau-titre"} -->
<h1 class="wp-block-heading bcs-bandeau-titre"><?php esc_html_e( 'Le billard français, à deux pas de chez vous', 'bcs' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure bcs-bandeau-chapeau","fontSize":"large"} -->
<p class="bcs-mesure bcs-bandeau-chapeau has-large-font-size"><?php esc_html_e( 'Un club associatif, des tapis et des billes changés à chaque saison et des passionnés pour vous accueillir. Poussez la porte : on vous prête une queue.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'contact', 'formulaire' ) ); ?>"><?php esc_html_e( 'Venir essayer', 'bcs' ); ?></a></div>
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
