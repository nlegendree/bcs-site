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
	return $cache[ $id ];
}

/**
 * Titre lisible d'un résultat, celui des maquettes : « Libre R4, 2e tour », « D1, réception de La Saussaye A »,
 * « D4, déplacement à Évreux ». Vide si les champs ne suffisent pas (le titre enregistré reste alors affiché).
 *
 * @param int $id Résultat.
 */
function bcs_core_titre_lisible( int $id ): string {
	$r = bcs_core_resultat( $id );
	if ( 'equipe' === $r['type'] ) {
		if ( ! $r['equipe'] ) {
			return '';
		}
		$equipe = $r['equipe']->name;
		if ( $r['domicile'] && '' !== $r['adversaire'] ) {
			/* translators: 1: équipe du club, 2: équipe reçue. */
			return sprintf( __( '%1$s, réception de %2$s', 'bcs-core' ), $equipe, $r['adversaire'] );
		}
		if ( ! $r['domicile'] && '' !== $r['lieu'] ) {
			/* translators: 1: équipe du club, 2: ville. */
			return sprintf( __( '%1$s, déplacement à %2$s', 'bcs-core' ), $equipe, $r['lieu'] );
		}
		if ( '' !== $r['adversaire'] ) {
			/* translators: 1: équipe du club, 2: équipe adverse. */
			return sprintf( __( '%1$s contre %2$s', 'bcs-core' ), $equipe, $r['adversaire'] );
		}
		return '' !== $r['tour'] ? $equipe . ', ' . $r['tour'] : $equipe;
	}
	$competition = trim( ( $r['discipline'] ? $r['discipline']->name : '' ) . ' ' . ( $r['niveau'] ? $r['niveau']->name : '' ) );
	if ( '' === $competition ) {
		return '';
	}
	return '' !== $r['tour'] ? $competition . ', ' . $r['tour'] : $competition;
}

/**
 * Sur le site, un résultat affiche son titre lisible (en-tête, cartes, onglet du navigateur).
 * L'administration et l'API gardent le titre enregistré.
 *
 * @param string $titre Titre.
 * @param int    $id    Contenu.
 */
function bcs_core_filtrer_titre( $titre, $id = 0 ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! $id || 'bcs_resultat' !== get_post_type( (int) $id ) ) {
		return $titre;
	}
	$lisible = bcs_core_titre_lisible( (int) $id );
	return '' === $lisible ? $titre : esc_html( $lisible );
}
add_filter( 'the_title', 'bcs_core_filtrer_titre', 10, 2 );

/**
 * Titre de l'onglet du navigateur d'une fiche résultat : titre lisible et date.
 *
 * @param string  $titre Titre.
 * @param WP_Post $post  Contenu.
 */
function bcs_core_titre_onglet( $titre, $post = null ) {
	if ( $post instanceof WP_Post && 'bcs_resultat' === $post->post_type ) {
		$lisible = bcs_core_titre_lisible( $post->ID );
		if ( '' !== $lisible ) {
			return $lisible . ' – ' . bcs_core_date_longue( bcs_core_resultat( $post->ID )['date'] );
		}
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
				'vide'    => array(
					'type'    => 'string',
					'default' => '',
				),
			),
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
				'icon'            => 'agenda' === $nom ? 'calendar-alt' : 'awards',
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
 * Bloc bcs/resultat-entete : fil d'Ariane (partie « fil ») ou date, lieu et étiquettes (partie « infos »).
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
		return $html . '<li aria-current="page">' . esc_html( get_the_title( $id ) ) . '</li></ol></nav>';
	}

	$infos = array();
	$date  = bcs_core_date_longue( $r['date'] );
	if ( '' !== $date ) {
		$infos[] = '<time datetime="' . esc_attr( $r['date'] ) . '">' . esc_html( $date ) . '</time>';
	}
	if ( '' !== $r['lieu'] ) {
		$infos[] = '<span>' . esc_html( $r['lieu'] ) . '</span>';
	}
	$html = implode( '<span class="bcs-infos__point" aria-hidden="true">·</span>', $infos );

	if ( 'equipe' === $r['type'] ) {
		$html .= '<span class="bcs-pastille bcs-pastille--equipe">' . esc_html__( 'Équipe', 'bcs-core' ) . '</span>';
		if ( $r['equipe'] ) {
			$html .= '<span class="bcs-niveau">' . esc_html( $r['equipe']->name ) . '</span>';
		}
		$html .= '<span class="bcs-pastille bcs-pastille--vie">' . esc_html( $r['domicile'] ? __( 'Réception', 'bcs-core' ) : __( 'Déplacement', 'bcs-core' ) ) . '</span>';
	} else {
		if ( $r['discipline'] ) {
			$html .= '<span class="bcs-pastille bcs-pastille--individuel">' . esc_html( $r['discipline']->name ) . '</span>';
		}
		if ( $r['niveau'] ) {
			$html .= '<span class="bcs-niveau">' . esc_html( $r['niveau']->name ) . '</span>';
		}
	}
	if ( '' !== $r['tour'] ) {
		$html .= '<span class="bcs-pastille bcs-pastille--vie">' . esc_html( $r['tour'] ) . '</span>';
	}
	return '<p ' . get_block_wrapper_attributes( array( 'class' => 'bcs-infos-resultat' ) ) . '>' . $html . '</p>';
}

/**
 * Bloc bcs/resultat-score : grand score d'une rencontre par équipes, matchs aller et retour, fin de saison.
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

	$html = '';
	if ( $r['matchs'] ) {
		$adversaire = '' !== $r['adversaire'] ? $r['adversaire'] : __( 'Adversaire', 'bcs-core' );
		$html      .= '<p class="is-style-bcs-surtitre">' . esc_html__( 'Résultat de la journée', 'bcs-core' ) . '</p>';
		$html      .= '<div class="bcs-score"><p class="bcs-score__equipe">' . esc_html__( 'BCS', 'bcs-core' ) . '</p>';
		$html      .= '<p class="bcs-score__points"><span class="screen-reader-text">' . esc_html__( 'Score :', 'bcs-core' ) . ' </span>' . (int) $r['total']['bcs'] . '<span aria-hidden="true"> : </span><span class="screen-reader-text"> ' . esc_html__( 'à', 'bcs-core' ) . ' </span>' . (int) $r['total']['adverse'] . '</p>';
		$html      .= '<p class="bcs-score__equipe">' . esc_html( $adversaire ) . '</p></div>';
		$html      .= '<p class="bcs-score__issue">' . bcs_core_pastille_issue( $r['total']['issue'], 'bcs-etat--grand' ) . '</p>';

		if ( count( $r['matchs'] ) > 1 ) {
			$html .= '<ul class="bcs-manches">';
			foreach ( $r['matchs'] as $n => $match ) {
				$issue   = $match['bcs'] > $match['adverse'] ? 'victoire' : ( $match['bcs'] < $match['adverse'] ? 'defaite' : 'nul' );
				$libelle = '' !== (string) $match['libelle'] ? (string) $match['libelle'] : sprintf( /* translators: %d: numéro du match. */ __( 'Match %d', 'bcs-core' ), $n + 1 );
				$html   .= '<li><span>' . esc_html( $libelle ) . '</span><b>' . (int) $match['bcs'] . ' : ' . (int) $match['adverse'] . '</b>' . bcs_core_pastille_issue( $issue ) . '</li>';
			}
			$html .= '</ul>';
		}
	}

	$distinctions = bcs_core_distinctions_equipe();
	$distinction  = $distinctions[ $r['distinction'] ] ?? '';
	if ( $r['classement'] || '' !== $distinction ) {
		$html .= '<p class="bcs-fin-saison">';
		if ( $r['classement'] ) {
			$place = 1 === $r['classement'] ? '1re' : $r['classement'] . 'e';
			$html .= '<span class="bcs-fin-saison__classement">' . esc_html__( 'Classement final :', 'bcs-core' ) . ' <b>' . esc_html( $place ) . '</b>' . ( $r['equipe'] ? ' ' . esc_html(
				/* translators: %s: équipe ou division (D1). */
				sprintf( __( 'de %s', 'bcs-core' ), $r['equipe']->name )
			) : '' ) . '</span>';
		}
		$html .= bcs_core_pastille_distinction( $distinction ) . '</p>';
	}

	return bcs_core_envelopper( 'bcs-score-journee', $html );
}

/**
 * Chiffres d'un joueur (moyennes, série, points), avec leur libellé en toutes lettres.
 *
 * @param array $j      Ligne du joueur.
 * @param bool  $points Afficher les points.
 */
function bcs_core_chiffres_joueur( array $j, bool $points ): string {
	$chiffres = array();
	if ( (float) ( $j['mg'] ?? 0 ) > 0 ) {
		$chiffres[] = array( bcs_core_nombre( (float) $j['mg'] ), __( 'moyenne générale', 'bcs-core' ) );
	}
	if ( (float) ( $j['mp'] ?? 0 ) > 0 ) {
		$chiffres[] = array( bcs_core_nombre( (float) $j['mp'] ), __( 'moyenne particulière', 'bcs-core' ) );
	}
	if ( (int) ( $j['serie'] ?? 0 ) > 0 ) {
		$chiffres[] = array( (string) (int) $j['serie'], __( 'meilleure série', 'bcs-core' ) );
	}
	if ( $points && (int) ( $j['points'] ?? 0 ) > 0 ) {
		$chiffres[] = array( (string) (int) $j['points'], __( 'points', 'bcs-core' ) );
	}
	if ( ! $chiffres ) {
		return '';
	}
	$html = '<dl class="bcs-chiffres-joueur">';
	foreach ( $chiffres as $c ) {
		$html .= '<div><dt>' . esc_html( $c[1] ) . '</dt><dd>' . esc_html( $c[0] ) . '</dd></div>';
	}
	return $html . '</dl>';
}

/**
 * Index du meilleur joueur d'un résultat individuel (meilleure place, hors forfait), ou -1.
 *
 * @param array $joueurs Lignes des joueurs.
 */
function bcs_core_meilleur_joueur( array $joueurs ): int {
	$meilleur = -1;
	foreach ( $joueurs as $i => $j ) {
		$place = (int) ( $j['place'] ?? 0 );
		if ( empty( $j['forfait'] ) && $place > 0 && ( $meilleur < 0 || $place < (int) $joueurs[ $meilleur ]['place'] ) ) {
			$meilleur = $i;
		}
	}
	return $meilleur;
}

/**
 * Bloc bcs/resultat-joueurs : les joueurs du BCS (individuel ou équipe).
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
	$r = bcs_core_resultat( $id );

	if ( 'equipe' === $r['type'] ) {
		if ( ! $r['joueurs_equipe'] ) {
			return '';
		}
		$libelles = array();
		foreach ( $r['matchs'] as $n => $match ) {
			$libelles[ $n ] = '' !== (string) $match['libelle'] ? (string) $match['libelle'] : ( count( $r['matchs'] ) > 1 ? sprintf( /* translators: %d: numéro du match. */ __( 'Match %d', 'bcs-core' ), $n + 1 ) : '' );
		}
		$surtitre = $r['equipe'] ? sprintf( /* translators: %s: équipe (D1). */ __( 'Équipe %s', 'bcs-core' ), $r['equipe']->name ) : __( 'Équipe', 'bcs-core' );
		$html     = bcs_core_tete_section( $surtitre, __( 'Les joueurs du BCS', 'bcs-core' ) ) . '<ol class="bcs-joueurs bcs-joueurs--equipe">';
		foreach ( $r['joueurs_equipe'] as $j ) {
			$joueur = bcs_core_joueur_affiche( (int) ( $j['joueur'] ?? 0 ), (string) ( $j['nom'] ?? '' ) );
			$mode   = ! empty( $j['mode'] ) ? get_term( (int) $j['mode'], 'bcs_discipline' ) : null;
			$html  .= '<li class="bcs-joueur' . ( ! empty( $j['avant'] ) ? ' bcs-joueur--etoile' : '' ) . '"><div class="bcs-joueur__qui"><p class="bcs-joueur__nom">' . esc_html( $joueur['nom'] ) . '</p>';
			if ( $mode instanceof WP_Term || ! empty( $j['avant'] ) ) {
				$html .= '<p class="bcs-joueur__mode">';
				if ( $mode instanceof WP_Term ) {
					$html .= '<span class="bcs-pastille bcs-pastille--individuel">' . esc_html( $mode->name ) . '</span>';
				}
				if ( ! empty( $j['avant'] ) ) {
					$html .= '<span class="bcs-etoile">' . bcs_core_icone( 'etoile' ) . esc_html__( 'Belle performance', 'bcs-core' ) . '</span>';
				}
				$html .= '</p>';
			}
			if ( '' !== (string) ( $j['note'] ?? '' ) ) {
				$html .= '<p class="bcs-joueur__mot">« ' . esc_html( (string) $j['note'] ) . ' »</p>';
			}
			$html .= '</div>';
			$issues = array_values( (array) ( $j['resultats'] ?? array() ) );
			if ( array_filter( $issues ) ) {
				$html .= '<p class="bcs-joueur__matchs">';
				foreach ( $issues as $n => $issue ) {
					if ( '' === $issue ) {
						continue;
					}
					if ( '' !== ( $libelles[ $n ] ?? '' ) ) {
						$html .= '<span class="bcs-joueur__match">' . esc_html( $libelles[ $n ] ) . '</span>';
					}
					$html .= bcs_core_pastille_issue( $issue );
				}
				$html .= '</p>';
			}
			$html .= bcs_core_chiffres_joueur( $j, false ) . '</li>';
		}
		return bcs_core_envelopper( 'bcs-joueurs-resultat', $html . '</ol>' );
	}

	if ( ! $r['joueurs'] ) {
		return '';
	}
	$joueurs  = $r['joueurs'];
	$meilleur = bcs_core_meilleur_joueur( $joueurs );
	if ( $meilleur > 0 ) {
		$premier = $joueurs[ $meilleur ];
		unset( $joueurs[ $meilleur ] );
		array_unshift( $joueurs, $premier );
		$meilleur = 0;
	}
	// Les autres suivent par place (sans place à la fin, forfaits en dernier), à égalité dans l'ordre de saisie.
	$tete    = array_shift( $joueurs );
	$rang    = static fn( $j ) => ! empty( $j['forfait'] ) ? PHP_INT_MAX : ( (int) ( $j['place'] ?? 0 ) ?: PHP_INT_MAX - 1 );
	$joueurs = array_values( $joueurs );
	usort( $joueurs, static fn( $a, $b ) => $rang( $a ) <=> $rang( $b ) );
	array_unshift( $joueurs, $tete );
	$distinctions = bcs_core_distinctions();

	$html = bcs_core_tete_section( __( 'Individuel', 'bcs-core' ), __( 'Les joueurs du BCS', 'bcs-core' ) ) . '<ol class="bcs-joueurs">';
	foreach ( array_values( $joueurs ) as $i => $j ) {
		$joueur  = bcs_core_joueur_affiche( (int) ( $j['joueur'] ?? 0 ), (string) ( $j['nom'] ?? '' ) );
		$feminin = bcs_core_est_joueuse( (int) ( $j['joueur'] ?? 0 ) );
		$forfait = ! empty( $j['forfait'] );
		$classes = 'bcs-joueur' . ( 0 === $i && 0 === $meilleur && count( $joueurs ) > 1 ? ' bcs-joueur--premier' : '' ) . ( $forfait ? ' bcs-joueur--forfait' : '' );
		$place   = $forfait ? __( 'Forfait', 'bcs-core' ) : bcs_core_libelle_place( (int) ( $j['place'] ?? 0 ), (string) ( $j['precision'] ?? 'de poule' ), $feminin );

		$html .= '<li class="' . esc_attr( $classes ) . '"><p class="bcs-joueur__place">' . esc_html( $place );
		if ( '' !== (string) ( $j['poule'] ?? '' ) ) {
			$html .= '<small>' . esc_html( (string) $j['poule'] ) . '</small>';
		}
		$html .= '</p><div class="bcs-joueur__qui"><p class="bcs-joueur__nom">' . esc_html( $joueur['nom'] ) . '</p>';
		if ( 0 === $i && 0 === $meilleur && count( $joueurs ) > 1 ) {
			$html .= '<p class="bcs-joueur__vedette">' . esc_html__( 'Meilleur résultat du club', 'bcs-core' ) . '</p>';
		}

		$v = (int) ( $j['victoires'] ?? 0 );
		$n = (int) ( $j['nuls'] ?? 0 );
		$d = (int) ( $j['defaites'] ?? 0 );
		$b = (int) ( $j['bonus'] ?? 0 );
		if ( $v + $n + $d + $b > 0 ) {
			$html .= '<p class="bcs-bilan">';
			if ( $v + $n + $d > 0 ) {
				/* translators: %d: nombre de victoires. */
				$html .= '<span class="bcs-etat bcs-etat--victoire">' . esc_html( sprintf( _n( '%d victoire', '%d victoires', $v, 'bcs-core' ), $v ) ) . '</span>';
				/* translators: %d: nombre de matchs nuls. */
				$html .= '<span class="bcs-etat bcs-etat--nul">' . esc_html( sprintf( _n( '%d nul', '%d nuls', $n, 'bcs-core' ), $n ) ) . '</span>';
				/* translators: %d: nombre de défaites. */
				$html .= '<span class="bcs-etat bcs-etat--defaite">' . esc_html( sprintf( _n( '%d défaite', '%d défaites', $d, 'bcs-core' ), $d ) ) . '</span>';
			}
			if ( $b > 0 ) {
				/* translators: %d: points de bonus. */
				$html .= '<span class="bcs-etat bcs-etat--bonus">' . esc_html( sprintf( _n( '+%d point de bonus', '+%d points de bonus', $b, 'bcs-core' ), $b ) ) . '</span>';
			}
			$html .= '</p>';
		}
		if ( isset( $distinctions[ $j['distinction'] ?? '' ] ) ) {
			$html .= '<p>' . bcs_core_pastille_distinction( bcs_core_accorder( $distinctions[ $j['distinction'] ], $feminin ) ) . '</p>';
		}
		if ( '' !== (string) ( $j['note'] ?? '' ) ) {
			$html .= '<p class="bcs-joueur__mot">« ' . esc_html( (string) $j['note'] ) . ' »</p>';
		}
		$html .= '</div>' . ( $forfait ? '' : bcs_core_chiffres_joueur( $j, true ) ) . '</li>';
	}
	return bcs_core_envelopper( 'bcs-joueurs-resultat', $html . '</ol>' );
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
 * Visuel d'une feuille de match : image agrandissable, aperçu d'un PDF, lien vers le PDF, ou « en attente ».
 *
 * @param array  $f     Feuille.
 * @param string $titre Intitulé de la feuille.
 * @return array{visuel: string, fichier: string}
 */
function bcs_core_visuel_feuille( array $f, string $titre ): array {
	$fichier = '';
	if ( ! empty( $f['fichier'] ) ) {
		$fichier = (string) wp_get_attachment_url( (int) $f['fichier'] );
	} elseif ( ! empty( $f['url'] ) ) {
		$fichier = (string) $f['url'];
	}
	if ( '' === $fichier ) {
		return array(
			'visuel'  => '<div class="bcs-feuille__attente"><p><b>' . esc_html__( 'Feuille de match en attente', 'bcs-core' ) . '</b></p><p>' . esc_html__( 'Elle sera ajoutée dès que le club la reçoit.', 'bcs-core' ) . '</p></div>',
			'fichier' => '',
		);
	}

	/* translators: %s: intitulé de la feuille (Poule B, Match aller). */
	$alt    = sprintf( __( 'Feuille de match : %s', 'bcs-core' ), $titre );
	$visuel = '';
	foreach ( array( (int) ( $f['apercu'] ?? 0 ), (int) ( $f['fichier'] ?? 0 ) ) as $media ) {
		if ( $media && wp_attachment_is_image( $media ) ) {
			$visuel = bcs_core_image_agrandissable( $media, $alt, 'bcs-feuille__image' );
			break;
		}
	}
	if ( '' === $visuel && ! empty( $f['apercu_url'] ) ) {
		$visuel = '<figure class="bcs-feuille__image"><a href="' . esc_url( $fichier ) . '"><img src="' . esc_url( (string) $f['apercu_url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async"></a></figure>';
	}
	if ( '' === $visuel ) {
		$visuel = '<a class="bcs-feuille__pdf" href="' . esc_url( $fichier ) . '"><span class="bcs-feuille__pdf-icone" aria-hidden="true">PDF</span><span>' . esc_html__( 'Ouvrir la feuille de match', 'bcs-core' ) . '</span></a>';
	}
	return array(
		'visuel'  => $visuel,
		'fichier' => $fichier,
	);
}

/**
 * Bloc bcs/resultat-feuilles : une carte par poule ou par match, avec sa feuille.
 *
 * @param array    $attributs Attributs.
 * @param string   $contenu   Contenu.
 * @param WP_Block $bloc      Bloc.
 */
function bcs_core_bloc_resultat_feuilles( $attributs, $contenu, $bloc ): string {
	$id = bcs_core_resultat_du_bloc( $bloc );
	if ( ! $id ) {
		return bcs_core_bloc_dans_editeur( __( 'Poules et feuilles de match', 'bcs-core' ) );
	}
	$r = bcs_core_resultat( $id );
	if ( ! $r['feuilles'] ) {
		return '';
	}
	$individuel = 'individuel' === $r['type'];
	$poules     = $individuel && array_filter(
		$r['feuilles'],
		static fn( $f ) => ! empty( $f['lieu'] ) || ! empty( $f['joueurs'] ) || ! empty( $f['vainqueur'] ) || ! empty( $f['vainqueur_nom'] )
	);
	$nombre     = count( $r['feuilles'] );
	if ( $poules ) {
		$titre = __( 'Poules et feuilles de match', 'bcs-core' );
	} else {
		$titre = 1 === $nombre ? __( 'Feuille de match', 'bcs-core' ) : __( 'Feuilles de match', 'bcs-core' );
	}

	$html = bcs_core_tete_section( '', $titre ) . '<div class="bcs-feuilles' . ( 1 === $nombre ? ' bcs-feuilles--une' : '' ) . '">';
	foreach ( $r['feuilles'] as $n => $f ) {
		$intitule = '' !== (string) ( $f['libelle'] ?? '' ) ? (string) $f['libelle'] : ( 1 === $nombre ? __( 'Feuille de match', 'bcs-core' ) : sprintf( /* translators: %d: numéro de la feuille. */ __( 'Feuille %d', 'bcs-core' ), $n + 1 ) );
		$visuel   = bcs_core_visuel_feuille( $f, $intitule );

		$html .= '<article class="bcs-feuille"><h3 class="bcs-feuille__titre">' . esc_html( $intitule ) . '</h3>';
		if ( $individuel ) {
			$infos = array();
			if ( '' !== (string) ( $f['lieu'] ?? '' ) ) {
				$infos[] = (string) $f['lieu'];
			}
			if ( (int) ( $f['joueurs'] ?? 0 ) > 0 ) {
				/* translators: %d: nombre de joueurs de la poule. */
				$infos[] = sprintf( _n( '%d joueur', '%d joueurs', (int) $f['joueurs'], 'bcs-core' ), (int) $f['joueurs'] );
			}
			if ( $infos ) {
				$html .= '<p class="bcs-feuille__infos">' . esc_html( implode( ' · ', $infos ) ) . '</p>';
			}
			if ( ! empty( $f['vainqueur'] ) || '' !== (string) ( $f['vainqueur_nom'] ?? '' ) ) {
				$gagnant = bcs_core_joueur_affiche( (int) ( $f['vainqueur'] ?? 0 ), (string) ( $f['vainqueur_nom'] ?? '' ) );
				$html   .= '<p class="bcs-feuille__vainqueur' . ( $gagnant['bcs'] ? ' bcs-feuille__vainqueur--club' : '' ) . '">' . ( $gagnant['bcs'] ? bcs_core_icone( 'etoile' ) : '' );
				/* translators: %s: nom du vainqueur de la poule. */
				$html .= esc_html( sprintf( __( 'Gagnée par %s', 'bcs-core' ), $gagnant['nom'] ) ) . ' <span class="bcs-feuille__club">(' . esc_html( $gagnant['club'] ) . ')</span></p>';
			}
		}
		$html .= $visuel['visuel'];
		if ( '' !== $visuel['fichier'] ) {
			$html .= '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $visuel['fichier'] ) . '" download>' . esc_html__( 'Télécharger', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html( $intitule ) . '</span></a></div></div>';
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
 * Une ligne de l'agenda : jour, titre, détails selon le genre, étiquette ou lien vers le résultat / le compte rendu.
 *
 * @param WP_Post $date Date d'agenda.
 */
function bcs_core_ligne_agenda( WP_Post $date ): string {
	$jour  = (string) get_post_meta( $date->ID, 'bcs_date', true );
	$genre = (string) bcs_core_terme( $date->ID, 'bcs_genre', 'slug' );
	if ( ! bcs_core_date_valide( $jour ) ) {
		return '';
	}
	$genres = bcs_core_genres_agenda();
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
		$domicile = (bool) get_post_meta( $date->ID, 'bcs_domicile', true );
		$details  = array( $heure, $domicile ? __( 'Au club', 'bcs-core' ) : ( '' !== $lieu ? $lieu : __( 'Déplacement', 'bcs-core' ) ) );
	} elseif ( 'formation' === $genre ) {
		$animateur = (string) get_post_meta( $date->ID, 'bcs_animateur', true );
		$groupes   = (array) get_post_meta( $date->ID, 'bcs_groupes', true );
		$liste     = bcs_core_groupes_formation();
		if ( 'stage' !== get_post_meta( $date->ID, 'bcs_seance', true ) && $groupes ) {
			$html = '';
			foreach ( $groupes as $g ) {
				$nom = $liste[ $g['groupe'] ?? '' ]['libelle'] ?? '';
				if ( '' !== $nom ) {
					$html .= '<span class="bcs-date__groupe"><b>' . esc_html( $nom ) . '</b> ' . esc_html( (string) ( $g['horaire'] ?? '' ) ) . '</span>';
				}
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
	if ( $resultat ) {
		$droite = '<a class="bcs-date__lien" href="' . esc_url( (string) get_permalink( $resultat ) ) . '">' . esc_html__( 'Voir le résultat', 'bcs-core' ) . '<span class="screen-reader-text"> : ' . esc_html( get_the_title( $date ) ) . '</span></a>';
	} elseif ( $compte ) {
		$droite = '<a class="bcs-date__lien" href="' . esc_url( (string) get_permalink( $compte ) ) . '">' . esc_html__( 'Lire le compte rendu', 'bcs-core' ) . '<span class="screen-reader-text"> : ' . esc_html( get_the_title( $date ) ) . '</span></a>';
	} else {
		$droite = '<span class="bcs-pastille bcs-pastille--' . esc_attr( 'vie-du-club' === $genre ? 'vie' : $genre ) . '">' . esc_html( $genres[ $genre ] ?? '' ) . '</span>';
	}

	list( $annee, $mois, $numero ) = array_map( 'intval', explode( '-', $jour ) );
	$semaine                       = array( 1 => 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.', 'dim.' );
	$jour_semaine                  = $semaine[ (int) gmdate( 'N', (int) gmmktime( 12, 0, 0, $mois, $numero, $annee ) ) ];

	$html  = '<li class="bcs-date bcs-date--' . esc_attr( $genre ) . ( $passee ? ' bcs-date--passee' : '' ) . '">';
	$html .= '<p class="bcs-date__jour"><time datetime="' . esc_attr( $jour ) . '"><span class="bcs-date__semaine">' . esc_html( $jour_semaine ) . '</span> <b>' . (int) $numero . '</b> <span class="bcs-date__mois">' . esc_html( bcs_core_mois_courts()[ $mois ] ) . '</span></time></p>';
	$html .= '<div class="bcs-date__quoi"><p class="bcs-date__titre">' . esc_html( get_the_title( $date ) ) . '</p>';
	foreach ( $lignes as $ligne ) {
		if ( '' !== $ligne ) {
			$html .= '<p class="bcs-date__detail">' . $ligne . '</p>';
		}
	}
	return $html . '</div><p class="bcs-date__droite">' . $droite . '</p></li>';
}

/**
 * Liste de dates, rangées par mois ou non.
 *
 * @param WP_Post[] $dates Dates.
 * @param bool      $mois  Ranger par mois, avec un intertitre.
 * @param int       $niveau Niveau des intertitres de mois.
 */
function bcs_core_liste_dates( array $dates, bool $mois, int $niveau = 3 ): string {
	$html    = '';
	$courant = '';
	foreach ( $dates as $date ) {
		$jour = (string) get_post_meta( $date->ID, 'bcs_date', true );
		$cle  = substr( $jour, 0, 7 );
		if ( $mois && $cle !== $courant ) {
			if ( '' !== $courant ) {
				$html .= '</ul>';
			}
			$courant = $cle;
			$nom     = bcs_core_mois()[ (int) substr( $jour, 5, 2 ) ] ?? '';
			$html   .= '<h' . $niveau . ' class="bcs-agenda__mois">' . esc_html( ucfirst( $nom ) . ' ' . substr( $jour, 0, 4 ) ) . '</h' . $niveau . '><ul class="bcs-dates">';
		} elseif ( ! $mois && '' === $courant ) {
			$courant = 'liste';
			$html   .= '<ul class="bcs-dates">';
		}
		$html .= bcs_core_ligne_agenda( $date );
	}
	return '' === $courant ? '' : $html . '</ul>';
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
 * Bloc bcs/agenda : prochaines dates du club, filtrables par genre (liens, sans JavaScript).
 *
 * Attributs : genres (« individuel,equipe »), nombre (0 = toutes), filtres, mois (rangement par mois),
 * passees (dates passées de la saison, repliées), vide (message s'il n'y a aucune date).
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
	$ancre    = $filtres ? 'agenda' : '';
	$identite = '' !== $ancre ? array( 'id' => $ancre ) : array();

	$html = '';
	if ( $filtres ) {
		$base    = remove_query_arg( array( 'genre', 'paged' ) );
		$liens   = array( '' => __( 'Tout', 'bcs-core' ) ) + array_intersect_key( bcs_core_genres_agenda(), array_flip( array_map( 'trim', explode( ',', (string) ( $attributs['genres'] ?? '' ) ) ) ) );
		$liens   = count( $liens ) > 1 ? $liens : array( '' => __( 'Tout', 'bcs-core' ) ) + bcs_core_genres_agenda();
		$html   .= '<nav class="bcs-agenda__filtres" aria-label="' . esc_attr__( 'Filtrer l’agenda par type', 'bcs-core' ) . '"><ul>';
		foreach ( $liens as $slug => $libelle ) {
			$url   = ( '' === $slug ? $base : add_query_arg( 'genre', $slug, $base ) ) . '#' . $ancre;
			$html .= '<li><a class="bcs-filtre bcs-pastille bcs-pastille--' . esc_attr( '' === $slug ? 'tout' : ( 'vie-du-club' === $slug ? 'vie' : $slug ) ) . ( $slug === $choisi ? ' bcs-pastille--active' : '' ) . '" href="' . esc_url( $url ) . '"' . ( $slug === $choisi ? ' aria-current="true"' : '' ) . '>' . esc_html( $libelle ) . '</a></li>';
		}
		$html .= '</ul></nav>';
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

	if ( ! empty( $attributs['passees'] ) ) {
		$saison  = bcs_core_saison( $today );
		$debut   = substr( $saison, 0, 4 ) . '-09-01';
		$veille  = gmdate( 'Y-m-d', (int) strtotime( $depuis . ' -1 day' ) );
		$passees = $debut <= $veille ? bcs_core_dates(
			array(
				'genres' => $genres,
				'depuis' => $debut,
				'jusqua' => $veille,
				'ordre'  => 'DESC',
			)
		) : array();
		if ( $passees ) {
			$html .= '<details class="bcs-agenda__passees"><summary>' . esc_html(
				sprintf(
					/* translators: 1: saison (2026/2027), 2: nombre de dates. */
					__( 'Dates passées de la saison %1$s (%2$d)', 'bcs-core' ),
					$saison,
					count( $passees )
				)
			) . '</summary>' . bcs_core_liste_dates( $passees, false ) . '</details>';
		}
	}

	return '<div ' . get_block_wrapper_attributes( array_merge( array( 'class' => 'bcs-auto bcs-agenda' ), $identite ) ) . '>' . $html . '</div>';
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
	$html = bcs_core_tete_section( __( 'Et ensuite', 'bcs-core' ), __( 'Prochaine date', 'bcs-core' ) );
	$html .= $dates ? bcs_core_liste_dates( $dates, false ) : '<p class="bcs-vide">' . esc_html__( 'La prochaine date n’est pas encore inscrite à l’agenda.', 'bcs-core' ) . '</p>';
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
 * Bloc bcs/resultats-filtres : quatre listes et un bouton (formulaire ordinaire, sans JavaScript).
 * Les choix deviennent l'adresse de l'archive (/resultats/?bcs_saison=2026-2027&bcs_discipline=libre).
 */
function bcs_core_bloc_resultats_filtres(): string {
	if ( ! post_type_exists( 'bcs_resultat' ) ) {
		return '';
	}
	$archive = (string) get_post_type_archive_link( 'bcs_resultat' );
	$actifs  = 0;
	$champs  = '';
	foreach ( bcs_core_filtres_resultats() as $variable => $libelles ) {
		$valeur  = bcs_core_valeur_filtre( $variable );
		$actifs += '' !== $valeur ? 1 : 0;
		$termes  = get_terms(
			array(
				'taxonomy'   => $variable,
				'hide_empty' => 'bcs_equipe' !== $variable,
				'orderby'    => 'bcs_saison' === $variable ? 'name' : 'term_order',
				'order'      => 'bcs_saison' === $variable ? 'DESC' : 'ASC',
			)
		);
		$options = '<option value="">' . esc_html( $libelles[1] ) . '</option>';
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
						$options .= '<option value="' . esc_attr( $t->slug ) . '"' . selected( $valeur, $t->slug, false ) . '>' . esc_html( $t->name ) . '</option>';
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
		$champs .= '<p class="bcs-filtres__champ' . ( '' !== $valeur ? ' bcs-filtres__champ--actif' : '' ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $libelles[0] ) . '</label><select id="' . esc_attr( $id ) . '" name="' . esc_attr( $variable ) . '">' . $options . '</select></p>';
	}

	$html  = '<form ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto bcs-filtres' ) ) . ' method="get" action="' . esc_url( $archive ) . '" aria-label="' . esc_attr__( 'Filtrer les résultats', 'bcs-core' ) . '">';
	$html .= '<div class="bcs-filtres__champs">' . $champs . '</div><p class="bcs-filtres__actions"><button type="submit" class="wp-element-button">' . esc_html__( 'Afficher', 'bcs-core' ) . '</button>';
	if ( $actifs ) {
		$html .= '<a class="bcs-filtres__effacer" href="' . esc_url( $archive ) . '">' . esc_html(
			sprintf(
				/* translators: %d: nombre de filtres choisis. */
				_n( 'Effacer le filtre', 'Effacer les %d filtres', $actifs, 'bcs-core' ),
				$actifs
			)
		) . '</a>';
	}
	return $html . '</p></form>';
}

/**
 * Carte d'un résultat (listes « Derniers résultats » et archive).
 *
 * @param int    $id      Résultat.
 * @param string $balise  Balise du titre (h2, h3).
 */
function bcs_core_carte_resultat( int $id, string $balise = 'h3' ): string {
	$r     = bcs_core_resultat( $id );
	$haut  = '<span class="bcs-res__date">' . esc_html( bcs_core_date_courte( $r['date'] ) ) . '</span>';
	$equip = 'equipe' === $r['type'];
	if ( $equip ) {
		$haut .= '<span class="bcs-pastille bcs-pastille--equipe">' . esc_html__( 'Équipe', 'bcs-core' ) . '</span>';
		$haut .= $r['equipe'] ? '<span class="bcs-niveau">' . esc_html( $r['equipe']->name ) . '</span>' : '';
	} else {
		$haut .= $r['discipline'] ? '<span class="bcs-pastille bcs-pastille--individuel">' . esc_html( $r['discipline']->name ) . '</span>' : '';
		$haut .= $r['niveau'] ? '<span class="bcs-niveau">' . esc_html( $r['niveau']->name ) . '</span>' : '';
	}

	$bas = '';
	if ( $equip && $r['matchs'] ) {
		$adversaire = '' !== $r['adversaire'] ? $r['adversaire'] : __( 'Adversaire', 'bcs-core' );
		$bas       .= '<span class="bcs-res__score">' . esc_html__( 'BCS', 'bcs-core' ) . ' <b>' . (int) $r['total']['bcs'] . ' : ' . (int) $r['total']['adverse'] . '</b> ' . esc_html( $adversaire ) . '</span>' . bcs_core_pastille_issue( $r['total']['issue'] );
		$bas       .= bcs_core_pastille_distinction( bcs_core_distinctions_equipe()[ $r['distinction'] ] ?? '' );
	} elseif ( ! $equip && $r['joueurs'] ) {
		$i = bcs_core_meilleur_joueur( $r['joueurs'] );
		$j = $r['joueurs'][ max( 0, $i ) ];
		if ( $i >= 0 ) {
			$feminin = bcs_core_est_joueuse( (int) ( $j['joueur'] ?? 0 ) );
			$bas    .= '<span class="bcs-res__joueur"><b>' . esc_html( (string) $j['nom'] ) . '</b> ' . esc_html( bcs_core_libelle_place( (int) $j['place'], (string) ( $j['precision'] ?? 'de poule' ), $feminin ) ) . '</span>';
			$bas    .= bcs_core_pastille_distinction( bcs_core_accorder( bcs_core_distinctions()[ $j['distinction'] ?? '' ] ?? '', $feminin ) );
		} else {
			$bas .= '<span class="bcs-res__joueur"><b>' . esc_html( (string) $j['nom'] ) . '</b></span>';
		}
		$autres = count( $r['joueurs'] ) - 1;
		if ( $autres > 0 ) {
			/* translators: %d: nombre d'autres joueurs du club engagés. */
			$bas .= '<span class="bcs-res__plus">' . esc_html( sprintf( _n( 'et %d autre joueur du club', 'et %d autres joueurs du club', $autres, 'bcs-core' ), $autres ) ) . '</span>';
		}
	} elseif ( $r['feuilles'] ) {
		$bas .= '<span class="bcs-res__plus">' . esc_html( _n( 'Feuille de match', 'Feuilles de match', count( $r['feuilles'] ), 'bcs-core' ) ) . '</span>';
	}
	if ( array_filter( $r['feuilles'], static fn( $f ) => ! empty( $f['attente'] ) ) ) {
		$bas .= '<span class="bcs-res__attente">' . esc_html__( 'Feuille en attente', 'bcs-core' ) . '</span>';
	}

	$html  = '<p class="bcs-res__haut">' . $haut . '</p>';
	$html .= '<' . $balise . ' class="wp-block-post-title has-large-font-size"><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></' . $balise . '>';
	if ( '' !== $r['lieu'] ) {
		$html .= '<p class="bcs-res__lieu">' . esc_html( $r['lieu'] ) . '</p>';
	}
	if ( '' !== $bas ) {
		$html .= '<p class="bcs-res__bas">' . $bas . '</p>';
	}
	return $html;
}

/**
 * Dans les boucles « Derniers résultats » du thème (groupe de classe bcs-carte-resultat), un résultat
 * s'affiche en carte complète : date, discipline, meilleur joueur ou score. Le thème seul affiche le titre.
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
 * Bloc bcs/resultats-liste : les résultats de la requête principale, rangés par mois, et la pagination.
 */
function bcs_core_bloc_resultats_liste(): string {
	global $wp_query;
	if ( ! $wp_query instanceof WP_Query || ! post_type_exists( 'bcs_resultat' ) ) {
		return '';
	}
	$total = (int) $wp_query->found_posts;
	$html  = '<p class="bcs-resultats__nombre" role="status">' . esc_html(
		sprintf(
			/* translators: %d: nombre de résultats. */
			_n( '%d résultat', '%d résultats', $total, 'bcs-core' ),
			$total
		)
	) . '</p>';

	if ( ! $wp_query->have_posts() ) {
		$html .= '<div class="bcs-vide"><p><b>' . esc_html__( 'Aucun résultat pour ces filtres.', 'bcs-core' ) . '</b></p><p>' . esc_html__( 'Essayez une autre discipline ou une autre saison.', 'bcs-core' ) . '</p><p><a href="' . esc_url( (string) get_post_type_archive_link( 'bcs_resultat' ) ) . '">' . esc_html__( 'Voir tous les résultats', 'bcs-core' ) . '</a></p></div>';
		return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto bcs-resultats' ) ) . '>' . $html . '</div>';
	}

	$courant = '';
	foreach ( $wp_query->posts as $post ) {
		$r   = bcs_core_resultat( $post->ID );
		$cle = substr( $r['date'], 0, 7 );
		if ( $cle !== $courant ) {
			$html   .= '' === $courant ? '' : '</ul>';
			$courant = $cle;
			$html   .= '<h2 class="bcs-resultats__mois">' . esc_html( ucfirst( bcs_core_mois()[ (int) substr( $cle, 5, 2 ) ] ?? '' ) . ' ' . substr( $cle, 0, 4 ) ) . '</h2><ul class="bcs-resultats__grille">';
		}
		$html .= '<li class="wp-block-group is-style-bcs-carte bcs-carte-resultat bcs-res' . ( 'bcs_resultat' === $post->post_type && bcs_core_resultat( $post->ID )['leger'] ? ' bcs-res--leger' : '' ) . '">' . bcs_core_carte_resultat( $post->ID ) . '</li>';
	}
	$html .= '</ul>';

	$pages = paginate_links(
		array(
			'total'     => (int) $wp_query->max_num_pages,
			'current'   => max( 1, (int) get_query_var( 'paged' ) ),
			'type'      => 'list',
			'prev_text' => __( 'Précédents', 'bcs-core' ),
			'next_text' => __( 'Suivants', 'bcs-core' ),
		)
	);
	if ( $pages ) {
		$html .= '<nav class="bcs-pagination" aria-label="' . esc_attr__( 'Pages de résultats', 'bcs-core' ) . '">' . $pages . '</nav>';
	}
	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'bcs-auto bcs-resultats' ) ) . '>' . $html . '</div>';
}

/**
 * Archive des résultats : douze par page, du plus récent au plus ancien.
 *
 * @param WP_Query $requete Requête.
 */
function bcs_core_requete_archive_resultats( WP_Query $requete ): void {
	if ( is_admin() || ! $requete->is_main_query() ) {
		return;
	}
	if ( $requete->is_post_type_archive( 'bcs_resultat' ) || $requete->is_tax( array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ) ) ) {
		$requete->set( 'posts_per_page', 12 );
		$requete->set( 'orderby', array( 'date' => 'DESC' ) );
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
