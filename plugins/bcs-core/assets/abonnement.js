/**
 * Fenêtre « S'abonner à l'agenda » : l'abonné choisit ses dates dans des listes à cocher (formation, équipes,
 * catégories ; la vie du club toujours) et les boutons iPhone, Google Agenda et l'adresse à copier suivent ses choix.
 * Sans JavaScript, la fenêtre propose l'agenda complet : les choix restent cachés.
 */

/**
 * Valeur d'une liste à cocher dans l'adresse : null quand tout est coché (rien à ajouter), « aucune » quand rien
 * ne l'est ; un groupe coché en entier s'écrit d'un mot (libre, pierre-lescaut), pour garder ce qui s'y ajoutera.
 */
function valeur( liste ) {
	const options = [ ...liste.querySelectorAll( 'input[name]' ) ];
	const cochees = options.filter( ( c ) => c.checked );
	if ( cochees.length === options.length ) {
		return null;
	}
	if ( ! cochees.length ) {
		return 'aucune';
	}
	const valeurs = [];
	for ( const ligne of liste.querySelectorAll( '.bcs-choix-multiple__choix > ul > li' ) ) {
		const groupe = ligne.querySelector( 'input[data-bcs-groupe]' );
		const cases = [ ...ligne.querySelectorAll( 'input[name]' ) ];
		if ( groupe && cases.every( ( c ) => c.checked ) ) {
			valeurs.push( groupe.value );
		} else {
			valeurs.push( ...cases.filter( ( c ) => c.checked ).map( ( c ) => c.value ) );
		}
	}
	return valeurs.join( ',' );
}

/** Adresse du flux pour les choix cochés. */
function adresse( fenetre ) {
	const url = new URL( fenetre.dataset.bcsFlux );
	const parametres = [];
	fenetre.querySelectorAll( '.bcs-choix-multiple[data-bcs-param]' ).forEach( ( liste ) => {
		const v = valeur( liste );
		if ( null !== v ) {
			parametres.push( `${ liste.dataset.bcsParam }=${ v }` );
		}
	} );
	if ( parametres.length ) {
		url.search = [ url.search.slice( 1 ), ...parametres ].filter( Boolean ).join( '&' );
	}
	return url.href;
}

function actualiser( fenetre ) {
	const https = adresse( fenetre );
	const webcal = https.replace( /^https?:/, 'webcal:' );
	const liens = {
		webcal,
		google: `https://calendar.google.com/calendar/render?cid=${ encodeURIComponent( webcal ) }`,
	};
	fenetre.querySelectorAll( 'a[data-bcs-lien]' ).forEach( ( lien ) => {
		lien.href = liens[ lien.dataset.bcsLien ];
	} );
	const code = fenetre.querySelector( 'code[data-bcs-lien="adresse"]' );
	if ( code ) {
		code.textContent = https;
	}
}

document.querySelectorAll( '.bcs-abonnement[data-bcs-flux]' ).forEach( ( fenetre ) => {
	const choix = fenetre.querySelector( '.bcs-abonnement__choix' );
	if ( choix ) {
		choix.hidden = false;
		choix.addEventListener( 'change', () => actualiser( fenetre ) );
	}

	const bouton = fenetre.querySelector( '[data-bcs-copier]' );
	if ( bouton && navigator.clipboard ) {
		bouton.parentElement.hidden = false;
		const texte = bouton.textContent;
		bouton.addEventListener( 'click', async () => {
			try {
				await navigator.clipboard.writeText( fenetre.querySelector( 'code[data-bcs-lien="adresse"]' ).textContent );
				bouton.textContent = bouton.dataset.bcsCopie;
				setTimeout( () => ( bouton.textContent = texte ), 2500 );
			} catch {
				// Copie refusée : l'adresse reste affichée, à sélectionner à la main.
			}
		} );
	}
	actualiser( fenetre );
} );
