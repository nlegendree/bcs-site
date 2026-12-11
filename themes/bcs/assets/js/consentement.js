/**
 * Cookies : bannière de consentement et contenus tiers (fil Facebook, carte Google Maps, vidéos YouTube).
 *
 * À la première visite, une bannière propose « Tout refuser », « Personnaliser » et « Tout accepter »
 * (refuser est aussi simple qu'accepter, comme le demande la CNIL). Le choix, accord ou refus, est gardé
 * six mois dans le navigateur (localStorage, pas de cookie), puis la question est reposée.
 * Le lien « Gérer les cookies » du pied de page (classe bcs-gerer-cookies) rouvre les réglages à tout moment ;
 * la page Politique de cookies (bloc .bcs-consentements) affiche l'état de chaque service.
 *
 * Les blocs qui accueillent un contenu tiers portent data-bcs-service, data-bcs-src, etc.
 * (voir bcs_marquer_contenu_tiers() dans functions.php). Sans accord, le cadre n'est pas chargé : aucune
 * requête vers Facebook ou Google, et les liens « Suivre le club sur Facebook », « Ouvrir le plan dans
 * Google Maps » restent là. Sans JavaScript, il n'y a ni bannière ni contenu tiers.
 */

const CLE = 'bcs-cookies';
const DUREE = 183 * 24 * 60 * 60 * 1000; // Six mois, comme le recommande la CNIL.

const donnees = ( () => {
	try {
		return JSON.parse( document.getElementById( 'wp-script-module-data-bcs-consentement' )?.textContent || '{}' );
	} catch {
		return {};
	}
} )();
const textes = donnees.textes || {};
const services = donnees.services || {}; // service => { nom, description }
const t = ( cle, defaut, valeur = '' ) => ( textes[ cle ] || defaut ).replace( '%s', valeur );

/* ------------------------------------------------------------------ mémoire du choix */

/** Choix enregistré { date, choix: { service: true|false } }, ou null s'il n'y en a pas (ou plus). */
function lire() {
	try {
		const enregistre = JSON.parse( localStorage.getItem( CLE ) || 'null' );
		if ( enregistre && typeof enregistre.date === 'number' && Date.now() - enregistre.date < DUREE ) {
			return enregistre;
		}
	} catch {
		// Stockage illisible : la question est reposée.
	}
	return null;
}

let memoire = lire(); // Si le stockage est bloqué, le choix vaut au moins pour cette page.

function ecrire( choix ) {
	memoire = { date: Date.now(), choix };
	try {
		localStorage.setItem( CLE, JSON.stringify( memoire ) );
		localStorage.removeItem( 'bcs-consentement' ); // Ancien format (un accord par service).
	} catch {
		// Navigation privée stricte : rien n'est gardé.
	}
	appliquer();
	document.dispatchEvent( new CustomEvent( 'bcs-cookies' ) );
}

const accepte = ( service ) => memoire?.choix?.[ service ] === true;
const tous = ( valeur ) => Object.fromEntries( Object.keys( services ).map( ( s ) => [ s, valeur ] ) );

/* ------------------------------------------------------------------ contenus tiers */

/**
 * Le fil Facebook est dessiné à la largeur demandée dans son adresse (180 à 500 px) : on lui donne celle
 * du bloc, sinon il déborde et se coupe sur téléphone. Il défile à l'intérieur de son cadre : on le garde
 * moins haut que l'écran, pour qu'il reste toujours de la page autour où faire défiler.
 */
function adresseFacebook( bloc ) {
	const adresse = new URL( bloc.dataset.bcsSrc );
	const place = bloc.querySelector( '.bcs-tiers-cadre' )?.clientWidth || bloc.clientWidth;
	const largeur = Math.max( 180, Math.min( 500, Math.floor( place ) ) );
	const hauteur = Math.max( 360, Math.min( 640, Math.floor( window.innerHeight * 0.6 ) ) );
	adresse.searchParams.set( 'width', String( largeur ) );
	adresse.searchParams.set( 'height', String( hauteur ) );
	return { src: adresse.href, largeur, hauteur };
}

function dimensionner( bloc, cadre ) {
	const { src, largeur, hauteur } = adresseFacebook( bloc );
	cadre.style.width = `${ largeur }px`;
	cadre.style.height = `${ hauteur }px`;
	if ( cadre.src !== src ) {
		cadre.src = src;
	}
}

// Rotation de l'écran, fenêtre redimensionnée : le fil est redessiné à la nouvelle largeur.
let attente;
window.addEventListener( 'resize', () => {
	clearTimeout( attente );
	attente = setTimeout( () => {
		document.querySelectorAll( '.is-charge[data-bcs-service="facebook"]' ).forEach( ( bloc ) => {
			const cadre = bloc.querySelector( 'iframe' );
			if ( cadre && Math.abs( cadre.offsetWidth - adresseFacebook( bloc ).largeur ) > 24 ) {
				dimensionner( bloc, cadre );
			}
		} );
	}, 400 );
} );

/**
 * Vidéo : après accord, la vignette de la vidéo et un bouton de lecture ; le lecteur ne se charge qu'au clic,
 * déjà à sa taille (plusieurs lecteurs chargés d'avance pèsent sur un téléphone, et s'y dessinent parfois mal).
 */
function vignette( bloc, cadre ) {
	const bouton = document.createElement( 'button' );
	bouton.type = 'button';
	bouton.className = 'bcs-video__vignette';
	bouton.setAttribute( 'aria-label', bloc.dataset.bcsLire || bloc.dataset.bcsTitre || '' );
	const image = document.createElement( 'img' );
	image.src = bloc.dataset.bcsApercu;
	image.alt = '';
	image.loading = 'lazy';
	image.decoding = 'async';
	const lecture = document.createElement( 'span' );
	lecture.className = 'bcs-video__lecture';
	lecture.innerHTML = '<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z"/></svg>';
	bouton.append( image, lecture );
	bouton.addEventListener( 'click', () => {
		bouton.replaceWith( cadre );
		cadre.focus();
	} );
	return bouton;
}

/** Affiche le cadre du service sous le titre du bloc. */
function charger( bloc ) {
	if ( bloc.classList.contains( 'is-charge' ) ) {
		return;
	}
	const cadre = document.createElement( 'iframe' );
	cadre.src = bloc.dataset.bcsSrc;
	cadre.title = bloc.dataset.bcsTitre || bloc.dataset.bcsNom || '';
	cadre.loading = 'lazy';
	cadre.referrerPolicy = 'strict-origin-when-cross-origin';
	cadre.setAttribute( 'allowfullscreen', '' );

	const enveloppe = document.createElement( 'div' );
	enveloppe.className = `bcs-tiers-cadre bcs-tiers-cadre--${ bloc.dataset.bcsService }`;
	if ( bloc.dataset.bcsApercu ) {
		cadre.loading = 'eager';
		cadre.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		enveloppe.append( vignette( bloc, cadre ) );
	} else {
		enveloppe.append( cadre );
	}

	bloc.classList.add( 'is-charge' );
	const place = bloc.querySelector( '.bcs-tiers-place' ); // Vidéo : le lecteur prend la place de l'écran d'attente.
	const titre = bloc.firstElementChild;
	if ( place ) {
		place.append( enveloppe );
	} else if ( titre ) {
		titre.after( enveloppe );
	} else {
		bloc.append( enveloppe );
	}
	if ( 'facebook' === bloc.dataset.bcsService ) {
		dimensionner( bloc, cadre ); // Une fois en place, pour connaître la largeur du bloc.
	}
}

/** Retire le cadre (accord retiré) : le bloc revient à son explication et à ses liens. */
function decharger( bloc ) {
	bloc.querySelector( '.bcs-tiers-cadre' )?.remove();
	bloc.classList.remove( 'is-charge' );
}

/** Au bout de l'explication du bloc, un simple lien « Gérer les cookies ». */
function proposerReglages( bloc ) {
	if ( bloc.querySelector( '.bcs-gerer-cookies' ) ) {
		return;
	}
	const bouton = document.createElement( 'button' );
	bouton.type = 'button';
	bouton.className = 'bcs-gerer-cookies bcs-lien-bouton';
	bouton.textContent = t( 'gerer', 'Gérer les cookies' );
	const explication = bloc.querySelector( '.bcs-consentement-texte' );
	if ( explication ) {
		explication.append( ' ', bouton );
	} else {
		const p = document.createElement( 'p' );
		p.className = 'bcs-consentement-texte';
		p.append( bouton );
		bloc.append( p );
	}
}

function appliquer() {
	document.querySelectorAll( '[data-bcs-service][data-bcs-src]' ).forEach( ( bloc ) => {
		proposerReglages( bloc );
		if ( accepte( bloc.dataset.bcsService ) ) {
			charger( bloc );
		} else {
			decharger( bloc );
		}
	} );
}

/* ------------------------------------------------------------------ bannière */

let banniere;
let declencheur; // Élément qui a ouvert les réglages, pour y rendre le focus.

function element( balise, classe, texte ) {
	const e = document.createElement( balise );
	if ( classe ) {
		e.className = classe;
	}
	if ( texte ) {
		e.textContent = texte;
	}
	return e;
}

function construireBanniere() {
	const section = element( 'section', 'bcs-cookies' );
	section.setAttribute( 'aria-labelledby', 'bcs-cookies-titre' );
	section.hidden = true;

	const boite = element( 'div', 'bcs-cookies-boite' );
	const titre = element( 'h2', 'bcs-cookies-titre', t( 'titre', 'Vos choix sur les cookies' ) );
	titre.id = 'bcs-cookies-titre';
	titre.tabIndex = -1;

	const texte = element( 'p', 'bcs-cookies-texte', t( 'texte', '' ) + ' ' );
	if ( donnees.politique ) {
		const lien = element( 'a', '', t( 'plus', 'En savoir plus' ) );
		lien.href = donnees.politique;
		texte.append( lien );
	}

	// Réglages service par service (« Personnaliser »).
	const reglages = element( 'div', 'bcs-cookies-reglages' );
	reglages.hidden = true;
	const liste = element( 'ul', 'bcs-cookies-services' );
	for ( const [ service, infos ] of Object.entries( services ) ) {
		const li = element( 'li' );
		const label = element( 'label', 'bcs-interrupteur' );
		const caseACocher = element( 'input' );
		caseACocher.type = 'checkbox';
		caseACocher.setAttribute( 'role', 'switch' );
		caseACocher.name = service;
		const libelle = element( 'span', 'bcs-interrupteur-texte' );
		libelle.append( element( 'strong', '', infos.nom ), element( 'span', 'bcs-interrupteur-aide', infos.description || '' ) );
		label.append( caseACocher, element( 'span', 'bcs-interrupteur-curseur' ), libelle );
		li.append( label );
		liste.append( li );
	}
	reglages.append( liste );

	const actions = element( 'div', 'bcs-cookies-actions' );
	const personnaliser = element( 'button', 'bcs-lien-bouton bcs-cookies-personnaliser', t( 'personnaliser', 'Personnaliser' ) );
	const refuser = element( 'button', 'wp-element-button bcs-cookies-refuser', t( 'refuser', 'Tout refuser' ) );
	const enregistrer = element( 'button', 'wp-element-button bcs-cookies-enregistrer', t( 'enregistrer', 'Enregistrer mes choix' ) );
	const accepter = element( 'button', 'wp-element-button bcs-cookies-accepter', t( 'accepter', 'Tout accepter' ) );
	[ personnaliser, refuser, enregistrer, accepter ].forEach( ( b ) => ( b.type = 'button' ) );
	personnaliser.setAttribute( 'aria-expanded', 'false' );
	actions.append( personnaliser, refuser, enregistrer, accepter );

	refuser.addEventListener( 'click', () => fermer( tous( false ) ) );
	accepter.addEventListener( 'click', () => fermer( tous( true ) ) );
	enregistrer.addEventListener( 'click', () => {
		const choix = {};
		reglages.querySelectorAll( 'input' ).forEach( ( c ) => ( choix[ c.name ] = c.checked ) );
		fermer( choix );
	} );
	personnaliser.addEventListener( 'click', () => montrerReglages( true, true ) );

	boite.append( titre, texte, reglages, actions );
	section.append( boite );
	// En tête de page pour le clavier et les lecteurs d'écran, en bas de l'écran pour les yeux.
	document.body.prepend( section );
	return section;
}

function montrerReglages( oui, focus = false ) {
	const reglages = banniere.querySelector( '.bcs-cookies-reglages' );
	const personnaliser = banniere.querySelector( '.bcs-cookies-personnaliser' );
	reglages.hidden = ! oui;
	banniere.querySelector( '.bcs-cookies-enregistrer' ).hidden = ! oui;
	personnaliser.hidden = oui;
	personnaliser.setAttribute( 'aria-expanded', String( oui ) );
	banniere.classList.toggle( 'is-reglages', oui );
	if ( oui ) {
		reglages.querySelectorAll( 'input' ).forEach( ( c ) => ( c.checked = accepte( c.name ) ) );
		if ( focus ) {
			reglages.querySelector( 'input' )?.focus();
		}
	}
}

/** Ouvre la bannière ; avec reglages, directement sur le détail des services. */
function ouvrir( { reglages = false, focus = false } = {} ) {
	banniere ||= construireBanniere();
	banniere.hidden = false;
	montrerReglages( reglages, focus );
}

/** Rend le focus à ce qui a ouvert les réglages ; si ce lien a disparu (contenu chargé), à son bloc. */
function rendreFocus() {
	let cible = declencheur;
	if ( cible && ( ! cible.isConnected || ! cible.checkVisibility() ) ) {
		cible = cible.closest( '[data-bcs-service]' );
		cible?.setAttribute( 'tabindex', '-1' );
	}
	cible?.focus();
	declencheur = null;
}

function fermer( choix ) {
	ecrire( choix );
	banniere.hidden = true;
	rendreFocus();
}

// « Gérer les cookies » (pied de page, blocs, politique de cookies) : rouvre les réglages.
document.addEventListener( 'click', ( e ) => {
	const lien = e.target.closest( '.bcs-gerer-cookies' );
	if ( ! lien ) {
		return;
	}
	e.preventDefault();
	declencheur = lien;
	ouvrir( { reglages: true, focus: true } );
} );

// Échap referme les réglages rouverts sans rien changer (à la première visite, un choix est attendu).
document.addEventListener( 'keydown', ( e ) => {
	if ( e.key !== 'Escape' || ! banniere || banniere.hidden || ! memoire || ! banniere.contains( document.activeElement ) ) {
		return;
	}
	banniere.hidden = true;
	rendreFocus();
} );

/* ------------------------------------------------------------------ politique de cookies */

function etat( conteneur ) {
	const liste = element( 'ul', 'bcs-consentements-liste' );
	const bouton = element( 'button', 'wp-element-button bcs-gerer-cookies', t( 'modifier', 'Modifier mes choix' ) );
	bouton.type = 'button';

	const afficher = () => {
		liste.replaceChildren(
			...Object.entries( services ).map( ( [ service, infos ] ) => {
				const li = element( 'li' );
				const oui = accepte( service );
				const statut = memoire ? ( oui ? t( 'autorise', 'Accepté' ) : t( 'refuse', 'Refusé' ) ) : t( 'attente', 'Pas encore choisi' );
				li.append(
					element( 'span', 'bcs-consentements-service', infos.nom ),
					element( 'span', `bcs-consentements-etat ${ oui ? 'is-autorise' : 'is-refuse' }`, statut )
				);
				return li;
			} )
		);
	};

	afficher();
	document.addEventListener( 'bcs-cookies', afficher );
	conteneur.replaceChildren( liste, bouton );
	conteneur.setAttribute( 'aria-live', 'polite' );
}

/* ------------------------------------------------------------------ démarrage */

appliquer();
document.querySelectorAll( '.bcs-consentements' ).forEach( etat );
if ( ! memoire && Object.keys( services ).length ) {
	ouvrir();
}
