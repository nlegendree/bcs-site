<?php
/**
 * Title: Vie du club : temps forts
 * Slug: bcs/vie-temps-forts
 * Categories: bcs
 * Description: Les six derniers comptes rendus publiés (articles), en cartes : photo, date, titre, début du texte. La liste se met à jour seule dès qu'un compte rendu est publié, par exemple depuis une date de l'agenda (« Écrire le compte rendu »). Sans compte rendu, la section disparaît. Le bouton « Voir toutes les animations » mène à la galerie de tous les comptes rendus (page Archives des animations). Les titres et textes se modifient dans la page, la liste reste automatique. Incluse dans bcs/vie-contenu.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","lock":{"move":true,"remove":true},"align":"full","className":"bcs-temps-forts","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="temps-forts" class="wp-block-group alignfull bcs-temps-forts" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Tout au long de la saison', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les temps forts de l\'année', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les comptes rendus des dernières animations du club. Chaque saison revient avec ses rendez-vous : tournois internes, Grand Prix, randonnées, soirée Beaujolais, galette des rois en janvier, assemblée générale en juin.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":30,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"bcs-temps-forts-liste"} -->
<div class="wp-block-query bcs-temps-forts-liste"><!-- wp:post-template {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-recit","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-recit">
<!-- wp:post-featured-image {"aspectRatio":"3/2","sizeSlug":"large"} /-->
<!-- wp:post-date {"format":"j F Y","className":"is-style-bcs-etiquette"} /-->
<!-- wp:post-title {"level":3,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"excerptLength":22,"textColor":"accent-4"} /-->
<!-- wp:read-more {"content":"<?php echo esc_attr__( 'Lire le compte rendu', 'bcs' ); ?>","className":"is-style-bcs-suite"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url( 'animations' ) ); ?>"><?php esc_html_e( 'Voir toutes les animations', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
