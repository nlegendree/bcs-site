/**
 * Carrousels du site : un seul composant, la rangée de cartes qui défile (CSS : défilement au doigt, aimanté
 * sur chaque carte), auquel ce module ajoute la pagination et, pour les vidéos, des flèches.
 *
 * - Points (pagination) : un point par position de la rangée, plein pour la position affichée ; un point touché
 *   amène sa carte. Quand plusieurs cartes tiennent à l'écran, les dernières n'ont pas de point à elles : la
 *   dernière position est la fin de la rangée. Tout tient à l'écran : pas de points.
 * - Flèches « précédentes / suivantes » (vidéos), sur ordinateur seulement : de part et d'autre des cartes, à
 *   mi-hauteur des images. Au bout de la rangée, la flèche de ce côté est désactivée. Sur mobile, pas de flèches
 *   (masquées en CSS) : on fait défiler au doigt, les points disent où l'on est.
 *
 * Rangées : vidéos (groupe de classe bcs-videos, à toutes les tailles d'écran : points, et flèches sur ordinateur) ;
 * cartes sur mobile (colonnes ou grille de classe bcs-carrousel-mobile, points seulement, sur un petit écran).
 *
 * Sans JavaScript, les rangées défilent quand même (au doigt, barre de défilement).
 */
const doux = window.matchMedia( '(prefers-reduced-motion: no-preference)' );
const comportement = () => ( doux.matches ? 'smooth' : 'auto' );

/** Nom d'une carte pour la pagination : son titre, sinon sa légende ou le texte de sa photo, sinon son rang. */
function nomCarte( carte, rang, total ) {
	let texte = '';
	for ( const selecteur of [ 'h2, h3, h4', '.is-style-bcs-grand-chiffre', 'figcaption', 'img[alt]:not([alt=""])' ] ) {
		const element = carte.querySelector( selecteur );
		texte = element ? ( element.getAttribute( 'alt' ) || element.textContent ).replace( /\s+/g, ' ' ).trim() : '';
		if ( texte ) {
			break;
		}
	}
	return texte ? `${ texte } (${ rang } sur ${ total })` : `Carte ${ rang } sur ${ total }`;
}

function fleche( sens, libelle ) {
	const bouton = document.createElement( 'button' );
	bouton.type = 'button';
	bouton.className = `bcs-carrousel__fleche bcs-carrousel__fleche--${ sens }`;
	bouton.setAttribute( 'aria-label', libelle );
	bouton.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' + ( 'avant' === sens ? 'M9 5l7 7-7 7' : 'M15 5l-7 7 7 7' ) + '"/></svg>';
	return bouton;
}

/**
 * @param {HTMLElement} rangee             Rangée qui défile.
 * @param {Object}      reglages
 * @param {string[]}    [reglages.fleches] Libellés des flèches [précédent, suivant] ; sans : pas de flèches.
 * @param {string}      reglages.groupe    Nom du groupe de points pour les lecteurs d'écran.
 */
function carrousel( rangee, { fleches, groupe } ) {
	const cartes = [ ...rangee.children ].filter( ( e ) => e.nodeType === 1 );
	if ( cartes.length < 2 ) {
		return;
	}
	const fin = () => Math.max( 0, rangee.scrollWidth - rangee.clientWidth );

	let cadre = null;
	let nav = null;
	let arriere = null;
	let avant = null;
	if ( fleches ) {
		// La rangée et ses flèches dans un même cadre : les flèches se placent par rapport aux cartes.
		cadre = document.createElement( 'div' );
		cadre.className = 'bcs-carrousel';
		rangee.before( cadre );
		nav = document.createElement( 'div' );
		nav.className = 'bcs-carrousel__nav';
		arriere = fleche( 'arriere', fleches[ 0 ] );
		avant = fleche( 'avant', fleches[ 1 ] );
		nav.append( arriere, avant );
		cadre.append( nav, rangee );
		// Un pas : la largeur visible, arrondie à la carte (l'aimantation cale ensuite la rangée).
		const pas = () => Math.max( cartes[ 0 ].offsetWidth, rangee.clientWidth - cartes[ 0 ].offsetWidth / 2, 200 );
		arriere.addEventListener( 'click', () => rangee.scrollBy( { left: -pas(), behavior: comportement() } ) );
		avant.addEventListener( 'click', () => rangee.scrollBy( { left: pas(), behavior: comportement() } ) );
	}

	const points = document.createElement( 'div' );
	points.className = 'bcs-carrousel__points';
	points.setAttribute( 'role', 'group' );
	points.setAttribute( 'aria-label', groupe );
	( cadre || rangee ).after( points );

	// Positions de la rangée : le début de chaque carte, jusqu'à la fin de la rangée (dernière position).
	let positions = [];
	const calculer = () => {
		const max = fin();
		const liste = [];
		cartes.forEach( ( carte, i ) => {
			const gauche = Math.min( Math.max( 0, carte.offsetLeft - cartes[ 0 ].offsetLeft ), max );
			if ( ! liste.length || gauche - liste[ liste.length - 1 ].gauche > 4 ) {
				liste.push( { gauche, carte: i } );
			}
		} );
		if ( liste.length === positions.length && liste.every( ( p, i ) => p.gauche === positions[ i ].gauche ) ) {
			return;
		}
		positions = liste;
		points.replaceChildren(
			...positions.map( ( position ) => {
				const bouton = document.createElement( 'button' );
				bouton.type = 'button';
				bouton.className = 'bcs-carrousel__point';
				bouton.setAttribute( 'aria-label', nomCarte( cartes[ position.carte ], position.carte + 1, cartes.length ) );
				bouton.addEventListener( 'click', () => rangee.scrollTo( { left: position.gauche, behavior: comportement() } ) );
				return bouton;
			} )
		);
	};

	// Position affichée : la plus proche du défilement (la dernière en fin de course).
	const etat = () => {
		calculer();
		const max = fin();
		const x = rangee.scrollLeft;
		points.hidden = positions.length < 2 || max <= 4;
		let actif = positions.length - 1;
		if ( x < max - 4 ) {
			let ecart = Infinity;
			positions.forEach( ( position, i ) => {
				if ( Math.abs( position.gauche - x ) < ecart ) {
					ecart = Math.abs( position.gauche - x );
					actif = i;
				}
			} );
		}
		[ ...points.children ].forEach( ( b, i ) => b.setAttribute( 'aria-current', i === actif ? 'true' : 'false' ) );
		if ( nav ) {
			arriere.disabled = x <= 4;
			avant.disabled = x >= max - 4;
			nav.hidden = max <= 4; // Tout tient à l'écran : pas de flèches.
			// Sur ordinateur, flèches à mi-hauteur des images (sinon de la rangée).
			const image = cartes[ 0 ].querySelector( '.bcs-video__ecran, img' );
			if ( image ) {
				const haut = image.getBoundingClientRect().top - cadre.getBoundingClientRect().top;
				cadre.style.setProperty( '--bcs-carrousel-milieu', `${ Math.round( haut + image.offsetHeight / 2 ) }px` );
			}
		}
	};
	rangee.addEventListener( 'scroll', etat, { passive: true } );
	window.addEventListener( 'resize', etat );
	etat();
}

document.querySelectorAll( '.bcs-videos' ).forEach( ( rangee ) =>
	carrousel( rangee, { fleches: [ 'Vidéos précédentes', 'Vidéos suivantes' ], groupe: 'Choisir la vidéo affichée' } )
);
document.querySelectorAll( '.bcs-carrousel-mobile' ).forEach( ( rangee ) => carrousel( rangee, { groupe: 'Choisir la carte affichée' } ) );
