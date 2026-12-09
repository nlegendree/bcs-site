/**
 * Accordéons (bloc Détails) : sur ordinateur, ouvrir une question referme les autres du même groupe,
 * pour garder la liste lisible d'un coup d'œil. Sur téléphone, chacun reste ouvert : on lit en faisant
 * défiler, sans que le texte saute.
 *
 * Un groupe, ce sont les blocs Détails voisins (même parent). Sans JavaScript, chacun s'ouvre et se ferme
 * indépendamment.
 */

const ordinateur = window.matchMedia( '(min-width: 782px)' );

// L'évènement « toggle » ne remonte pas : on l'écoute à la descente (capture).
document.addEventListener(
	'toggle',
	( e ) => {
		const details = e.target;
		if ( ! ( details instanceof HTMLDetailsElement ) || ! details.open || ! ordinateur.matches ) {
			return;
		}
		if ( ! details.classList.contains( 'wp-block-details' ) ) {
			return;
		}
		for ( const voisin of details.parentElement.children ) {
			if ( voisin !== details && voisin.matches( 'details.wp-block-details[open]' ) ) {
				voisin.open = false;
			}
		}
	},
	true
);
