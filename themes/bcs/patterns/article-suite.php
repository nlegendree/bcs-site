<?php
/**
 * Title: Bas d'un article
 * Slug: bcs/article-suite
 * Categories: bcs
 * Description: Bas d'un article de blog : article précédent et article suivant. Zone fixe.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"nav","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1 bcs-article-suite","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"32px","bottom":"32px"}}},"layout":{"type":"constrained"}} -->
<nav class="wp-block-group alignfull is-style-section-1 bcs-article-suite" style="padding-top:32px;padding-bottom:32px;margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr__( 'Article précédent', 'bcs' ); ?>","showTitle":true,"arrow":"arrow"} /-->
<!-- wp:post-navigation-link {"label":"<?php echo esc_attr__( 'Article suivant', 'bcs' ); ?>","showTitle":true,"arrow":"arrow"} /-->
</div>
<!-- /wp:group -->
</nav>
<!-- /wp:group -->
