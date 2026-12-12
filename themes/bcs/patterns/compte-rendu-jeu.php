<?php
/**
 * Title: Compte rendu : tournoi ou soirée de jeu
 * Slug: bcs/compte-rendu-jeu
 * Categories: bcs
 * Description: Mise en page d'un tournoi ou d'une soirée de jeu (5 quilles, Tac-Tac, pétanque, casin…) : la soirée, les sets en images, le podium, le pot. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, tournoi, soirée, 5 quilles, tac-tac, pétanque, casin, podium, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, le jeu, combien vous étiez…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'La soirée', 'bcs' ), array( __( 'La formule : binômes tirés au sort, nombre de sets, durée des sets, nombre de billards…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les sets en images', 'bcs' ), array(), 3 );
echo bcs_partie_compte_rendu( __( 'Le podium', 'bcs' ), array( __( 'Les trois premiers : 1er …, 2e …, 3e … (facultatif).', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Pour finir', 'bcs' ), array( __( 'Le pot de l’amitié, les pizzas, les remerciements…', 'bcs' ) ), 3 );
