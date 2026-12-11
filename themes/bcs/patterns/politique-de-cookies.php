<?php
/**
 * Title: Politique de cookies
 * Slug: bcs/politique-de-cookies
 * Categories: bcs
 * Description: Contenu modifiable de la page Politique de cookies, avec le module qui permet de modifier ses choix (Facebook, Google Maps, YouTube).
 * Keywords: cookies, RGPD, consentement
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
<p class="bcs-chapeau has-x-large-font-size"><?php esc_html_e( 'Ce site ne vous suit pas : aucun cookie de mesure d\'audience, aucun cookie publicitaire. Les seuls contenus qui déposent des cookies, le fil Facebook, la carte Google Maps et les vidéos YouTube, ne se chargent que si vous les acceptez.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ce que le site dépose sans vous demander', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Uniquement des cookies strictement nécessaires, qui ne demandent pas d\'accord (article 82 de la loi Informatique et Libertés) :', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><?php esc_html_e( 'les cookies de connexion de WordPress, pour les membres du bureau qui se connectent pour modifier le site ;', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'les cookies de sécurité de l\'extension Wordfence, qui protège le site contre les attaques.', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les contenus tiers, chargés avec votre accord', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Deux services extérieurs déposent leurs propres cookies quand ils s\'affichent. Ils restent masqués tant que vous ne les avez pas acceptés, dans la bannière qui s\'affiche à votre première visite :', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Facebook', 'bcs' ); ?></strong> : <?php esc_html_e( 'le fil des actualités du club (accueil, Vie du club).', 'bcs' ); ?> <a href="https://www.facebook.com/privacy/policy/"><?php esc_html_e( 'Politique de Meta', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Google Maps', 'bcs' ); ?></strong> : <?php esc_html_e( 'le plan d\'accès (page Contact).', 'bcs' ); ?> <a href="https://policies.google.com/privacy?hl=fr"><?php esc_html_e( 'Politique de Google', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'YouTube', 'bcs' ); ?></strong> : <?php esc_html_e( 'les vidéos sur le billard choisies par le club : leur vignette, puis le lecteur « youtube-nocookie » quand vous lancez une vidéo.', 'bcs' ); ?> <a href="https://policies.google.com/privacy?hl=fr"><?php esc_html_e( 'Politique de Google', 'bcs' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Votre choix, accord ou refus, est gardé dans votre navigateur (et non dans un cookie) pendant six mois, puis la question vous est reposée. Refuser est aussi simple qu\'accepter, et ne vous prive de rien : les liens « Suivre le club sur Facebook » et « Ouvrir le plan dans Google Maps » restent toujours disponibles.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Modifier vos choix', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"is-style-bcs-carte bcs-consentements","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-consentements">
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Vos choix pour ce site s\'affichent ici, avec un bouton pour les modifier ; le lien « Gérer les cookies », en bas de chaque page, fait de même. Si rien n\'apparaît, JavaScript est désactivé : aucun contenu tiers ne peut alors se charger, et il n\'y a rien à retirer.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'En savoir plus', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pour toute question, écrivez au club', 'bcs' ); ?> <a href="<?php echo esc_url( bcs_url( 'contact' ) ); ?>"><?php esc_html_e( 'par la page Contact', 'bcs' ); ?></a>. <?php esc_html_e( 'Vous pouvez aussi consulter les conseils de la CNIL sur les cookies', 'bcs' ); ?> (<a href="https://www.cnil.fr/fr/cookies-et-autres-traceurs">www.cnil.fr</a>).</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
