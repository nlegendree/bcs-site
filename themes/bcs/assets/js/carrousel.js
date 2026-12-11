/**
 * Carrousel de vidéos (groupe de classe bcs-videos) : la rangée défile seule au doigt et au clavier ;
 * ce module ajoute les flèches « Vidéos précédentes » et « Vidéos suivantes », utiles à la souris.
 * Sans JavaScript, la rangée défile quand même (barre de défilement).
 */
const doux = window.matchMedia( '(prefers-reduced-motion: no-preference)' );

function fleche( sens, libelle ) {
	const bouton = document.createElement( 'button' );
	bouton.type = 'button';
	bouton.className = `bcs-carrousel__fleche bcs-carrousel__fleche--${ sens }`;
	bouton.setAttribute( 'aria-label', libelle );
	bouton.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' + ( 'avant' === sens ? 'M9 5l7 7-7 7' : 'M15 5l-7 7 7 7' ) + '"/></svg>';
	return bouton;
}

document.querySelectorAll( '.bcs-videos' ).forEach( ( rangee ) => {
	const nav = document.createElement( 'div' );
	nav.className = 'bcs-carrousel__nav';
	const arriere = fleche( 'arriere', 'Vidéos précédentes' );
	const avant = fleche( 'avant', 'Vidéos suivantes' );
	nav.append( arriere, avant );
	rangee.before( nav );

	const pas = () => Math.max( rangee.clientWidth * 0.9, 200 );
	const defiler = ( sens ) => rangee.scrollBy( { left: sens * pas(), behavior: doux.matches ? 'smooth' : 'auto' } );
	arriere.addEventListener( 'click', () => defiler( -1 ) );
	avant.addEventListener( 'click', () => defiler( 1 ) );

	const etat = () => {
		const fin = rangee.scrollWidth - rangee.clientWidth;
		arriere.disabled = rangee.scrollLeft <= 4;
		avant.disabled = rangee.scrollLeft >= fin - 4;
		nav.hidden = fin <= 4; // Tout tient à l'écran : pas de flèches.
	};
	rangee.addEventListener( 'scroll', etat, { passive: true } );
	window.addEventListener( 'resize', etat );
	etat();
} );
