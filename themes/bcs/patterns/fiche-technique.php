<?php
/**
 * Title: Une fiche technique
 * Slug: bcs/fiche-technique
 * Categories: bcs
 * Description: Une nouvelle fiche à ajouter dans une liste de fiches techniques : schéma, numéro et date, titre, puis le lien vers le PDF (sélectionner « Ouvrir la fiche » et cliquer sur l'icône de lien).
 * Keywords: fiche, technique, PDF, formation
 * Post Types: page
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"<?php echo esc_attr_x( 'Fiche', 'nom de bloc', 'bcs' ); ?>"},"className":"is-style-bcs-carte bcs-fiche","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-bcs-carte bcs-fiche">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false},"className":"bcs-fiche-vignette"} -->
<figure class="wp-block-image size-full bcs-fiche-vignette"><img alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"placeholder":"<?php echo esc_attr__( 'Fiche 16 · parue le 1er octobre 2026', 'bcs' ); ?>","className":"bcs-fiche-repere","textColor":"accent-4","fontSize":"small"} -->
<p class="bcs-fiche-repere has-accent-4-color has-text-color has-small-font-size"></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"placeholder":"<?php echo esc_attr__( 'Titre de la fiche', 'bcs' ); ?>","fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-bcs-suite"} -->
<p class="is-style-bcs-suite"><?php esc_html_e( 'Ouvrir la fiche (PDF)', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
