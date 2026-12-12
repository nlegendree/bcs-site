<?php
/**
 * Title: Compte rendu : assemblée générale
 * Slug: bcs/compte-rendu-assemblee
 * Categories: bcs
 * Description: Mise en page de l'assemblée générale : accueil, ouverture de la séance, rapports et votes, élections, diplômes, pot de l'amitié, repas. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, assemblée générale, AG, rapports, élections, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, le nombre de présents et de pouvoirs…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'L’accueil', 'bcs' ), array( __( 'Le café et les viennoiseries, la liste d’émargement, le dossier des rapports remis à chacun…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'L’ouverture de la séance', 'bcs' ), array( __( 'Le mot du président, les élus présents, le secrétaire de séance, le quorum…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les rapports et les votes', 'bcs' ), array( __( 'Rapport moral, rapport financier, budget prévisionnel, rapport sportif, formation : ce qui a été présenté et voté…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les élections', 'bcs' ), array( __( 'Le tiers sortant, les élus, le vérificateur aux comptes…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Diplômes et récompenses', 'bcs' ), array( __( 'Les diplômes remis (Bille d’or, Diplôme fédéral d’aptitude…), les adhérents mis à l’honneur… (facultatif)', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Le pot de l’amitié', 'bcs' ), array( __( 'La clôture de la séance et le pot…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Le repas', 'bcs' ), array( __( 'Le restaurant, l’ambiance… (facultatif)', 'bcs' ) ), 3 );
