<?php
/**
 * Title: Compétitions : liens officiels
 * Slug: bcs/competitions-liens
 * Categories: bcs
 * Description: Classements officiels et pages d'informations sportives. Zone fixe.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"28px","bottom":"28px"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-1" style="padding-top:28px;padding-bottom:28px;margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"bcs-liens-officiels"} -->
<p class="bcs-liens-officiels"><?php esc_html_e( 'Classements officiels :', 'bcs' ); ?> <a href="https://www.ffbillard.com/"><?php esc_html_e( 'Fédération Française de Billard', 'bcs' ); ?></a>, <?php esc_html_e( 'Ligue de Normandie de Billard', 'bcs' ); ?> <mark class="bcs-a-confirmer"><?php esc_html_e( 'URL à confirmer', 'bcs' ); ?></mark></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bcs-liens-officiels"} -->
<p class="bcs-liens-officiels"><?php esc_html_e( 'Sur le site :', 'bcs' ); ?> <a href="<?php echo esc_url( bcs_url( 'calendriers' ) ); ?>"><?php esc_html_e( 'calendriers et informations sportives', 'bcs' ); ?></a>, <a href="<?php echo esc_url( bcs_url( 'archives' ) ); ?>"><?php esc_html_e( 'archives des saisons passées', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
