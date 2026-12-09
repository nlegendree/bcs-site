/**
 * Consentement aux contenus tiers (fil Facebook, carte Google Maps).
 *
 * Les blocs qui accueillent un contenu tiers portent data-bcs-service, data-bcs-src, etc.
 * (voir bcs_marquer_contenu_tiers() dans functions.php). Tant que l'internaute n'a pas donné son accord,
 * le cadre n'est pas chargé : aucune requête vers Facebook ou Google. Un bouton « Afficher » demande l'accord
 * pour ce service, un second « Tout autoriser » pour tous les services du site d'un coup ; l'accord est gardé
 * six mois dans le navigateur (localStorage, pas de cookie).
 * Sur la page Politique de cookies, le bloc .bcs-consentements liste les services et permet de changer d'avis.
 *
 * Sans JavaScript, rien ne se charge et les liens « Suivre le club sur Facebook »,
 * « Ouvrir le plan dans Google Maps » restent disponibles.
 */

const CLE = 'bcs-consentement';
const DUREE = 183 * 24 * 60 * 60 * 1000; // Six mois, comme le recommande la CNIL.

const donnees = (() => {
	try {
		return JSON.parse( document.getElementById( 'wp-script-module-data-bcs-consentement' )?.textContent || '{}' );
	} catch {
		return {};
	}
})();
const textes = donnees.textes || {};
const services = donnees.services || {};

function lire() {
	try {
		const choix = JSON.parse( localStorage.getItem( CLE ) || '{}' );
		const maintenant = Date.now();
		for ( const [ service, date ] of Object.entries( choix ) ) {
			if ( typeof date !== 'number' || maintenant - date > DUREE ) {
				delete choix[ service ];
			}
		}
		return choix;
	} catch {
		return {};
	}
}

function ecrire( choix ) {
	try {
		localStorage.setItem( CLE, JSON.stringify( choix ) );
	} catch {
		// Stockage indisponible (navigation privée stricte) : l'accord vaut pour cette page seulement.
	}
}

const accorde = ( service ) => Boolean( lire()[ service ] );

function accorder( service ) {
	ecrire( { ...lire(), [ service ]: Date.now() } );
}

function retirer( service ) {
	const choix = lire();
	delete choix[ service ];
	ecrire( choix );
}

/** Accord pour tous les services, et chargement de tous les cadres de la page. */
function toutAccorder() {
	const maintenant = Date.now();
	ecrire( { ...lire(), ...Object.fromEntries( Object.keys( services ).map( ( s ) => [ s, maintenant ] ) ) } );
	document.querySelectorAll( '[data-bcs-service][data-bcs-src]' ).forEach( charger );
}

/** Remplace la demande d'accord par le cadre du service. */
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
	enveloppe.append( cadre );

	bloc.querySelector( '.bcs-consentement-demande' )?.remove();
	bloc.classList.add( 'is-charge' );
	const titre = bloc.firstElementChild;
	if ( titre ) {
		titre.after( enveloppe );
	} else {
		bloc.append( enveloppe );
	}
}

/** Ajoute au bloc le bouton qui demande l'accord. */
function demander( bloc ) {
	const service = bloc.dataset.bcsService;
	const demande = document.createElement( 'div' );
	demande.className = 'bcs-consentement-demande';

	const bouton = document.createElement( 'button' );
	bouton.type = 'button';
	bouton.className = 'wp-element-button bcs-consentement-bouton';
	bouton.textContent = ( textes.afficher || 'Afficher (%s)' ).replace( '%s', bloc.dataset.bcsNom || service );
	bouton.addEventListener( 'click', () => {
		accorder( service );
		document.querySelectorAll( `[data-bcs-service="${ service }"]` ).forEach( charger );
		// Le bouton disparaît : le focus va au cadre, pour ne pas le perdre au clavier.
		bloc.querySelector( 'iframe' )?.focus();
	} );

	const boutons = document.createElement( 'div' );
	boutons.className = 'bcs-consentement-boutons';
	boutons.append( bouton );

	// Un seul clic pour tous les contenus externes du site (Facebook et Google Maps), plutôt qu'un par service.
	const autres = Object.keys( services ).filter( ( s ) => s !== service );
	if ( autres.length ) {
		const tout = document.createElement( 'button' );
		tout.type = 'button';
		tout.className = 'wp-element-button bcs-bouton-secondaire bcs-consentement-tout';
		tout.textContent = ( textes.tout || 'Tout autoriser (%s)' ).replace( '%s', Object.values( services ).join( ', ' ) );
		tout.addEventListener( 'click', () => {
			toutAccorder();
			bloc.querySelector( 'iframe' )?.focus();
		} );
		boutons.append( tout );
	}

	const note = document.createElement( 'p' );
	note.className = 'bcs-consentement-note';
	note.textContent = textes.memoire || '';

	demande.append( boutons, note );
	// Le bouton d'accord passe avant le lien vers le service (« Ouvrir le plan dans Google Maps »).
	const liens = bloc.querySelector( ':scope > .wp-block-buttons' );
	if ( liens ) {
		liens.before( demande );
	} else {
		bloc.append( demande );
	}
}

/** Page Politique de cookies : l'état de chaque service, avec un bouton pour changer d'avis. */
function gerer( conteneur ) {
	const liste = document.createElement( 'ul' );
	liste.className = 'bcs-consentements-liste';

	const afficher = () => {
		liste.replaceChildren(
			...Object.entries( services ).map( ( [ service, nom ] ) => {
				const ligne = document.createElement( 'li' );
				const libelle = document.createElement( 'span' );
				const etat = document.createElement( 'span' );
				const bouton = document.createElement( 'button' );
				const oui = accorde( service );

				libelle.className = 'bcs-consentements-service';
				libelle.textContent = nom;
				etat.className = `bcs-consentements-etat ${ oui ? 'is-autorise' : 'is-refuse' }`;
				etat.textContent = oui ? textes.autorise : textes.refuse;
				bouton.type = 'button';
				bouton.className = 'wp-element-button' + ( oui ? ' bcs-bouton-secondaire' : '' );
				bouton.textContent = oui ? textes.retirer : textes.accorder;
				bouton.setAttribute( 'aria-label', `${ bouton.textContent } : ${ nom }` );
				bouton.addEventListener( 'click', () => {
					if ( accorde( service ) ) {
						retirer( service );
					} else {
						accorder( service );
					}
					afficher();
					liste.querySelectorAll( 'button' )[ Object.keys( services ).indexOf( service ) ]?.focus();
				} );

				ligne.append( libelle, etat, bouton );
				return ligne;
			} )
		);
	};

	// « Tout autoriser » et « Tout refuser », sous la liste.
	const actions = document.createElement( 'div' );
	actions.className = 'bcs-consentements-actions';
	const toutOui = document.createElement( 'button' );
	toutOui.type = 'button';
	toutOui.className = 'wp-element-button';
	toutOui.textContent = textes.toutOui || 'Tout autoriser';
	toutOui.addEventListener( 'click', () => {
		toutAccorder();
		afficher();
	} );
	const toutNon = document.createElement( 'button' );
	toutNon.type = 'button';
	toutNon.className = 'wp-element-button bcs-bouton-secondaire';
	toutNon.textContent = textes.toutNon || 'Tout refuser';
	toutNon.addEventListener( 'click', () => {
		Object.keys( services ).forEach( retirer );
		afficher();
	} );
	actions.append( toutOui, toutNon );

	afficher();
	conteneur.replaceChildren( liste, actions );
	conteneur.setAttribute( 'aria-live', 'polite' );
}

document.querySelectorAll( '[data-bcs-service][data-bcs-src]' ).forEach( ( bloc ) => {
	if ( accorde( bloc.dataset.bcsService ) ) {
		charger( bloc );
	} else {
		demander( bloc );
	}
} );

document.querySelectorAll( '.bcs-consentements' ).forEach( gerer );
