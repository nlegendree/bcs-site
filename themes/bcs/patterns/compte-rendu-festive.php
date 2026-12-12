<?php
/**
 * Title: Compte rendu : soirée festive
 * Slug: bcs/compte-rendu-festive
 * Categories: bcs
 * Description: Mise en page d'une soirée festive (Beaujolais, anniversaire du club, pot d'accueil…) : l'accueil, le mot du président, le repas, les remerciements. Les parties laissées vides n'apparaissent pas sur le site.
 * Keywords: compte rendu, soirée, beaujolais, fête, anniversaire, repas, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : la date, combien vous étiez, l’ambiance…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'En attendant…', 'bcs' ), array( __( 'L’arrivée des convives, l’apéritif, les petits groupes autour des billards…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Le mot du président', 'bcs' ), array( __( 'Les discours, les invités (Mairie, Ligue…), le toast au BCS…', 'bcs' ) ) );
echo bcs_partie_compte_rendu( __( 'Le repas', 'bcs' ), array( __( 'Le buffet, le traiteur, l’ambiance à table…', 'bcs' ) ), 3 );
echo bcs_partie_compte_rendu( __( 'Merci', 'bcs' ), array( __( 'Merci aux organisateurs et aux « petites mains » : plonge, rangement, nettoyage…', 'bcs' ) ) );
