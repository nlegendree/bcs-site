<?php
/**
 * Title: Compte rendu : évènement
 * Slug: bcs/compte-rendu-evenement
 * Categories: bcs
 * Description: Mise en page d'un compte rendu d'évènement (soirée Beaujolais, assemblée générale, soirée des sportifs, forum des associations…) : introduction, déroulement, moments forts, photos. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, soirée, assemblée générale, évènement, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : quoi, quand, avec qui…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Le déroulement', 'bcs' ), array( __( 'Comment s’est passée la soirée ou la réunion, dans l’ordre.', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Les moments forts', 'bcs' ), array( __( 'Un discours, une récompense, une anecdote à retenir…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Toutes les photos', 'bcs' ), array(), 4 );
echo bcs_partie_compte_rendu( '', array( __( 'Le mot de la fin : remerciements, prochain rendez-vous…', 'bcs' ) ) );
