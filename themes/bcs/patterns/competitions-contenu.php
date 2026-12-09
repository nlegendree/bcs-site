<?php
/**
 * Title: Compétitions : contenu de la page
 * Slug: bcs/competitions-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Compétitions : les équipes du club et leurs joueurs (à mettre à jour une fois par an). Les photos d'équipe viennent de la médiathèque (equipe-d1.jpg, equipe-d4.jpg, equipe-d6.jpg).
 * Keywords: compétitions, équipes, championnat
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Championnat Pierre Lescaut', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les équipes du club', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Trois équipes de trois joueurs, engagées dans le championnat régional par équipes. Les joueurs alignés cette saison, d\'après les feuilles de match :', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<?php $bcs_equipe_d1 = bcs_photo_url( 'equipe-d1' ); if ( $bcs_equipe_d1 ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $bcs_equipe_d1 ); ?>" alt="<?php esc_attr_e( 'Les joueurs de l\'équipe D1 du club', 'bcs' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:group {"className":"bcs-photo-vide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-photo-vide">
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Photo de l\'équipe D1 à fournir', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endif; ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">D1</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Division 1', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"bcs-joueurs"} -->
<ul class="wp-block-list bcs-joueurs">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Jean Duthil', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Denis Jublot', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Christian Ponthieux', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Jacques Alexandre', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Résultats de l\'équipe', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<?php $bcs_equipe_d4 = bcs_photo_url( 'equipe-d4' ); if ( $bcs_equipe_d4 ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $bcs_equipe_d4 ); ?>" alt="<?php esc_attr_e( 'Les joueurs de l\'équipe D4 du club', 'bcs' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:group {"className":"bcs-photo-vide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-photo-vide">
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Photo de l\'équipe D4 à fournir', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endif; ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">D4</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Division 4', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"bcs-joueurs"} -->
<ul class="wp-block-list bcs-joueurs">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Alain Rachet', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Dominique Gueroult', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Thierry Rohart', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Christian Sandt', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Résultats de l\'équipe', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<?php $bcs_equipe_d6 = bcs_photo_url( 'equipe-d6' ); if ( $bcs_equipe_d6 ) : ?>
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $bcs_equipe_d6 ); ?>" alt="<?php esc_attr_e( 'Les joueurs de l\'équipe D6 du club', 'bcs' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:group {"className":"bcs-photo-vide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-photo-vide">
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Photo de l\'équipe D6 à fournir', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endif; ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">D6</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Division 6', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"bcs-joueurs"} -->
<ul class="wp-block-list bcs-joueurs">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Bruno Choupaut', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Marc Goudard', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Guy Grenu', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Christian Sandt', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Jackie Legros', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Dominique Langlois', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( bcs_url( 'resultats' ) ); ?>"><?php esc_html_e( 'Résultats de l\'équipe', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
