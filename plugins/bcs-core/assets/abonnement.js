/**
 * Fenêtre « S'abonner à l'agenda » : l'abonné choisit ses dates (vie du club toujours, formation, équipes,
 * disciplines) et les boutons iPhone, Google Agenda et l'adresse à copier suivent ses choix.
 * Sans JavaScript, la fenêtre propose l'agenda complet : les choix restent cachés.
 */

/** Adresse du flux pour les choix cochés : rien d'ajouté quand tout est coché. */
function adresse( fenetre ) {
	const url = new URL( fenetre.dataset.bcsFlux );
	const parametres = [];
	if ( ! fenetre.querySelector( 'input[name="formation"]' )?.checked ) {
		parametres.push( 'formation=0' );
	}
	for ( const nom of [ 'equipes', 'disciplines' ] ) {
		const cases = [ ...fenetre.querySelectorAll( `input[name="${ nom }"]` ) ];
		const cochees = cases.filter( ( c ) => c.checked ).map( ( c ) => c.value );
		if ( cases.length && cochees.length < cases.length ) {
			parametres.push( `${ nom }=${ cochees.length ? cochees.join( ',' ) : 'aucune' }` );
		}
	}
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
