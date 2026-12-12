/**
 * Blocs dynamiques de BCS Core dans l'éditeur : chaque bloc affiche le rendu du serveur.
 * Script natif, sans étape de construction (API globales de WordPress : wp.blocks, wp.element…).
 */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.element || ! wp.serverSideRender ) {
		return;
	}
	const el = wp.element.createElement;
	const RenduServeur = wp.serverSideRender;
	const useBlockProps = wp.blockEditor && wp.blockEditor.useBlockProps;

	( window.bcsCoreBlocs || [] ).forEach( function ( bloc ) {
		if ( wp.blocks.getBlockType( bloc.name ) ) {
			return;
		}
		wp.blocks.registerBlockType( bloc.name, {
			apiVersion: 3,
			title: bloc.title,
			edit: function ( props ) {
				const attributs = useBlockProps ? useBlockProps() : {};
				return el(
					'div',
					attributs,
					el( RenduServeur, {
						block: bloc.name,
						attributes: props.attributes,
						urlQueryArgs: props.context && props.context.postId ? { post_id: props.context.postId } : {},
					} )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp );
