<?php
/**
 * Title: Compte rendu : tournoi interne
 * Slug: bcs/compte-rendu-tournoi
 * Categories: bcs
 * Description: Mise en page d'un compte rendu de tournoi interne (5 quilles, casin, Tac-Tac…) : accueil et tirage au sort, poules, classement, repas, consolante, finales et podium, photos. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, tournoi, poules, podium, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, le nombre de participants, l’ambiance de la journée…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Accueil et tirage au sort', 'bcs' ), array( __( 'L’accueil des joueurs, le tirage au sort des poules, les handicaps…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Les poules', 'bcs' ), array( __( 'Comment se sont déroulées les poules : les beaux matchs, les surprises…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Classement à l’issue des poules', 'bcs' ), array( __( 'Les qualifiés pour les phases finales, ou collez ici le classement.', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'La pause repas', 'bcs' ), array( __( 'Le repas, les remerciements aux bénévoles…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'La consolante', 'bcs' ), array( __( 'Le tableau de la consolante et son vainqueur.', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Les finales et le podium', 'bcs' ), array( __( 'Les demi-finales, la finale, le podium et la remise des prix.', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Toutes les photos', 'bcs' ), array(), 4 );
echo bcs_partie_compte_rendu( '', array( __( 'Le mot de la fin : remerciements, prochain rendez-vous…', 'bcs' ) ) );
