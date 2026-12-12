/**
 * Listes de l'administration (BCS Core) : un seul aspect pour toutes les listes des formulaires,
 * celui des listes du site (fond blanc, grands choix, coche devant le choix retenu).
 *
 * - Liste fermée (select) : le menu natif est remplacé par la liste ; le select reste le vrai champ.
 * - Champ à suggestions (input + datalist : lieu, poule, joueur, club…) : on écrit librement,
 *   la liste propose les valeurs connues qui contiennent ce qui est tapé.
 *
 * Seulement avec une souris ou un pavé tactile : sur téléphone et tablette, les sélecteurs natifs
 * restent (plus pratiques au doigt). Sans ce module : listes natives, tout fonctionne.
 * Module natif, aucune bibliothèque.
 */

const FORMULAIRES = '.bcs-form, .bcs-filtres-admin, #addtag, #edittag';
const LISTES = `:is(${ FORMULAIRES }) select:not([multiple]):not([size])`;
const SAISIES = `:is(${ FORMULAIRES }) input[list], :is(${ FORMULAIRES }) input[data-bcs-suggestions]`;
const MAX_SUGGESTIONS = 60;

/** Texte sans accents ni majuscules, pour comparer ce qui est tapé aux suggestions. */
const replier = ( texte ) =>
	String( texte )
		.normalize( 'NFD' )
		.replace( /[̀-ͯ]/g, '' )
		.toLowerCase()
		.trim();

if ( window.matchMedia( '(pointer: fine)' ).matches && document.querySelector( FORMULAIRES ) ) {
	const popup = document.createElement( 'ul' );
	popup.id = 'bcs-liste-admin';
	popup.className = 'bcs-liste-admin';
	popup.setAttribute( 'role', 'listbox' );
	popup.hidden = true;
	document.body.append( popup );

	/** Champ servi par la liste ouverte (select ou input), et ses choix. */
	let champ = null;
	let choix = [];
	let actif = -1;
	let recherche = '';
	let minuterie;

	const estListe = ( el ) => el instanceof HTMLSelectElement;

	/** Le champ à suggestions perd son attribut list : plus de menu natif, la liste du module le remplace. */
	const preparer = ( racine ) => {
		racine.querySelectorAll?.( SAISIES ).forEach( ( input ) => {
			if ( input.hasAttribute( 'list' ) ) {
				input.dataset.bcsSuggestions = input.getAttribute( 'list' );
				input.removeAttribute( 'list' );
			}
			input.setAttribute( 'aria-autocomplete', 'list' );
			input.setAttribute( 'aria-controls', popup.id );
			input.setAttribute( 'aria-expanded', 'false' );
			input.setAttribute( 'role', 'combobox' );
		} );
		racine.querySelectorAll?.( LISTES ).forEach( ( select ) => {
			select.setAttribute( 'aria-controls', popup.id );
			select.setAttribute( 'aria-expanded', 'false' );
		} );
	};
	preparer( document );
	// Lignes ajoutées par formulaire.js (joueurs, feuilles, poules…).
	new MutationObserver( ( changements ) => {
		changements.forEach( ( c ) => c.addedNodes.forEach( ( n ) => n.nodeType === 1 && preparer( n ) ) );
	} ).observe( document.body, { childList: true, subtree: true } );

	/** Choix d'un select : groupes (optgroup) et options. */
	const choixListe = ( select ) => {
		const liste = [];
		const ajouter = ( option, groupe ) => {
			liste.push( {
				valeur: option.value,
				texte: option.textContent.trim(),
				groupe,
				desactive: option.disabled,
				choisi: option.selected,
			} );
		};
		[ ...select.children ].forEach( ( el ) => {
			if ( el instanceof HTMLOptGroupElement ) {
				[ ...el.children ].forEach( ( o, i ) => ajouter( o, i === 0 ? el.label : '' ) );
			} else if ( el instanceof HTMLOptionElement ) {
				ajouter( el, '' );
			}
		} );
		return liste;
	};

	/** Suggestions d'un champ libre : celles qui contiennent ce qui est tapé (toutes si le champ est vide). */
	const choixSaisie = ( input ) => {
		const source = document.getElementById( input.dataset.bcsSuggestions || '' );
		if ( ! source ) {
			return [];
		}
		const tape = replier( input.value );
		const valeur = input.value.trim();
		const liste = [];
		for ( const o of source.querySelectorAll( 'option' ) ) {
			const precision = o.label && o.label !== o.value ? o.label : '';
			if ( tape && ! replier( o.value + ' ' + precision ).includes( tape ) ) {
				continue;
			}
			liste.push( { valeur: o.value, texte: o.value, precision, groupe: '', choisi: o.value === valeur } );
			if ( liste.length >= MAX_SUGGESTIONS ) {
				break;
			}
		}
		// Une seule suggestion, déjà écrite telle quelle : rien à proposer.
		return liste.length === 1 && liste[ 0 ].choisi ? [] : liste;
	};

	const options = () => [ ...popup.querySelectorAll( '[role="option"]' ) ];

	/** Place la liste sous le champ, ou au-dessus s'il n'y a pas la place en dessous. */
	const placer = () => {
		if ( ! champ ) {
			return;
		}
		const r = champ.getBoundingClientRect();
		const barre = document.getElementById( 'wpadminbar' )?.getBoundingClientRect().bottom || 0;
		popup.style.minWidth = `${ Math.max( r.width, 220 ) }px`;
		popup.style.left = `${ Math.min( r.left, window.innerWidth - Math.max( r.width, 220 ) - 8 ) }px`;
		popup.style.maxHeight = '';
		const voulue = popup.offsetHeight;
		const bas = window.innerHeight - r.bottom - 12;
		const haut = r.top - barre - 12;
		const enHaut = voulue > bas && haut > bas;
		const place = enHaut ? haut : bas;
		if ( voulue > place ) {
			popup.style.maxHeight = `${ Math.max( place, 120 ) }px`;
		}
		popup.style.top = enHaut ? `${ r.top - 4 - Math.min( voulue, Math.max( place, 120 ) ) }px` : `${ r.bottom + 4 }px`;
		popup.classList.toggle( 'is-haut', enHaut );
	};

	const activer = ( i, defiler = true ) => {
		const liste = options();
		if ( ! liste.length ) {
			actif = -1;
			return;
		}
		actif = Math.min( Math.max( i, 0 ), liste.length - 1 );
		liste.forEach( ( li, j ) => li.classList.toggle( 'is-actif', j === actif ) );
		champ?.setAttribute( 'aria-activedescendant', liste[ actif ].id );
		if ( defiler ) {
			liste[ actif ].scrollIntoView( { block: 'nearest' } );
		}
	};

	const fermer = () => {
		if ( champ ) {
			champ.setAttribute( 'aria-expanded', 'false' );
			champ.removeAttribute( 'aria-activedescendant' );
			champ.closest( '.bcs-champ, .form-field' )?.classList.remove( 'is-ouverte' );
		}
		popup.hidden = true;
		champ = null;
		actif = -1;
	};

	/** Ouvre (ou met à jour) la liste d'un champ. */
	const ouvrir = ( el ) => {
		const nouveau = champ !== el;
		if ( nouveau ) {
			fermer();
		}
		choix = estListe( el ) ? choixListe( el ) : choixSaisie( el );
		if ( ! choix.length ) {
			fermer();
			return;
		}
		champ = el;
		popup.replaceChildren(
			...choix.flatMap( ( c, i ) => {
				const lignes = [];
				if ( c.groupe ) {
					const tete = document.createElement( 'li' );
					tete.className = 'bcs-liste-admin__groupe';
					tete.setAttribute( 'role', 'presentation' );
					tete.textContent = c.groupe;
					lignes.push( tete );
				}
				const li = document.createElement( 'li' );
				li.id = `bcs-liste-admin-${ i }`;
				li.className = 'bcs-liste-admin__option';
				li.setAttribute( 'role', 'option' );
				li.setAttribute( 'aria-selected', String( !! c.choisi ) );
				li.dataset.index = String( i );
				if ( c.desactive ) {
					li.setAttribute( 'aria-disabled', 'true' );
				}
				li.textContent = c.texte || ' ';
				if ( c.precision ) {
					const p = document.createElement( 'span' );
					p.className = 'bcs-liste-admin__precision';
					p.textContent = c.precision;
					li.append( p );
				}
				lignes.push( li );
				return lignes;
			} )
		);
		popup.classList.toggle( 'bcs-liste-admin--saisie', ! estListe( el ) );
		popup.hidden = false;
		el.setAttribute( 'aria-expanded', 'true' );
		el.closest( '.bcs-champ, .form-field' )?.classList.add( 'is-ouverte' );
		placer();
		const retenu = choix.findIndex( ( c ) => c.choisi );
		if ( estListe( el ) ) {
			activer( Math.max( 0, retenu ) );
		} else {
			actif = -1;
			popup.scrollTop = 0;
		}
	};

	/** Retient un choix : le champ prend la valeur et prévient formulaire.js (titre, effectif…). */
	const choisir = ( i ) => {
		const c = choix[ i ];
		if ( ! champ || ! c || c.desactive ) {
			return;
		}
		const el = champ;
		if ( el.value !== c.valeur ) {
			el.value = c.valeur;
			el.dispatchEvent( new Event( 'input', { bubbles: true } ) );
			el.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		}
		fermer();
		el.focus();
	};

	// Liste fermée : le clic ouvre la liste du module à la place du menu natif.
	document.addEventListener( 'mousedown', ( e ) => {
		const select = e.target.closest?.( LISTES );
		if ( ! select || select.disabled || e.button !== 0 ) {
			return;
		}
		e.preventDefault();
		select.focus();
		if ( champ === select ) {
			fermer();
		} else {
			ouvrir( select );
		}
	} );

	// Champ à suggestions : la liste s'ouvre au clic et suit la frappe.
	document.addEventListener( 'click', ( e ) => {
		const input = e.target.closest?.( SAISIES );
		if ( input && champ !== input ) {
			ouvrir( input );
		}
	} );
	document.addEventListener( 'input', ( e ) => {
		if ( e.isTrusted && e.target.matches?.( SAISIES ) ) {
			ouvrir( e.target );
		}
	} );

	document.addEventListener( 'keydown', ( e ) => {
		const el = e.target;
		const liste = el.matches?.( LISTES );
		const saisie = el.matches?.( SAISIES );
		if ( ! liste && ! saisie ) {
			return;
		}
		const ouverte = champ === el;
		const n = options().length;
		switch ( e.key ) {
			case 'ArrowDown':
			case 'ArrowUp':
				if ( liste || ouverte || e.key === 'ArrowDown' ) {
					e.preventDefault();
					if ( ! ouverte ) {
						ouvrir( el );
						if ( saisie ) {
							activer( 0 );
						}
					} else {
						activer( actif < 0 ? 0 : actif + ( e.key === 'ArrowDown' ? 1 : -1 ) );
					}
				}
				break;
			case 'Home':
			case 'End':
				if ( ouverte && liste ) {
					e.preventDefault();
					activer( e.key === 'Home' ? 0 : n - 1 );
				}
				break;
			case 'PageDown':
			case 'PageUp':
				if ( ouverte ) {
					e.preventDefault();
					activer( actif + ( e.key === 'PageDown' ? 8 : -8 ) );
				}
				break;
			case 'Enter':
				if ( ouverte && actif >= 0 ) {
					e.preventDefault();
					choisir( Number( options()[ actif ].dataset.index ) );
				} else if ( liste ) {
					e.preventDefault();
					ouvrir( el );
				}
				break;
			case ' ':
				if ( liste ) {
					e.preventDefault();
					if ( ouverte ) {
						choisir( Number( options()[ actif ].dataset.index ) );
					} else {
						ouvrir( el );
					}
				}
				break;
			case 'Escape':
				if ( ouverte ) {
					e.preventDefault();
					e.stopPropagation();
					fermer();
				}
				break;
			case 'Tab':
				if ( ouverte ) {
					fermer();
				}
				break;
			default:
				// Liste fermée : taper une lettre va au premier choix qui commence par ces lettres.
				if ( liste && e.key.length === 1 && ! e.ctrlKey && ! e.metaKey && ! e.altKey ) {
					e.preventDefault();
					clearTimeout( minuterie );
					recherche += replier( e.key );
					minuterie = setTimeout( () => ( recherche = '' ), 700 );
					if ( ! ouverte ) {
						ouvrir( el );
					}
					const trouve = choix.findIndex( ( c ) => replier( c.texte ).startsWith( recherche ) );
					if ( trouve >= 0 ) {
						activer( options().findIndex( ( li ) => Number( li.dataset.index ) === trouve ) );
					}
				}
		}
	} );

	// Le clic dans la liste ne fait pas perdre le focus au champ.
	popup.addEventListener( 'mousedown', ( e ) => e.preventDefault() );
	popup.addEventListener( 'click', ( e ) => {
		const li = e.target.closest( '[role="option"]' );
		if ( li ) {
			choisir( Number( li.dataset.index ) );
		}
	} );
	popup.addEventListener( 'mousemove', ( e ) => {
		const li = e.target.closest( '[role="option"]' );
		const i = options().indexOf( li );
		if ( li && i !== actif ) {
			activer( i, false );
		}
	} );

	document.addEventListener( 'focusout', ( e ) => {
		if ( champ && e.target === champ ) {
			fermer();
		}
	} );
	// La page défile : la liste suit son champ (elle est fixée à l'écran).
	window.addEventListener( 'scroll', ( e ) => e.target !== popup && placer(), { capture: true, passive: true } );
	window.addEventListener( 'resize', fermer );
}
