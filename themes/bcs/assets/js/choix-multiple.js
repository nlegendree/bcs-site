/**
 * Liste à cocher (composant bcs-choix-multiple) : un champ qui se déplie (details/summary) sur des cases à cocher,
 * avec une case « Tout » et des groupes qui se cochent d'un coup (libre : toutes ses catégories).
 *
 * Ce module tient à jour « Tout » et les groupes (cochés, décochés ou à moitié) et le résumé du champ
 * (« Toutes les équipes », « Aucune », « PL D1, Libre »). Sans JavaScript, la liste s'ouvre et chaque case
 * se coche une à une.
 */

const libelle = ( c ) => c.dataset.bcsLibelle || c.closest( 'label' )?.textContent.trim() || c.value;

/** Coche « Tout » ou un groupe à moitié quand une partie seulement de ses cases l'est. */
function marquer( maitre, cases ) {
	const n = cases.filter( ( c ) => c.checked ).length;
	maitre.checked = n === cases.length;
	maitre.indeterminate = n > 0 && n < cases.length;
}

function actualiser( liste ) {
	const options = [ ...liste.querySelectorAll( 'input[name]' ) ];
	liste.querySelectorAll( 'input[data-bcs-groupe]' ).forEach( ( groupe ) => {
		marquer( groupe, [ ...groupe.closest( '.bcs-choix-multiple__groupe' ).querySelectorAll( 'input[name]' ) ] );
	} );
	const tout = liste.querySelector( 'input[data-bcs-tout]' );
	if ( tout ) {
		marquer( tout, options );
	}

	const resume = liste.querySelector( '.bcs-choix-multiple__valeur' );
	if ( ! resume ) {
		return;
	}
	const cochees = options.filter( ( c ) => c.checked );
	if ( cochees.length === options.length ) {
		resume.textContent = resume.dataset.bcsTout;
		return;
	}
	if ( ! cochees.length ) {
		resume.textContent = resume.dataset.bcsRien;
		return;
	}
	const noms = [];
	for ( const ligne of liste.querySelectorAll( '.bcs-choix-multiple__choix > ul > li' ) ) {
		const groupe = ligne.querySelector( 'input[data-bcs-groupe]' );
		if ( groupe?.checked ) {
			noms.push( libelle( groupe ) );
		} else {
			ligne.querySelectorAll( 'input[name]:checked' ).forEach( ( c ) => noms.push( libelle( c ) ) );
		}
	}
	resume.textContent = noms.join( ', ' );
}

// À la descente (capture) : les cases suivent « Tout » ou leur groupe avant que d'autres modules ne lisent la liste.
document.addEventListener(
	'change',
	( e ) => {
		const liste = e.target.closest?.( '.bcs-choix-multiple' );
		if ( ! liste ) {
			return;
		}
		const c = e.target;
		let cases = [];
		if ( c.matches( '[data-bcs-tout]' ) ) {
			cases = liste.querySelectorAll( 'input[name]' );
		} else if ( c.matches( '[data-bcs-groupe]' ) ) {
			cases = c.closest( '.bcs-choix-multiple__groupe' ).querySelectorAll( 'input[name]' );
		}
		cases.forEach( ( x ) => ( x.checked = c.checked ) );
		actualiser( liste );
	},
	true
);

document.querySelectorAll( '.bcs-choix-multiple' ).forEach( actualiser );
