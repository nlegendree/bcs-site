/**
 * Formulaires Résultat et Agenda (BCS Core) : amélioration progressive, aucune bibliothèque.
 *
 * Sans ce module, tout fonctionne : une ligne vide par liste, le titre généré à l'enregistrement,
 * le dépôt des fichiers par le champ natif. Avec lui : titre en direct, lignes ajoutées ou retirées,
 * total des matchs, colonnes des joueurs par match, aperçu du fichier choisi, choix dans la médiathèque.
 */

const formulaires = document.querySelectorAll( '[data-bcs-formulaire]' );
let compteur = 0;

/** Valeur d'un champ du formulaire, par son nom. */
const valeur = ( form, nom ) => {
	const champ = form.querySelector( `[name="${ nom }"]` );
	return champ ? champ.value.trim() : '';
};

/** Texte de l'option choisie d'une liste (nom du terme), vide si rien n'est choisi. */
const texteChoisi = ( form, nom ) => {
	const liste = form.querySelector( `select[name="${ nom }"]` );
	if ( ! liste || ! liste.value || liste.value === '__nouvelle' ) {
		return '';
	}
	return liste.options[ liste.selectedIndex ].text.trim();
};

/** Valeur du bouton radio coché. */
const coche = ( form, nom ) => {
	const radio = form.querySelector( `input[name="${ nom }"]:checked` );
	return radio ? radio.value : '';
};

/** « 6 décembre 2026 », « 1er décembre 2026 ». */
const dateLongue = ( date, mois ) => {
	const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec( date );
	if ( ! m ) {
		return '';
	}
	const jour = Number( m[ 3 ] );
	return `${ jour === 1 ? '1er' : jour } ${ mois[ Number( m[ 2 ] ) - 1 ] } ${ m[ 1 ] }`;
};

/** Nom de l'équipe : choisie dans la liste, ou saisie comme nouvelle équipe. */
const equipe = ( form ) => {
	const liste = form.querySelector( 'select[name="bcs[equipe]"]' );
	if ( liste && liste.value === '__nouvelle' ) {
		return valeur( form, 'bcs[nouvelle_equipe]' );
	}
	return texteChoisi( form, 'bcs[equipe]' );
};

/** Titre généré, mêmes règles que bcs_core_titre_resultat() et bcs_core_titre_agenda() en PHP. */
const titreGenere = ( form, donnees ) => {
	const type = coche( form, 'bcs[type]' );
	const tour = valeur( form, 'bcs[tour]' );

	if ( form.dataset.bcsFormulaire === 'resultat' ) {
		const debut =
			type === 'equipe'
				? `Équipe ${ equipe( form ) }`.trim()
				: [ texteChoisi( form, 'bcs[discipline]' ), texteChoisi( form, 'bcs[niveau]' ), donnees.tours[ tour ] || '' ]
						.filter( Boolean )
						.join( ' ' );
		return [ debut, dateLongue( valeur( form, 'bcs[date]' ), donnees.mois ) ].filter( Boolean ).join( ' – ' );
	}

	if ( type === 'individuel' ) {
		const competition = [ texteChoisi( form, 'bcs[discipline]' ), texteChoisi( form, 'bcs[niveau]' ) ].filter( Boolean ).join( ' ' );
		if ( ! tour || tour === 'Autre' ) {
			return competition;
		}
		return competition ? `${ tour } de ${ competition }` : tour;
	}
	if ( type === 'equipe' ) {
		const nom = equipe( form );
		const adversaire = valeur( form, 'bcs[adversaire]' );
		const lieu = valeur( form, 'bcs[lieu]' );
		if ( ! nom ) {
			return '';
		}
		if ( coche( form, 'bcs[domicile]' ) === '1' ) {
			return adversaire ? `La ${ nom } reçoit ${ adversaire }` : `La ${ nom } reçoit`;
		}
		if ( lieu ) {
			return `${ nom } à ${ lieu }`;
		}
		return adversaire ? `${ nom } contre ${ adversaire }` : nom;
	}
	return '';
};

/** Total et issue de la rencontre par équipes. */
const majTotal = ( form ) => {
	const sortie = form.querySelector( '[data-bcs-total]' );
	if ( ! sortie ) {
		return;
	}
	let bcs = 0;
	let adverse = 0;
	let matchs = 0;
	form.querySelectorAll( '[data-bcs-lignes="matchs"] .bcs-ligne' ).forEach( ( ligne ) => {
		const a = ligne.querySelector( '[name$="[bcs]"]' ).value.trim();
		const b = ligne.querySelector( '[name$="[adverse]"]' ).value.trim();
		if ( a === '' && b === '' ) {
			return;
		}
		matchs++;
		bcs += Number( a ) || 0;
		adverse += Number( b ) || 0;
	} );
	if ( ! matchs ) {
		sortie.textContent = '';
		return;
	}
	const issue = bcs > adverse ? 'Victoire' : bcs < adverse ? 'Défaite' : 'Match nul';
	sortie.textContent = `Score de la journée : BCS ${ bcs } – ${ adverse } ${ valeur( form, 'bcs[adversaire]' ) || 'adversaire' }. ${ issue }.`;
};

/** Une liste « résultat par match » par match saisi, dans chaque ligne de joueur par équipes. */
const majColonnesMatchs = ( form ) => {
	const lignesMatchs = form.querySelectorAll( '[data-bcs-lignes="matchs"] .bcs-ligne' );
	if ( ! lignesMatchs.length && ! form.querySelector( '[data-bcs-lignes="joueurs_equipe"]' ) ) {
		return;
	}
	const libelles = [ ...lignesMatchs ].map( ( ligne, k ) => ligne.querySelector( '[name$="[libelle]"]' ).value.trim() || `Match ${ k + 1 }` );
	if ( ! libelles.length ) {
		libelles.push( 'Match 1' );
	}
	form.querySelectorAll( '[data-bcs-lignes="joueurs_equipe"] .bcs-ligne' ).forEach( ( ligne ) => {
		let champs = [ ...ligne.querySelectorAll( 'select[data-bcs-match]' ) ].map( ( s ) => s.closest( '.bcs-champ' ) );
		const modele = champs[ 0 ];
		while ( modele && champs.length < libelles.length ) {
			const k = champs.length;
			const copie = modele.cloneNode( true );
			const liste = copie.querySelector( 'select' );
			liste.id = liste.id.replace( /-match-\d+$/, `-match-${ k }` );
			liste.name = liste.name.replace( /\[resultats\]\[\d+\]$/, `[resultats][${ k }]` );
			liste.dataset.bcsMatch = String( k );
			liste.value = '';
			copie.querySelector( 'label' ).htmlFor = liste.id;
			champs[ champs.length - 1 ].after( copie );
			champs = [ ...champs, copie ];
		}
		champs.forEach( ( champ, k ) => {
			const actif = k < libelles.length;
			champ.hidden = ! actif;
			champ.querySelector( 'select' ).disabled = ! actif;
			if ( actif ) {
				champ.querySelector( 'label' ).textContent = libelles[ k ];
			}
		} );
	} );
};

/** Aperçu d'un fichier : vignette d'une image, sinon pastille PDF et nom. */
const apercu = ( zone, { nom, image } ) => {
	const cible = zone.querySelector( '[data-bcs-apercu]' );
	if ( ! cible ) {
		return;
	}
	cible.replaceChildren();
	if ( image ) {
		const img = document.createElement( 'img' );
		img.className = 'bcs-fichier__vignette';
		img.alt = '';
		img.src = image;
		cible.append( img );
	} else {
		const pastille = document.createElement( 'span' );
		pastille.className = 'bcs-fichier__pdf';
		pastille.setAttribute( 'aria-hidden', 'true' );
		pastille.textContent = 'PDF';
		cible.append( pastille );
	}
	const texte = document.createElement( 'span' );
	texte.className = 'bcs-fichier__nom';
	texte.textContent = nom;
	cible.append( texte );
};

/** Choix d'un fichier déjà dans la médiathèque. */
const ouvrirMediatheque = ( bouton ) => {
	const media = window.wp && window.wp.media;
	if ( ! media ) {
		return;
	}
	const zone = bouton.closest( '[data-bcs-fichier]' );
	const photo = bouton.dataset.bcsMedia === 'photo';
	const cadre = media( {
		title: photo ? 'Choisir la photo de la journée' : 'Choisir la feuille de match',
		button: { text: 'Choisir ce fichier' },
		library: { type: photo ? 'image' : [ 'image', 'application/pdf' ] },
		multiple: false,
	} );
	cadre.on( 'select', () => {
		const fichier = cadre.state().get( 'selection' ).first().toJSON();
		zone.querySelector( '[data-bcs-media-id]' ).value = String( fichier.id );
		zone.querySelectorAll( '[name$="[url]"], [name$="[apercu_url]"], [name$="[apercu]"]' ).forEach( ( champ ) => {
			champ.value = champ.name.endsWith( '[apercu]' ) ? '0' : '';
		} );
		const depot = zone.querySelector( '[data-bcs-depot]' );
		if ( depot ) {
			depot.value = '';
		}
		const retirer = zone.querySelector( 'input[type="checkbox"]' );
		if ( retirer ) {
			retirer.checked = false;
		}
		const image = fichier.type === 'image' ? ( fichier.sizes && fichier.sizes.thumbnail ? fichier.sizes.thumbnail.url : fichier.url ) : '';
		apercu( zone, { nom: fichier.filename, image } );
	} );
	cadre.open();
};

formulaires.forEach( ( form ) => {
	form.classList.add( 'bcs-js-actif' );
	form.querySelectorAll( '.bcs-sans-js' ).forEach( ( ligne ) => ligne.remove() );
	const donnees = JSON.parse( form.dataset.bcsDonnees || '{"tours":{},"mois":[]}' );
	const titre = form.querySelector( '[data-bcs-titre]' );

	// Le titre suit les champs tant qu'il n'a pas été modifié à la main.
	let dernierGenere = titre ? titreGenere( form, donnees ) : '';
	let automatique = titre && ( titre.value.trim() === '' || titre.value.trim() === dernierGenere );

	const majTitre = () => {
		if ( ! titre ) {
			return;
		}
		const genere = titreGenere( form, donnees );
		if ( automatique && genere ) {
			titre.value = genere;
		}
		dernierGenere = genere;
	};

	if ( titre ) {
		titre.addEventListener( 'input', () => {
			automatique = titre.value.trim() === '' || titre.value.trim() === dernierGenere;
		} );
		if ( automatique ) {
			majTitre();
		}
	}

	const majTout = () => {
		majTitre();
		majTotal( form );
		majColonnesMatchs( form );
	};
	form.addEventListener( 'input', ( e ) => {
		if ( e.target !== titre ) {
			majTout();
		}
	} );
	form.addEventListener( 'change', ( e ) => {
		if ( e.target !== titre ) {
			majTout();
		}
	} );

	form.addEventListener( 'click', ( e ) => {
		const ajouter = e.target.closest( '[data-bcs-ajouter]' );
		if ( ajouter ) {
			const cle = ajouter.dataset.bcsAjouter;
			const modele = form.querySelector( `template[data-bcs-modele="${ cle }"]` );
			const lignes = form.querySelector( `[data-bcs-lignes="${ cle }"]` );
			if ( ! modele || ! lignes ) {
				return;
			}
			const gabarit = document.createElement( 'template' );
			gabarit.innerHTML = modele.innerHTML.replaceAll( '__i__', `n${ Date.now() }${ compteur++ }` );
			const ligne = gabarit.content.firstElementChild;
			lignes.append( gabarit.content );
			majTout();
			const premier = ligne && ligne.querySelector( 'input:not([type="hidden"]), select' );
			if ( premier ) {
				premier.focus();
			}
			return;
		}

		const retirer = e.target.closest( '[data-bcs-retirer]' );
		if ( retirer ) {
			const ligne = retirer.closest( '.bcs-ligne' );
			const suivant = ligne.nextElementSibling || ligne.previousElementSibling;
			const liste = ligne.parentElement;
			ligne.remove();
			majTout();
			const cible = suivant
				? suivant.querySelector( 'input:not([type="hidden"]), select' )
				: liste.parentElement.querySelector( `[data-bcs-ajouter="${ liste.dataset.bcsLignes }"]` );
			if ( cible ) {
				cible.focus();
			}
			return;
		}

		const media = e.target.closest( '[data-bcs-media]' );
		if ( media ) {
			e.preventDefault();
			ouvrirMediatheque( media );
		}
	} );

	// Aperçu immédiat du fichier choisi (photo prise au téléphone, PDF).
	form.addEventListener( 'change', ( e ) => {
		const depot = e.target.closest( '[data-bcs-depot]' );
		if ( ! depot || ! depot.files || ! depot.files[ 0 ] ) {
			return;
		}
		const fichier = depot.files[ 0 ];
		const zone = depot.closest( '[data-bcs-fichier]' );
		apercu( zone, {
			nom: fichier.name,
			image: fichier.type.startsWith( 'image/' ) ? URL.createObjectURL( fichier ) : '',
		} );
		const retirer = zone.querySelector( 'input[type="checkbox"]' );
		if ( retirer ) {
			retirer.checked = false;
		}
	} );

	majTotal( form );
	majColonnesMatchs( form );
} );
