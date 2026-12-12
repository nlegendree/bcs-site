<?php
/**
 * Affichage public des résultats et de l'agenda : blocs dynamiques « bcs/… » appelés par les modèles du thème,
 * cartes des boucles « Derniers résultats », titre lisible des résultats et filtres de l'archive.
 *
 * Les blocs ne rendent que des données : la mise en page (sections, couleurs) appartient au thème,
 * qui les place dans ses modèles. Sans thème BCS, ils restent lisibles (HTML sémantique simple).
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/*
 * ---------------------------------------------------------------------------
 * Données d'affichage
 * ---------------------------------------------------------------------------
 */

/**
 * Données d'un résultat, prêtes pour l'affichage (lues une seule fois par requête).
 *
 * @param int $id Résultat.
 * @return array
 */
function bcs_core_resultat( int $id ): array {
	static $cache = array();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}

	$termes = array();
	foreach ( array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ) as $taxonomie ) {
		$liste                = get_the_terms( $id, $taxonomie );
		$termes[ $taxonomie ] = $liste && ! is_wp_error( $liste ) ? $liste[0] : null;
	}
	$matchs = (array) get_post_meta( $id, 'bcs_matchs', true );
	$date   = (string) get_post_meta( $id, 'bcs_date', true );
	if ( ! bcs_core_date_valide( $date ) ) {
		$date = (string) get_the_date( 'Y-m-d', $id );
	}

	$cache[ $id ] = array(
		'id'             => $id,
		'type'           => $termes['bcs_type'] && 'equipe' === $termes['bcs_type']->slug ? 'equipe' : 'individuel',
		'date'           => $date,
		'discipline'     => $termes['bcs_discipline'],
		'niveau'         => $termes['bcs_niveau'],
		'equipe'         => $termes['bcs_equipe'],
		'saison'         => $termes['bcs_saison'],
		'tour'           => (string) get_post_meta( $id, 'bcs_tour', true ),
		'lieu'           => (string) get_post_meta( $id, 'bcs_lieu', true ),
		'adversaire'     => (string) get_post_meta( $id, 'bcs_adversaire', true ),
		'domicile'       => (bool) get_post_meta( $id, 'bcs_domicile', true ),
		'joueurs'        => array_values( array_filter( (array) get_post_meta( $id, 'bcs_joueurs', true ), 'is_array' ) ),
		'joueurs_equipe' => array_values( array_filter( (array) get_post_meta( $id, 'bcs_joueurs_equipe', true ), 'is_array' ) ),
		'matchs'         => array_values( array_filter( $matchs, 'is_array' ) ),
		'total'          => bcs_core_total_rencontre( array_values( array_filter( $matchs, 'is_array' ) ) ),
		'feuilles'       => array_values( array_filter( (array) get_post_meta( $id, 'bcs_feuilles', true ), 'is_array' ) ),
		'classement'     => (int) get_post_meta( $id, 'bcs_classement', true ),
		'distinction'    => (string) get_post_meta( $id, 'bcs_distinction', true ),
		'leger'          => (bool) get_post_meta( $id, 'bcs_leger', true ),
	);
	// Lieu laissé vide : celui des poules (« Fécamp et Rouen »), toujours à jour.
	if ( '' === $cache[ $id ]['lieu'] && 'individuel' === $cache[ $id ]['type'] ) {
		$cache[ $id ]['lieu'] = bcs_core_lieux_des_poules( $cache[ $id ]['feuilles'] );
	}
	return $cache[ $id ];
}

/**
 * Titre de l'onglet du navigateur d'une fiche résultat : titre standard et date
 * (« PL D1 – Journée 3 – 6 décembre 2026 »). Le titre affiché sur la page reste le titre enregistré,
 * le même que dans l'agenda et la liste des résultats.
 *
 * @param string  $titre Titre.
 * @param WP_Post $post  Contenu.
 */
function bcs_core_titre_onglet( $titre, $post = null ) {
	if ( $post instanceof WP_Post && 'bcs_resultat' === $post->post_type ) {
		$date = bcs_core_date_longue( bcs_core_resultat( $post->ID )['date'] );
		return '' === $date ? $titre : $titre . ' – ' . $date;
	}
	return $titre;
}
add_filter( 'single_post_title', 'bcs_core_titre_onglet', 10, 2 );

/**
 * Vrai si le joueur est une joueuse (accord des places et des distinctions).
 *
 * @param int $joueur Terme de la liste des joueurs.
 */
function bcs_core_est_joueuse( int $joueur ): bool {
	return $joueur > 0 && (bool) get_term_meta( $joueur, 'bcs_feminin', true );
}

/**
 * Accorde un libellé de l'administration : « Qualifié(e) pour… » => « Qualifiée pour… » ou « Qualifié pour… ».
 *
 * @param string $libelle Libellé avec (e) et (ne).
 * @param bool   $feminin Accord au féminin.
 */
function bcs_core_accorder( string $libelle, bool $feminin ): string {
	return (string) preg_replace( '/\((e|ne)\)/u', $feminin ? '$1' : '', $libelle );
}

/**
 * Place d'un joueur : « 1er de poule », « 1re de poule », « 3e du tour ».
 *
 * @param int    $place     Place (1, 2…).
 * @param string $precision « de poule », « du tour », « de la finale ».
 * @param bool   $feminin   Accord au féminin.
 */
function bcs_core_libelle_place( int $place, string $precision, bool $feminin ): string {
	if ( $place < 1 ) {
		return '';
	}
	$rang = 1 === $place ? ( $feminin ? '1re' : '1er' ) : $place . 'e';
	return trim( $rang . ' ' . $precision );
}

/**
 * Nombre à la française : « 1,843 ».
 *
 * @param float $nombre     Nombre.
 * @param int   $decimales  Décimales.
 */
function bcs_core_nombre( float $nombre, int $decimales = 3 ): string {
	return number_format( $nombre, $decimales, ',', "\u{202F}" );
}

/**
 * Mois abrégés, en français (« déc. »).
 *
 * @return string[] Index 1 à 12.
 */
function bcs_core_mois_courts(): array {
	return array( 1 => 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.' );
}

/**
 * Date courte : « 6 déc. 2026 ».
 *
 * @param string $date Date AAAA-MM-JJ.
 */
function bcs_core_date_courte( string $date ): string {
	if ( ! bcs_core_date_valide( $date ) ) {
		return '';
	}
	list( $annee, $mois, $jour ) = array_map( 'intval', explode( '-', $date ) );
	return ( 1 === $jour ? '1er' : (string) $jour ) . ' ' . bcs_core_mois_courts()[ $mois ] . ' ' . $annee;
}

/**
 * Nom et club d'un joueur de la liste des joueurs.
 *
 * @param int    $joueur Terme.
 * @param string $nom    Nom à défaut.
 * @return array{nom: string, club: string, bcs: bool}
 */
function bcs_core_joueur_affiche( int $joueur, string $nom = '' ): array {
	$terme = $joueur ? get_term( $joueur, 'bcs_joueur' ) : null;
	$club  = '';
	if ( $terme instanceof WP_Term ) {
		$nom  = $terme->name;
		$club = (string) get_term_meta( $terme->term_id, 'bcs_club', true );
	}
	$bcs = '' === $club || bcs_core_club_defaut() === $club;
	return array(
		'nom'  => $nom,
		'club' => $bcs ? __( 'BCS', 'bcs-core' ) : $club,
		'bcs'  => $bcs,
	);
}

/**
 * Petites icônes (décoratives).
 *
 * @param string $nom coupe ou etoile.
 */
function bcs_core_icone( string $nom ): string {
	if ( 'etoile' === $nom ) {
		return '<svg class="bcs-icone" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/></svg>';
	}
	return '<svg class="bcs-icone" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg>';
}

/**
 * Pastille d'une distinction.
 *
 * @param string $libelle Libellé accordé.
 */
function bcs_core_pastille_distinction( string $libelle ): string {
	return '' === $libelle ? '' : '<span class="bcs-distinction">' . bcs_core_icone( 'coupe' ) . esc_html( $libelle ) . '</span>';
}

/**
 * Pastille d'issue : Victoire, Nul, Défaite.
 *
 * @param string $issue  victoire, nul ou defaite.
 * @param string $classe Classe en plus.
 */
function bcs_core_pastille_issue( string $issue, string $classe = '' ): string {
	$issues = bcs_core_issues();
	if ( ! isset( $issues[ $issue ] ) ) {
		return '';
	}
	return '<span class="' . esc_attr( trim( 'bcs-etat bcs-etat--' . $issue . ' ' . $classe ) ) . '">' . esc_html( $issues[ $issue ] ) . '</span>';
}

/**
 * Image d'un média, agrandie au clic comme les images du contenu (bloc Image de WordPress et sa visionneuse).
 *
 * @param int    $media  Média image.
 * @param string $alt    Texte alternatif.
 * @param string $classe Classe de la figure.
 */
function bcs_core_image_agrandissable( int $media, string $alt, string $classe = '' ): string {
	if ( ! $media || ! wp_attachment_is_image( $media ) ) {
		return '';
	}
	$img = wp_get_attachment_image(
		$media,
		'large',
		false,
		array(
			'class' => 'wp-image-' . $media,
			'alt'   => $alt,
		)
	);
	if ( '' === $img ) {
		return '';
	}
	$html = '<figure class="' . esc_attr( trim( 'wp-block-image size-large ' . $classe ) ) . '">' . $img . '</figure>';
	return render_block(
		array(
			'blockName'    => 'core/image',
			'attrs'        => array(
				'id'       => $media,
				'sizeSlug' => 'large',
				'lightbox' => array( 'enabled' => true ),
			),
			'innerBlocks'  => array(),
			'innerHTML'    => $html,
			'innerContent' => array( $html ),
		)
	);
}

/**
 * Titre de section d'un bloc : surtitre facultatif et intertitre.
 *
 * @param string $surtitre Surtitre.
 * @param string $titre    Intertitre.
 * @param string $chapeau  Phrase facultative.
 */
function bcs_core_tete_section( string $surtitre, string $titre, string $chapeau = '' ): string {
	$html = '<div class="bcs-tete-section">';
	if ( '' !== $surtitre ) {
		$html .= '<p class="is-style-bcs-surtitre">' . esc_html( $surtitre ) . '</p>';
	}
	$html .= '<h2 class="wp-block-heading">' . esc_html( $titre ) . '</h2>';
	if ( '' !== $chapeau ) {
		$html .= '<p class="bcs-mesure has-accent-4-color has-text-color">' . esc_html( $chapeau ) . '</p>';
	}
	return $html . '</div>';
}

/*
 * ---------------------------------------------------------------------------
 * Blocs dynamiques
 * ---------------------------------------------------------------------------
 */

/**
 * Blocs de l'extension : nom => titre, rendu, attributs, insérable dans une page.
 *
 * @return array<string, array>
 */
function bcs_core_blocs(): array {
	return array(
		'resultat-entete'   => array(
			'titre'      => __( 'Résultat : fil d’Ariane ou informations', 'bcs-core' ),
			'rendu'      => 'bcs_core_bloc_resultat_entete',
			'attributs'  => array(
				'partie' => array(
					'type'    => 'string',
					'default' => 'infos',
				),
			),
			'inserable'  => false,
		),
		'resultat-score'    => array(
			'titre'     => __( 'Résultat : score de la rencontre', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultat_score',
			'attributs' => array(),
			'inserable' => false,
		),
		'resultat-joueurs'  => array(
			'titre'     => __( 'Résultat : joueurs du BCS', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultat_joueurs',
			'attributs' => array(),
			'inserable' => false,
		),
		'resultat-mot'      => array(
			'titre'     => __( 'Résultat : le mot du club et la photo', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultat_mot',
			'attributs' => array(),
			'inserable' => false,
		),
		'resultat-feuilles' => array(
			'titre'     => __( 'Résultat : poules et feuilles de match', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultat_feuilles',
			'attributs' => array(),
			'inserable' => false,
		),
		'prochaine-date'    => array(
			'titre'     => __( 'Résultat : prochaine date', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_prochaine_date',
			'attributs' => array(),
			'inserable' => false,
		),
		'resultats-filtres' => array(
			'titre'     => __( 'Résultats : filtres', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultats_filtres',
			'attributs' => array(),
			'inserable' => false,
		),
		'resultats-liste'   => array(
			'titre'     => __( 'Résultats : liste par mois', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_resultats_liste',
			'attributs' => array(),
			'inserable' => false,
		),
		'agenda'            => array(
			'titre'     => __( 'Agenda du club', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_agenda',
			'attributs' => array(
				'genres'  => array(
					'type'    => 'string',
					'default' => '',
				),
				'nombre'  => array(
					'type'    => 'integer',
					'default' => 0,
				),
				'filtres' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'mois'    => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'passees' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'saisons' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'vide'    => array(
					'type'    => 'string',
					'default' => '',
				),
			),
			'inserable' => true,
		),
		'agenda-abonnement' => array(
			'titre'     => __( 'Agenda : s’abonner', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_agenda_abonnement',
			'attributs' => array(),
			'inserable' => true,
		),
		'saisons-resultats' => array(
			'titre'     => __( 'Résultats : toutes les saisons', 'bcs-core' ),
			'rendu'     => 'bcs_core_bloc_saisons_resultats',
			'attributs' => array(),
			'inserable' => true,
		),
	);
}

/**
 * Enregistre les blocs dynamiques (rendus par PHP, sans étape de construction).
 */
function bcs_core_enregistrer_blocs(): void {
	foreach ( bcs_core_blocs() as $nom => $bloc ) {
		register_block_type(
			'bcs/' . $nom,
			array(
				'api_version'     => 3,
				'title'           => $bloc['titre'],
				'category'        => 'widgets',
				'icon'            => str_starts_with( $nom, 'agenda' ) ? 'calendar-alt' : 'awards',
				'attributes'      => $bloc['attributs'],
				'uses_context'    => array( 'postId', 'postType' ),
				'supports'        => array(
					'html'     => false,
					'inserter' => $bloc['inserable'],
				),
				'render_callback' => $bloc['rendu'],
			)
		);
	}
}
add_action( 'init', 'bcs_core_enregistrer_blocs' );

/**
 * Petit module de l'agenda complet : ouvre la page sur le mois en cours (chargé par le bloc, s'il le faut).
 */
function bcs_core_module_agenda(): void {
	wp_register_script_module( 'bcs-core-agenda', BCS_CORE_URL . 'assets/agenda.js', array(), BCS_CORE_VERSION );
}
add_action( 'init', 'bcs_core_module_agenda' );

/**
 * Dans l'éditeur, les blocs s'affichent par le rendu du serveur (script natif, sans construction).
 */
function bcs_core_scripts_blocs(): void {
	wp_enqueue_script( 'bcs-core-blocs', BCS_CORE_URL . 'assets/blocs.js', array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor' ), BCS_CORE_VERSION, true );
	$blocs = array();
	foreach ( bcs_core_blocs() as $nom => $bloc ) {
		$blocs[] = array(
			'name'  => 'bcs/' . $nom,
			'title' => $bloc['titre'],
		);
	}
	wp_add_inline_script( 'bcs-core-blocs', 'window.bcsCoreBlocs = ' . wp_json_encode( $blocs ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'bcs_core_scripts_blocs' );

/**
 * Résultat affiché par un bloc : contexte du bloc, sinon contenu courant.
 *
 * @param WP_Block|null $bloc Bloc.
 */
function bcs_core_resultat_du_bloc( $bloc ): int {
	$id = $bloc instanceof WP_Block && ! empty( $bloc->context['postId'] ) ? (int) $bloc->context['postId'] : (int) get_the_ID();
	return $id && 'bcs_resultat' === get_post_type( $id ) ? $id : 0;
}

/**
 * Texte de remplacement dans l'éditeur de modèles, où aucun résultat n'est affiché.
 *
 * @param string $titre Nom du bloc.
 */
function bcs_core_bloc_dans_editeur( string $titre ): string {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return '<p class="bcs-vide">' . esc_html( $titre ) . ' : ' . esc_html__( 'zone automatique, remplie par le formulaire du résultat.', 'bcs-core' ) . '</p>';
	}
	return '';
}

/**
 * Enveloppe d'un bloc : classes de WordPress, classe bcs-auto (la section qui le contient s'affiche).
 *
 * @param string $classe  Classe.
 * @param string $contenu HTML.
 */
function bcs_core_envelopper( string $classe, string $contenu ): string {
	if ( '' === $contenu ) {
		return '';
	}
	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto ' . $classe ) ) . '>' . $contenu . '</div>';
}

/**
 * Bloc bcs/resultat-entete : fil d'Ariane (partie « fil ») ou date et lieu (partie « infos »).
 * Le fil s'arrête à la rubrique (Accueil › Compétitions › Résultats) : le titre suit juste en dessous.
 * Sur un petit écran, le thème n'en garde que le dernier lien (« ‹ Résultats »).
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_entete( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'En-tête du résultat', 'bcs-core' ) );
	}
	$r = bcs_core_resultat( $id );

	if ( 'fil' === ( $attributs['partie'] ?? '' ) ) {
		$etapes = array(
			array( home_url( '/' ), __( 'Accueil', 'bcs-core' ) ),
		);
		if ( 'page' === get_post_type( 43 ) && 'publish' === get_post_status( 43 ) ) {
			$etapes[] = array( get_permalink( 43 ), __( 'Compétitions', 'bcs-core' ) );
		}
		$etapes[] = array( get_post_type_archive_link( 'bcs_resultat' ), __( 'Résultats', 'bcs-core' ) );
		$html     = '<nav ' . get_block_wrapper_attributes( array( 'class' => 'bcs-fil' ) ) . ' aria-label="' . esc_attr__( 'Fil d’Ariane', 'bcs-core' ) . '"><ol>';
		foreach ( $etapes as $etape ) {
			$html .= '<li><a href="' . esc_url( (string) $etape[0] ) . '">' . esc_html( $etape[1] ) . '</a></li>';
		}
		return $html . '</ol></nav>';
	}

	$infos = array();
	$date  = bcs_core_date_longue( $r['date'] );
	if ( '' !== $date ) {
		$infos[] = '<time datetime="' . esc_attr( $r['date'] ) . '">' . esc_html( $date ) . '</time>';
	}
	// Rencontre sans score (fiche légère) : l'adversaire, que la carte du score aurait montré.
	if ( 'equipe' === $r['type'] && ! $r['matchs'] && '' !== $r['adversaire'] ) {
		/* translators: %s: club ou équipe adverse. */
		$infos[] = '<span>' . esc_html( sprintf( __( 'contre %s', 'bcs-core' ), $r['adversaire'] ) ) . '</span>';
	}
	if ( 'equipe' === $r['type'] && ! $r['matchs'] && '' !== $r['adversaire'] ) {
		$infos[] = '<span>' . esc_html( bcs_core_lieu_rencontre( $r['lieu'], $r['adversaire'], $r['domicile'] ) ) . '</span>';
	} elseif ( '' !== $r['lieu'] ) {
		$infos[] = '<span>' . esc_html( $r['lieu'] ) . '</span>';
	}
	if ( ! $infos ) {
		return '';
	}
	return '<p ' . get_block_wrapper_attributes( array( 'class' => 'bcs-infos-resultat' ) ) . '>' . implode( '<span class="bcs-infos__point" aria-hidden="true">·</span>', $infos ) . '</p>';
}

/**
 * Lieu affiché d'une rencontre par équipes : « Au club » à domicile ; à l'extérieur, la ville de l'adversaire
 * n'est pas répétée (« contre Rouen · Rouen ») : « Déplacement ».
 *
 * @param string $lieu       Lieu saisi.
 * @param string $adversaire Club adverse (« Rouen C »).
 * @param bool   $domicile   Rencontre à domicile.
 */
function bcs_core_lieu_rencontre( string $lieu, string $adversaire, bool $domicile ): string {
	if ( $domicile ) {
		return __( 'Au club', 'bcs-core' );
	}
	$ville = trim( (string) preg_replace( '/\s+[A-Z]$/u', '', $adversaire ) );
	if ( '' === $lieu || ( '' !== $ville && 0 === strcasecmp( remove_accents( $lieu ), remove_accents( $ville ) ) ) ) {
		return __( 'Déplacement', 'bcs-core' );
	}
	return $lieu;
}

/**
 * Score « 20 – 16 », lu « 20 à 16 » par les lecteurs d'écran.
 *
 * @param int $bcs     Points du BCS.
 * @param int $adverse Points de l'adversaire.
 */
function bcs_core_score( int $bcs, int $adverse ): string {
	return '<b>' . $bcs . '</b><span aria-hidden="true"> – </span><span class="screen-reader-text"> ' . esc_html__( 'à', 'bcs-core' ) . ' </span><b>' . $adverse . '</b>';
}

/**
 * Bloc bcs/resultat-score : une carte par club rencontré dans la journée (score total, issue, matchs aller et retour),
 * puis le classement de fin de saison.
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_score( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Score de la rencontre', 'bcs-core' ) );
	}
	$r = bcs_core_resultat( $id );
	if ( 'equipe' !== $r['type'] ) {
		return '';
	}

	$html        = '';
	$rencontres  = bcs_core_rencontres( $r['matchs'], $r['adversaire'] );
	$libelle_eq  = bcs_core_libelle_equipe( $r['equipe'] );
	if ( $rencontres ) {
		$html .= bcs_core_tete_section( $libelle_eq, _n( 'Résultat de la journée', 'Résultats de la journée', count( $rencontres ), 'bcs-core' ) );
		$html .= '<div class="bcs-rencontres' . ( count( $rencontres ) > 1 ? ' bcs-rencontres--plusieurs' : '' ) . '">';
		foreach ( $rencontres as $rencontre ) {
			$adversaire = '' !== $rencontre['adversaire'] ? $rencontre['adversaire'] : __( 'Adversaire', 'bcs-core' );
			$html      .= '<article class="bcs-rencontre bcs-rencontre--' . esc_attr( $rencontre['issue'] ) . '">';
			$html      .= '<h3 class="screen-reader-text">' . esc_html(
				/* translators: %s: club adverse. */
				sprintf( __( 'Contre %s', 'bcs-core' ), $adversaire )
			) . '</h3>';
			// Le tiret est au centre exact de la carte : de part et d'autre, le club et ses points.
			$html .= '<p class="bcs-rencontre__score"><span class="bcs-rencontre__cote bcs-rencontre__cote--bcs"><span class="bcs-rencontre__club">' . esc_html__( 'BCS', 'bcs-core' ) . '</span><b class="bcs-rencontre__points">' . (int) $rencontre['bcs'] . '</b></span>';
			$html .= '<span class="bcs-rencontre__tiret" aria-hidden="true">–</span><span class="screen-reader-text"> ' . esc_html__( 'à', 'bcs-core' ) . ' </span>';
			$html .= '<span class="bcs-rencontre__cote"><b class="bcs-rencontre__points">' . (int) $rencontre['adverse'] . '</b><span class="bcs-rencontre__club">' . esc_html( $adversaire ) . '</span></span></p>';
			$html .= '<p class="bcs-rencontre__issue">' . bcs_core_pastille_issue( $rencontre['issue'] ) . '</p>';
			if ( count( $rencontre['matchs'] ) > 1 ) {
				$html .= '<ul class="bcs-manches">';
				foreach ( $rencontre['matchs'] as $n => $match ) {
					$issue   = $match['bcs'] > $match['adverse'] ? 'victoire' : ( $match['bcs'] < $match['adverse'] ? 'defaite' : 'nul' );
					$libelle = '' !== (string) $match['libelle'] ? (string) $match['libelle'] : sprintf( /* translators: %d: numéro du match. */ __( 'Match %d', 'bcs-core' ), $n + 1 );
					$html   .= '<li><span class="bcs-manches__nom">' . esc_html( $libelle ) . '</span><span class="bcs-manches__score">' . bcs_core_score( (int) $match['bcs'], (int) $match['adverse'] ) . '</span>' . bcs_core_pastille_issue( $issue ) . '</li>';
				}
				$html .= '</ul>';
			}
			$html .= '</article>';
		}
		$html .= '</div>';
	}

	$distinctions = bcs_core_distinctions_equipe();
	$distinction  = $distinctions[ $r['distinction'] ] ?? '';
	if ( $r['classement'] || '' !== $distinction ) {
		$html .= '<p class="bcs-fin-saison">';
		if ( $r['classement'] ) {
			$place = 1 === $r['classement'] ? '1re' : $r['classement'] . 'e';
			$html .= '<span class="bcs-fin-saison__classement">' . esc_html__( 'Classement final :', 'bcs-core' ) . ' <b>' . esc_html( $place ) . '</b>' . ( '' !== $libelle_eq ? ' ' . esc_html(
				/* translators: %s: équipe (PL D1). */
				sprintf( __( 'de %s', 'bcs-core' ), $libelle_eq )
			) : '' ) . '</span>';
		}
		$html .= bcs_core_pastille_distinction( $distinction ) . '</p>';
	}

	return bcs_core_envelopper( 'bcs-score-journee', $html );
}

/**
 * Chiffres affichables d'un joueur : clé => libellé. Les zéros ne s'affichent pas.
 *
 * @param bool $points Compter les points (compétitions individuelles).
 * @return array<string, string>
 */
function bcs_core_colonnes_chiffres( bool $points ): array {
	$colonnes = array(
		'mg'    => __( 'Moyenne générale', 'bcs-core' ),
		'mp'    => __( 'Moyenne particulière', 'bcs-core' ),
		'serie' => __( 'Meilleure série', 'bcs-core' ),
	);
	if ( $points ) {
		$colonnes['points'] = __( 'Points', 'bcs-core' );
	}
	return $colonnes;
}

/**
 * Colonnes de chiffres utiles à une liste de joueurs : celles qu'au moins un joueur a renseignées.
 * Toutes les lignes gardent ainsi les mêmes colonnes, alignées.
 *
 * @param array $joueurs Lignes des joueurs.
 * @param bool  $points  Compter les points.
 * @return array<string, string>
 */
function bcs_core_colonnes_utiles( array $joueurs, bool $points ): array {
	return array_filter(
		bcs_core_colonnes_chiffres( $points ),
		static function ( $cle ) use ( $joueurs ) {
			foreach ( $joueurs as $j ) {
				if ( empty( $j['forfait'] ) && (float) ( $j[ $cle ] ?? 0 ) > 0 ) {
					return true;
				}
			}
			return false;
		},
		ARRAY_FILTER_USE_KEY
	);
}

/**
 * Chiffres d'un joueur, dans les colonnes de la liste (une case vide garde l'alignement).
 *
 * @param array $j        Ligne du joueur.
 * @param array $colonnes Colonnes de la liste.
 */
function bcs_core_chiffres_joueur( array $j, array $colonnes ): string {
	if ( ! $colonnes ) {
		return '';
	}
	$html = '<dl class="bcs-chiffres-joueur">';
	$n    = 0;
	foreach ( $colonnes as $cle => $libelle ) {
		++$n;
		$valeur = (float) ( $j[ $cle ] ?? 0 );
		if ( $valeur <= 0 || ! empty( $j['forfait'] ) ) {
			continue;
		}
		$texte = in_array( $cle, array( 'mg', 'mp' ), true ) ? bcs_core_nombre( $valeur ) : (string) (int) $valeur;
		$html .= '<div class="bcs-chiffre" style="--bcs-col:' . (int) $n . '"><dt>' . esc_html( $libelle ) . '</dt><dd>' . esc_html( $texte ) . '</dd></div>';
	}
	return $html . '</dl>';
}

/**
 * Bilan d'un joueur : « 2 victoires · 1 défaite » (les zéros ne s'affichent pas).
 *
 * @param array $j Ligne du joueur.
 */
function bcs_core_bilan_joueur( array $j ): string {
	$v     = (int) ( $j['victoires'] ?? 0 );
	$n     = (int) ( $j['nuls'] ?? 0 );
	$d     = (int) ( $j['defaites'] ?? 0 );
	$bilan = array();
	if ( $v > 0 ) {
		/* translators: %d: nombre de victoires. */
		$bilan[] = '<span class="bcs-etat bcs-etat--victoire">' . esc_html( sprintf( _n( '%d victoire', '%d victoires', $v, 'bcs-core' ), $v ) ) . '</span>';
	}
	if ( $n > 0 ) {
		/* translators: %d: nombre de matchs nuls. */
		$bilan[] = '<span class="bcs-etat bcs-etat--nul">' . esc_html( sprintf( _n( '%d nul', '%d nuls', $n, 'bcs-core' ), $n ) ) . '</span>';
	}
	if ( $d > 0 ) {
		/* translators: %d: nombre de défaites. */
		$bilan[] = '<span class="bcs-etat bcs-etat--defaite">' . esc_html( sprintf( _n( '%d défaite', '%d défaites', $d, 'bcs-core' ), $d ) ) . '</span>';
	}
	return $bilan ? '<p class="bcs-bilan">' . implode( '', $bilan ) . '</p>' : '';
}

/**
 * Bloc bcs/resultat-joueurs : les joueurs du BCS, un par ligne : place (individuel), nom, bilan, chiffres alignés.
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_joueurs( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Joueurs du BCS', 'bcs-core' ) );
	}
	$r      = bcs_core_resultat( $id );
	$equipe = 'equipe' === $r['type'];
	$liste  = $equipe ? $r['joueurs_equipe'] : $r['joueurs'];
	if ( ! $liste ) {
		return '';
	}

	if ( ! $equipe ) {
		// Par place (sans place ensuite, forfaits en dernier), à égalité dans l'ordre de saisie.
		$rang = static fn( $j ) => ! empty( $j['forfait'] ) ? PHP_INT_MAX : ( (int) ( $j['place'] ?? 0 ) ?: PHP_INT_MAX - 1 );
		$ordre = array_keys( $liste );
		usort( $ordre, static fn( $a, $b ) => array( $rang( $liste[ $a ] ), $a ) <=> array( $rang( $liste[ $b ] ), $b ) );
		$liste = array_map( static fn( $i ) => $liste[ $i ], $ordre );
	}
	$colonnes     = bcs_core_colonnes_utiles( $liste, ! $equipe );
	$distinctions = bcs_core_distinctions();
	$surtitre     = $equipe ? bcs_core_libelle_equipe( $r['equipe'] ) : __( 'Individuel', 'bcs-core' );

	// Plusieurs poules : un tableau par poule (côte à côte sur un grand écran), plutôt qu'une liste mélangée.
	$groupes = array();
	foreach ( $liste as $j ) {
		$groupes[ $equipe ? '' : (string) ( $j['poule'] ?? '' ) ][] = $j;
	}
	$par_poule = count( array_filter( array_keys( $groupes ), static fn( $p ) => '' !== (string) $p ) ) > 1;
	if ( $par_poule ) {
		uksort( $groupes, static fn( $a, $b ) => array( '' === (string) $a, (string) $a ) <=> array( '' === (string) $b, (string) $b ) );
	}

	$lignes = static function ( array $joueurs, string $classe ) use ( $equipe, $par_poule, $colonnes, $distinctions ): string {
		$html = '<ol class="bcs-joueurs' . $classe . '" style="--bcs-colonnes:' . count( $colonnes ) . '">';
		foreach ( $joueurs as $j ) {
			$joueur  = bcs_core_joueur_affiche( (int) ( $j['joueur'] ?? 0 ), (string) ( $j['nom'] ?? '' ) );
			$feminin = bcs_core_est_joueuse( (int) ( $j['joueur'] ?? 0 ) );
			$forfait = ! $equipe && ! empty( $j['forfait'] );
			$html   .= '<li class="bcs-joueur' . ( $forfait ? ' bcs-joueur--forfait' : '' ) . '">';

			if ( ! $equipe ) {
				$place = $forfait ? __( 'Forfait', 'bcs-core' ) : bcs_core_libelle_place( (int) ( $j['place'] ?? 0 ), (string) ( $j['precision'] ?? 'de poule' ), $feminin );
				$html .= '<p class="bcs-joueur__place">' . esc_html( $place );
				if ( ! $par_poule && '' !== (string) ( $j['poule'] ?? '' ) ) {
					$html .= '<small>' . esc_html( (string) $j['poule'] ) . '</small>';
				}
				$html .= '</p>';
			}

			$html .= '<div class="bcs-joueur__qui"><p class="bcs-joueur__nom">' . esc_html( $joueur['nom'] );
			if ( $equipe ) {
				$mode = ! empty( $j['mode'] ) ? get_term( (int) $j['mode'], 'bcs_discipline' ) : null;
				if ( $mode instanceof WP_Term ) {
					$html .= ' <span class="bcs-pastille bcs-pastille--individuel">' . esc_html( $mode->name ) . '</span>';
				}
				// Belle performance : une étoile jaune à côté du mode de jeu (en haut à droite de la carte sur mobile).
				if ( ! $forfait && ! empty( $j['avant'] ) ) {
					$html .= ' <span class="bcs-joueur__etoile" title="' . esc_attr__( 'Belle performance', 'bcs-core' ) . '">' . bcs_core_icone( 'etoile' ) . '<span class="screen-reader-text">' . esc_html__( 'Belle performance', 'bcs-core' ) . '</span></span>';
				}
			}
			$html .= '</p>';
			if ( ! $forfait ) {
				$html .= bcs_core_bilan_joueur( $j );
				$marques = '';
				if ( ! $equipe && isset( $distinctions[ $j['distinction'] ?? '' ] ) ) {
					$marques .= bcs_core_pastille_distinction( bcs_core_accorder( $distinctions[ $j['distinction'] ], $feminin ) );
				}
				if ( '' !== $marques ) {
					$html .= '<p class="bcs-joueur__marques">' . $marques . '</p>';
				}
				if ( '' !== (string) ( $j['note'] ?? '' ) ) {
					$html .= '<p class="bcs-joueur__mot">« ' . esc_html( (string) $j['note'] ) . ' »</p>';
				}
			}
			$html .= '</div>' . ( $forfait ? '' : bcs_core_chiffres_joueur( $j, $colonnes ) ) . '</li>';
		}
		return $html . '</ol>';
	};

	$html = bcs_core_tete_section( '' !== $surtitre ? $surtitre : __( 'Équipe', 'bcs-core' ), __( 'Les joueurs du BCS', 'bcs-core' ) );
	if ( ! $par_poule ) {
		return bcs_core_envelopper( 'bcs-joueurs-resultat', $html . $lignes( $liste, $equipe ? ' bcs-joueurs--equipe' : '' ) );
	}
	$html .= '<div class="bcs-poules-joueurs">';
	foreach ( $groupes as $poule => $joueurs ) {
		$poule = (string) $poule;
		$infos = array();
		foreach ( $r['feuilles'] as $f ) {
			if ( '' !== $poule && (string) ( $f['libelle'] ?? '' ) === $poule ) {
				if ( '' !== (string) ( $f['lieu'] ?? '' ) && (string) $f['lieu'] !== $poule ) {
					$infos[] = (string) $f['lieu'];
				}
				if ( (int) ( $f['joueurs'] ?? 0 ) > 0 ) {
					/* translators: %d: nombre de joueurs de la poule. */
					$infos[] = sprintf( _n( '%d joueur', '%d joueurs', (int) $f['joueurs'], 'bcs-core' ), (int) $f['joueurs'] );
				}
				break;
			}
		}
		$html .= '<section class="bcs-poule-joueurs"><h3 class="bcs-poule-joueurs__titre">' . esc_html( '' !== $poule ? $poule : __( 'Autres joueurs', 'bcs-core' ) ) . '</h3>';
		if ( $infos ) {
			$html .= '<p class="bcs-poule-joueurs__infos">' . esc_html( implode( ' · ', $infos ) ) . '</p>';
		}
		$html .= $lignes( $joueurs, ' bcs-joueurs--poule' ) . '</section>';
	}
	return bcs_core_envelopper( 'bcs-joueurs-resultat', $html . '</div>' );
}

/**
 * Bloc bcs/resultat-mot : le mot du club (contenu de la fiche) et la photo de la journée (image mise en avant).
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_mot( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Le mot du club', 'bcs-core' ) );
	}
	$texte = trim( (string) get_post_field( 'post_content', $id ) );
	$photo = (int) get_post_thumbnail_id( $id );
	if ( '' === $texte && ! $photo ) {
		return '';
	}

	$html = '<div class="bcs-mot__texte">';
	if ( '' !== $texte ) {
		$texte = has_blocks( $texte ) ? do_blocks( $texte ) : wpautop( $texte );
		$html .= '<p class="is-style-bcs-surtitre">' . esc_html__( 'Le mot du club', 'bcs-core' ) . '</p><div class="bcs-mot__contenu">' . wp_kses_post( $texte ) . '</div>';
	}
	$html .= '</div>';
	if ( $photo ) {
		$legende = trim( (string) wp_get_attachment_caption( $photo ) );
		$alt     = trim( (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) );
		$html   .= '<div class="bcs-mot__photo">' . bcs_core_image_agrandissable( $photo, '' !== $alt ? $alt : __( 'Photo de la journée', 'bcs-core' ), 'bcs-photo-journee' );
		if ( '' !== $legende ) {
			$html .= '<p class="bcs-mot__legende">' . esc_html( $legende ) . '</p>';
		}
		$html .= '</div>';
	}
	return bcs_core_envelopper( 'bcs-mot' . ( $photo ? ' bcs-mot--photo' : '' ) . ( '' === $texte ? ' bcs-mot--sans-texte' : '' ), $html );
}

/**
 * Fichier d'une feuille de match : adresse, format (PDF, Excel, Photo) et poids lisibles.
 *
 * @param array $f Feuille.
 * @return array{url: string, format: string, poids: string, image: bool}
 */
function bcs_core_fichier_feuille( array $f ): array {
	$media = (int) ( $f['fichier'] ?? 0 );
	$url   = $media ? (string) wp_get_attachment_url( $media ) : (string) ( $f['url'] ?? '' );
	$ext   = strtolower( (string) pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	$noms  = array(
		'pdf'  => 'PDF',
		'xlsx' => 'Excel',
		'xls'  => 'Excel',
		'ods'  => 'Tableur',
	);
	$image = $media ? wp_attachment_is_image( $media ) : in_array( $ext, array( 'jpg', 'jpeg', 'png', 'webp', 'gif' ), true );
	$poids = '';
	if ( $media ) {
		$meta   = wp_get_attachment_metadata( $media );
		$octets = (int) ( is_array( $meta ) ? ( $meta['filesize'] ?? 0 ) : 0 );
		if ( ! $octets ) {
			$chemin = get_attached_file( $media );
			$octets = $chemin && file_exists( $chemin ) ? (int) filesize( $chemin ) : 0;
		}
		$poids = $octets ? str_replace( '.', ',', size_format( $octets, $octets < MB_IN_BYTES ? 0 : 1 ) ) : '';
	}
	return array(
		'url'    => $url,
		'format' => $image ? __( 'Photo', 'bcs-core' ) : ( $noms[ $ext ] ?? strtoupper( $ext ) ),
		'poids'  => $poids,
		'image'  => $image,
	);
}

/**
 * Visuel d'une feuille de match : image ou aperçu agrandissable (visionneuse des images de WordPress),
 * vignette du format à défaut ; rien sans fichier.
 *
 * @param array  $f       Feuille.
 * @param string $titre   Intitulé de la feuille.
 * @param array  $fichier Fichier (bcs_core_fichier_feuille).
 */
function bcs_core_visuel_feuille( array $f, string $titre, array $fichier ): string {
	if ( '' === $fichier['url'] ) {
		return '';
	}
	/* translators: %s: intitulé de la feuille (Poule B, BCS – La Saussaye). */
	$alt = sprintf( __( 'Feuille de match : %s', 'bcs-core' ), $titre );
	foreach ( array( (int) ( $f['apercu'] ?? 0 ), (int) ( $f['fichier'] ?? 0 ) ) as $media ) {
		if ( $media && wp_attachment_is_image( $media ) ) {
			return bcs_core_image_agrandissable( $media, $alt, 'bcs-feuille__image' );
		}
	}
	// Un PDF dont WordPress a tiré une image (serveur équipé d'Imagick).
	$media = (int) ( $f['fichier'] ?? 0 );
	if ( $media && ! $fichier['image'] ) {
		$img = wp_get_attachment_image( $media, 'large', false, array( 'alt' => $alt ) );
		if ( '' !== $img ) {
			return '<figure class="bcs-feuille__image"><a href="' . esc_url( $fichier['url'] ) . '" target="_blank" rel="noopener">' . $img . '</a></figure>';
		}
	}
	// Feuille gardée sur l'ancien site (anciens résultats) : son aperçu, ou l'image elle-même.
	$apercu = ! empty( $f['apercu_url'] ) ? (string) $f['apercu_url'] : ( $fichier['image'] ? $fichier['url'] : '' );
	if ( '' !== $apercu ) {
		return '<figure class="bcs-feuille__image"><a href="' . esc_url( $fichier['url'] ) . '" target="_blank" rel="noopener"><img src="' . esc_url( $apercu ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async"></a></figure>';
	}
	return '<a class="bcs-feuille__fichier" href="' . esc_url( $fichier['url'] ) . '" target="_blank" rel="noopener"><span class="bcs-feuille__format" aria-hidden="true">' . esc_html( $fichier['format'] ) . '</span><span>' . esc_html__( 'Ouvrir la feuille de match', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html( $titre ) . '</span></span></a>';
}

/**
 * Bloc bcs/resultat-feuilles : une carte par poule ou par rencontre, avec sa feuille,
 * agrandissable, à ouvrir (zoom du navigateur) ou à télécharger.
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_feuilles( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Feuilles de match', 'bcs-core' ) );
	}
	$r          = bcs_core_resultat( $id );
	$individuel = 'individuel' === $r['type'];
	// Une feuille sans fichier garde sa carte : « pas encore déposée », avec le lien vers les feuilles de la Ligue.
	if ( ! $r['feuilles'] ) {
		return '';
	}
	$nombre     = count( $r['feuilles'] );
	$titre      = _n( 'Feuille de match', 'Feuilles de match', $nombre, 'bcs-core' );

	$html = bcs_core_tete_section( '', $titre ) . '<div class="bcs-feuilles' . ( 1 === $nombre ? ' bcs-feuilles--une' : '' ) . '">';
	foreach ( $r['feuilles'] as $n => $f ) {
		$intitule = '' !== (string) ( $f['libelle'] ?? '' ) ? (string) $f['libelle'] : ( 1 === $nombre ? __( 'Feuille de match', 'bcs-core' ) : sprintf( /* translators: %d: numéro de la feuille. */ __( 'Feuille %d', 'bcs-core' ), $n + 1 ) );
		$fichier  = bcs_core_fichier_feuille( $f );

		$html .= '<article class="bcs-feuille"><h3 class="bcs-feuille__titre">' . esc_html( $intitule ) . '</h3>';
		$infos = array();
		if ( $individuel && '' !== (string) ( $f['lieu'] ?? '' ) ) {
			$infos[] = (string) $f['lieu'];
		}
		if ( $individuel && (int) ( $f['joueurs'] ?? 0 ) > 0 ) {
			/* translators: %d: nombre de joueurs de la poule. */
			$infos[] = sprintf( _n( '%d joueur', '%d joueurs', (int) $f['joueurs'], 'bcs-core' ), (int) $f['joueurs'] );
		}
		if ( $infos ) {
			$html .= '<p class="bcs-feuille__infos">' . esc_html( implode( ' · ', $infos ) ) . '</p>';
		}
		if ( '' === $fichier['url'] ) {
			$ligue = bcs_core_lien_feuilles_ligue();
			$html .= '<div class="bcs-feuille__attente"><p>' . esc_html__( 'La feuille de match n’a pas encore été déposée sur le site.', 'bcs-core' ) . '</p>';
			if ( '' !== $ligue ) {
				$html .= '<p><a href="' . esc_url( $ligue ) . '" target="_blank" rel="noopener">' . esc_html__( 'Voir les feuilles de match de la Ligue de Normandie', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'bcs-core' ) . '</span></a></p>';
			}
			$html .= '</div>';
		}
		$html .= bcs_core_visuel_feuille( $f, $intitule, $fichier );
		if ( '' !== $fichier['url'] ) {
			$details = implode( ', ', array_filter( array( $fichier['format'], $fichier['poids'] ) ) );
			$cache   = '<span class="screen-reader-text"> : ' . esc_html( $intitule ) . '</span>';
			// « Ouvrir » : le navigateur affiche une photo ou un PDF (et permet d'y zoomer) ;
			// un tableur ne s'affiche pas, on ouvre alors son aperçu.
			$grand = $fichier['image'] || 'PDF' === $fichier['format'] ? $fichier['url'] : ( ! empty( $f['apercu'] ) ? (string) wp_get_attachment_url( (int) $f['apercu'] ) : '' );
			$html .= '<div class="wp-block-buttons bcs-feuille__actions">';
			if ( '' !== $grand ) {
				$html .= '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $grand ) . '" target="_blank" rel="noopener">' . esc_html__( 'Ouvrir', 'bcs-core' ) . $cache . '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'bcs-core' ) . '</span></a></div>';
			}
			$html .= '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $fichier['url'] ) . '" download>' . esc_html__( 'Télécharger', 'bcs-core' ) . $cache . '</a></div>';
			$html   .= '</div>';
			if ( '' !== $details ) {
				$html .= '<p class="bcs-feuille__format-texte">' . esc_html( $details ) . '</p>';
			}
		}
		$html .= '</article>';
	}
	return bcs_core_envelopper( 'bcs-feuilles-resultat', $html . '</div>' );
}

/*
 * ---------------------------------------------------------------------------
 * Agenda
 * ---------------------------------------------------------------------------
 */

/**
 * Genres de dates : slug => libellé de l'étiquette.
 *
 * @return array<string, string>
 */
function bcs_core_genres_agenda(): array {
	return array(
		'formation'   => __( 'Formation', 'bcs-core' ),
		'equipe'      => __( 'Équipe', 'bcs-core' ),
		'individuel'  => __( 'Individuel', 'bcs-core' ),
		'vie-du-club' => __( 'Vie du club', 'bcs-core' ),
	);
}

/**
 * Dates de l'agenda publiées, dans l'ordre.
 *
 * @param array $args Clés : genres (slugs), depuis, jusqua (AAAA-MM-JJ, inclus), nombre (0 = toutes),
 *                    ordre (ASC ou DESC), taxonomie et terme (filtre supplémentaire).
 * @return WP_Post[]
 */
function bcs_core_dates( array $args ): array {
	$meta = array( 'relation' => 'AND' );
	if ( ! empty( $args['depuis'] ) ) {
		$meta[] = array(
			'key'     => 'bcs_date',
			'value'   => $args['depuis'],
			'compare' => '>=',
		);
	}
	if ( ! empty( $args['jusqua'] ) ) {
		$meta[] = array(
			'key'     => 'bcs_date',
			'value'   => $args['jusqua'],
			'compare' => '<=',
		);
	}
	$taxonomies = array();
	if ( ! empty( $args['genres'] ) ) {
		$taxonomies[] = array(
			'taxonomy' => 'bcs_genre',
			'field'    => 'slug',
			'terms'    => (array) $args['genres'],
		);
	}
	if ( ! empty( $args['taxonomie'] ) && ! empty( $args['terme'] ) ) {
		$taxonomies[] = array(
			'taxonomy' => $args['taxonomie'],
			'field'    => 'term_id',
			'terms'    => (int) $args['terme'],
		);
	}
	$requete = array(
		'post_type'      => 'bcs_agenda',
		'post_status'    => 'publish',
		'posts_per_page' => ! empty( $args['nombre'] ) ? (int) $args['nombre'] : 200,
		'no_found_rows'  => true,
		'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => array(
			'meta_value' => 'DESC' === ( $args['ordre'] ?? 'ASC' ) ? 'DESC' : 'ASC',
			'title'      => 'ASC',
		),
		'meta_query'     => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	);
	if ( $taxonomies ) {
		$requete['tax_query'] = $taxonomies; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}
	return get_posts( $requete );
}

/**
 * Contenu lié publié (résultat ou compte rendu d'une date), ou 0.
 *
 * @param int    $date Date d'agenda.
 * @param string $cle  bcs_resultat_id ou bcs_compte_rendu_id.
 */
function bcs_core_lien_publie( int $date, string $cle ): int {
	$id = (int) get_post_meta( $date, $cle, true );
	return $id && 'publish' === get_post_status( $id ) ? $id : 0;
}

/**
 * Une ligne datée, commune à l'agenda et à la liste des résultats : jour, titre (lien facultatif, qui couvre
 * toute la ligne), lignes de détail, et à droite une étiquette ou un lien.
 *
 * @param array $l Clés jour (AAAA-MM-JJ), genre (classe), passee, titre, url, lignes (HTML), droite (HTML).
 */
function bcs_core_ligne_datee( array $l ): string {
	list( $annee, $mois, $numero ) = array_map( 'intval', explode( '-', (string) $l['jour'] ) );
	$semaine                       = array( 1 => 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.', 'dim.' );
	$jour_semaine                  = $semaine[ (int) gmdate( 'N', (int) gmmktime( 12, 0, 0, $mois, $numero, $annee ) ) ];
	$url                           = (string) ( $l['url'] ?? '' );

	$html  = '<li class="bcs-date bcs-date--' . esc_attr( (string) $l['genre'] ) . ( ! empty( $l['passee'] ) ? ' bcs-date--passee' : '' ) . ( '' !== $url ? ' bcs-date--lien' : '' ) . '">';
	$html .= '<p class="bcs-date__jour"><time datetime="' . esc_attr( (string) $l['jour'] ) . '"><span class="bcs-date__semaine">' . esc_html( $jour_semaine ) . '</span> <b>' . (int) $numero . '</b> <span class="bcs-date__mois">' . esc_html( bcs_core_mois_courts()[ $mois ] ) . '</span></time></p>';
	$titre = esc_html( (string) $l['titre'] );
	$html .= '<div class="bcs-date__quoi"><p class="bcs-date__titre">' . ( '' !== $url ? '<a href="' . esc_url( $url ) . '">' . $titre . '</a>' : $titre ) . '</p>';
	foreach ( (array) $l['lignes'] as $ligne ) {
		if ( '' !== $ligne ) {
			$html .= '<p class="bcs-date__detail">' . $ligne . '</p>';
		}
	}
	return $html . '</div><p class="bcs-date__droite">' . (string) $l['droite'] . '</p></li>';
}

/**
 * Pastille d'un genre de l'agenda ou d'un type de résultat.
 *
 * @param string $genre formation, equipe, individuel, vie-du-club.
 */
function bcs_core_pastille_genre( string $genre ): string {
	$genres = bcs_core_genres_agenda();
	if ( ! isset( $genres[ $genre ] ) ) {
		return '';
	}
	return '<span class="bcs-pastille bcs-pastille--' . esc_attr( 'vie-du-club' === $genre ? 'vie' : $genre ) . '">' . esc_html( $genres[ $genre ] ) . '</span>';
}

/**
 * Une ligne de l'agenda : jour, titre, détails selon le genre, étiquette du genre ; la ligne mène au résultat
 * ou au compte rendu, s'il y en a un.
 *
 * @param WP_Post $date Date d'agenda.
 */
function bcs_core_ligne_agenda( WP_Post $date ): string {
	$jour  = (string) get_post_meta( $date->ID, 'bcs_date', true );
	$genre = (string) bcs_core_terme( $date->ID, 'bcs_genre', 'slug' );
	if ( ! bcs_core_date_valide( $jour ) ) {
		return '';
	}
	$passee = $jour < current_time( 'Y-m-d' );
	$heure  = (string) get_post_meta( $date->ID, 'bcs_heure', true );
	$lieu   = (string) get_post_meta( $date->ID, 'bcs_lieu', true );
	$note   = (string) get_post_meta( $date->ID, 'bcs_note', true );

	$lignes  = array();
	$details = array();
	if ( 'individuel' === $genre ) {
		$engages = array_filter( array_map( static fn( $e ) => (string) ( $e['nom'] ?? '' ), (array) get_post_meta( $date->ID, 'bcs_engages', true ) ) );
		if ( $engages ) {
			$lignes[] = '<span class="bcs-date__engages">' . esc_html( implode( ', ', $engages ) ) . '</span>';
		}
		$poules = array();
		foreach ( (array) get_post_meta( $date->ID, 'bcs_poules', true ) as $poule ) {
			$nom = trim( (string) ( $poule['nom'] ?? '' ) );
			$ou  = trim( (string) ( $poule['lieu'] ?? '' ) );
			if ( '' !== $nom && '' !== $ou ) {
				/* translators: 1: poule (Poule B), 2: ville. */
				$poules[] = sprintf( __( '%1$s à %2$s', 'bcs-core' ), $nom, $ou );
			}
		}
		$details = array_merge( array( $heure ), $poules ? $poules : array( $lieu ) );
	} elseif ( 'equipe' === $genre ) {
		$domicile   = (bool) get_post_meta( $date->ID, 'bcs_domicile', true );
		$adversaire = trim( (string) get_post_meta( $date->ID, 'bcs_adversaire', true ) );
		$details    = array(
			$heure,
			/* translators: %s: club ou équipe adverse. */
			'' !== $adversaire ? sprintf( __( 'contre %s', 'bcs-core' ), $adversaire ) : '',
			bcs_core_lieu_rencontre( $lieu, $adversaire, $domicile ),
		);
	} elseif ( 'formation' === $genre ) {
		$animateur = (string) get_post_meta( $date->ID, 'bcs_animateur', true );
		$groupes   = (array) get_post_meta( $date->ID, 'bcs_groupes', true );
		$liste     = bcs_core_groupes_formation();
		if ( 'stage' !== get_post_meta( $date->ID, 'bcs_seance', true ) && $groupes ) {
			$html = '';
			foreach ( $groupes as $g ) {
				$cle = (string) ( $g['groupe'] ?? '' );
				if ( ! isset( $liste[ $cle ] ) ) {
					continue;
				}
				// L'horaire de la séance, sinon l'horaire habituel du groupe (liste des groupes).
				$horaire = trim( (string) ( $g['horaire'] ?? '' ) );
				$horaire = '' !== $horaire ? $horaire : trim( (string) $liste[ $cle ]['horaire'] );
				$html   .= '<span class="bcs-date__groupe"><b>' . esc_html( $liste[ $cle ]['libelle'] ) . '</b>' . ( '' !== $horaire ? ' ' . esc_html( $horaire ) : '' ) . '</span>';
			}
			$lignes[] = $html;
			$details  = array( '' !== $lieu && __( 'Au club', 'bcs-core' ) !== $lieu ? $lieu : '' );
		} else {
			$details = array( $heure, $lieu );
		}
		if ( '' !== $animateur ) {
			/* translators: %s: prénom de l'animateur. */
			$details[] = sprintf( __( 'avec %s', 'bcs-core' ), $animateur );
		}
	} else {
		$details = array( $heure, $lieu );
	}
	$details = array_filter( array_map( 'trim', $details ) );
	if ( $details ) {
		$lignes[] = esc_html( implode( ' · ', $details ) );
	}
	if ( '' !== $note ) {
		$lignes[] = '<span class="bcs-date__note">' . esc_html( $note ) . '</span>';
	}

	$resultat = bcs_core_lien_publie( $date->ID, 'bcs_resultat_id' );
	$compte   = bcs_core_lien_publie( $date->ID, 'bcs_compte_rendu_id' );
	if ( $passee && ! $resultat && ! $compte ) {
		array_unshift( $lignes, '<span class="bcs-date__terminee">' . esc_html__( 'Terminé', 'bcs-core' ) . '</span>' );
	}
	// La ligne entière mène au résultat, sinon au compte rendu ; à droite, l'étiquette du genre.
	$fiche = $resultat ? $resultat : $compte;

	return bcs_core_ligne_datee(
		array(
			'jour'   => $jour,
			'genre'  => $genre,
			'passee' => $passee,
			'titre'  => get_the_title( $date ),
			'url'    => $fiche ? (string) get_permalink( $fiche ) : '',
			'lignes' => $lignes,
			'droite' => bcs_core_pastille_genre( $genre ),
		)
	);
}

/**
 * Liste de lignes datées, rangées par mois (intertitre « Décembre 2026 ») ou non.
 *
 * @param array<int, array{0: string, 1: string}> $lignes  Date AAAA-MM-JJ et HTML de la ligne.
 * @param bool                                    $mois    Ranger par mois.
 * @param int                                     $niveau  Niveau des intertitres de mois.
 * @param string                                  $ancre   Mois (AAAA-MM) dont l'intertitre porte l'ancre
 *                                                         #mois-en-cours : le premier mois de la liste à partir
 *                                                         de celui-ci, sinon le dernier. Vide : pas d'ancre.
 */
function bcs_core_lignes_par_mois( array $lignes, bool $mois, int $niveau = 3, string $ancre = '' ): string {
	$lignes = array_values( array_filter( $lignes, static fn( $l ) => '' !== $l[1] ) );
	$cible  = '';
	if ( $mois && '' !== $ancre && $lignes ) {
		$cible = substr( $lignes[ count( $lignes ) - 1 ][0], 0, 7 );
		foreach ( $lignes as $l ) {
			if ( substr( $l[0], 0, 7 ) >= $ancre ) {
				$cible = substr( $l[0], 0, 7 );
				break;
			}
		}
	}
	$html    = '';
	$courant = '';
	foreach ( $lignes as list( $jour, $ligne ) ) {
		$cle = $mois ? substr( $jour, 0, 7 ) : 'liste';
		if ( $cle !== $courant ) {
			$html   .= '' === $courant ? '' : '</ul>';
			$courant = $cle;
			if ( $mois ) {
				$nom   = bcs_core_mois()[ (int) substr( $jour, 5, 2 ) ] ?? '';
				$html .= '<h' . $niveau . ' class="bcs-agenda__mois"' . ( $cle === $cible ? ' id="mois-en-cours"' : '' ) . '>' . esc_html( ucfirst( $nom ) . ' ' . substr( $jour, 0, 4 ) ) . '</h' . $niveau . '>';
			}
			$html .= '<ul class="bcs-dates">';
		}
		$html .= $ligne;
	}
	return '' === $courant ? '' : $html . '</ul>';
}

/**
 * Liste de dates de l'agenda, rangées par mois ou non.
 *
 * @param WP_Post[] $dates  Dates.
 * @param bool      $mois   Ranger par mois, avec un intertitre.
 * @param int       $niveau Niveau des intertitres de mois.
 */
function bcs_core_liste_dates( array $dates, bool $mois, int $niveau = 3 ): string {
	return bcs_core_lignes_par_mois(
		array_map( static fn( $d ) => array( (string) get_post_meta( $d->ID, 'bcs_date', true ), bcs_core_ligne_agenda( $d ) ), $dates ),
		$mois,
		$niveau
	);
}

/**
 * Genre choisi par les filtres de l'agenda (?genre=formation), ou vide.
 */
function bcs_core_genre_filtre(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple filtre d'affichage.
	$genre = isset( $_GET['genre'] ) ? sanitize_key( wp_unslash( $_GET['genre'] ) ) : '';
	return isset( bcs_core_genres_agenda()[ $genre ] ) ? $genre : '';
}

/**
 * Page de l'agenda du club (ID 140 : l'ancienne page Agenda, gardée sous le même ID).
 */
function bcs_core_url_agenda(): string {
	$page = (int) apply_filters( 'bcs_core_page_agenda', 140 );
	return $page && 'publish' === get_post_status( $page ) ? (string) get_permalink( $page ) : '';
}

/**
 * Saison demandée à l'agenda (/agenda/?saison=2025-2026) : « 2025/2026 », ou vide.
 */
function bcs_core_saison_agenda_demandee(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple choix d'affichage.
	$saison = isset( $_GET['saison'] ) ? sanitize_key( wp_unslash( $_GET['saison'] ) ) : '';
	if ( ! preg_match( '/^(\d{4})-(\d{4})$/', $saison, $annees ) || (int) $annees[2] !== (int) $annees[1] + 1 ) {
		return '';
	}
	return $annees[1] . '/' . $annees[2];
}

/**
 * Saisons de l'agenda, de la plus récente à la plus ancienne (« 2026/2027 ») : celles qui ont des dates, des
 * résultats ou des comptes rendus, et toujours la saison en cours. Liste gardée en cache, vidée à chaque
 * changement d'une date ou d'un compte rendu (les saisons des résultats sont celles de leur liste).
 *
 * @return string[]
 */
function bcs_core_saisons_agenda(): array {
	$saisons = get_transient( 'bcs_core_saisons_agenda' );
	if ( ! is_array( $saisons ) ) {
		$saisons = array();
		$dates   = get_posts(
			array(
				'post_type'      => 'bcs_agenda',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		update_meta_cache( 'post', $dates );
		foreach ( $dates as $id ) {
			$saisons[] = bcs_core_saison( (string) get_post_meta( (int) $id, 'bcs_date', true ) );
		}
		foreach ( get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
				'meta_key'       => 'bcs_modele_cr', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		) as $article ) {
			$saisons[] = bcs_core_saison( bcs_core_jour_du_compte_rendu( $article ) );
		}
		$saisons = array_values( array_unique( array_filter( $saisons ) ) );
		set_transient( 'bcs_core_saisons_agenda', $saisons, DAY_IN_SECONDS );
	}
	if ( post_type_exists( 'bcs_resultat' ) ) {
		$saisons = array_merge( $saisons, array_values( bcs_core_saisons_resultats() ) );
	}
	$saisons[] = bcs_core_saison( current_time( 'Y-m-d' ) );
	$saisons   = array_values( array_unique( $saisons ) );
	rsort( $saisons );
	return $saisons;
}

/**
 * Vide la liste des saisons de l'agenda quand une date ou un compte rendu change.
 *
 * @param int $post_id Contenu.
 */
function bcs_core_oublier_saisons_agenda( int $post_id ): void {
	if ( in_array( get_post_type( $post_id ), array( 'bcs_agenda', 'post' ), true ) ) {
		delete_transient( 'bcs_core_saisons_agenda' );
	}
}
add_action( 'save_post', 'bcs_core_oublier_saisons_agenda' );
add_action( 'before_delete_post', 'bcs_core_oublier_saisons_agenda' );
add_action( 'trashed_post', 'bcs_core_oublier_saisons_agenda' );
add_action( 'untrashed_post', 'bcs_core_oublier_saisons_agenda' );

/**
 * Vide la liste des saisons de l'agenda quand le jour d'une date est écrit.
 *
 * @param int    $meta    Méta.
 * @param int    $post_id Contenu.
 * @param string $cle     Clé de la méta.
 */
function bcs_core_oublier_saisons_agenda_meta( $meta, $post_id, $cle ): void {
	if ( 'bcs_date' === $cle ) {
		bcs_core_oublier_saisons_agenda( (int) $post_id );
	}
}
add_action( 'added_post_meta', 'bcs_core_oublier_saisons_agenda_meta', 10, 3 );
add_action( 'updated_post_meta', 'bcs_core_oublier_saisons_agenda_meta', 10, 3 );

/**
 * Adresse de l'agenda d'une saison (« 2025/2026 ») : la saison en cours a l'adresse de l'agenda, sans paramètre,
 * et s'ouvre sur le mois en cours.
 *
 * @param string $saison Saison.
 * @param string $base   Adresse de départ (filtres gardés), l'agenda du club par défaut.
 */
function bcs_core_lien_saison_agenda( string $saison, string $base = '' ): string {
	$base = remove_query_arg( 'saison', '' !== $base ? $base : bcs_core_url_agenda() );
	if ( '' === $base ) {
		return '';
	}
	return bcs_core_saison( current_time( 'Y-m-d' ) ) === $saison ? $base . '#mois-en-cours' : add_query_arg( 'saison', sanitize_title( $saison ), $base ) . '#agenda';
}

/**
 * Liens vers la saison précédente et la suivante, communs à l'agenda et aux résultats.
 *
 * @param string   $avant  Saison précédente (« 2025/2026 »), ou vide.
 * @param string   $apres  Saison suivante, ou vide.
 * @param callable $lien   Adresse d'une saison.
 */
function bcs_core_nav_saisons( string $avant, string $apres, callable $lien ): string {
	if ( '' === $avant && '' === $apres ) {
		return '';
	}
	$html = '<nav class="bcs-saisons" aria-label="' . esc_attr__( 'Autres saisons', 'bcs-core' ) . '">';
	if ( '' !== $avant ) {
		/* translators: %s: saison (« 2025/2026 »). */
		$html .= '<a class="bcs-saisons__lien bcs-saisons__lien--avant" href="' . esc_url( $lien( $avant ) ) . '"><span aria-hidden="true">←</span> ' . esc_html( sprintf( __( 'Saison %s', 'bcs-core' ), $avant ) ) . '</a>';
	}
	if ( '' !== $apres ) {
		/* translators: %s: saison (« 2026/2027 »). */
		$html .= '<a class="bcs-saisons__lien bcs-saisons__lien--apres" href="' . esc_url( $lien( $apres ) ) . '">' . esc_html( sprintf( __( 'Saison %s', 'bcs-core' ), $apres ) ) . ' <span aria-hidden="true">→</span></a>';
	}
	return $html . '</nav>';
}

/**
 * Bloc bcs/saisons-resultats : une carte par saison qui a des résultats, de la plus récente à la plus ancienne,
 * menant aux résultats de cette saison (/resultats/?bcs_saison=2024-2025). Sans résultat, rien ne s'affiche.
 */
function bcs_core_bloc_saisons_resultats(): string {
	if ( ! taxonomy_exists( 'bcs_saison' ) ) {
		return '';
	}
	$termes = get_terms(
		array(
			'taxonomy'   => 'bcs_saison',
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'DESC',
		)
	);
	if ( ! is_array( $termes ) || ! $termes ) {
		return '';
	}
	$archive  = (string) get_post_type_archive_link( 'bcs_resultat' );
	$courante = sanitize_title( bcs_core_saison( current_time( 'Y-m-d' ) ) );
	$html     = '<ul class="bcs-galerie-saisons">';
	foreach ( $termes as $t ) {
		$html .= '<li><a class="bcs-galerie-saisons__carte" href="' . esc_url( add_query_arg( 'bcs_saison', $t->slug, $archive ) . '#resultats' ) . '">';
		$html .= $t->slug === $courante ? '<span class="bcs-galerie-saisons__etiquette">' . esc_html__( 'Saison en cours', 'bcs-core' ) . '</span>' : '';
		/* translators: %s: saison (« 2024/2025 »). */
		$html .= '<span class="bcs-galerie-saisons__saison">' . esc_html( sprintf( __( 'Saison %s', 'bcs-core' ), $t->name ) ) . '</span>';
		/* translators: %d: nombre de résultats. */
		$html .= '<span class="bcs-galerie-saisons__nombre">' . esc_html( sprintf( _n( '%d résultat', '%d résultats', (int) $t->count, 'bcs-core' ), (int) $t->count ) ) . '</span>';
		$html .= '<span class="bcs-galerie-saisons__suite">' . esc_html__( 'Voir les résultats', 'bcs-core' ) . ' <span aria-hidden="true">→</span></span></a></li>';
	}
	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto' ) ) . '>' . $html . '</ul></div>';
}

/**
 * Bloc bcs/agenda : dates du club, filtrables par genre (liens, sans JavaScript).
 * Sur un petit écran, les filtres s'ouvrent depuis le bas de l'écran, par la barre « Filtrer »
 * placée à la fin de l'agenda (attribut popover).
 *
 * Attributs : genres (« individuel,equipe »), nombre (0 = toutes), filtres, mois (rangement par mois),
 * saisons (l'agenda complet : une saison entière, du 1er septembre au 31 août, avec l'ancre #mois-en-cours,
 * une liste des saisons dans les filtres et les saisons voisines en bas), vide (message s'il n'y a aucune date).
 * L'attribut passees, ancien, n'a plus d'effet : la saison entière s'affiche.
 *
 * @param array $attributs Attributs.
 */
function bcs_core_bloc_agenda( $attributs ): string {
	$genres  = array_values( array_intersect( array_map( 'trim', explode( ',', (string) ( $attributs['genres'] ?? '' ) ) ), array_keys( bcs_core_genres_agenda() ) ) );
	$filtres = ! empty( $attributs['filtres'] );
	$choisi  = $filtres ? bcs_core_genre_filtre() : '';
	if ( '' !== $choisi && ( ! $genres || in_array( $choisi, $genres, true ) ) ) {
		$genres = array( $choisi );
	} else {
		$choisi = '';
	}
	$mois     = ! empty( $attributs['mois'] );
	$nombre   = max( 0, (int) ( $attributs['nombre'] ?? 0 ) );
	$today    = current_time( 'Y-m-d' );
	$depuis   = $mois ? substr( $today, 0, 8 ) . '01' : $today;
	$complet  = ! empty( $attributs['saisons'] );
	$courante = bcs_core_saison( $today );
	$saison   = $complet ? bcs_core_saison_agenda_demandee() : '';
	$saison   = '' !== $saison ? $saison : $courante;
	$ancre    = $filtres ? 'agenda' : '';
	$identite = '' !== $ancre ? array( 'id' => $ancre ) : array();
	$panneau  = '';
	static $numero = 0;

	$html = '';
	if ( $filtres ) {
		// Un seul formulaire : on choisit le type de date (et la saison), puis « Afficher ». Rien ne se recharge avant.
		$action  = remove_query_arg( array( 'genre', 'saison', 'paged' ) );
		$liens   = array( '' => __( 'Tout', 'bcs-core' ) ) + array_intersect_key( bcs_core_genres_agenda(), array_flip( array_map( 'trim', explode( ',', (string) ( $attributs['genres'] ?? '' ) ) ) ) );
		$liens   = count( $liens ) > 1 ? $liens : array( '' => __( 'Tout', 'bcs-core' ) ) + bcs_core_genres_agenda();
		$panneau = 'bcs-agenda-filtres' . ( ++$numero > 1 ? '-' . $numero : '' );
		$html   .= '<form id="' . esc_attr( $panneau ) . '" class="bcs-agenda__filtres bcs-panneau" popover method="get" action="' . esc_url( strtok( $action, '?' ) . '#' . $ancre ) . '" aria-labelledby="' . esc_attr( $panneau . '-titre' ) . '">' . bcs_core_tete_panneau( $panneau, __( 'Filtrer l’agenda', 'bcs-core' ) );
		$html   .= bcs_core_champs_caches( $action );
		$html   .= '<fieldset class="bcs-agenda__genres"><legend class="screen-reader-text">' . esc_html__( 'Type de date', 'bcs-core' ) . '</legend><ul>';
		foreach ( $liens as $slug => $libelle ) {
			$html .= '<li><label class="bcs-filtre bcs-pastille bcs-pastille--' . esc_attr( '' === $slug ? 'tout' : ( 'vie-du-club' === $slug ? 'vie' : $slug ) ) . '"><input type="radio" name="genre" value="' . esc_attr( $slug ) . '"' . checked( $slug, $choisi, false ) . '> ' . esc_html( $libelle ) . '</label></li>';
		}
		$html   .= '</ul></fieldset>';
		$bouton  = '<p class="bcs-filtres__actions"><button type="submit" class="wp-element-button">' . esc_html__( 'Afficher', 'bcs-core' ) . '</button></p>';
		$html   .= $complet ? '<div class="bcs-agenda__saison">' . bcs_core_choix_saison_agenda( $panneau, $saison ) . $bouton . '</div>' : $bouton;
		$html   .= '</form>';
	}

	if ( $complet ) {
		// L'agenda complet : la saison entière, de septembre à août, l'intertitre du mois en cours en ancre.
		$debut  = substr( $saison, 0, 4 );
		$lignes = bcs_core_entrees_agenda(
			array(
				'genres' => $genres,
				'depuis' => $debut . '-09-01',
				'jusqua' => ( (int) $debut + 1 ) . '-08-31',
			)
		);
		$html .= bcs_core_tete_saison_agenda( $saison, count( $lignes ) );
		$html .= $lignes ? bcs_core_lignes_par_mois( $lignes, true, 3, $saison === $courante ? substr( $today, 0, 7 ) : '' ) : '<p class="bcs-vide"' . ( $saison === $courante ? ' id="mois-en-cours"' : '' ) . '>' . esc_html( '' !== $choisi ? __( 'Aucune date de ce type cette saison.', 'bcs-core' ) : __( 'Aucune date dans l’agenda cette saison.', 'bcs-core' ) ) . '</p>';
		$html .= bcs_core_nav_saisons_agenda( $saison );
		if ( '' !== $panneau ) {
			$html .= bcs_core_barre_filtre( $panneau, '' !== $choisi ? 1 : 0 );
		}
		if ( $saison === $courante ) {
			wp_enqueue_script_module( 'bcs-core-agenda' );
		}
		return '<div ' . get_block_wrapper_attributes( array_merge( array( 'class' => 'bcs-auto bcs-agenda bcs-agenda--saison' ), $identite ) ) . '>' . $html . '</div>';
	}

	$dates = bcs_core_dates(
		array(
			'genres' => $genres,
			'depuis' => $depuis,
			'nombre' => $nombre,
		)
	);
	if ( $dates ) {
		$html .= bcs_core_liste_dates( $dates, $mois );
	} else {
		$vide = (string) ( $attributs['vide'] ?? '' );
		if ( '' === $vide ) {
			$vide = array( 'formation' ) === $genres ? __( 'Pas de séance programmée pour le moment. Contactez le club.', 'bcs-core' ) : __( 'Aucune date à venir pour le moment.', 'bcs-core' );
		}
		$html .= '<p class="bcs-vide">' . esc_html( '' !== $choisi ? __( 'Aucune date de ce type à venir pour le moment.', 'bcs-core' ) : $vide ) . '</p>';
	}

	if ( '' !== $panneau ) {
		$html .= bcs_core_barre_filtre( $panneau, '' !== $choisi ? 1 : 0 );
	}

	return '<div ' . get_block_wrapper_attributes( array_merge( array( 'class' => 'bcs-auto bcs-agenda' ), $identite ) ) . '>' . $html . '</div>';
}

/**
 * Choix de la saison dans les filtres de l'agenda : une liste (formulaire ordinaire, sans JavaScript, envoyé par
 * le bouton « Afficher » des filtres). La liste porte data-bcs-liste : le thème peut la remplacer par la sienne.
 *
 * @param string $panneau Identifiant du panneau des filtres.
 * @param string $saison  Saison affichée (« 2025/2026 »).
 */
function bcs_core_choix_saison_agenda( string $panneau, string $saison ): string {
	$id   = $panneau . '-saison';
	$html = '<p class="bcs-filtres__champ"><label for="' . esc_attr( $id ) . '">' . esc_html__( 'Saison', 'bcs-core' ) . '</label><select id="' . esc_attr( $id ) . '" name="saison" data-bcs-liste>';
	foreach ( bcs_core_saisons_agenda() as $s ) {
		$html .= '<option value="' . esc_attr( sanitize_title( $s ) ) . '"' . selected( $saison, $s, false ) . '>' . esc_html( $s ) . '</option>';
	}
	return $html . '</select></p>';
}

/**
 * Champs cachés qui reprennent les paramètres d'une adresse : un formulaire GET remplace le « ?… » de son action
 * (indispensable en permaliens simples, /?page_id=140).
 *
 * @param string $url Adresse d'action du formulaire.
 */
function bcs_core_champs_caches( string $url ): string {
	$requete = (string) wp_parse_url( $url, PHP_URL_QUERY );
	if ( '' === $requete ) {
		return '';
	}
	parse_str( $requete, $parametres );
	$html = '';
	foreach ( $parametres as $nom => $valeur ) {
		if ( is_scalar( $valeur ) ) {
			$html .= '<input type="hidden" name="' . esc_attr( (string) $nom ) . '" value="' . esc_attr( (string) $valeur ) . '">';
		}
	}
	return $html;
}

/**
 * Lien « Revenir à la saison en cours », dans la tête de l'agenda ou des résultats d'une autre saison
 * (à droite du titre sur un grand écran, dessous sur un petit).
 *
 * @param string $url Adresse de la saison en cours.
 */
function bcs_core_retour_saison_en_cours( string $url ): string {
	if ( '' === $url ) {
		return '';
	}
	return '<p class="bcs-saisons bcs-saisons--retour"><a class="bcs-saisons__lien bcs-saisons__lien--retour" href="' . esc_url( $url ) . '"><span aria-hidden="true">↻</span> ' . esc_html__( 'Revenir à la saison en cours', 'bcs-core' ) . '</a></p>';
}

/**
 * Jour de l'évènement raconté par un compte rendu : celui de sa date d'agenda ; sinon (anciens comptes rendus)
 * la première date citée au début du titre ou du texte (« samedi 22 novembre », « 6 décembre 2025 ») dans les deux
 * mois qui précèdent la publication ; sinon le jour de publication.
 *
 * @param WP_Post $article Compte rendu.
 */
function bcs_core_jour_du_compte_rendu( WP_Post $article ): string {
	static $jours = array();
	if ( isset( $jours[ $article->ID ] ) ) {
		return $jours[ $article->ID ];
	}
	$publie = substr( (string) $article->post_date, 0, 10 );
	$jour   = $publie;
	$agenda = (int) get_post_meta( $article->ID, 'bcs_agenda_id', true );
	$date   = $agenda ? (string) get_post_meta( $agenda, 'bcs_date', true ) : '';
	if ( bcs_core_date_valide( $date ) ) {
		$jour = $date;
	} elseif ( bcs_core_date_valide( $publie ) ) {
		$mois  = array_flip( array_map( 'remove_accents', bcs_core_mois() ) );
		$texte = html_entity_decode( $article->post_title . ' ' . mb_substr( wp_strip_all_tags( (string) $article->post_content ), 0, 1500 ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$motif = '/\b(\d{1,2})(?:er|ᵉʳ)?\s+(janvier|f[ée]vrier|mars|avril|mai|juin|juillet|ao[uû]t|septembre|octobre|novembre|d[ée]cembre)(?:\s+(\d{4}))?\b/iu';
		$debut = gmdate( 'Y-m-d', (int) strtotime( $publie . ' -60 days' ) );
		preg_match_all( $motif, $texte, $trouves, PREG_SET_ORDER );
		foreach ( $trouves as $t ) {
			$numero = $mois[ remove_accents( mb_strtolower( $t[2] ) ) ] ?? 0;
			$annee  = ! empty( $t[3] ) ? (int) $t[3] : (int) substr( $publie, 0, 4 );
			$essai  = sprintf( '%04d-%02d-%02d', $annee, $numero, (int) $t[1] );
			if ( empty( $t[3] ) && $essai > $publie ) {
				$essai = sprintf( '%04d-%02d-%02d', $annee - 1, $numero, (int) $t[1] );
			}
			if ( $numero && bcs_core_date_valide( $essai ) && $essai <= $publie && $essai >= $debut ) {
				$jour = $essai;
				break;
			}
		}
	}
	$jours[ $article->ID ] = $jour;
	return $jour;
}

/**
 * Vrai si le contenu (résultat ou compte rendu) a sa date dans l'agenda : c'est alors elle qui s'affiche.
 *
 * @param int $id Résultat ou compte rendu.
 */
function bcs_core_a_sa_date( int $id ): bool {
	$agenda = (int) get_post_meta( $id, 'bcs_agenda_id', true );
	return $agenda && 'bcs_agenda' === get_post_type( $agenda ) && 'publish' === get_post_status( $agenda );
}

/**
 * Lignes de l'agenda entre deux jours : ses dates, et pour le passé les résultats et les comptes rendus qui
 * n'y ont pas de date (résultats saisis sans passer par l'agenda). Les dates reconstituées des saisons passées
 * (wp bcs agenda reconstituer) s'affichent comme leur résultat ou leur compte rendu : l'agenda des saisons
 * passées se lit ainsi toujours dans les résultats et les comptes rendus, à jour.
 *
 * @param array $args Clés : genres (slugs, vide = tous), depuis, jusqua (AAAA-MM-JJ, inclus), ordre (ASC, DESC).
 * @return array<int, array{0: string, 1: string}> Jour et HTML de chaque ligne, dans l'ordre.
 */
function bcs_core_entrees_agenda( array $args ): array {
	$genres = (array) ( $args['genres'] ?? array() );
	$depuis = (string) $args['depuis'];
	$jusqua = (string) $args['jusqua'];
	$veille = gmdate( 'Y-m-d', (int) strtotime( current_time( 'Y-m-d' ) . ' -1 day' ) );
	$avec   = static fn( string $genre ) => ! $genres || in_array( $genre, $genres, true );

	$lignes = array();
	foreach ( bcs_core_dates(
		array(
			'genres' => $genres,
			'depuis' => $depuis,
			'jusqua' => $jusqua,
			'nombre' => 1000,
		)
	) as $date ) {
		$jour = (string) get_post_meta( $date->ID, 'bcs_date', true );
		if ( get_post_meta( $date->ID, 'bcs_reconstituee', true ) ) {
			// Date reconstituée (wp bcs agenda reconstituer) : elle s'affiche comme son résultat ou son compte rendu.
			$ligne = bcs_core_ligne_date_reconstituee( $date, $jour );
			if ( '' !== $ligne ) {
				$lignes[] = array( $jour, $ligne );
			}
			continue;
		}
		$lignes[] = array( $jour, bcs_core_ligne_agenda( $date ) );
	}

	$fin = min( $jusqua, $veille );
	if ( $depuis <= $fin && post_type_exists( 'bcs_resultat' ) && ( $avec( 'individuel' ) || $avec( 'equipe' ) ) ) {
		foreach ( get_posts(
			array(
				'post_type'      => 'bcs_resultat',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- une saison à la fois.
					array(
						'key'     => 'bcs_date',
						'value'   => array( $depuis, $fin ),
						'compare' => 'BETWEEN',
					),
				),
			)
		) as $id ) {
			$r = bcs_core_resultat( (int) $id );
			if ( $avec( $r['type'] ) && ! bcs_core_a_sa_date( (int) $id ) ) {
				$lignes[] = array( $r['date'], bcs_core_ligne_agenda_resultat( $r ) );
			}
		}
	}

	if ( $depuis <= $fin && $avec( 'vie-du-club' ) ) {
		// Un compte rendu paraît quelques jours ou quelques semaines après l'évènement.
		$apres = gmdate( 'Y-m-d', (int) strtotime( $fin . ' +60 days' ) );
		foreach ( get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
				'meta_key'       => 'bcs_modele_cr', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'date_query'     => array(
					array(
						'after'     => $depuis,
						'before'    => $apres . ' 23:59:59',
						'inclusive' => true,
					),
				),
			)
		) as $article ) {
			$jour = bcs_core_jour_du_compte_rendu( $article );
			if ( $jour >= $depuis && $jour <= $fin && ! bcs_core_a_sa_date( $article->ID ) ) {
				$lignes[] = array( $jour, bcs_core_ligne_agenda_compte_rendu( $article, $jour ) );
			}
		}
	}

	$desc = 'DESC' === ( $args['ordre'] ?? 'ASC' );
	usort( $lignes, static fn( $a, $b ) => $desc ? strcmp( $b[0], $a[0] ) : strcmp( $a[0], $b[0] ) );
	return $lignes;
}

/**
 * Ligne d'une date reconstituée : celle de son résultat ou de son compte rendu publié, sinon rien.
 *
 * @param WP_Post $date Date d'agenda reconstituée.
 * @param string  $jour Jour.
 */
function bcs_core_ligne_date_reconstituee( WP_Post $date, string $jour ): string {
	$resultat = (int) get_post_meta( $date->ID, 'bcs_resultat_id', true );
	if ( $resultat && 'publish' === get_post_status( $resultat ) ) {
		return bcs_core_ligne_agenda_resultat( bcs_core_resultat( $resultat ) );
	}
	$article = get_post( (int) get_post_meta( $date->ID, 'bcs_compte_rendu_id', true ) );
	if ( $article && 'post' === $article->post_type && 'publish' === $article->post_status ) {
		return bcs_core_ligne_agenda_compte_rendu( $article, $jour );
	}
	return '';
}

/**
 * Ligne de l'agenda d'un résultat qui n'y a pas de date : joueurs du club, poules ou lieu, adversaire.
 *
 * @param array $r Résultat (bcs_core_resultat).
 */
function bcs_core_ligne_agenda_resultat( array $r ): string {
	$lignes  = array();
	$details = array();
	if ( 'equipe' === $r['type'] ) {
		if ( '' !== $r['adversaire'] ) {
			/* translators: %s: club ou équipe adverse. */
			$details[] = sprintf( __( 'contre %s', 'bcs-core' ), $r['adversaire'] );
			$details[] = bcs_core_lieu_rencontre( $r['lieu'], $r['adversaire'], $r['domicile'] );
		}
	} else {
		$noms = array_values( array_unique( array_filter( array_map( static fn( $j ) => trim( (string) ( $j['nom'] ?? '' ) ), $r['joueurs'] ) ) ) );
		if ( $noms ) {
			$lignes[] = '<span class="bcs-date__engages">' . esc_html( implode( ', ', $noms ) ) . '</span>';
		}
		$details[] = $r['lieu'];
	}
	$details = array_filter( array_map( 'trim', $details ) );
	if ( $details ) {
		$lignes[] = esc_html( implode( ' · ', $details ) );
	}
	$titre = get_the_title( $r['id'] );
	return bcs_core_ligne_datee(
		array(
			'jour'   => $r['date'],
			'genre'  => $r['type'],
			'passee' => true,
			'titre'  => $titre,
			'url'    => (string) get_permalink( $r['id'] ),
			'lignes' => $lignes,
			'droite' => bcs_core_pastille_genre( $r['type'] ),
		)
	);
}

/**
 * Ligne de l'agenda d'un compte rendu qui n'y a pas de date (vie du club).
 *
 * @param WP_Post $article Compte rendu.
 * @param string  $jour    Jour de l'évènement.
 */
function bcs_core_ligne_agenda_compte_rendu( WP_Post $article, string $jour ): string {
	$titre = get_the_title( $article );
	return bcs_core_ligne_datee(
		array(
			'jour'   => $jour,
			'genre'  => 'vie-du-club',
			'passee' => true,
			'titre'  => $titre,
			'url'    => (string) get_permalink( $article ),
			'lignes' => array(),
			'droite' => bcs_core_pastille_genre( 'vie-du-club' ),
		)
	);
}

/**
 * En-tête de l'agenda d'une saison : « Saison 2025/2026 », nombre de dates et, pour une autre saison que
 * la saison en cours, le lien pour y revenir.
 *
 * @param string $saison Saison (« 2025/2026 »).
 * @param int    $nombre Nombre de dates affichées.
 */
function bcs_core_tete_saison_agenda( string $saison, int $nombre ): string {
	$courante = bcs_core_saison( current_time( 'Y-m-d' ) );
	/* translators: %s: saison (« 2025/2026 »). */
	$html  = '<div class="bcs-resultats__tete"><h2 class="bcs-resultats__saison">' . esc_html( sprintf( __( 'Saison %s', 'bcs-core' ), $saison ) ) . '</h2>';
	$html .= '<p class="bcs-resultats__nombre" role="status">' . esc_html(
		sprintf(
			/* translators: %d: nombre de dates. */
			_n( '%d date', '%d dates', $nombre, 'bcs-core' ),
			$nombre
		)
	) . '</p>';
	if ( $saison !== $courante ) {
		$html .= bcs_core_retour_saison_en_cours( bcs_core_lien_saison_agenda( $courante, remove_query_arg( array( 'saison', 'paged' ) ) ) );
	}
	return $html . '</div>';
}

/**
 * Liens de l'agenda vers la saison précédente et la suivante qui ont des dates (filtres gardés).
 *
 * @param string $saison Saison affichée (« 2025/2026 »).
 */
function bcs_core_nav_saisons_agenda( string $saison ): string {
	$saisons = bcs_core_saisons_agenda();
	$rang    = array_search( $saison, $saisons, true );
	if ( false === $rang ) {
		return '';
	}
	$base = remove_query_arg( array( 'saison', 'paged' ) );
	return bcs_core_nav_saisons(
		$saisons[ $rang + 1 ] ?? '',
		$rang > 0 ? $saisons[ $rang - 1 ] : '',
		static fn( $s ) => bcs_core_lien_saison_agenda( $s, $base )
	);
}

/**
 * Bloc bcs/prochaine-date : la prochaine date de la même discipline (individuel) ou de la même équipe.
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_prochaine_date( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Prochaine date', 'bcs-core' ) );
	}
	$r      = bcs_core_resultat( $id );
	$equipe = 'equipe' === $r['type'];
	$terme  = $equipe ? $r['equipe'] : $r['discipline'];
	$args   = array(
		'genres' => array( $r['type'] ),
		'depuis' => max( current_time( 'Y-m-d' ), gmdate( 'Y-m-d', (int) strtotime( $r['date'] . ' +1 day' ) ) ),
		'nombre' => 1,
	);
	$dates  = $terme ? bcs_core_dates(
		$args + array(
			'taxonomie' => $equipe ? 'bcs_equipe' : 'bcs_discipline',
			'terme'     => $terme->term_id,
		)
	) : array();
	if ( ! $dates ) {
		$dates = bcs_core_dates( $args );
	}
	if ( ! $dates ) {
		return '';
	}
	$html  = bcs_core_tete_section( __( 'Et ensuite', 'bcs-core' ), __( 'Prochaine date', 'bcs-core' ) );
	$html .= bcs_core_liste_dates( $dates, false );
	return bcs_core_envelopper( 'bcs-agenda bcs-prochaine-date', $html );
}

/*
 * ---------------------------------------------------------------------------
 * Archive des résultats : filtres et liste
 * ---------------------------------------------------------------------------
 */

/**
 * Filtres de l'archive : variable de requête => libellé, option « toutes ».
 *
 * @return array<string, array{0: string, 1: string}>
 */
function bcs_core_filtres_resultats(): array {
	return array(
		'bcs_saison'     => array( __( 'Saison', 'bcs-core' ), __( 'Toutes', 'bcs-core' ) ),
		'bcs_type'       => array( __( 'Type', 'bcs-core' ), __( 'Tous', 'bcs-core' ) ),
		'bcs_discipline' => array( __( 'Discipline', 'bcs-core' ), __( 'Toutes', 'bcs-core' ) ),
		'bcs_equipe'     => array( __( 'Équipe', 'bcs-core' ), __( 'Toutes', 'bcs-core' ) ),
	);
}

/**
 * Valeur actuelle d'un filtre (slug du terme).
 *
 * @param string $variable Variable de requête.
 */
function bcs_core_valeur_filtre( string $variable ): string {
	return sanitize_title( (string) get_query_var( $variable ) );
}

/**
 * Saisons qui ont des résultats publiés, de la plus récente à la plus ancienne : slug => nom (« 2026/2027 »).
 *
 * @return array<string, string>
 */
function bcs_core_saisons_resultats(): array {
	static $saisons = null;
	if ( null === $saisons ) {
		$saisons = array();
		$termes  = get_terms(
			array(
				'taxonomy'   => 'bcs_saison',
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'DESC',
			)
		);
		foreach ( is_array( $termes ) ? $termes : array() as $t ) {
			$saisons[ $t->slug ] = $t->name;
		}
	}
	return $saisons;
}

/**
 * Saison affichée par l'archive des résultats : celle demandée (/resultats/?bcs_saison=2025-2026), sinon la saison
 * en cours, sinon la plus récente qui a des résultats. Les résultats se consultent une saison à la fois :
 * ce qui intéresse d'abord les joueurs, c'est la saison en cours.
 */
function bcs_core_saison_affichee(): string {
	$demandee = bcs_core_valeur_filtre( 'bcs_saison' );
	if ( '' !== $demandee ) {
		return $demandee;
	}
	$saisons = bcs_core_saisons_resultats();
	$courante = sanitize_title( bcs_core_saison( current_time( 'Y-m-d' ) ) );
	if ( isset( $saisons[ $courante ] ) ) {
		return $courante;
	}
	return (string) array_key_first( $saisons );
}

/**
 * Adresse de l'archive des résultats pour une saison, en gardant les autres filtres choisis.
 *
 * @param string $saison Slug de la saison.
 */
function bcs_core_lien_saison( string $saison ): string {
	$args = array();
	foreach ( array_keys( bcs_core_filtres_resultats() ) as $variable ) {
		$valeur = 'bcs_saison' === $variable ? $saison : bcs_core_valeur_filtre( $variable );
		if ( '' !== $valeur ) {
			$args[ $variable ] = $valeur;
		}
	}
	return add_query_arg( $args, (string) get_post_type_archive_link( 'bcs_resultat' ) ) . '#resultats';
}

/**
 * Panneau de filtres de la page (identifiant et nombre de filtres choisis), pour la barre « Filtrer ».
 *
 * Le bloc des filtres l'inscrit ; la liste qui le suit le lit pour afficher la barre.
 *
 * @param string|null $id     Identifiant du panneau (attribut popover), ou null pour lire.
 * @param int         $actifs Nombre de filtres choisis.
 * @return array{id: string, actifs: int}|null
 */
function bcs_core_panneau_filtres( ?string $id = null, int $actifs = 0 ): ?array {
	static $panneau = null;
	if ( null !== $id ) {
		$panneau = array(
			'id'     => $id,
			'actifs' => $actifs,
		);
	}
	return $panneau;
}

/**
 * Barre « Filtrer » : sur un petit écran, elle reste en bas de l'écran tant que la liste est visible,
 * et ouvre le panneau des filtres (attribut popovertarget, sans JavaScript). Elle est placée à la fin
 * de la liste : quand on sort de la liste, elle part avec elle. Le thème la masque sur un grand écran.
 *
 * @param string $cible  Identifiant du panneau à ouvrir.
 * @param int    $actifs Nombre de filtres choisis.
 */
function bcs_core_barre_filtre( string $cible, int $actifs = 0 ): string {
	$compte = $actifs ? ' <span class="bcs-barre-filtre__compte">' . (int) $actifs . '<span class="screen-reader-text"> ' . esc_html( _n( 'filtre choisi', 'filtres choisis', $actifs, 'bcs-core' ) ) . '</span></span>' : '';
	return '<div class="bcs-barre-filtre"><button type="button" class="bcs-barre-filtre__bouton" popovertarget="' . esc_attr( $cible ) . '" aria-haspopup="dialog">' . esc_html__( 'Filtrer', 'bcs-core' ) . $compte . '</button></div>';
}

/**
 * Barre « Filtrer » du panneau de filtres inscrit sur la page, ou rien.
 */
function bcs_core_barre_de_la_page(): string {
	$panneau = bcs_core_panneau_filtres();
	return $panneau ? bcs_core_barre_filtre( $panneau['id'], $panneau['actifs'] ) : '';
}

/**
 * En-tête d'un panneau de filtres : titre et bouton de fermeture.
 *
 * @param string $cible Identifiant du panneau.
 * @param string $titre Titre du panneau.
 */
function bcs_core_tete_panneau( string $cible, string $titre ): string {
	return '<div class="bcs-filtres__tete"><p class="bcs-filtres__titre" id="' . esc_attr( $cible . '-titre' ) . '">' . esc_html( $titre ) . '</p>'
		. '<button type="button" class="bcs-filtres__fermer" popovertarget="' . esc_attr( $cible ) . '" popovertargetaction="hide"><span aria-hidden="true">×</span><span class="screen-reader-text">' . esc_html__( 'Fermer', 'bcs-core' ) . '</span></button></div>';
}

/**
 * Bloc bcs/resultats-filtres : quatre listes et un bouton (formulaire ordinaire, sans JavaScript).
 * Les choix deviennent l'adresse de l'archive (/resultats/?bcs_saison=2026-2027&bcs_discipline=libre).
 *
 * Sur un petit écran, le formulaire s'ouvre depuis le bas de l'écran, par la barre « Filtrer » que la liste
 * des résultats garde en bas de l'écran (attribut popover du navigateur, sans JavaScript ; le thème
 * le met en forme). Les listes portent
 * data-bcs-liste : le thème peut les remplacer par sa liste déroulante.
 */
function bcs_core_bloc_resultats_filtres(): string {
	if ( ! post_type_exists( 'bcs_resultat' ) ) {
		return '';
	}
	$archive = (string) get_post_type_archive_link( 'bcs_resultat' );
	$actifs  = 0;
	$champs  = '';
	foreach ( bcs_core_filtres_resultats() as $variable => $libelles ) {
		// La saison n'est pas un filtre facultatif : l'archive montre toujours une saison, la saison en cours d'abord.
		$saison  = 'bcs_saison' === $variable;
		$valeur  = $saison ? bcs_core_saison_affichee() : bcs_core_valeur_filtre( $variable );
		$actifs += ! $saison && '' !== $valeur ? 1 : 0;
		$termes  = get_terms(
			array(
				'taxonomy'   => $variable,
				'hide_empty' => 'bcs_equipe' !== $variable,
				'orderby'    => 'bcs_saison' === $variable ? 'name' : 'term_order',
				'order'      => 'bcs_saison' === $variable ? 'DESC' : 'ASC',
			)
		);
		$options = $saison ? '' : '<option value="">' . esc_html( $libelles[1] ) . '</option>';
		if ( is_array( $termes ) ) {
			if ( 'bcs_equipe' === $variable ) {
				foreach ( $termes as $famille ) {
					if ( $famille->parent ) {
						continue;
					}
					$enfants = array_filter( $termes, static fn( $t ) => $t->parent === $famille->term_id && $t->count > 0 );
					if ( ! $enfants ) {
						continue;
					}
					$options .= '<optgroup label="' . esc_attr( $famille->name ) . '">';
					foreach ( $enfants as $t ) {
						$options .= '<option value="' . esc_attr( $t->slug ) . '"' . selected( $valeur, $t->slug, false ) . '>' . esc_html( bcs_core_libelle_equipe( $t ) ) . '</option>';
					}
					$options .= '</optgroup>';
				}
			} else {
				foreach ( $termes as $t ) {
					$options .= '<option value="' . esc_attr( $t->slug ) . '"' . selected( $valeur, $t->slug, false ) . '>' . esc_html( $t->name ) . '</option>';
				}
			}
		}
		$id      = 'bcs-filtre-' . str_replace( '_', '-', $variable );
		$champs .= '<p class="bcs-filtres__champ' . ( ! $saison && '' !== $valeur ? ' bcs-filtres__champ--actif' : '' ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $libelles[0] ) . '</label><select id="' . esc_attr( $id ) . '" name="' . esc_attr( $variable ) . '" data-bcs-liste>' . $options . '</select></p>';
	}

	$effacer = '';
	if ( $actifs ) {
		$saison_vue = bcs_core_saison_affichee();
		$retour     = sanitize_title( bcs_core_saison( current_time( 'Y-m-d' ) ) ) === $saison_vue ? $archive : add_query_arg( 'bcs_saison', $saison_vue, $archive );
		$effacer    = '<a class="bcs-filtres__effacer" href="' . esc_url( $retour . '#resultats' ) . '">' . esc_html(
			sprintf(
				/* translators: %d: nombre de filtres choisis. */
				_n( 'Effacer le filtre', 'Effacer les %d filtres', $actifs, 'bcs-core' ),
				$actifs
			)
		) . '</a>';
	}

	bcs_core_panneau_filtres( 'bcs-filtres', $actifs );

	// Ancre #resultats : après un filtre, la page s'ouvre sur les filtres et la liste, pas en haut de la page.
	$html  = '<div ' . get_block_wrapper_attributes(
		array(
			'class' => 'bcs-auto bcs-filtres-zone',
			'id'    => 'resultats',
		)
	) . '>';
	$html .= $effacer ? '<p class="bcs-filtres__mobile">' . $effacer . '</p>' : '';
	$html .= '<form id="bcs-filtres" class="bcs-filtres bcs-panneau" popover method="get" action="' . esc_url( $archive . '#resultats' ) . '" aria-labelledby="bcs-filtres-titre">';
	$html .= bcs_core_tete_panneau( 'bcs-filtres', __( 'Filtrer les résultats', 'bcs-core' ) );
	$html .= '<div class="bcs-filtres__champs">' . $champs . '</div><p class="bcs-filtres__actions"><button type="submit" class="wp-element-button">' . esc_html__( 'Afficher', 'bcs-core' ) . '</button>' . $effacer . '</p>';
	return $html . '</form></div>';
}

/**
 * Étiquettes d'un résultat : type (pastille) et catégorie (« PL D1 », « R4 »).
 *
 * @param array $r Résultat (bcs_core_resultat).
 */
function bcs_core_etiquettes_resultat( array $r ): string {
	if ( 'equipe' === $r['type'] ) {
		$equipe = bcs_core_libelle_equipe( $r['equipe'] );
		return bcs_core_pastille_genre( 'equipe' ) . ( '' !== $equipe ? '<span class="bcs-niveau">' . esc_html( $equipe ) . '</span>' : '' );
	}
	return ( $r['discipline'] ? '<span class="bcs-pastille bcs-pastille--individuel">' . esc_html( $r['discipline']->name ) . '</span>' : '' )
		. ( $r['niveau'] ? '<span class="bcs-niveau">' . esc_html( $r['niveau']->name ) . '</span>' : '' );
}

/**
 * Carte d'un résultat (boucles « Derniers résultats ») : date, étiquettes, titre et lieu.
 * Le détail (joueurs, score) est sur la fiche.
 *
 * @param int    $id      Résultat.
 * @param string $balise  Balise du titre (h2, h3).
 */
function bcs_core_carte_resultat( int $id, string $balise = 'h3' ): string {
	$r     = bcs_core_resultat( $id );
	$html  = '<p class="bcs-res__haut"><span class="bcs-res__date">' . esc_html( bcs_core_date_courte( $r['date'] ) ) . '</span>' . bcs_core_etiquettes_resultat( $r ) . '</p>';
	$html .= '<' . $balise . ' class="wp-block-post-title has-large-font-size"><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></' . $balise . '>';
	if ( '' !== $r['lieu'] ) {
		$html .= '<p class="bcs-res__lieu">' . esc_html( $r['lieu'] ) . '</p>';
	}
	return $html;
}

/**
 * Dans les boucles « Derniers résultats » du thème (groupe de classe bcs-carte-resultat), un résultat
 * s'affiche en carte : date, étiquettes, titre et lieu. Le thème seul affiche le titre.
 *
 * @param string $html  Rendu du groupe.
 * @param array  $block Bloc.
 */
function bcs_core_carte_dans_boucle( string $html, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'bcs-carte-resultat' ) || 'bcs_resultat' !== get_post_type() ) {
		return $html;
	}
	if ( ! preg_match( '/^\s*(<[a-z]+[^>]*>)/i', $html, $ouverture ) ) {
		return $html;
	}
	$balise = preg_match( '/^<([a-z]+)/i', $ouverture[1], $nom ) ? $nom[1] : 'div';
	return str_replace( 'class="', 'class="bcs-res ', $ouverture[1] ) . bcs_core_carte_resultat( (int) get_the_ID() ) . '</' . $balise . '>';
}
add_filter( 'render_block_core/group', 'bcs_core_carte_dans_boucle', 10, 2 );

/**
 * Ligne d'un résultat dans l'archive, comme une ligne de l'agenda : jour, titre (lien), lieu et clubs rencontrés,
 * étiquettes à droite.
 *
 * @param int $id Résultat.
 */
function bcs_core_ligne_resultat( int $id ): string {
	$r       = bcs_core_resultat( $id );
	$details = array();
	if ( 'equipe' === $r['type'] ) {
		$clubs = array_filter( array_map( static fn( $x ) => $x['adversaire'], bcs_core_rencontres( $r['matchs'], $r['adversaire'] ) ) );
		if ( ! $clubs && '' !== $r['adversaire'] ) {
			$clubs = array( $r['adversaire'] );
		}
		if ( $clubs ) {
			$dernier = array_pop( $clubs );
			/* translators: %s: clubs rencontrés (« La Saussaye et Évreux »). */
			$details[] = sprintf( __( 'contre %s', 'bcs-core' ), $clubs ? implode( ', ', $clubs ) . ' ' . __( 'et', 'bcs-core' ) . ' ' . $dernier : $dernier );
		}
	}
	if ( 'equipe' === $r['type'] && '' !== $r['adversaire'] ) {
		$details[] = bcs_core_lieu_rencontre( $r['lieu'], $r['adversaire'], $r['domicile'] );
	} elseif ( '' !== $r['lieu'] ) {
		$details[] = $r['lieu'];
	}
	return bcs_core_ligne_datee(
		array(
			'jour'   => $r['date'],
			'genre'  => $r['type'] . ( $r['leger'] ? ' bcs-date--leger' : '' ),
			'titre'  => get_the_title( $id ),
			'url'    => (string) get_permalink( $id ),
			'lignes' => $details ? array( esc_html( implode( ' · ', $details ) ) ) : array(),
			'droite' => bcs_core_etiquettes_resultat( $r ),
		)
	);
}

/**
 * Bloc bcs/resultats-liste : les résultats de la saison affichée, rangés par mois comme l'agenda, puis les liens
 * vers la saison précédente et la suivante.
 */
function bcs_core_bloc_resultats_liste(): string {
	global $wp_query;
	if ( ! $wp_query instanceof WP_Query || ! post_type_exists( 'bcs_resultat' ) ) {
		return '';
	}
	$saisons = bcs_core_saisons_resultats();
	$saison  = bcs_core_saison_affichee();
	$nom     = $saisons[ $saison ] ?? '';
	$total   = (int) $wp_query->found_posts;
	$html    = '<div class="bcs-resultats__tete">';
	if ( '' !== $nom ) {
		/* translators: %s: saison (« 2026/2027 »). */
		$html .= '<h2 class="bcs-resultats__saison">' . esc_html( sprintf( __( 'Saison %s', 'bcs-core' ), $nom ) ) . '</h2>';
	}
	$html .= '<p class="bcs-resultats__nombre" role="status">' . esc_html(
		sprintf(
			/* translators: %d: nombre de résultats. */
			_n( '%d résultat', '%d résultats', $total, 'bcs-core' ),
			$total
		)
	) . '</p>';
	$courante = sanitize_title( bcs_core_saison( current_time( 'Y-m-d' ) ) );
	if ( $saison !== $courante && isset( $saisons[ $courante ] ) ) {
		$html .= bcs_core_retour_saison_en_cours( bcs_core_lien_saison( $courante ) );
	}
	$html .= '</div>';

	if ( $wp_query->have_posts() ) {
		$lignes = array();
		foreach ( $wp_query->posts as $post ) {
			$lignes[] = array( bcs_core_resultat( $post->ID )['date'], bcs_core_ligne_resultat( $post->ID ) );
		}
		$html .= '<div class="bcs-agenda bcs-resultats__liste">' . bcs_core_lignes_par_mois( $lignes, true, 2 ) . '</div>';
	} else {
		$html .= '<div class="bcs-vide"><p><b>' . esc_html__( 'Aucun résultat pour ces filtres cette saison.', 'bcs-core' ) . '</b></p><p>' . esc_html__( 'Essayez une autre discipline ou une autre saison.', 'bcs-core' ) . '</p></div>';
	}

	// Saisons voisines : la précédente (plus ancienne) et la suivante, à la place d'une pagination.
	$cles = array_keys( $saisons );
	$rang = array_search( $saison, $cles, true );
	if ( false !== $rang ) {
		$avant = $cles[ $rang + 1 ] ?? '';
		$apres = $rang > 0 ? $cles[ $rang - 1 ] : '';
		$html .= bcs_core_nav_saisons(
			'' !== $avant ? $saisons[ $avant ] : '',
			'' !== $apres ? $saisons[ $apres ] : '',
			static fn( $s ) => bcs_core_lien_saison( sanitize_title( $s ) )
		);
	}
	$html .= bcs_core_barre_de_la_page();
	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto bcs-resultats' ) ) . '>' . $html . '</div>';
}

/**
 * Archive des résultats : une saison entière (la saison en cours si aucune n'est demandée), du plus récent
 * au plus ancien.
 *
 * @param WP_Query $requete Requête.
 */
function bcs_core_requete_archive_resultats( WP_Query $requete ): void {
	if ( is_admin() || ! $requete->is_main_query() ) {
		return;
	}
	if ( $requete->is_post_type_archive( 'bcs_resultat' ) || $requete->is_tax( array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ) ) ) {
		// Une saison à la fois, en entier (de 4 à 80 résultats) : pas de pagination.
		$requete->set( 'posts_per_page', -1 );
		$requete->set( 'orderby', array( 'date' => 'DESC' ) );
		if ( '' === bcs_core_valeur_filtre( 'bcs_saison' ) ) {
			$saison = bcs_core_saison_affichee();
			if ( '' !== $saison ) {
				$taxonomies   = (array) $requete->get( 'tax_query' );
				$taxonomies[] = array(
					'taxonomy' => 'bcs_saison',
					'field'    => 'slug',
					'terms'    => $saison,
				);
				$requete->set( 'tax_query', $taxonomies );
			}
		}
	}
}
add_action( 'pre_get_posts', 'bcs_core_requete_archive_resultats', 20 );

/**
 * Filtres laissés sur « Toutes » : l'adresse est nettoyée (/resultats/?bcs_type=&bcs_saison=2026-2027
 * devient /resultats/?bcs_saison=2026-2027).
 */
function bcs_core_nettoyer_adresse_filtres(): void {
	if ( ! is_post_type_archive( 'bcs_resultat' ) && ! is_tax( array_keys( bcs_core_filtres_resultats() ) ) ) {
		return;
	}
	$vides = array();
	foreach ( array_keys( bcs_core_filtres_resultats() ) as $variable ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple filtre d'affichage.
		if ( isset( $_GET[ $variable ] ) && '' === trim( sanitize_text_field( wp_unslash( (string) $_GET[ $variable ] ) ) ) ) {
			$vides[] = $variable;
		}
	}
	if ( $vides ) {
		wp_safe_redirect( remove_query_arg( $vides ) );
		exit;
	}
}
add_action( 'template_redirect', 'bcs_core_nettoyer_adresse_filtres', 5 );
