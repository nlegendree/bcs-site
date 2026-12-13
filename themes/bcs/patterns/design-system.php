<?php
/**
 * Title: Design system du BCS
 * Slug: bcs/design-system
 * Categories: bcs
 * Description: Page de présentation du design system : couleurs, typographie, espacements, boutons, cartes, tableaux, photos, zones, pastilles et pages intérieures.
 * Keywords: design system, guide de style, couleurs
 * Inserter: no
 *
 * Fichier généré une fois, puis maintenu à la main : c'est un exemple de chaque élément du thème.
 * Les photos restent sur le site du club (aucune image n'est copiée dans le thème).
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-4","style":{"spacing":{"padding":{"top":"64px","bottom":"64px"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-4" style="padding-top:64px;padding-bottom:64px">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"120px","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-logo"} -->
<figure class="wp-block-image size-full is-resized bcs-logo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-bcs.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Logo du Billard Club Sottevillais', 'bcs' ); ?>" style="width:120px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Billard Club Sottevillais', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(44px, 6vw, 64px)"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(44px, 6vw, 64px)"><?php esc_html_e( 'Design system', 'bcs' ); ?></h1>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large","textColor":"gris-sur-sombre"} -->
<p class="bcs-mesure has-gris-sur-sombre-color has-text-color has-large-font-size"><?php esc_html_e( 'Un site de club contemporain : blanc, noir, un seul bleu, une typographie affirmée et de vraies photos. Le billard se lit dans les images et les textes, pas dans le décor. Tout est construit en blocs WordPress natifs : cette page est elle-même faite des blocs que les bénévoles utiliseront.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","textColor":"gris-sur-sombre"} -->
<p class="has-gris-sur-sombre-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( 'Page de présentation de la refonte, visible uniquement dans l\'aperçu. Les mentions <mark class="bcs-a-confirmer">[À CONFIRMER]</mark> sont à vérifier avec le club.', 'bcs' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '01 · Couleurs', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Noir, blanc, un bleu', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Le noir prolonge le fond du logo, le bleu vient de son cyan, assombri pour rester lisible. Aucune autre couleur décorative : les photos apportent le reste. Tous les couples texte et fond respectent le niveau AA d\'accessibilité.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"base","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-base-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Blanc · #FFFFFF', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fond principal des pages.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-5","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-accent-5-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Gris clair · #F3F5F7', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sections alternées, bandeaux de page.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"contrast","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-contrast-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Encre · #111318', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Texte, en-têtes de tableau, sections sombres (jamais en fin de page : le pied de page est noir). Contraste 18:1 sur blanc.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-3","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-accent-3-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Noir · #0A0A0B', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'En-tête, pied de page, voile du bandeau photo.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-accent-1-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Bleu BCS · #0B63CE', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Boutons, liens, chiffres clés. Texte blanc dessus : 5,7:1.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-2","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-accent-2-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Cyan logo · #7CCBFF', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Accent sur fond sombre uniquement (surtitres, page active).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-4","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-accent-4-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Gris texte · #4A5361', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Texte secondaire, 7,8:1 sur blanc. Traits : #DDE1E7.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"jaune","borderColor":"accent-6","style":{"border":{"width":"1px","radius":"12px"},"dimensions":{"minHeight":"96px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-jaune-background-color has-background" style="border-radius:12px;border-width:1px;min-height:96px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Jaune signal · #FFD84D', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Focus clavier uniquement, et repères « à confirmer ».', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Les couleurs déjà utilisées dans les pages actuelles du site (rouge vif, gris très foncé, grandes tailles de texte) continuent de s\'afficher telles quelles.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '02 · Typographie', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Manrope, une seule famille', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-bcs-carte","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Manrope · graisse 800 · titres', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"xxx-large","style":{"typography":{"fontWeight":"800","lineHeight":"1","letterSpacing":"-0.02em"}}} -->
<p class="has-xxx-large-font-size" style="font-weight:800;line-height:1;letter-spacing:-0.02em"><?php esc_html_e( 'Venez essayer', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"xx-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.05","letterSpacing":"-0.02em"}}} -->
<p class="has-xx-large-font-size" style="font-weight:800;line-height:1.05;letter-spacing:-0.02em"><?php esc_html_e( 'Tarifs et horaires', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.2","letterSpacing":"-0.02em"}}} -->
<p class="has-x-large-font-size" style="font-weight:800;line-height:1.2;letter-spacing:-0.02em"><?php esc_html_e( 'Votre première visite en 3 étapes', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Titre 1 : 38 à 76 px · Titre 2 : 30 à 48 px · Titre 3 : 22 à 24 px. Les tailles s\'adaptent à la largeur de l\'écran.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-bcs-carte","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Manrope · graisses 400, 600 et 700 · texte', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Chapeau de 19 à 22 px : poussez la porte, on vous prête une queue et on vous montre les bases.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Texte courant 18 px, interlignage 1,6. Des formes rondes et ouvertes, confortables pour un public de tout âge. Une seule famille, hébergée sur le site du club : rapide, et aucun appel à Google (RGPD).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Mention 15 px minimum, jamais en dessous.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Surtitre 14 px, capitales espacées', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '03 · Espacements et grille', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Une échelle simple, beaucoup d\'air', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","style":{"border":{"radius":"3px"},"dimensions":{"minHeight":"16px"},"layout":{"selfStretch":"fixed","flexSize":"8px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:3px;min-height:16px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '8 px · détail', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","style":{"border":{"radius":"3px"},"dimensions":{"minHeight":"16px"},"layout":{"selfStretch":"fixed","flexSize":"16px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:3px;min-height:16px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '16 px · entre boutons', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","style":{"border":{"radius":"3px"},"dimensions":{"minHeight":"16px"},"layout":{"selfStretch":"fixed","flexSize":"28px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:3px;min-height:16px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '28 px · gouttière des grilles, marge des cartes', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","style":{"border":{"radius":"3px"},"dimensions":{"minHeight":"16px"},"layout":{"selfStretch":"fixed","flexSize":"40px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:3px;min-height:16px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '40 px · entre les blocs d\'une section', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"backgroundColor":"accent-1","style":{"border":{"radius":"3px"},"dimensions":{"minHeight":"16px"},"layout":{"selfStretch":"fixed","flexSize":"104px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:3px;min-height:16px">
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '48 à 104 px · marges haute et basse des sections', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Largeur du texte : 760 px au plus, pour des lignes faciles à suivre. Grilles, tableaux et photos larges : 1180 px au plus. Colonnes égales par 2, 3 ou 4 (bloc Colonnes), qui passent les unes sous les autres sur mobile.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Arrondis : 12 px pour les cartes, tableaux et photos, 10 px pour les boutons et les champs. Cibles tactiles : 54 px de haut au moins, boutons sur toute la largeur sur mobile.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '04 · Boutons (bloc Boutons)', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Deux styles, un seul principal par écran', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Essai' ) ); ?>"><?php esc_html_e( 'Venir essayer', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/jouer-au-bcs/#tarifs' ) ); ?>"><?php esc_html_e( 'Voir les tarifs', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-bcs-bouton-facebook"} -->
<div class="wp-block-button is-style-bcs-bouton-facebook"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Suivre le club sur Facebook', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-bcs-bouton-google-maps"} -->
<div class="wp-block-button is-style-bcs-bouton-google-maps"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Ouvrir le plan dans Google Maps', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sur fond clair : plein bleu pour l\'action principale, contour pour la secondaire, et les boutons Facebook et Google Maps, avec le logo du service (styles « Facebook » et « Google Maps »).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-section-5","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"16px"},"border":{"radius":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-5" style="border-radius:12px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Essai' ) ); ?>"><?php esc_html_e( 'Venir essayer', 'bcs' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/jouer-au-bcs/#tarifs' ) ); ?>"><?php esc_html_e( 'Voir les tarifs', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sur fond sombre ou sur photo. Au survol, le bouton se soulève de 2 px. Au clavier, un anneau jaune de 3 px montre où l\'on est : essayez la touche Tab.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<?php echo bcs_reseaux(); // phpcs:ignore WordPress.Security.EscapeOutput -- parties échappées dans bcs_reseaux(). ?>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Réseaux du club (pied de page) : logos ronds de 54 px aux couleurs des marques, Facebook d\'abord (fonction bcs_reseaux()). Adresses : filtres bcs_facebook_url et bcs_instagram_url.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '05 · Cartes (style « Carte » du bloc Groupe)', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Sobres, avec un survol discret', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Bordure fine, fond blanc. Au survol, la bordure passe au bleu et la carte se soulève de 3 px. Les bénévoles choisissent simplement le style « Carte » : l\'effet est géré par le thème.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"bcs-carrousel-mobile"} -->
<div class="wp-block-columns bcs-carrousel-mobile">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Jouer en loisir', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Carte « porte d\'entrée » : un titre, deux lignes, un lien.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( home_url( '/jouer-au-bcs/#tarifs' ) ); ?>"><?php esc_html_e( 'Tarifs et horaires', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'On vous montre les bases', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Carte « étape » : un grand chiffre bleu, un titre, un texte.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/DSC_6103.jpg" alt="<?php esc_attr_e( 'Un joueur du club pose avec son diplôme dans la salle', 'bcs' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Prénom Nom', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Carte « personne » : portrait 4:5, nom, rôle.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Une carte qui se termine par un paragraphe de style « Lien de carte » devient entièrement cliquable. Dans une carte, tout lien est en gras. Le grand chiffre bleu est le style « Grand chiffre » du paragraphe. Carrousel sur mobile : une rangée de cartes (colonnes ou grille) de classe « bcs-carrousel-mobile » défile au doigt sur un téléphone, avec un point par carte dessous ; sur ordinateur, rien ne change. Le même carrousel sert aux vidéos (section 12) : sur ordinateur, des flèches de part et d\'autre des cartes et les points ; sur mobile, les points seulement.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"bcs-carte-photo"} -->
<figure class="wp-block-image size-full bcs-carte-photo"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-2-1.jpg" alt="<?php esc_attr_e( 'La salle du club et ses billards', 'bcs' ); ?>" style="aspect-ratio:2/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Carte avec photo', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list {"className":"is-style-bcs-coches"} -->
<ul class="wp-block-list is-style-bcs-coches">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Liste à coches (style « Coches » du bloc Liste)', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Pour les points forts d\'une offre ou d\'un équipement', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"is-style-section-4","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|rayon|carte"}}} -->
<div class="wp-block-column is-vertically-aligned-center is-style-section-4" style="border-radius:var(--wp--custom--rayon--carte);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:group {"className":"bcs-encart","style":{"border":{"radius":"var:custom|rayon|carte"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"4px"}},"backgroundColor":"accent-1","textColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group bcs-encart has-base-color has-accent-1-background-color has-text-color has-background" style="border-radius:var(--wp--custom--rayon--carte);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(44px, 6vw, 64px)","fontWeight":"800","lineHeight":"1","letterSpacing":"-0.02em"}}} -->
<p style="font-size:clamp(44px, 6vw, 64px);font-weight:800;letter-spacing:-0.02em;line-height:1"><?php esc_html_e( 'Gratuit', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-large","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'pour les moins de 18 ans', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Une image de classe « bcs-carte-photo » en tête de carte prend toute la largeur de la carte. Encart bleu (groupe de classe « bcs-encart ») : une information à faire ressortir sur une section sombre.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:columns {"className":"is-style-bcs-infos"} -->
<div class="wp-block-columns is-style-bcs-infos">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Adresse', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '123 rue Pierre-Jean de Béranger, 76300 Sotteville-lès-Rouen', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Voir l\'itinéraire', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Téléphone', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-large","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-x-large-font-size" style="font-weight:700"><a href="tel:+33964441397">09 64 44 13 97</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Horaires d\'ouverture', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tous les jours, de 14 h à 20 h', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Bandeau d\'infos pratiques : style « Bandeau d\'infos » du bloc Colonnes, avec des paragraphes de style « Étiquette ». Les cases passent les unes sous les autres sur mobile.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '06 · Tableaux (bloc Tableau)', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Lisibles d\'abord', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4"} -->
<p class="bcs-mesure has-accent-4-color has-text-color"><?php esc_html_e( 'En-tête encre, lignes aérées, chiffres alignés à droite (style « Chiffres à droite »), ligne survolée teintée. Sur mobile, le tableau défile dans son cadre.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:table {"hasFixedLayout":false,"className":"is-style-bcs-chiffres"} -->
<figure class="wp-block-table is-style-bcs-chiffres"><table><thead><tr><th><?php esc_html_e( 'Formule', 'bcs' ); ?></th><th><?php esc_html_e( 'Adultes', 'bcs' ); ?></th><th><?php esc_html_e( '15-21 ans', 'bcs' ); ?></th><th><?php esc_html_e( 'Moins de 15 ans', 'bcs' ); ?></th></tr></thead><tbody><tr><td><strong><?php esc_html_e( 'Adhésion club', 'bcs' ); ?></strong></td><td>26 €</td><td>26 €</td><td>26 €</td></tr><tr><td><strong><?php esc_html_e( 'Licence FFB', 'bcs' ); ?></strong></td><td>69 €</td><td>15 €</td><td>15 €</td></tr><tr><td><strong><?php esc_html_e( 'Forfait annuel illimité', 'bcs' ); ?></strong><small><?php esc_html_e( 'Remise de 5 % si réglé en 3 fois au plus', 'bcs' ); ?></small></td><td>252 €</td><td>108 €</td><td>58 €</td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'Extrait des tarifs actuels du club (page « Les tarifs »).', 'bcs' ); ?></figcaption></figure>
<!-- /wp:table -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '07 · Photos', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'De vraies photos du club, harmonisées', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/DSC_6091.jpg" alt="<?php esc_attr_e( 'Des membres du club assis dans la salle, entre les billards', 'bcs' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Paysage 4:3 : salle, événements.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/10/DSC_6117.jpg" alt="<?php esc_attr_e( 'Des membres du club autour du buffet, dans la salle', 'bcs' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Portrait 4:5 : bureau, formateurs.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Quatre règles, appliquées par le thème :', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Formats conseillés : 4:3, 4:5 ou 16:9 (réglage « Proportions » du bloc Image, recadrage automatique). Toutes les vignettes ont la même forme.', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Filtre très léger (saturation 90 %, contraste +3 %) pour rapprocher des photos prises au téléphone sous des éclairages différents.', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Arrondi de 12 px, aucun cadre ni effet.', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Un clic (ou un toucher) agrandit la photo en plein écran (réglage « Agrandir au clic » du bloc Image, actif partout). Exceptions : logos, et photos des cartes cliquables, qui ouvrent leur page.', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Bandeau d\'accueil :</strong> une seule photo de la salle en plein cadre (bloc Bannière), assombrie par un voile noir pour la lisibilité. Image fixe, pas d\'animation ni de vidéo.', 'bcs' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-5","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-5" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '08 · D\'où vient le contenu', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Trois types de zones', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Ce qui bouge en cours de saison vient de l\'agenda du club, des fiches Résultat ou de Facebook. Les pages, elles, ne changent qu\'une ou deux fois par an.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Fixe', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'En-tête, pied de page, bandeaux et compositions du thème. Jamais modifié par les bénévoles.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sur les maquettes : pointillés bleus.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Éditable', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Blocs WordPress natifs (Titre, Paragraphe, Colonnes, Tableau, Image, Galerie, Boutons, Détails). Retouché une fois par an : tarifs, horaires, bureau, formation.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sur les maquettes : trait jaune, avec le nom du bloc.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Auto', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dates de l\'agenda et fiches Résultat (extension BCS Core), fil Facebook. Rien à mettre en page.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Sur les maquettes : double trait magenta.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><thead><tr><th><?php esc_html_e( 'Page', 'bcs' ); ?></th><th><?php esc_html_e( 'Contenu qui bouge', 'bcs' ); ?></th><th><?php esc_html_e( 'Source', 'bcs' ); ?></th></tr></thead><tbody><tr><td><strong><?php esc_html_e( 'Accueil', 'bcs' ); ?></strong></td><td><?php esc_html_e( '3 prochaines dates, dernières nouvelles, derniers résultats', 'bcs' ); ?></td><td><?php esc_html_e( 'Agenda du club, Facebook, fiches Résultat', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Jouer au BCS', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Aucun (tarifs et horaires : une fois par an)', 'bcs' ); ?></td><td><?php esc_html_e( 'WordPress', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Formation', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Prochaines séances', 'bcs' ); ?></td><td><?php esc_html_e( 'Agenda du club, type Formation', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Compétitions', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Calendrier, résultats des joueurs et des équipes', 'bcs' ); ?></td><td><?php esc_html_e( 'Agenda du club, fiches Résultat', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Le club', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Aucun (bureau : une fois par an)', 'bcs' ); ?></td><td><?php esc_html_e( 'WordPress', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Vie du club', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Actualités, rendez-vous du club', 'bcs' ); ?></td><td><?php esc_html_e( 'Facebook, agenda du club (type Vie du club)', 'bcs' ); ?></td></tr><tr><td><strong><?php esc_html_e( 'Contact', 'bcs' ); ?></strong></td><td><?php esc_html_e( 'Aucun', 'bcs' ); ?></td><td><?php esc_html_e( 'WordPress', 'bcs' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '09 · Pastilles et badges', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Une catégorie toujours écrite en toutes lettres', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4"} -->
<p class="bcs-mesure has-accent-4-color has-text-color"><?php esc_html_e( 'Utilisés par l\'agenda et les résultats. Le carré de couleur n\'est qu\'un renfort : la catégorie est toujours écrite, pour ne jamais dépendre de la couleur seule.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Catégories de l\'agenda', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-pastille bcs-pastille--formation"} -->
<p class="bcs-pastille bcs-pastille--formation"><?php esc_html_e( 'Formation', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-pastille"} -->
<p class="bcs-pastille"><?php esc_html_e( 'Équipe', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-pastille bcs-pastille--individuel"} -->
<p class="bcs-pastille bcs-pastille--individuel"><?php esc_html_e( 'Individuel', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-pastille bcs-pastille--vie"} -->
<p class="bcs-pastille bcs-pastille--vie"><?php esc_html_e( 'Vie du club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Carré cyan : formation. Carré bleu : équipe. Carré encre : individuel. Carré blanc : vie du club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-pastille bcs-pastille--active"} -->
<p class="bcs-pastille bcs-pastille--active"><?php esc_html_e( 'Tout l\'agenda', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-pastille"} -->
<p class="bcs-pastille"><?php esc_html_e( 'Équipe', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Filtre sélectionné : pastille pleine.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Niveaux et résultats', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-niveau"} -->
<p class="bcs-niveau">R4</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-niveau"} -->
<p class="bcs-niveau">D1</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-niveau"} -->
<p class="bcs-niveau">N3</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-etat bcs-etat--victoire"} -->
<p class="bcs-etat bcs-etat--victoire"><?php esc_html_e( 'Victoire', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-etat"} -->
<p class="bcs-etat"><?php esc_html_e( 'Nul', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-etat bcs-etat--defaite"} -->
<p class="bcs-etat bcs-etat--defaite"><?php esc_html_e( 'Défaite', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Victoire : plein bleu. Nul : contour. Défaite : gris. L\'état est toujours écrit en toutes lettres.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:html -->
<span class="bcs-distinction"><svg class="bcs-icone" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg><?php esc_html_e( 'Champion de Normandie', 'bcs' ); ?></span>
<!-- /wp:html -->
<!-- wp:html -->
<p class="bcs-joueur__nom">Jean Exemple <span class="bcs-pastille bcs-pastille--individuel">Libre</span> <span class="bcs-joueur__etoile" title="<?php esc_attr_e( 'Belle performance', 'bcs' ); ?>"><svg class="bcs-icone" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Belle performance', 'bcs' ); ?></span></span></p>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Distinction (coupe) et belle performance (étoile jaune à côté du mode de jeu, en haut à droite de la carte sur mobile) : posées automatiquement par les fiches résultats.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<nav class="bcs-fil" aria-label="<?php esc_attr_e( 'Exemple de fil d’Ariane', 'bcs' ); ?>"><ol><li><a href="#"><?php esc_html_e( 'Accueil', 'bcs' ); ?></a></li><li><a href="#"><?php esc_html_e( 'Compétitions', 'bcs' ); ?></a></li><li><a href="#"><?php esc_html_e( 'Résultats', 'bcs' ); ?></a></li></ol></nav>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fil d’Ariane : discret, au-dessus du titre ; sur mobile, un seul lien de retour (« ‹ Résultats »).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bcs-rencontres"><article class="bcs-rencontre bcs-rencontre--victoire"><p class="bcs-rencontre__score"><span class="bcs-rencontre__cote bcs-rencontre__cote--bcs"><span class="bcs-rencontre__club">BCS</span><b class="bcs-rencontre__points">20</b></span><span class="bcs-rencontre__tiret" aria-hidden="true">–</span><span class="screen-reader-text"> <?php esc_html_e( 'à', 'bcs' ); ?> </span><span class="bcs-rencontre__cote"><b class="bcs-rencontre__points">16</b><span class="bcs-rencontre__club">La Saussaye</span></span></p><p class="bcs-rencontre__issue"><span class="bcs-etat bcs-etat--victoire"><?php esc_html_e( 'Victoire', 'bcs' ); ?></span></p><ul class="bcs-manches"><li><span class="bcs-manches__nom"><?php esc_html_e( 'Aller', 'bcs' ); ?></span><span class="bcs-manches__score"><b>12</b><span aria-hidden="true"> – </span><span class="screen-reader-text"> <?php esc_html_e( 'à', 'bcs' ); ?> </span><b>6</b></span><span class="bcs-etat bcs-etat--victoire"><?php esc_html_e( 'Victoire', 'bcs' ); ?></span></li><li><span class="bcs-manches__nom"><?php esc_html_e( 'Retour', 'bcs' ); ?></span><span class="bcs-manches__score"><b>8</b><span aria-hidden="true"> – </span><span class="screen-reader-text"> <?php esc_html_e( 'à', 'bcs' ); ?> </span><b>10</b></span><span class="bcs-etat bcs-etat--defaite"><?php esc_html_e( 'Défaite', 'bcs' ); ?></span></li></ul></article></div>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Score d’une rencontre par équipes : une carte blanche par club rencontré (l’une sous l’autre, centrées dans la page), le tiret au centre exact de la carte et l’issue dessous ; matchs aller et retour en bas.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:bcs/resultats-filtres /-->
<!-- wp:html -->
<div class="bcs-barre-filtre"><button type="button" class="bcs-barre-filtre__bouton" popovertarget="bcs-filtres" aria-haspopup="dialog"><?php esc_html_e( 'Filtrer', 'bcs' ); ?></button></div>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Listes déroulantes du thème (filtres des résultats, formulaire de contact). Sur mobile, les filtres des résultats et de l’agenda s’ouvrent depuis le bas de l’écran par la barre « Filtrer », collée en bas de l’écran tant que la liste est visible, et qui disparaît avec elle ; on referme le panneau par la croix, en touchant à côté, ou en le tirant vers le bas par sa poignée.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<form class="bcs-exemple-filtres" action="#"><fieldset class="bcs-agenda__genres"><legend class="screen-reader-text"><?php esc_html_e( 'Type de date', 'bcs' ); ?></legend><ul><li><label class="bcs-filtre bcs-pastille"><input type="radio" name="exemple-genre" value="" checked> <?php esc_html_e( 'Tout', 'bcs' ); ?></label></li><li><label class="bcs-filtre bcs-pastille bcs-pastille--formation"><input type="radio" name="exemple-genre" value="formation"> <?php esc_html_e( 'Formation', 'bcs' ); ?></label></li><li><label class="bcs-filtre bcs-pastille bcs-pastille--equipe"><input type="radio" name="exemple-genre" value="equipe"> <?php esc_html_e( 'Équipe', 'bcs' ); ?></label></li><li><label class="bcs-filtre bcs-pastille bcs-pastille--individuel"><input type="radio" name="exemple-genre" value="individuel"> <?php esc_html_e( 'Individuel', 'bcs' ); ?></label></li></ul></fieldset><p class="bcs-filtres__actions"><button type="submit" class="wp-element-button"><?php esc_html_e( 'Afficher', 'bcs' ); ?></button></p></form>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Pastilles de filtre (agenda) : un choix parmi plusieurs, qui s’allume en sombre ; la page ne change qu’au bouton « Afficher ».', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="bcs-galerie-saisons"><li><a class="bcs-galerie-saisons__carte" href="#"><span class="bcs-galerie-saisons__etiquette"><?php esc_html_e( 'Saison en cours', 'bcs' ); ?></span><span class="bcs-galerie-saisons__saison"><?php esc_html_e( 'Saison 2026/2027', 'bcs' ); ?></span><span class="bcs-galerie-saisons__nombre"><?php esc_html_e( '24 résultats', 'bcs' ); ?></span><span class="bcs-galerie-saisons__suite"><?php esc_html_e( 'Voir les résultats', 'bcs' ); ?> <span aria-hidden="true">→</span></span></a></li><li><a class="bcs-galerie-saisons__carte" href="#"><span class="bcs-galerie-saisons__saison"><?php esc_html_e( 'Saison 2025/2026', 'bcs' ); ?></span><span class="bcs-galerie-saisons__nombre"><?php esc_html_e( '61 résultats', 'bcs' ); ?></span><span class="bcs-galerie-saisons__suite"><?php esc_html_e( 'Voir les résultats', 'bcs' ); ?> <span aria-hidden="true">→</span></span></a></li></ul>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Galerie des saisons (archives des compétitions, bloc « Résultats : toutes les saisons ») : une carte par saison, cliquable en entier. Les archives des animations sont une galerie de comptes rendus, douze par page.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bcs-poules-joueurs"><section class="bcs-poule-joueurs"><h3 class="bcs-poule-joueurs__titre"><?php esc_html_e( 'Poule A', 'bcs' ); ?></h3><p class="bcs-poule-joueurs__infos"><?php esc_html_e( 'Fécamp · 5 joueurs', 'bcs' ); ?></p><ol class="bcs-joueurs bcs-joueurs--poule" style="--bcs-colonnes:0"><li class="bcs-joueur"><p class="bcs-joueur__place"><?php esc_html_e( '1er de poule', 'bcs' ); ?></p><div class="bcs-joueur__qui"><p class="bcs-joueur__nom">Jean Exemple</p><p class="bcs-bilan"><span class="bcs-etat bcs-etat--victoire"><?php esc_html_e( '4 victoires', 'bcs' ); ?></span></p></div></li><li class="bcs-joueur"><p class="bcs-joueur__place"><?php esc_html_e( '3e de poule', 'bcs' ); ?></p><div class="bcs-joueur__qui"><p class="bcs-joueur__nom">Marie Exemple</p></div></li></ol></section><section class="bcs-poule-joueurs"><h3 class="bcs-poule-joueurs__titre"><?php esc_html_e( 'Poule B', 'bcs' ); ?></h3><p class="bcs-poule-joueurs__infos"><?php esc_html_e( 'Rouen · 6 joueurs', 'bcs' ); ?></p><ol class="bcs-joueurs bcs-joueurs--poule" style="--bcs-colonnes:0"><li class="bcs-joueur"><p class="bcs-joueur__place"><?php esc_html_e( '2e de poule', 'bcs' ); ?></p><div class="bcs-joueur__qui"><p class="bcs-joueur__nom">Paul Exemple</p></div></li></ol></section></div>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Joueurs répartis dans plusieurs poules : un tableau par poule (lieu et nombre de joueurs), côte à côte sur ordinateur, l’un sous l’autre sur mobile.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<nav class="bcs-saisons" aria-label="<?php esc_attr_e( 'Exemple de saisons voisines', 'bcs' ); ?>"><a class="bcs-saisons__lien bcs-saisons__lien--avant" href="#"><span aria-hidden="true">←</span> <?php esc_html_e( 'Saison 2025/2026', 'bcs' ); ?></a><a class="bcs-saisons__lien bcs-saisons__lien--apres" href="#"><?php esc_html_e( 'Saison 2027/2028', 'bcs' ); ?> <span aria-hidden="true">→</span></a></nav>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Résultats : une saison à la fois, la saison en cours d’abord ; en bas de la liste, la saison précédente et la suivante, qui gardent les autres filtres.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bcs-resultats__tete"><p class="bcs-resultats__saison has-x-large-font-size" style="font-weight:800"><?php esc_html_e( 'Saison 2025/2026', 'bcs' ); ?></p><p class="bcs-resultats__nombre"><?php esc_html_e( '64 dates', 'bcs' ); ?></p><p class="bcs-saisons bcs-saisons--retour"><a class="bcs-saisons__lien bcs-saisons__lien--retour" href="#"><span aria-hidden="true">↻</span> <?php esc_html_e( 'Revenir à la saison en cours', 'bcs' ); ?></a></p></div>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Agenda et résultats d’une autre saison : un seul lien en haut, à droite du titre (dessous sur mobile), pour revenir à la saison en cours ; une saison précise se choisit dans les filtres. L’agenda montre toute la saison (septembre à août) et s’ouvre sur le mois en cours ; une ligne qui a un résultat ou un compte rendu y mène, en entier.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:bcs/agenda-abonnement /-->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Bouton « S’abonner à l’agenda », partout où l’agenda s’affiche (bandeau de la page Agenda, prochaines dates de l’accueil et des rubriques) : il ouvre une fenêtre, qui monte du bas de l’écran sur téléphone. On y choisit ses dates dans des listes à cocher (la vie du club toujours ; ses groupes de formation et les stages, ses équipes, ses catégories), puis son application : le flux /agenda.ics met les dates dans l’agenda du téléphone et les tient à jour. La page derrière la fenêtre ne défile pas ; sur téléphone, on la referme aussi en la tirant vers le bas.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bcs-exemple-choix" style="max-width:480px"><details class="bcs-choix-multiple" open><summary class="bcs-choix-multiple__champ"><span class="bcs-choix-multiple__nom"><?php esc_html_e( 'Compétitions individuelles', 'bcs' ); ?></span><span class="bcs-choix-multiple__valeur" data-bcs-tout="<?php esc_attr_e( 'Toutes les catégories', 'bcs' ); ?>" data-bcs-rien="<?php esc_attr_e( 'Aucune', 'bcs' ); ?>"><?php esc_html_e( 'Toutes les catégories', 'bcs' ); ?></span></summary><div class="bcs-choix-multiple__choix"><label class="bcs-choix-multiple__case bcs-choix-multiple__case--tout"><input type="checkbox" checked data-bcs-tout><span><?php esc_html_e( 'Tout', 'bcs' ); ?></span></label><ul><li class="bcs-choix-multiple__groupe"><label class="bcs-choix-multiple__case bcs-choix-multiple__case--groupe"><input type="checkbox" checked data-bcs-groupe value="libre" data-bcs-libelle="Libre"><span>Libre <span class="bcs-choix-multiple__aide"><?php esc_html_e( '(tout)', 'bcs' ); ?></span></span></label><ul><li><label class="bcs-choix-multiple__case"><input type="checkbox" checked name="exemple" value="libre-n3" data-bcs-libelle="Libre N3"><span>N3</span></label></li><li><label class="bcs-choix-multiple__case"><input type="checkbox" checked name="exemple" value="libre-r4" data-bcs-libelle="Libre R4"><span>R4</span></label></li></ul></li><li><label class="bcs-choix-multiple__case"><input type="checkbox" checked name="exemple" value="4-billes-r1" data-bcs-libelle="4 Billes R1"><span>4 Billes R1</span></label></li><li><label class="bcs-choix-multiple__case"><input type="checkbox" checked name="exemple" value="5-quilles-n1" data-bcs-libelle="5 Quilles N1"><span>5 Quilles N1</span></label></li></ul></div></details></div>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Liste à cocher : le champ des listes déroulantes, qui se déplie sur des cases à cocher (plusieurs choix). « Tout » en tête ; un groupe (une discipline, une famille d’équipes) se coche d’un coup, et se montre à moitié coché quand une partie seulement l’est. Le champ résume les choix (« Toutes les catégories », « Libre R4, 5 Quilles N1 », « Aucune ») ; une longue liste défile à l’intérieur. Essayez : décochez Libre N3.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<nav class="bcs-pagination" aria-label="<?php esc_attr_e( 'Exemple de pagination', 'bcs' ); ?>"><span aria-current="page" class="page-numbers current">1</span><a class="page-numbers" href="#">2</a><a class="page-numbers" href="#">3</a><span class="page-numbers dots">…</span><a class="page-numbers" href="#">16</a><a class="wp-block-query-pagination-next" href="#"><?php esc_html_e( 'Suivant', 'bcs' ); ?> <span aria-hidden="true">→</span></a></nav>
<!-- /wp:html -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Pagination des autres listes (recherche, archives) : numéros sans cadre, page courante en encre, « Précédent » et « Suivant » en boutons.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-vide"} -->
<p class="bcs-vide"><?php esc_html_e( 'Aucune date à venir pour le moment.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'État vide d\'une liste automatique : un message clair plutôt qu\'un trou.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '10 · Pages intérieures', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Un bandeau, puis des sections', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Chaque page commence par le même bandeau, rempli tout seul : la rubrique, le titre de la page et son extrait (champ « Extrait » de l\'éditeur). Viennent ensuite les sections de la page, faites des blocs ci-dessous.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-section-1 bcs-page-bandeau","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"14px"},"border":{"radius":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-1 bcs-page-bandeau" style="border-radius:12px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Rubrique', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"bcs-page-titre","fontSize":"xx-large"} -->
<h2 class="wp-block-heading bcs-page-titre has-xx-large-font-size"><?php esc_html_e( 'Titre de la page', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","fontSize":"large"} -->
<p class="bcs-mesure has-large-font-size"><?php esc_html_e( 'Chapeau : l\'extrait de la page, en une ou deux phrases.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Questions fréquentes (bloc Détails)', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'Faut-il savoir jouer ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Non : le club accueille les débutants.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Peut-on venir à deux ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Oui, et vous partagez le temps de jeu.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Toute la ligne est cliquable, la flèche bleue pivote à l\'ouverture. Sur ordinateur, ouvrir une question referme les autres ; sur téléphone, chacune reste ouverte.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Frise (groupes de classe « bcs-jalon »)', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '1973', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Création du club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-jalon","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-jalon">
<!-- wp:paragraph {"className":"bcs-jalon-annee"} -->
<p class="bcs-jalon-annee"><?php esc_html_e( '1993', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Installation dans la salle actuelle', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Une date en bleu sous un filet noir, puis une ligne de texte.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Débutants', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-horaire"} -->
<p class="bcs-horaire"><?php esc_html_e( '18h à 19h', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Carte « niveau » : l\'horaire en gros chiffres bleus (classe « bcs-horaire »).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte bcs-membre"} -->
<div class="wp-block-column is-style-bcs-carte bcs-membre">
<!-- wp:image {"aspectRatio":"3/4","scale":"cover","width":"120px","sizeSlug":"full","linkDestination":"none","className":"bcs-portrait"} -->
<figure class="wp-block-image size-full is-resized bcs-portrait"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/Pierrel-B.jpg" alt="" style="aspect-ratio:3/4;object-fit:cover;width:120px"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Bruno Pierrel</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Carte « membre du bureau » : petit portrait, nom, rôle.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:group {"className":"bcs-photo-vide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-photo-vide">
<!-- wp:paragraph -->
<p><mark class="bcs-a-confirmer"><?php esc_html_e( 'Photo à fournir', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Photo à fournir', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Emplacement d\'une photo pas encore fournie par le club, au format 4:3.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns {"className":"bcs-equipe-formation","style":{"spacing":{"blockGap":{"left":"56px"}}}} -->
<div class="wp-block-columns bcs-equipe-formation">
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"bcs-photo-legendee"} -->
<figure class="wp-block-image size-large bcs-photo-legendee"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/Pierrel-B.jpg" alt="" style="aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Prénom Nom', 'bcs' ); ?></figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"bcs-encadrants","layout":{"type":"default"}} -->
<div class="wp-block-group bcs-encadrants">
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Rôle', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Une ou deux lignes sur la personne ou le groupe.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( 'Autre rôle', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Photo légendée à gauche (nom sous la photo), rôles à droite : étiquette puis texte (page Formation, « L\'équipe de formation »).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:shortcode -->
[contact-form-7 id="12353" title="Formulaire de contact"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Formulaire de contact', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Celui de l\'extension Contact Form 7, mis aux couleurs du thème : champs de 54 px, libellés au-dessus, liste déroulante avec un chevron dessiné, bouton bleu.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Un astérisque rouge marque les champs obligatoires, rappelé par « * obligatoire » en bas du formulaire. Envoyez-le vide pour voir les messages d\'erreur : en français, sous chaque champ, avec un pictogramme, puis un message général en rouge (en vert une fois le message parti).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Si l\'extension manque, un message invite à appeler le club.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '11 · Liens et repères', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Partenaires, recherche, page introuvable', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les logos des partenaires mènent à leur site officiel ; la recherche et la page 404 aident à retrouver son chemin.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-ffb' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><a href="https://www.ffbillard.com/"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt="<?php esc_attr_e( 'Fédération Française de Billard (site officiel)', 'bcs' ); ?>"/></a></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><a href="https://www.ffbillard.com/"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-ligue-normandie' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><a href="https://billardnormandie.fr/"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt="<?php esc_attr_e( 'Ligue de Normandie de Billard (site officiel)', 'bcs' ); ?>"/></a></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><a href="https://billardnormandie.fr/"><?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-partenaire","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group bcs-partenaire">
<?php $bcs_logo = bcs_photo_url( 'logo-kozoom' ); if ( $bcs_logo ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bcs-partenaire-logo"} -->
<figure class="wp-block-image size-full bcs-partenaire-logo"><a href="https://www.kozoom.com/"><img src="<?php echo esc_url( $bcs_logo ); ?>" alt="<?php esc_attr_e( 'Kozoom (site officiel)', 'bcs' ); ?>"/></a></figure>
<!-- /wp:image -->
<?php else : ?>
<!-- wp:paragraph -->
<p><a href="https://www.kozoom.com/"><?php esc_html_e( 'Kozoom', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Vignette de partenaire : logo entier sur fond blanc, relié au site officiel ; la bordure passe au bleu au survol. Logos téléversés dans la médiathèque sous leur nom (logo-ffb, logo-ligue-normandie, logo-kozoom).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Rechercher sur le site', 'bcs' ); ?>","buttonText":"<?php echo esc_attr__( 'Rechercher', 'bcs' ); ?>","className":"bcs-recherche"} /-->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Recherche : champ et bouton de 54 px, sur la page 404 et la page des résultats de recherche. Les listes (archives, recherche) se parcourent avec des numéros de page de 48 px.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:columns {"className":"is-style-section-5 bcs-ds-404","style":{"spacing":{"padding":{"top":"32px","bottom":"32px","left":"32px","right":"32px"}}}} -->
<div class="wp-block-columns is-style-section-5 bcs-ds-404" style="padding-top:32px;padding-right:32px;padding-bottom:32px;padding-left:32px">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"bcs-404-ds","layout":{"type":"default"}} -->
<div class="wp-block-group bcs-404-ds">
<!-- wp:html -->
<div class="bcs-404-billard" aria-hidden="true"><svg viewBox="0 0 480 340" focusable="false" xmlns="http://www.w3.org/2000/svg">
<rect class="bcs-404-cadre" x="0" y="0" width="480" height="290" rx="26"/>
<rect class="bcs-404-tapis" x="24" y="24" width="432" height="242" rx="6"/>
<g class="bcs-404-mouches"><circle cx="78" cy="12" r="2.5"/><circle cx="78" cy="278" r="2.5"/><circle cx="132" cy="12" r="2.5"/><circle cx="132" cy="278" r="2.5"/><circle cx="186" cy="12" r="2.5"/><circle cx="186" cy="278" r="2.5"/><circle cx="240" cy="12" r="2.5"/><circle cx="240" cy="278" r="2.5"/><circle cx="294" cy="12" r="2.5"/><circle cx="294" cy="278" r="2.5"/><circle cx="348" cy="12" r="2.5"/><circle cx="348" cy="278" r="2.5"/><circle cx="402" cy="12" r="2.5"/><circle cx="402" cy="278" r="2.5"/><circle cx="12" cy="84.5" r="2.5"/><circle cx="468" cy="84.5" r="2.5"/><circle cx="12" cy="145" r="2.5"/><circle cx="468" cy="145" r="2.5"/><circle cx="12" cy="205.5" r="2.5"/><circle cx="468" cy="205.5" r="2.5"/></g>
<circle class="bcs-404-mouche-centrale" cx="240" cy="145" r="3"/>
<path class="bcs-404-trajet" pathLength="1" d="M108 248 L188.8 207.6 L252 250 L440 124 L315 40 L272 182"/>
<line class="bcs-404-queue" x1="88" y1="258" x2="2" y2="301"/>
<circle class="bcs-404-choc bcs-404-choc-jaune" cx="208" cy="182" r="16"/><circle class="bcs-404-choc bcs-404-choc-rouge" cx="240" cy="182" r="16"/>
<g class="bcs-404-bille bcs-404-bille-jaune"><circle cx="208" cy="182" r="16"/><text x="208" y="187.5">4</text></g>
<g class="bcs-404-bille bcs-404-bille-rouge"><circle cx="240" cy="182" r="16"/><text x="240" y="187.5">0</text></g>
<g class="bcs-404-bille bcs-404-bille-blanche"><circle cx="0" cy="0" r="16"/><text x="0" y="5.5">4</text></g>
</svg></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Page introuvable (404)', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '« Fausse queue ! » : un billard vu du dessus, la blanche touche la jaune, fait trois bandes et vient toucher la rouge : les trois billes alignées écrivent « 404 ». L\'animation se joue une fois, et pas du tout si l\'appareil demande moins de mouvement.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Sous le titre : retour à l\'accueil, contact, recherche, puis les six rubriques.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '12 · Articles, tuiles et contenus tiers', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Lire, cliquer, choisir', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Les pages d\'histoire se lisent comme un article. Les tuiles qui mènent quelque part sont cliquables en entier. Les contenus de Facebook et de Google ne se chargent qu\'avec l\'accord de l\'internaute.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-chapeau","fontSize":"x-large"} -->
<p class="bcs-chapeau has-x-large-font-size"><?php esc_html_e( 'Chapeau d\'article : la première phrase, en grand (classe « bcs-chapeau »).', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">1973</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Création du club', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">180 m²</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'de salle', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:pullquote {"className":"bcs-citation"} -->
<figure class="wp-block-pullquote bcs-citation"><blockquote><p><?php esc_html_e( 'On se serait cru dans un authentique pub anglais.', 'bcs' ); ?></p><cite><?php esc_html_e( 'Citation (classe « bcs-citation »)', 'bcs' ); ?></cite></blockquote></figure>
<!-- /wp:pullquote -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-bcs-carte bcs-carte-recit","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-carte-recit">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-full"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/03/Ph-080-1024x576.jpg" alt="<?php esc_attr_e( 'Une partie de billard pendant la soirée 5 Quilles', 'bcs' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php esc_html_e( '20 février 2026', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Soirée 5 Quilles', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Carte de compte rendu : toute la tuile est cliquable, pas seulement son lien.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="<?php echo esc_url( home_url( '/?page_id=16453' ) ); ?>"><?php esc_html_e( 'Lire le compte rendu', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"bcs-carte-google","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-carte-google">
<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Le club sur la carte', 'bcs' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-consentement-texte","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-consentement-texte has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'La carte s\'affiche ici si vous acceptez les cookies de Google Maps.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-bcs-bouton-google-maps"} -->
<div class="wp-block-button is-style-bcs-bouton-google-maps"><a class="wp-block-button__link wp-element-button" href="https://www.google.com/maps/search/?api=1&amp;query=123%20rue%20Pierre-Jean%20de%20B%C3%A9ranger%2C%2076300%20Sotteville-l%C3%A8s-Rouen"><?php esc_html_e( 'Ouvrir le plan dans Google Maps', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Contenu tiers (classes « bcs-carte-google » et « bcs-facebook ») : il ne se charge qu\'une fois les cookies du service acceptés. Sinon, le bloc garde son explication, le lien « Gérer les cookies » et le lien vers le service.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Bannière de cookies : en bas de l\'écran à la première visite, « Tout refuser » et « Tout accepter » de même poids, « Personnaliser » pour choisir service par service avec des interrupteurs. Le choix est gardé six mois ; le lien « Gérer les cookies » du pied de page la rouvre.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a class="bcs-gerer-cookies" href="#"><?php esc_html_e( 'Ouvrir la bannière de cookies', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:group {"className":"is-style-bcs-carte bcs-fiche","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-fiche">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-fiche-vignette"} -->
<figure class="wp-block-image size-full bcs-fiche-vignette"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2014/11/th_5q15.gif" alt="<?php esc_attr_e( 'Schéma de la fiche « La grande Garuffa »', 'bcs' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"bcs-fiche-repere","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-fiche-repere has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Fiche 15 · parue le 27 avril 2004', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'La grande Garuffa', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Bricole par 2 bandes avant avec effet retenu', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><a href="https://www.billard-club-sottevillais.com/wp-content/uploads/2011/10/15-Bricolepar2bandesavantaveceffetretenu-LaGrandeGaruffa.pdf"><?php esc_html_e( 'Ouvrir la fiche', 'bcs' ); ?><span class="bcs-pour-lecteur"> <?php esc_html_e( '« La grande Garuffa »', 'bcs' ); ?></span> <?php esc_html_e( '(PDF)', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Fiche technique', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pages des fiches (5 quilles, 3 bandes...) : le schéma, le numéro et la date, le titre, puis « Ouvrir la fiche (PDF) ». Toute la carte ouvre la fiche ; deux par ligne sur ordinateur, une sur téléphone.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<?php echo bcs_composition( 'bcs/videos' ); // phpcs:ignore WordPress.Security.EscapeOutput -- composition du thème. ?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( '13 · Pour tout le monde', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Accessible et rapide, par construction', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Le public du club est souvent senior : le thème le prend en compte partout, sans réglage à faire.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Lisible', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Texte de 18 px, mentions de 15 px au plus petit, contrastes au niveau AA ou mieux.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Facile à toucher', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Boutons et liens de 54 px de haut au moins, boutons sur toute la largeur sur mobile.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Utilisable au clavier', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Anneau jaune bien visible sur l\'élément actif, ordre de lecture logique.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Calme', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Animations discrètes, coupées pour les personnes qui ont demandé moins de mouvement à leur appareil.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Respectueux', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Polices hébergées sur le site, aucun appel à Google. Le fil Facebook et la carte Google Maps ne se chargent qu\'avec l\'accord de l\'internaute.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-bcs-carte","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Durable', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Blocs WordPress natifs, sans constructeur de pages : le contenu survit aux mises à jour et aux changements de thème.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
