/**
 * Formulaire de contact : liste déroulante aux couleurs du site, et objet choisi d'après l'adresse.
 *
 * 1. Objet : un bouton « Réserver un essai » mène à /contact/?objet=Essai#formulaire. Contact Form 7
 *    choisit déjà l'objet si sa liste porte l'option « default:get » ; sinon ce module s'en charge.
 * 2. Liste déroulante : la liste du navigateur (impossible à mettre aux couleurs du site) est remplacée
 *    par une liste sur mesure, selon le modèle « combobox » de l'ARIA Authoring Practices Guide :
 *    flèches, Début, Fin, Entrée, Espace, Échap, Tab et saisie des premières lettres au clavier.
 *    La vraie liste <select> reste dans le formulaire, masquée : c'est elle qui est envoyée.
 *
 * Sans JavaScript, la liste du navigateur reste en place, avec le chevron du thème.
 */

let compteur = 0;

/** Choisit l'option dont la valeur est dans l'adresse (?objet=...), à la casse près. */
function choisirDepuisAdresse( select ) {
	const voulu = new URLSearchParams( window.location.search ).get( select.name );
	if ( ! voulu ) {
		return;
	}
	const option = [ ...select.options ].find( ( o ) => o.value.trim().toLowerCase() === voulu.trim().toLowerCase() );
	if ( option ) {
		select.value = option.value;
	}
}

/** Nom accessible : le texte du libellé, sans la liste ni l'astérisque. */
function nomDuChamp( select ) {
	const label = select.closest( 'label' ) || ( select.id && document.querySelector( `label[for="${ select.id }"]` ) );
	if ( ! label ) {
		return select.name;
	}
	const copie = label.cloneNode( true );
	copie.querySelectorAll( '.wpcf7-form-control-wrap, [aria-hidden="true"], select' ).forEach( ( e ) => e.remove() );
	return copie.textContent.replace( /\s+/g, ' ' ).trim() || select.name;
}

function ameliorer( select ) {
	const id = `bcs-liste-${ ++compteur }`;
	const nom = nomDuChamp( select );

	const boite = document.createElement( 'div' );
	boite.className = 'bcs-liste';

	const champ = document.createElement( 'div' );
	champ.className = 'bcs-liste-champ';
	champ.id = `${ id }-champ`;
	champ.tabIndex = 0;
	champ.setAttribute( 'role', 'combobox' );
	champ.setAttribute( 'aria-haspopup', 'listbox' );
	champ.setAttribute( 'aria-expanded', 'false' );
	champ.setAttribute( 'aria-controls', `${ id }-choix` );
	champ.setAttribute( 'aria-label', nom );

	const liste = document.createElement( 'ul' );
	liste.className = 'bcs-liste-choix';
	liste.id = `${ id }-choix`;
	liste.tabIndex = -1;
	liste.hidden = true;
	liste.setAttribute( 'role', 'listbox' );
	liste.setAttribute( 'aria-label', nom );

	const options = [ ...select.options ].map( ( o, i ) => {
		const li = document.createElement( 'li' );
		li.id = `${ id }-${ i }`;
		li.className = 'bcs-liste-option';
		li.setAttribute( 'role', 'option' );
		li.textContent = o.textContent;
		liste.append( li );
		return li;
	} );

	boite.append( champ, liste );
	select.after( boite );
	select.hidden = true;
	select.tabIndex = -1;

	let actif = Math.max( 0, select.selectedIndex );
	let recherche = '';
	let minuterie;

	const ouverte = () => champ.getAttribute( 'aria-expanded' ) === 'true';

	function afficher() {
		const i = Math.max( 0, select.selectedIndex );
		champ.textContent = select.options[ i ]?.textContent || '';
		options.forEach( ( li, j ) => li.setAttribute( 'aria-selected', String( j === i ) ) );
	}

	function activer( i ) {
		actif = Math.min( Math.max( i, 0 ), options.length - 1 );
		options.forEach( ( li, j ) => li.classList.toggle( 'is-actif', j === actif ) );
		champ.setAttribute( 'aria-activedescendant', options[ actif ].id );
		if ( ouverte() ) {
			options[ actif ].scrollIntoView( { block: 'nearest' } );
		}
	}

	function ouvrir() {
		if ( ouverte() ) {
			return;
		}
		liste.hidden = false;
		champ.setAttribute( 'aria-expanded', 'true' );
		boite.classList.add( 'is-ouverte' );
		activer( Math.max( 0, select.selectedIndex ) );
	}

	function fermer() {
		liste.hidden = true;
		champ.setAttribute( 'aria-expanded', 'false' );
		champ.removeAttribute( 'aria-activedescendant' );
		boite.classList.remove( 'is-ouverte' );
	}

	function choisir( i ) {
		if ( select.selectedIndex !== i ) {
			select.selectedIndex = i;
			select.dispatchEvent( new Event( 'input', { bubbles: true } ) );
			select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		}
		afficher();
	}

	/** Saisie au clavier : va à l'option qui commence par les lettres tapées. */
	function chercher( lettre ) {
		clearTimeout( minuterie );
		minuterie = setTimeout( () => ( recherche = '' ), 600 );
		recherche += lettre.toLowerCase();
		const ordre = [ ...options.keys() ].map( ( k ) => ( k + actif + ( recherche.length === 1 ? 1 : 0 ) ) % options.length );
		const trouve = ordre.find( ( k ) => options[ k ].textContent.trim().toLowerCase().startsWith( recherche ) );
		if ( trouve !== undefined ) {
			activer( trouve );
			if ( ! ouverte() ) {
				choisir( trouve );
			}
		}
	}

	champ.addEventListener( 'click', () => ( ouverte() ? fermer() : ouvrir() ) );

	champ.addEventListener( 'keydown', ( e ) => {
		const k = e.key;
		if ( ! ouverte() ) {
			if ( [ 'ArrowDown', 'ArrowUp', 'Enter', ' ' ].includes( k ) ) {
				e.preventDefault();
				ouvrir();
			} else if ( k === 'Home' || k === 'End' ) {
				e.preventDefault();
				ouvrir();
				activer( k === 'Home' ? 0 : options.length - 1 );
			} else if ( k.length === 1 && ! e.ctrlKey && ! e.metaKey && ! e.altKey ) {
				chercher( k );
			}
			return;
		}
		switch ( k ) {
			case 'ArrowDown':
				e.preventDefault();
				activer( actif + 1 );
				break;
			case 'ArrowUp':
				e.preventDefault();
				if ( e.altKey ) {
					choisir( actif );
					fermer();
				} else {
					activer( actif - 1 );
				}
				break;
			case 'Home':
			case 'PageUp':
				e.preventDefault();
				activer( k === 'Home' ? 0 : actif - 10 );
				break;
			case 'End':
			case 'PageDown':
				e.preventDefault();
				activer( k === 'End' ? options.length - 1 : actif + 10 );
				break;
			case 'Enter':
			case ' ':
				e.preventDefault();
				choisir( actif );
				fermer();
				break;
			case 'Escape':
				e.preventDefault();
				fermer();
				break;
			case 'Tab':
				choisir( actif );
				fermer();
				break;
			default:
				if ( k.length === 1 && ! e.ctrlKey && ! e.metaKey && ! e.altKey ) {
					chercher( k );
				}
		}
	} );

	champ.addEventListener( 'blur', ( e ) => {
		if ( ! boite.contains( e.relatedTarget ) ) {
			fermer();
		}
	} );

	// Le clic sur une option ne doit pas faire perdre le focus au champ.
	liste.addEventListener( 'mousedown', ( e ) => e.preventDefault() );
	liste.addEventListener( 'click', ( e ) => {
		const li = e.target.closest( '[role="option"]' );
		if ( li ) {
			choisir( options.indexOf( li ) );
			fermer();
			champ.focus();
		}
	} );
	liste.addEventListener( 'mousemove', ( e ) => {
		const li = e.target.closest( '[role="option"]' );
		if ( li && options.indexOf( li ) !== actif ) {
			activer( options.indexOf( li ) );
		}
	} );

	// Le libellé enveloppe la liste : un clic dessus donne le focus au champ, sans rien d'autre.
	select.closest( 'label' )?.addEventListener( 'click', ( e ) => {
		e.preventDefault();
		if ( ! boite.contains( e.target ) ) {
			champ.focus();
		}
	} );

	// Après l'envoi, Contact Form 7 vide le formulaire : la liste suit.
	select.form?.addEventListener( 'reset', () => setTimeout( afficher ) );
	select.addEventListener( 'change', afficher );

	afficher();
}

document.querySelectorAll( '.wpcf7-form select:not([multiple]):not([size])' ).forEach( ( select ) => {
	choisirDepuisAdresse( select );
	ameliorer( select );
} );
