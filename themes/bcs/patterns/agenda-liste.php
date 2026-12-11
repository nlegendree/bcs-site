<?php
/**
 * Title: Agenda : toutes les dates
 * Slug: bcs/agenda-liste
 * Categories: bcs
 * Description: Agenda complet du club (formation, compétitions, vie du club), filtrable par type, rangé par mois, sous le bandeau bcs/agenda-bandeau, puis l'abonnement à l'agenda (flux /agenda.ics). Zone automatique, alimentée par le menu Agenda de l'administration.
 * Inserter: no
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","lock":{"move":true,"remove":true},"align":"full","className":"bcs-section-agenda","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bcs-section-agenda" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:bcs/agenda {"filtres":true,"mois":true,"saisons":true} /-->
<!-- wp:bcs/agenda-abonnement /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
