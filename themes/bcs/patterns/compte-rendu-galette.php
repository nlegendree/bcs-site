<?php
/**
 * Title: Compte rendu : galette des rois
 * Slug: bcs/compte-rendu-galette
 * Categories: bcs
 * Description: Mise en page du compte rendu de la galette des rois : le tournoi en images, ses résultats, les vœux et la galette, la tombola, les photos. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, galette, vœux, tombola, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, le nombre de participants, l’ambiance…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Le tournoi en images', 'bcs' ), array( __( 'Le tournoi de l’après-midi : la formule, les parties…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Les résultats du tournoi', 'bcs' ), array( __( 'Le classement, le vainqueur, les belles séries…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les vœux et la galette', 'bcs' ), array( __( 'Les vœux du président, les invités, la galette (et les rois !)…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'La tombola', 'bcs' ), array( __( 'Les lots, les gagnants, les remerciements aux donateurs…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Toutes les photos', 'bcs' ), array(), 4 );
