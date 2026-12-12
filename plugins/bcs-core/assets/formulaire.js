/**
 * Formulaires Résultat et Agenda (BCS Core) : amélioration progressive, aucune bibliothèque.
 *
 * Sans ce module, tout fonctionne : une ligne vide par liste, le titre généré à l'enregistrement,
 * le dépôt des fichiers par le champ natif. Avec lui : titre en direct, lignes ajoutées ou retirées,
 * totaux des matchs par club rencontré, aperçu du fichier choisi, choix dans la médiathèque,
 * noms de joueurs écrits comme dans la liste des joueurs (et leur club), « Qui a joué ? » d'après l'effectif
 * de l'équipe, mise en page du compte rendu devinée d'après le titre.
 */

const formulaires = document.querySelectorAll( '[data-bcs-formulaire]' );
let compteur = 0;

/** Texte sans accents ni majuscules, tirets et espaces confondus (comme la clé PHP d'un joueur). */
const replier = ( texte ) =>
	texte
		.normalize( 'NFD' )
		.replace( /[\u0300-\u036f]/g, '' )
		.toLowerCase()
		.replace( /[^a-z0-9]+/g, '-' )
		.replace( /^-|-$/g, '' );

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

/** Nom affiché de l'équipe (« PL D1 », « JDS F3 ») : choisie dans la liste, ou saisie comme nouvelle équipe. */
const equipe = ( form ) => {
	const liste = form.querySelector( 'select[name="bcs[equipe]"]' );
	if ( liste && liste.value === '__nouvelle' ) {
		const nom = valeur( form, 'bcs[nouvelle_equipe]' );
		const famille = form.querySelector( 'select[name="bcs[famille]"]' );
		const pl = famille && famille.selectedIndex >= 0 && /lescaut/i.test( famille.options[ famille.selectedIndex ].text );
		return nom && pl ? `PL ${ nom }` : nom;
	}
	const option = liste && liste.selectedIndex > 0 ? liste.options[ liste.selectedIndex ] : null;
	return option ? option.dataset.libelle || option.text.trim() : '';
};

/** Titre standard d'une compétition : mode de jeu, catégorie, phase (comme bcs_core_titre_competition()). */
const titreCompetition = ( form, type, tour ) => {
	const debut = type === 'equipe' ? equipe( form ) : [ texteChoisi( form, 'bcs[discipline]' ), texteChoisi( form, 'bcs[niveau]' ) ].filter( Boolean ).join( ' ' );
	return [ debut, tour === 'Autre' ? '' : tour ].filter( Boolean ).join( ' – ' );
};

/** Titre généré, mêmes règles que bcs_core_titre_resultat() et bcs_core_titre_agenda() en PHP. */
const titreGenere = ( form, donnees ) => {
	const type = coche( form, 'bcs[type]' );
	const tour = valeur( form, 'bcs[tour]' );

	if ( form.dataset.bcsFormulaire === 'resultat' ) {
		return titreCompetition( form, type, tour );
	}

	if ( type === 'formation' && coche( form, 'bcs[seance]' ) === 'stage' ) {
		return ''; // Stage : intitulé écrit à la main (« Stage 3 bandes »).
	}
	if ( type === 'formation' ) {
		const groupes = [ ...form.querySelectorAll( 'input[data-bcs-groupe]:checked' ) ].map( ( c ) => ( donnees.groupes[ c.dataset.bcsGroupe ] || '' ).toLowerCase() ).filter( Boolean );
		if ( ! groupes.length ) {
			return 'Formation';
		}
		const dernier = groupes.pop();
		return `Formation ${ groupes.length ? `${ groupes.join( ', ' ) } et ${ dernier }` : dernier }`;
	}
	if ( type === 'individuel' || type === 'equipe' ) {
		return titreCompetition( form, type, tour );
	}
	if ( type === 'vie-du-club' ) {
		return titreEvenementAnnuel( form.querySelector( 'select[data-bcs-modele]' ), valeur( form, 'bcs[date]' ), donnees );
	}
	return '';
};

/** Galette des rois, assemblée générale : « Galette des rois – 10 janvier 2027 » (bcs_core_titre_evenement_annuel()). */
const titreEvenementAnnuel = ( liste, date, donnees ) => {
	const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec( date || '' );
	if ( ! liste || ! m || ! [ 'galette', 'assemblee' ].includes( liste.value ) || ! ( donnees.mois || [] ).length ) {
		return '';
	}
	const jour = Number( m[ 3 ] );
	const libelle = liste.options[ liste.selectedIndex ].text.trim();
	return `${ libelle } – ${ jour === 1 ? '1er' : jour } ${ donnees.mois[ Number( m[ 2 ] ) - 1 ] } ${ m[ 1 ] }`;
};

/** Total et issue de chaque rencontre de la journée (une par club rencontré). */
const majTotal = ( form ) => {
	const sortie = form.querySelector( '[data-bcs-total]' );
	if ( ! sortie ) {
		return;
	}
	const defaut = valeur( form, 'bcs[adversaire]' ) || 'adversaire';
	const rencontres = new Map();
	form.querySelectorAll( '[data-bcs-lignes="matchs"] .bcs-ligne' ).forEach( ( ligne ) => {
		const a = ligne.querySelector( '[name$="[bcs]"]' ).value.trim();
		const b = ligne.querySelector( '[name$="[adverse]"]' ).value.trim();
		if ( a === '' && b === '' ) {
			return;
		}
		const club = ligne.querySelector( '[name$="[adversaire]"]' )?.value.trim() || defaut;
		const r = rencontres.get( club.toLowerCase() ) || { club, bcs: 0, adverse: 0 };
		r.bcs += Number( a ) || 0;
		r.adverse += Number( b ) || 0;
		rencontres.set( club.toLowerCase(), r );
	} );
	sortie.textContent = [ ...rencontres.values() ]
		.map( ( r ) => `BCS ${ r.bcs } – ${ r.adverse } ${ r.club } : ${ r.bcs > r.adverse ? 'victoire' : r.bcs < r.adverse ? 'défaite' : 'match nul' }.` )
		.join( ' ' );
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
		pastille.textContent = /\.[a-z0-9]+$/i.test( nom ) ? nom.split( '.' ).pop().toUpperCase() : 'PDF';
		cible.append( pastille );
	}
	const texte = document.createElement( 'span' );
	texte.className = 'bcs-fichier__nom';
	texte.textContent = nom;
	cible.append( texte );
};

/** Feuille Excel : la ligne montre le champ « Image de la feuille ». */
const marquerTableur = ( zone, nom ) => {
	const ligne = zone.closest( '.bcs-ligne--feuille' );
	if ( ligne && ! zone.classList.contains( 'bcs-fichier--image' ) ) {
		ligne.toggleAttribute( 'data-tableur', /\.(xlsx|xls|ods)$/i.test( nom ) );
	}
};

/** Choix d'un fichier déjà dans la médiathèque. */
const ouvrirMediatheque = ( bouton ) => {
	const media = window.wp && window.wp.media;
	if ( ! media ) {
		return;
	}
	const zone = bouton.closest( '[data-bcs-fichier]' );
	const photo = [ 'photo', 'apercu' ].includes( bouton.dataset.bcsMedia );
	const cadre = media( {
		title: {
			photo: 'Choisir la photo de la journée',
			apercu: 'Choisir l’image de la feuille',
		}[ bouton.dataset.bcsMedia ] || 'Choisir la feuille de match',
		button: { text: 'Choisir ce fichier' },
		library: {
			type: photo
				? 'image'
				: [
						'image',
						'application/pdf',
						'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
						'application/vnd.ms-excel',
						'application/vnd.oasis.opendocument.spreadsheet',
				  ],
		},
		multiple: false,
	} );
	cadre.on( 'select', () => {
		const fichier = cadre.state().get( 'selection' ).first().toJSON();
		zone.querySelector( '[data-bcs-media-id]' ).value = String( fichier.id );
		zone.querySelectorAll( '[name$="[url]"], [name$="[apercu_url]"]' ).forEach( ( champ ) => {
			champ.value = '';
		} );
		marquerTableur( zone, fichier.filename );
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

/** Ajoute une ligne vide à une liste répétable ; renvoie la ligne ajoutée. */
const ajouterLigne = ( form, cle ) => {
	const modele = form.querySelector( `template[data-bcs-modele="${ cle }"]` );
	const lignes = form.querySelector( `[data-bcs-lignes="${ cle }"]` );
	if ( ! modele || ! lignes ) {
		return null;
	}
	const gabarit = document.createElement( 'template' );
	gabarit.innerHTML = modele.innerHTML.replaceAll( '__i__', `n${ Date.now() }${ compteur++ }` );
	const ligne = gabarit.content.firstElementChild;
	lignes.append( gabarit.content );
	return ligne;
};

/** « B » ou « 2 » écrit seul désigne une poule : « Poule B », « Poule 2 » (comme sur la feuille de match). */
const libellePoule = ( texte ) => {
	const t = texte.trim();
	return /^([a-z]|\d{1,2})$/i.test( t ) ? `Poule ${ t.toUpperCase() }` : t;
};

/**
 * Listes où chaque joueur a sa poule, et la liste de poules qu'elles alimentent : les poules et feuilles
 * de match d'un résultat individuel, les poules d'une date d'agenda.
 */
const POULES = {
	joueurs: { liste: 'feuilles', champ: 'libelle' },
	engages: { liste: 'poules', champ: 'nom' },
};

/**
 * Une ligne de la liste « cle » porte ce nom (« Poule B », « Aller ») : elle est ajoutée au besoin (ou une ligne
 * encore vide est reprise). Pour une feuille de match, il ne reste qu'à y déposer le fichier.
 */
const assurerLigne = ( form, cle, nom, valeur ) => {
	const champs = [ ...form.querySelectorAll( `[data-bcs-lignes="${ cle }"] > .bcs-ligne input[name$="[${ nom }]"]` ) ];
	if ( ! valeur || champs.some( ( c ) => c.value.trim().toLowerCase() === valeur.toLowerCase() ) ) {
		return;
	}
	const vide = champs.find( ( c ) => {
		const ligne = c.closest( '.bcs-ligne' );
		return [ ...ligne.querySelectorAll( 'input:not([type="hidden"]):not([type="file"]):not([type="checkbox"])' ) ].every( ( x ) => ! x.value.trim() )
			&& [ ...ligne.querySelectorAll( 'input[type="file"]' ) ].every( ( x ) => ! x.files.length )
			&& ! [ ...ligne.querySelectorAll( 'input[type="hidden"][name$="[fichier]"], input[type="hidden"][name$="[url]"]' ) ].some( ( x ) => x.value && x.value !== '0' );
	} );
	const ligne = vide ? vide.closest( '.bcs-ligne' ) : ajouterLigne( form, cle );
	const champ = ligne && ligne.querySelector( `input[name$="[${ nom }]"]` );
	if ( champ ) {
		champ.value = valeur;
	}
};

/** Poule d'un joueur : elle a sa ligne dans la liste des poules (résultat individuel ou date d'agenda). */
const pouleDuJoueur = ( form, champ, cle ) => {
	champ.value = libellePoule( champ.value );
	if ( 'joueurs' === cle && coche( form, 'bcs[type]' ) !== 'individuel' ) {
		return;
	}
	assurerLigne( form, POULES[ cle ].liste, POULES[ cle ].champ, champ.value );
};

/** Match par équipes (« Aller », « Retour ») : il a sa ligne de feuille. */
const matchVersFeuille = ( form, champ ) => {
	if ( coche( form, 'bcs[type]' ) === 'equipe' ) {
		assurerLigne( form, 'feuilles', 'libelle', champ.value.trim() );
	}
};

/**
 * Nouvelle ligne de joueur (résultat individuel, date d'agenda) : elle reprend le classement du joueur précédent
 * (« de poule », « de la finale »…) ; sa poule suit quand le joueur est nommé.
 */
const ajouterJoueur = ( form, cle ) => {
	const precedente = [ ...form.querySelectorAll( `[data-bcs-lignes="${ cle }"] > .bcs-ligne` ) ].pop();
	const ligne = ajouterLigne( form, cle );
	const avant = precedente && precedente.querySelector( '[name$="[precision]"]' );
	const champ = ligne && ligne.querySelector( '[name$="[precision]"]' );
	if ( avant && champ ) {
		champ.value = avant.value;
	}
	return ligne;
};

/** Index des joueurs connus : nom replié => { nom, club }. */
const indexJoueurs = ( donnees ) => {
	const index = new Map();
	Object.entries( donnees.joueurs || {} ).forEach( ( [ nom, club ] ) => index.set( replier( nom ), { nom, club } ) );
	// Variantes d'écriture connues (« Ipolitto ») : renvoient au nom de la liste.
	Object.entries( donnees.variantes || {} ).forEach( ( [ cle, nom ] ) => {
		if ( ! index.has( cle ) && index.has( replier( nom ) ) ) {
			index.set( cle, index.get( replier( nom ) ) );
		}
	} );
	return index;
};

/** Écrit le nom saisi comme dans la liste des joueurs (« cedric legendre » => « Cédric Legendre ») et remplit le club. */
const reconnaitreJoueur = ( champ, index ) => {
	const connu = index.get( replier( champ.value ) );
	if ( connu && champ.value !== connu.nom ) {
		champ.value = connu.nom;
	}
	if ( champ.dataset.bcsJoueur !== 'club' ) {
		return;
	}
	const club = champ.closest( '.bcs-ligne' )?.querySelector( '[data-bcs-club]' );
	if ( club && ( ! club.value.trim() || club.dataset.bcsAuto === '1' ) ) {
		club.value = connu ? connu.club : '';
		club.dataset.bcsAuto = '1';
	}
};

/** « Qui a joué ? » : une case par joueur de l'effectif de l'équipe choisie. */
const majEffectif = ( form, donnees ) => {
	const zone = form.querySelector( '[data-bcs-effectif]' );
	if ( ! zone ) {
		return;
	}
	const liste = form.querySelector( 'select[name="bcs[equipe]"]' );
	const effectif = ( liste && donnees.effectifs && donnees.effectifs[ liste.value ] ) || [];
	zone.hidden = ! effectif.length || coche( form, 'bcs[type]' ) !== 'equipe';
	const cases = zone.querySelector( '[data-bcs-effectif-cases]' );
	if ( cases.dataset.bcsEquipe !== ( liste ? liste.value : '' ) ) {
		cases.dataset.bcsEquipe = liste ? liste.value : '';
		cases.replaceChildren(
			...effectif.map( ( joueur ) => {
				const etiquette = document.createElement( 'label' );
				etiquette.className = 'bcs-case';
				const caseJoueur = document.createElement( 'input' );
				caseJoueur.type = 'checkbox';
				caseJoueur.dataset.bcsJoue = joueur.nom;
				caseJoueur.dataset.bcsMode = String( joueur.mode || '' );
				etiquette.append( caseJoueur, ` ${ joueur.nom }` );
				const mode = form.querySelector( `[data-bcs-mode] option[value="${ joueur.mode }"]` );
				if ( mode && joueur.mode ) {
					const precision = document.createElement( 'span' );
					precision.className = 'bcs-qui__mode';
					precision.textContent = `(${ mode.textContent.trim() })`;
					etiquette.append( ' ', precision );
				}
				return etiquette;
			} )
		);
	}
	const presents = new Set(
		[ ...form.querySelectorAll( '[data-bcs-lignes="joueurs_equipe"] [name$="[nom]"]' ) ].map( ( c ) => replier( c.value ) ).filter( Boolean )
	);
	cases.querySelectorAll( 'input[data-bcs-joue]' ).forEach( ( c ) => {
		c.checked = presents.has( replier( c.dataset.bcsJoue ) );
	} );
};

/** Coche ou décoche un joueur de l'effectif : sa ligne est ajoutée (mode pré-rempli) ou retirée. */
const basculerJoueur = ( form, caseJoueur ) => {
	const cle = replier( caseJoueur.dataset.bcsJoue );
	const lignes = [ ...form.querySelectorAll( '[data-bcs-lignes="joueurs_equipe"] .bcs-ligne' ) ];
	if ( ! caseJoueur.checked ) {
		lignes.filter( ( l ) => replier( l.querySelector( '[name$="[nom]"]' ).value ) === cle ).forEach( ( l ) => l.remove() );
		return;
	}
	const vide = lignes.find( ( l ) => ! l.querySelector( '[name$="[nom]"]' ).value.trim() );
	const ligne = vide || ajouterLigne( form, 'joueurs_equipe' );
	if ( ! ligne ) {
		return;
	}
	ligne.querySelector( '[name$="[nom]"]' ).value = caseJoueur.dataset.bcsJoue;
	const mode = ligne.querySelector( '[data-bcs-mode]' );
	if ( mode && caseJoueur.dataset.bcsMode ) {
		mode.value = caseJoueur.dataset.bcsMode;
	}
};

/** Type d'évènement (et jeu) devinés d'après le titre, tant qu'ils n'ont pas été choisis à la main. */
// Le titre est replié par replier() : sans accents, en minuscules, mots séparés par des tirets.
const TYPES_EVENEMENT = [
	[ 'autre', /extraordinaire|sportifs|carrefour|forum|portes?-ouvertes?|visite|randonnee|bowling|formation|arbitrage/ ],
	[ 'galette', /galette/ ],
	[ 'assemblee', /assemblee|\bag\b/ ],
	[ 'jeu', /tournoi|quilles|tac-?tac|petanque|casin|billes|bandes|flechettes|cartes|belote|tarot/ ],
	[ 'festive', /beaujolais|anniversaire|\bans\b|\bpot\b|fete|repas|barbecue|soiree/ ],
];
const JEUX = [
	[ '5-quilles', /quilles/ ],
	[ 'tac-tac', /tac-?tac/ ],
	[ 'petanque', /petanque/ ],
	[ 'casin', /casin/ ],
	[ '4-billes', /(4|quatre)-billes/ ],
	[ '3-bandes', /(3|trois)-bandes/ ],
];
const devinerModele = ( form ) => {
	const liste = form.querySelector( 'select[data-bcs-modele]' );
	const jeu = form.querySelector( 'select[data-bcs-jeu]' );
	const titre = form.querySelector( '[data-bcs-titre]' );
	if ( ! liste || ! titre || coche( form, 'bcs[type]' ) !== 'vie-du-club' ) {
		return;
	}
	const texte = replier( titre.value );
	if ( ! texte ) {
		return;
	}
	if ( liste.dataset.bcsModele !== 'choisi' ) {
		liste.value = ( TYPES_EVENEMENT.find( ( [ , motif ] ) => motif.test( texte ) ) || [ 'autre' ] )[ 0 ];
	}
	if ( jeu && jeu.dataset.bcsJeu !== 'choisi' && liste.value === 'jeu' ) {
		jeu.value = ( JEUX.find( ( [ , motif ] ) => motif.test( texte ) ) || [ 'autre' ] )[ 0 ];
	}
};

formulaires.forEach( ( form ) => {
	form.classList.add( 'bcs-js-actif' );
	form.querySelectorAll( '.bcs-sans-js' ).forEach( ( ligne ) => ligne.remove() );
	const donnees = JSON.parse( form.dataset.bcsDonnees || '{"tours":{},"mois":[],"joueurs":{},"effectifs":{},"groupes":{}}' );
	const titre = form.querySelector( '[data-bcs-titre]' );
	const joueurs = indexJoueurs( donnees );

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
		majEffectif( form, donnees );
		devinerModele( form );
	};
	form.addEventListener( 'input', ( e ) => {
		if ( e.target.matches( 'input[data-bcs-joue]' ) ) {
			return; // Traité à l'évènement « change ».
		}
		if ( e.target.matches( '[data-bcs-club]' ) ) {
			e.target.dataset.bcsAuto = '0';
		}
		if ( e.target !== titre ) {
			majTout();
		} else {
			devinerModele( form );
		}
	} );
	form.addEventListener( 'change', ( e ) => {
		if ( e.target.matches( '[data-bcs-joueur]' ) ) {
			reconnaitreJoueur( e.target, joueurs );
			// Le dernier joueur est nommé : une ligne vide l'attend en dessous (une ligne vide n'est pas enregistrée).
			const ligne = e.target.closest( '[data-bcs-lignes] > .bcs-ligne' );
			const cle = ligne && ligne.parentElement.dataset.bcsLignes;
			if ( POULES[ cle ] && e.target.value.trim() ) {
				// Sans poule : celle du joueur précédent (les joueurs d'une poule se saisissent l'un après l'autre).
				const poule = ligne.querySelector( '[name$="[poule]"]' );
				const avant = ligne.previousElementSibling && ligne.previousElementSibling.querySelector( '[name$="[poule]"]' );
				if ( poule && avant && ! poule.value.trim() ) {
					poule.value = avant.value;
				}
				if ( ! ligne.nextElementSibling ) {
					ajouterJoueur( form, cle );
				}
			}
		}
		const lignePoule = e.target.matches( 'input[name$="[poule]"]' ) && e.target.closest( '[data-bcs-lignes] > .bcs-ligne' );
		if ( lignePoule && POULES[ lignePoule.parentElement.dataset.bcsLignes ] ) {
			pouleDuJoueur( form, e.target, lignePoule.parentElement.dataset.bcsLignes );
		}
		if ( e.target.matches( '.bcs-ligne--match input[name$="[libelle]"]' ) ) {
			matchVersFeuille( form, e.target );
		}
		if ( e.target.matches( '.bcs-ligne--feuille input[name$="[libelle]"], [data-bcs-lignes="poules"] input[name$="[nom]"]' ) ) {
			e.target.value = libellePoule( e.target.value );
		}
		if ( e.target.matches( 'select[data-bcs-modele]' ) ) {
			e.target.dataset.bcsModele = 'choisi';
		}
		if ( e.target.matches( 'select[data-bcs-jeu]' ) ) {
			e.target.dataset.bcsJeu = 'choisi';
		}
		if ( e.target.matches( 'input[data-bcs-joue]' ) ) {
			basculerJoueur( form, e.target );
		}
		if ( e.target !== titre ) {
			majTout();
		}
	} );

	form.addEventListener( 'click', ( e ) => {
		const ajouter = e.target.closest( '[data-bcs-ajouter]' );
		if ( ajouter ) {
			const ligne = POULES[ ajouter.dataset.bcsAjouter ] ? ajouterJoueur( form, ajouter.dataset.bcsAjouter ) : ajouterLigne( form, ajouter.dataset.bcsAjouter );
			if ( ! ligne ) {
				return;
			}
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

	// Réception au club : le lieu devient « Au club » (et se vide au déplacement, s'il l'était).
	const majLieuDomicile = () => {
		const lieu = form.querySelector( 'input[name="bcs[lieu]"]' );
		const choix = form.querySelector( 'input[name="bcs[domicile]"]:checked' );
		if ( ! lieu || ! choix || coche( form, 'bcs[type]' ) !== 'equipe' ) {
			return;
		}
		if ( choix.value === '1' && lieu.value.trim() === '' ) {
			lieu.value = 'Au club';
		} else if ( choix.value !== '1' && lieu.value.trim() === 'Au club' ) {
			lieu.value = '';
		}
	};
	form.addEventListener( 'change', ( e ) => {
		if ( e.target.matches( 'input[name="bcs[domicile]"], input[name="bcs[type]"]' ) ) {
			majLieuDomicile();
		}
	} );

	// Compte rendu : les parties suivent la mise en page choisie ; le titre d'une galette ou d'une assemblée
	// générale suit la mise en page et la date, tant qu'il n'a pas été écrit à la main.
	const crTitre = form.querySelector( '#bcs-cr-titre' );
	const crModele = form.querySelector( '[data-bcs-cr-modele]' );
	const crDate = form.querySelector( '#bcs-cr-date' );
	let crAuto = crTitre ? titreEvenementAnnuel( crModele, crDate && crDate.value, donnees ) : '';
	form.addEventListener( 'change', ( e ) => {
		if ( e.target.matches( '[data-bcs-cr-modele]' ) ) {
			form.querySelectorAll( '[data-bcs-cr-format]' ).forEach( ( bloc ) => {
				bloc.hidden = bloc.dataset.bcsCrFormat !== e.target.value;
			} );
		}
		if ( crTitre && e.target.matches( '[data-bcs-cr-modele], #bcs-cr-date' ) ) {
			const propose = titreEvenementAnnuel( crModele, crDate && crDate.value, donnees );
			if ( propose && ( crTitre.value.trim() === '' || crTitre.value.trim() === crAuto ) ) {
				crTitre.value = propose;
			}
			crAuto = propose;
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
		marquerTableur( zone, fichier.name );
	} );

	majTotal( form );
	majEffectif( form, donnees );
} );
