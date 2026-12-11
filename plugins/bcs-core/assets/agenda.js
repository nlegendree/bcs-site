/**
 * Agenda complet de la saison en cours : la page s'ouvre sur le mois en cours (intertitre #mois-en-cours).
 * Sans JavaScript, l'agenda se lit depuis septembre ; les liens de l'agenda mènent déjà à cette ancre.
 */
const mois = document.getElementById( 'mois-en-cours' );
if ( mois && ( '' === window.location.hash || '#agenda' === window.location.hash ) && ! history.state?.bcsAgenda ) {
	// Une fois par visite de la page : revenir en arrière ou recharger garde l'endroit où l'on était.
	history.replaceState( { ...( history.state || {} ), bcsAgenda: true }, '' );
	mois.scrollIntoView( { block: 'start' } );
}
