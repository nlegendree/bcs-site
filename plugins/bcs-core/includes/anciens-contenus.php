<?php
/**
 * Restes de l'ancien site dans le contenu : galeries « Flash Gallery » ([flgallery id=328 /]) dont l'extension
 * n'existe plus. Le contenu n'est pas modifié : le code est masqué à l'affichage, avec son cadre centré
 * (« <center> », « <div align="center"> ») devenu vide.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Masque le code court des galeries disparues, si aucune extension ne le prend en charge.
 */
function bcs_core_masquer_anciennes_galeries(): void {
	if ( ! shortcode_exists( 'flgallery' ) ) {
		add_shortcode( 'flgallery', '__return_empty_string' );
	}
}
add_action( 'init', 'bcs_core_masquer_anciennes_galeries', 99 );

/**
 * Retire les cadres restés vides après le masquage (« center », « div » centré) et les paragraphes vides
 * (« <p>&nbsp;</p> ») qui servaient d'espacement sur l'ancien site : la mise en page du thème s'en charge.
 *
 * @param string $contenu Contenu affiché.
 */
function bcs_core_retirer_cadres_vides( string $contenu ): string {
	$vide = '(?:\s|&nbsp;|&#160;|\x{00A0}|<br\s*/?>|<(em|strong|span|b|i)>(?:\s|&nbsp;|\x{00A0})*</\1>)*';
	do {
		$avant   = $contenu;
		$propre  = preg_replace(
			array(
				'#<center>' . $vide . '</center>#iu',
				'#<div align="center">' . $vide . '</div>#iu',
				'#<p(?:\s+class="wp-block-paragraph")?>' . $vide . '</p>#iu',
			),
			'',
			$contenu
		);
		// Texte mal encodé : on le laisse tel quel plutôt que de le perdre.
		$contenu = null === $propre ? $avant : $propre;
	} while ( $avant !== $contenu );
	return $contenu;
}
add_filter( 'the_content', 'bcs_core_retirer_cadres_vides', 12 );
