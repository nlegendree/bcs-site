<?php
/**
 * Fonctions du thème BCS, thème enfant de Twenty Twenty-Five.
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Charge la feuille de style du thème enfant sur le site.
 *
 * Un thème à blocs ne charge pas automatiquement le style.css du thème enfant.
 */
function bcs_enqueue_styles(): void {
	wp_enqueue_style(
		'bcs-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bcs_enqueue_styles' );

/**
 * Applique la même feuille de style dans l'éditeur de blocs.
 */
function bcs_setup(): void {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'bcs_setup' );

/**
 * Catégorie « Billard Club Sottevillais » pour les compositions du thème.
 */
function bcs_register_pattern_categories(): void {
	register_block_pattern_category(
		'bcs',
		array(
			'label'       => __( 'Billard Club Sottevillais', 'bcs' ),
			'description' => __( 'Compositions du thème BCS.', 'bcs' ),
		)
	);
}
add_action( 'init', 'bcs_register_pattern_categories' );
