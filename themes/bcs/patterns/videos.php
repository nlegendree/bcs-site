<?php
/**
 * Title: Vidéos : le billard en vidéo
 * Slug: bcs/videos
 * Categories: bcs
 * Description: Section de vidéos YouTube (cours, conseils, grands matchs, directs) en carrousel, à placer sur n'importe quelle page (en bas de Formation par défaut). Pour ajouter une vidéo : bloc « YouTube » dans la liste, ou composition « Une vidéo », puis coller l'adresse de la vidéo et écrire sa légende. Les vidéos ne se chargent qu'après accord des cookies de YouTube.
 * Keywords: vidéos, YouTube, direct, carrousel, formation
 * Post Types: page, post
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr_x( 'Vidéos', 'nom de bloc', 'bcs' ); ?>"},"align":"full","className":"is-style-section-5 bcs-section-videos","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-5 bcs-section-videos" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"templateLock":"contentOnly","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Vidéos', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Le billard en vidéo', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Cours, conseils et grands matchs : une sélection du club pour apprendre et suivre le billard, à regarder chez soi.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"templateLock":false,"allowedBlocks":["core/embed"],"metadata":{"name":"<?php echo esc_attr_x( 'Liste des vidéos', 'nom de bloc', 'bcs' ); ?>"},"className":"bcs-videos","layout":{"type":"default"}} -->
<div class="wp-block-group bcs-videos">
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=rIyAmVtwsqY","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=rIyAmVtwsqY
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Tout savoir sur le billard français : les règles et le point d\'entrée', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=99ctClsi1VI","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=99ctClsi1VI
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Apprendre le billard : les bases', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=KoaZ6Usru5E","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=KoaZ6Usru5E
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Le point de visée, avec Pascal', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=_ldnDewsrb4","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=_ldnDewsrb4
</div><figcaption class="wp-element-caption"><?php esc_html_e( '25 façons de faire le point de départ', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=ncRdWdi1QPs","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=ncRdWdi1QPs
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Découverte du 3 bandes', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
<!-- wp:embed {"url":"https://www.youtube.com/watch?v=BzvQoU4QQJs","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=BzvQoU4QQJs
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Coupe du monde 3 bandes, Paris 1986 : la finale Ceulemans – Kobayashi', 'bcs' ); ?></figcaption></figure>
<!-- /wp:embed -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
