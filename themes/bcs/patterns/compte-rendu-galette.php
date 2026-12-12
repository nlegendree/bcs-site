<?php
/**
 * Title: Compte rendu : galette des rois
 * Slug: bcs/compte-rendu-galette
 * Categories: bcs
 * Description: Mise en page de la galette des rois : le tournoi de l'après-midi, le podium, les vœux, la galette. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, galette, tournoi, podium, vœux, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, combien vous étiez, l’ambiance…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Le tournoi en images', 'bcs' ), array( __( 'La formule de l’après-midi : 4 billes, 5 quilles, pétanque, équipes de deux…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Le podium', 'bcs' ), array( __( 'Les trois premiers du tournoi : 1er …, 2e …, 3e …', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les vœux', 'bcs' ), array( __( 'Les vœux du président, les invités (M. le Maire…), les annonces de l’année…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'La galette', 'bcs' ), array( __( 'La galette, les rois et les reines, le pot de l’amitié…', 'bcs' ) ), 3 );
