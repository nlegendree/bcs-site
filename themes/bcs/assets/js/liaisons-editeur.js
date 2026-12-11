/**
 * Bandeau des pages dans l'éditeur : les liaisons « bcs/rubrique » (surtitre) et « bcs/chapeau » (chapeau)
 * montrent les mêmes textes que sur le site, au lieu de leur nom. Le chapeau suit l'extrait en direct.
 *
 * Les liaisons « bcs/infos » (adresse, horaires, téléphone, e-mail du club) montrent les infos du club,
 * celles de l'écran « Infos du club » de BCS Core.
 *
 * Données fournies par le thème (bcs_liaisons_editeur()) : window.bcsLiaisons = {
 *   rubriques: { idDePage: surtitre }, articles: surtitre des articles, site: nom du site,
 *   infos: { cle: valeur prête à afficher } (voir bcs_info())
 * }.
 * Script classique de l'éditeur (pas de module) : il s'appuie sur wp.blocks, déjà chargé.
 */
( function () {
	const donnees = window.bcsLiaisons || {};
	const blocks = window.wp && window.wp.blocks;
	if ( ! blocks || ! blocks.registerBlockBindingsSource ) {
		return;
	}

	// Même valeur pour chaque attribut lié du bloc.
	const pourChaque = ( bindings, valeur ) => {
		const valeurs = {};
		Object.keys( bindings ).forEach( ( cle ) => {
			valeurs[ cle ] = valeur;
		} );
		return valeurs;
	};

	// La page éditée, avec les modifications en cours (titre, extrait, parent).
	const pageDuContexte = ( select, context ) => {
		if ( ! context || ! context.postId || ! context.postType ) {
			return null;
		}
		return select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId ) || null;
	};

	blocks.registerBlockBindingsSource( {
		name: 'bcs/rubrique',
		usesContext: [ 'postId', 'postType' ],
		getValues( { select, context, bindings } ) {
			const rubriques = donnees.rubriques || {};
			let valeur = donnees.site || '';
			if ( context && 'post' === context.postType ) {
				valeur = donnees.articles || valeur;
			} else if ( context && context.postId ) {
				// La page elle-même, sinon son plus proche parent qui est une rubrique.
				let id = context.postId;
				for ( let i = 0; id && i < 6; i++ ) {
					if ( rubriques[ id ] ) {
						valeur = rubriques[ id ];
						break;
					}
					const page = select( 'core' ).getEditedEntityRecord( 'postType', context.postType, id );
					id = page && page.parent ? page.parent : 0;
				}
			}
			return pourChaque( bindings, valeur );
		},
	} );

	blocks.registerBlockBindingsSource( {
		name: 'bcs/infos',
		getValues( { bindings } ) {
			const infos = donnees.infos || {};
			const valeurs = {};
			Object.keys( bindings ).forEach( ( attribut ) => {
				const args = bindings[ attribut ].args || {};
				valeurs[ attribut ] = infos[ args.cle ] || '';
			} );
			return valeurs;
		},
	} );

	blocks.registerBlockBindingsSource( {
		name: 'bcs/chapeau',
		usesContext: [ 'postId', 'postType' ],
		getValues( { select, context, bindings } ) {
			const page = pageDuContexte( select, context );
			const extrait = page && 'string' === typeof page.excerpt ? page.excerpt : '';
			return pourChaque( bindings, extrait );
		},
	} );
} )();
