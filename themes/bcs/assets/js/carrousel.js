/**
 * Carrousels du site.
 *
 * - Vidéos (groupe de classe bcs-videos) : la rangée défile seule au doigt et au clavier ; ce module ajoute les
 *   flèches « Vidéos précédentes » et « Vidéos suivantes », utiles à la souris.
 * - Cartes sur mobile (colonnes ou grille de classe bcs-carrousel-mobile) : sur un petit écran, les cartes
 *   défilent en une rangée (CSS) ; ce module ajoute la pagination, un point par carte : le point de la carte
 *   affichée est plein, un point touché amène sa carte. Sur un grand écran, tout tient : pas de points.
 *
 * Sans JavaScript, les rangées défilent quand même (au doigt, barre de défilement).
 */
const doux = window.matchMedia( '(prefers-reduced-motion: no-preference)' );
const comportement = () => ( doux.matches ? 'smooth' : 'auto' );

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
	const defiler = ( sens ) => rangee.scrollBy( { left: sens * pas(), behavior: comportement() } );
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

/** Nom d'une carte pour la pagination : son titre, sinon le texte de sa photo, sinon son rang. */
function nomCarte( carte, rang, total ) {
	let texte = '';
	for ( const selecteur of [ 'h2, h3, h4', '.is-style-bcs-grand-chiffre', 'img[alt]:not([alt=""])' ] ) {
		const element = carte.querySelector( selecteur );
		texte = element ? ( element.getAttribute( 'alt' ) || element.textContent ).replace( /\s+/g, ' ' ).trim() : '';
		if ( texte ) {
			break;
		}
	}
	return texte ? `${ texte } (${ rang } sur ${ total })` : `Carte ${ rang } sur ${ total }`;
}

document.querySelectorAll( '.bcs-carrousel-mobile' ).forEach( ( rangee ) => {
	const cartes = [ ...rangee.children ].filter( ( e ) => e.nodeType === 1 );
	if ( cartes.length < 2 ) {
		return;
	}
	const points = document.createElement( 'div' );
	points.className = 'bcs-carrousel__points';
	points.setAttribute( 'role', 'group' );
	points.setAttribute( 'aria-label', 'Choisir la carte affichée' );
	const boutons = cartes.map( ( carte, i ) => {
		const bouton = document.createElement( 'button' );
		bouton.type = 'button';
		bouton.className = 'bcs-carrousel__point';
		bouton.setAttribute( 'aria-label', nomCarte( carte, i + 1, cartes.length ) );
		bouton.addEventListener( 'click', () => {
			rangee.scrollTo( { left: carte.offsetLeft - cartes[ 0 ].offsetLeft, behavior: comportement() } );
		} );
		points.append( bouton );
		return bouton;
	} );
	rangee.after( points );

	// Carte affichée : celle dont le bord gauche est le plus près du début de la rangée (la dernière en fin de course).
	const etat = () => {
		const fin = rangee.scrollWidth - rangee.clientWidth;
		points.hidden = fin <= 4; // Tout tient à l'écran (grand écran) : pas de points.
		let actif = 0;
		if ( rangee.scrollLeft >= fin - 4 ) {
			actif = cartes.length - 1;
		} else {
			let ecart = Infinity;
			cartes.forEach( ( carte, i ) => {
				const d = Math.abs( carte.offsetLeft - cartes[ 0 ].offsetLeft - rangee.scrollLeft );
				if ( d < ecart ) {
					ecart = d;
					actif = i;
				}
			} );
		}
		boutons.forEach( ( b, i ) => b.setAttribute( 'aria-current', i === actif ? 'true' : 'false' ) );
	};
	rangee.addEventListener( 'scroll', etat, { passive: true } );
	window.addEventListener( 'resize', etat );
	etat();
} );
