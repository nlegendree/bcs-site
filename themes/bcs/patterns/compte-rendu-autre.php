<?php
/**
 * Title: Compte rendu : autre
 * Slug: bcs/compte-rendu-autre
 * Categories: bcs
 * Description: Compte rendu libre, pour tout le reste : une introduction, un intertitre, du texte et des photos. Rien n'est verrouillé : ajoutez, déplacez ou supprimez les blocs à votre guise.
 * Keywords: compte rendu, article, libre, vie du club
 * Post Types: post
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs construit et échappé par bcs_partie_compte_rendu().
echo bcs_partie_compte_rendu( '', array( __( 'En quelques mots : quoi, quand, avec qui…', 'bcs' ) ), 0, false );
echo bcs_partie_compte_rendu( '', array( __( 'Racontez. Tapez « / » pour ajouter une image, une liste, une vidéo…', 'bcs' ) ), 3, false, __( 'Intertitre (facultatif)', 'bcs' ) );
echo bcs_partie_compte_rendu( '', array( __( 'Le mot de la fin (facultatif).', 'bcs' ) ), 0, false );
