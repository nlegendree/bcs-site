<?php
/**
 * Types de contenu Résultat (bcs_resultat) et Agenda (bcs_agenda), leurs taxonomies et leurs champs.
 *
 * Tout vit dans l'extension, jamais dans le thème : les résultats survivent à un changement de thème.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enregistre les taxonomies, puis les types de contenu (dans cet ordre : les adresses des taxonomies,
 * /resultats/discipline/libre/, passent ainsi avant celles des fiches, /resultats/<titre>/).
 */
function bcs_core_enregistrer_types(): void {
	$gestion_libre = array(
		'manage_terms' => 'edit_others_posts',
		'edit_terms'   => 'edit_others_posts',
		'delete_terms' => 'manage_options',
		'assign_terms' => 'edit_posts',
	);
	$gestion_fixe  = array(
		'manage_terms' => 'manage_options',
		'edit_terms'   => 'manage_options',
		'delete_terms' => 'manage_options',
		'assign_terms' => 'edit_posts',
	);

	$taxonomies = array(
		'bcs_type'       => array(
			'objets'      => array( 'bcs_resultat' ),
			'pluriel'     => __( 'Types', 'bcs-core' ),
			'singulier'   => __( 'Type', 'bcs-core' ),
			'adresse'     => 'resultats/type',
			'droits'      => $gestion_fixe,
			'hierarchie'  => false,
			'publique'    => true,
			'description' => __( 'Individuel ou par équipes.', 'bcs-core' ),
		),
		'bcs_discipline' => array(
			'objets'      => array( 'bcs_resultat', 'bcs_agenda' ),
			'pluriel'     => __( 'Disciplines', 'bcs-core' ),
			'singulier'   => __( 'Discipline', 'bcs-core' ),
			'adresse'     => 'resultats/discipline',
			'droits'      => $gestion_libre,
			'hierarchie'  => false,
			'publique'    => true,
			'description' => __( 'Libre, Bande, 3 Bandes, Cadre, 4 Billes, 5 Quilles.', 'bcs-core' ),
		),
		'bcs_niveau'     => array(
			'objets'      => array( 'bcs_resultat', 'bcs_agenda' ),
			'pluriel'     => __( 'Niveaux', 'bcs-core' ),
			'singulier'   => __( 'Niveau', 'bcs-core' ),
			'adresse'     => 'resultats/niveau',
			'droits'      => $gestion_libre,
			'hierarchie'  => false,
			'publique'    => true,
			'description' => __( 'Niveau de la compétition individuelle (R1 à R4, N1 à N3…).', 'bcs-core' ),
		),
		'bcs_equipe'     => array(
			'objets'      => array( 'bcs_resultat', 'bcs_agenda' ),
			'pluriel'     => __( 'Équipes', 'bcs-core' ),
			'singulier'   => __( 'Équipe', 'bcs-core' ),
			'adresse'     => 'resultats/equipe',
			'droits'      => $gestion_libre,
			'hierarchie'  => true,
			'publique'    => true,
			'description' => __( 'Équipes du club, rangées par championnat.', 'bcs-core' ),
		),
		'bcs_saison'     => array(
			'objets'      => array( 'bcs_resultat' ),
			'pluriel'     => __( 'Saisons', 'bcs-core' ),
			'singulier'   => __( 'Saison', 'bcs-core' ),
			'adresse'     => 'resultats/saison',
			'droits'      => $gestion_fixe,
			'hierarchie'  => false,
			'publique'    => true,
			'description' => __( 'Calculée depuis la date du résultat (du 1er septembre au 31 août).', 'bcs-core' ),
		),
		'bcs_joueur'     => array(
			'objets'      => array( 'bcs_resultat', 'bcs_agenda', 'post' ),
			'pluriel'     => __( 'Joueurs', 'bcs-core' ),
			'singulier'   => __( 'Joueur', 'bcs-core' ),
			'adresse'     => '',
			'droits'      => array(
				'manage_terms' => 'edit_others_posts',
				'edit_terms'   => 'edit_others_posts',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'edit_posts',
			),
			'hierarchie'  => false,
			'publique'    => false,
			'description' => __( 'Joueurs du club et des autres clubs, cités dans les résultats et les comptes rendus. Proposés pendant la saisie ; pas de page publique.', 'bcs-core' ),
		),
		'bcs_genre'      => array(
			'objets'      => array( 'bcs_agenda' ),
			'pluriel'     => __( 'Genres de dates', 'bcs-core' ),
			'singulier'   => __( 'Genre de date', 'bcs-core' ),
			'adresse'     => '',
			'droits'      => $gestion_fixe,
			'hierarchie'  => false,
			'publique'    => false,
			'description' => __( 'Individuel, Équipe, Formation ou Vie du club.', 'bcs-core' ),
		),
	);

	foreach ( $taxonomies as $nom => $t ) {
		register_taxonomy(
			$nom,
			$t['objets'],
			array(
				'labels'             => array(
					'name'          => $t['pluriel'],
					'singular_name' => $t['singulier'],
					'menu_name'     => $t['pluriel'],
					'all_items'     => $t['pluriel'],
					/* translators: %s: nom de la taxonomie au singulier. */
					'edit_item'     => sprintf( __( 'Modifier : %s', 'bcs-core' ), $t['singulier'] ),
					/* translators: %s: nom de la taxonomie au singulier. */
					'add_new_item'  => sprintf( __( 'Ajouter : %s', 'bcs-core' ), $t['singulier'] ),
					'search_items'  => __( 'Rechercher', 'bcs-core' ),
					'not_found'     => __( 'Aucune valeur.', 'bcs-core' ),
					'back_to_items' => __( '← Retour à la liste', 'bcs-core' ),
				),
				'description'        => $t['description'],
				'public'             => $t['publique'],
				'publicly_queryable' => $t['publique'],
				'hierarchical'       => $t['hierarchie'],
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => $t['publique'],
				'show_in_quick_edit' => false,
				'show_in_rest'       => true,
				'show_tagcloud'      => false,
				'show_admin_column'  => false,
				'meta_box_cb'        => false, // Saisie dans le formulaire du résultat ou de la date.
				'capabilities'       => $t['droits'],
				'rewrite'            => $t['adresse'] ? array(
					'slug'         => $t['adresse'],
					'with_front'   => false,
					'hierarchical' => false,
				) : false,
				'query_var'          => $t['publique'] ? $nom : false,
			)
		);
	}

	register_post_type(
		'bcs_resultat',
		array(
			'labels'              => array(
				'name'                  => __( 'Résultats', 'bcs-core' ),
				'singular_name'         => __( 'Résultat', 'bcs-core' ),
				'menu_name'             => __( 'Résultats', 'bcs-core' ),
				'all_items'             => __( 'Tous les résultats', 'bcs-core' ),
				'add_new'               => __( 'Ajouter un résultat', 'bcs-core' ),
				'add_new_item'          => __( 'Ajouter un résultat', 'bcs-core' ),
				'edit_item'             => __( 'Modifier le résultat', 'bcs-core' ),
				'new_item'              => __( 'Nouveau résultat', 'bcs-core' ),
				'view_item'             => __( 'Voir le résultat', 'bcs-core' ),
				'view_items'            => __( 'Voir les résultats', 'bcs-core' ),
				'search_items'          => __( 'Rechercher un résultat', 'bcs-core' ),
				'not_found'             => __( 'Aucun résultat.', 'bcs-core' ),
				'not_found_in_trash'    => __( 'Aucun résultat dans la corbeille.', 'bcs-core' ),
				'archives'              => __( 'Résultats', 'bcs-core' ),
				'item_published'        => __( 'Résultat publié.', 'bcs-core' ),
				'item_updated'          => __( 'Résultat mis à jour.', 'bcs-core' ),
				'item_link'             => __( 'Lien vers le résultat', 'bcs-core' ),
				'featured_image'        => __( 'Photo de la journée', 'bcs-core' ),
				'set_featured_image'    => __( 'Choisir la photo de la journée', 'bcs-core' ),
				'remove_featured_image' => __( 'Retirer la photo', 'bcs-core' ),
			),
			'description'         => __( 'Résultats des compétitions du club, individuelles et par équipes.', 'bcs-core' ),
			'public'              => true,
			'has_archive'         => 'resultats',
			'rewrite'             => array(
				'slug'       => 'resultats',
				'with_front' => false,
				'feeds'      => true,
			),
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-awards',
			'supports'            => array( 'title', 'editor', 'author', 'thumbnail', 'custom-fields' ),
			'taxonomies'          => array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ),
			'show_in_rest'        => true,
			'rest_base'           => 'resultats',
			'exclude_from_search' => false,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);

	register_post_type(
		'bcs_agenda',
		array(
			'labels'              => array(
				'name'               => __( 'Agenda', 'bcs-core' ),
				'singular_name'      => __( 'Date', 'bcs-core' ),
				'menu_name'          => __( 'Agenda', 'bcs-core' ),
				'all_items'          => __( 'Toutes les dates', 'bcs-core' ),
				'add_new'            => __( 'Ajouter une date', 'bcs-core' ),
				'add_new_item'       => __( 'Ajouter une date', 'bcs-core' ),
				'edit_item'          => __( 'Modifier la date', 'bcs-core' ),
				'new_item'           => __( 'Nouvelle date', 'bcs-core' ),
				'search_items'       => __( 'Rechercher une date', 'bcs-core' ),
				'not_found'          => __( 'Aucune date.', 'bcs-core' ),
				'not_found_in_trash' => __( 'Aucune date dans la corbeille.', 'bcs-core' ),
				'item_published'     => __( 'Date publiée.', 'bcs-core' ),
				'item_updated'       => __( 'Date mise à jour.', 'bcs-core' ),
			),
			'description'         => __( 'Dates du club : compétitions, formation et vie du club. L’agenda est une liste : pas de page par date.', 'bcs-core' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'rest_base'           => 'agenda',
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array( 'title', 'author', 'custom-fields' ),
			'taxonomies'          => array( 'bcs_genre', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);

	bcs_core_enregistrer_metas();
}
add_action( 'init', 'bcs_core_enregistrer_types' );

/**
 * Enregistre les champs des résultats et des dates : types stricts, nettoyage, lisibles par l'API REST.
 */
function bcs_core_enregistrer_metas(): void {
	$texte  = array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'bcs_core_texte',
	);
	$entier = array(
		'type'              => 'integer',
		'default'           => 0,
		'sanitize_callback' => 'absint',
	);
	$bool   = array(
		'type'              => 'boolean',
		'default'           => false,
		'sanitize_callback' => 'rest_sanitize_boolean',
	);
	$date   = array(
		'type'              => 'string',
		'default'           => '',
		'description'       => __( 'Date AAAA-MM-JJ.', 'bcs-core' ),
		'sanitize_callback' => static fn( $v ) => bcs_core_date_valide( (string) $v ) ? (string) $v : '',
	);
	$tour   = array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'bcs_core_tour',
	);

	$liste = static function ( array $proprietes, callable $nettoyage ): array {
		return array(
			'type'              => 'array',
			'default'           => array(),
			'sanitize_callback' => $nettoyage,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'properties'           => $proprietes,
						'additionalProperties' => false,
					),
				),
			),
		);
	};
	$s = array( 'type' => 'string' );
	$i = array( 'type' => 'integer' );
	$n = array( 'type' => 'number' );
	$b = array( 'type' => 'boolean' );

	$feuilles = $liste(
		array(
			'libelle'       => $s,
			'lieu'          => $s,
			'joueurs'       => $i,
			'vainqueur'     => $i,
			'vainqueur_nom' => $s,
			'fichier'       => $i,
			'apercu'        => $i,
			'url'           => $s,
			'apercu_url'    => $s,
			'attente'       => $b,
		),
		'bcs_core_nettoyer_feuilles'
	);

	$champs = array(
		'bcs_resultat' => array(
			'bcs_date'           => $date,
			'bcs_tour'           => $tour,
			'bcs_lieu'           => $texte,
			'bcs_adversaire'     => $texte,
			'bcs_domicile'       => $bool,
			'bcs_feuilles'       => $feuilles,
			'bcs_joueurs'        => $liste(
				array(
					'joueur'      => $i,
					'nom'         => $s,
					'poule'       => $s,
					'place'       => $i,
					'precision'   => $s,
					'victoires'   => $i,
					'nuls'        => $i,
					'defaites'    => $i,
					'distinction' => $s,
					'forfait'     => $b,
					'mg'          => $n,
					'mp'          => $n,
					'serie'       => $i,
					'points'      => $i,
					'note'        => $s,
				),
				'bcs_core_nettoyer_joueurs'
			),
			'bcs_matchs'         => $liste(
				array(
					'adversaire' => $s,
					'libelle'    => $s,
					'bcs'        => $i,
					'adverse'    => $i,
				),
				'bcs_core_nettoyer_matchs'
			),
			'bcs_joueurs_equipe' => $liste(
				array(
					'joueur'    => $i,
					'nom'       => $s,
					'mode'      => $i,
					'victoires' => $i,
					'nuls'      => $i,
					'defaites'  => $i,
					'mg'        => $n,
					'mp'        => $n,
					'serie'     => $i,
					'avant'     => $b,
					'note'      => $s,
				),
				'bcs_core_nettoyer_joueurs_equipe'
			),
			'bcs_distinction'    => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => static fn( $v ) => bcs_core_parmi( $v, array_keys( bcs_core_distinctions_equipe() ) ),
			),
			'bcs_classement'     => $entier,
			'bcs_agenda_id'      => $entier,
			'bcs_leger'          => $bool,
			'bcs_titre_auto'     => $texte,
		),
		'post'         => array(
			'bcs_agenda_id' => $entier,
			'bcs_modele_cr' => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'bcs_core_modele_cr',
			),
			'bcs_jeu'       => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => static fn( $v ) => bcs_core_parmi( $v, array_keys( bcs_core_jeux() ) ),
			),
		),
		'bcs_agenda'   => array(
			'bcs_date'            => $date,
			'bcs_heure'           => $texte,
			'bcs_tour'            => $tour,
			'bcs_lieu'            => $texte,
			'bcs_adversaire'      => $texte,
			'bcs_domicile'        => $bool,
			'bcs_poules'          => $liste(
				array(
					'nom'     => $s,
					'lieu'    => $s,
					'joueurs' => $i,
				),
				'bcs_core_nettoyer_poules'
			),
			'bcs_engages'         => $liste(
				array(
					'joueur' => $i,
					'nom'    => $s,
					'poule'  => $s,
				),
				'bcs_core_nettoyer_engages'
			),
			'bcs_groupes'         => $liste(
				array(
					'groupe'  => $s,
					'horaire' => $s,
				),
				'bcs_core_nettoyer_groupes'
			),
			'bcs_animateur'       => $texte,
			'bcs_titre_auto'      => $texte,
			'bcs_seance'          => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => static fn( $v ) => 'stage' === $v ? 'stage' : '',
			),
			'bcs_modele_cr'       => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'bcs_core_modele_cr',
			),
			'bcs_jeu'             => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => static fn( $v ) => bcs_core_parmi( $v, array_keys( bcs_core_jeux() ) ),
			),
			'bcs_note'            => $texte,
			'bcs_resultat_id'     => $entier,
			'bcs_compte_rendu_id' => $entier,
		),
	);

	foreach ( $champs as $type => $metas ) {
		foreach ( $metas as $cle => $args ) {
			register_post_meta(
				$type,
				$cle,
				array_merge(
					array(
						'single'        => true,
						'show_in_rest'  => true,
						'auth_callback' => static fn( $autorise, $meta, $post_id ) => current_user_can( 'edit_post', $post_id ),
					),
					$args
				)
			);
		}
	}

	// Fiche d'un joueur : club (par défaut le BCS), accord au féminin des distinctions, origine (import).
	$club = static fn( $v ) => '' === bcs_core_texte( $v ) ? bcs_core_club_defaut() : bcs_core_texte( $v );
	foreach ( array(
		'bcs_club'     => array(
			'type'              => 'string',
			'default'           => bcs_core_club_defaut(),
			'sanitize_callback' => $club,
		),
		'bcs_feminin'  => $bool,
		'bcs_import'   => array(
			'type'              => 'boolean',
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'show_in_rest'      => false,
		),
		'bcs_variante' => array(
			'type'              => 'string',
			'single'            => false,
			'description'       => __( 'Autre écriture du nom, repérée à l’import (« Pascal Ipolitto »).', 'bcs-core' ),
			'sanitize_callback' => 'sanitize_title',
			'show_in_rest'      => false,
		),
	) as $cle => $args ) {
		register_term_meta(
			'bcs_joueur',
			$cle,
			array_merge(
				array(
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static fn() => current_user_can( 'edit_others_posts' ),
				),
				$args
			)
		);
	}

	// Effectif d'une équipe : joueurs connus d'avance et leur mode de jeu habituel.
	register_term_meta(
		'bcs_equipe',
		'bcs_effectif',
		array_merge(
			array(
				'single'        => true,
				'auth_callback' => static fn() => current_user_can( 'edit_others_posts' ),
			),
			$liste(
				array(
					'joueur' => $i,
					'mode'   => $i,
				),
				'bcs_core_nettoyer_effectif'
			)
		)
	);

	// Mémoire de la migration (type, parent et HTML d'origine) : jamais affichée ni modifiable par l'API.
	foreach ( array( 'bcs_resultat', 'post' ) as $type ) {
		register_post_meta(
			$type,
			'bcs_origine',
			array(
				'single'        => true,
				'type'          => 'object',
				'show_in_rest'  => false,
				'auth_callback' => static fn() => current_user_can( 'manage_options' ),
			)
		);
	}
}

/**
 * Crée ou complète les valeurs pré-remplies des taxonomies (une seule fois par version de la liste).
 * Les valeurs existantes ne sont jamais renommées ni supprimées.
 */
function bcs_core_creer_termes(): void {
	// À augmenter à chaque terme ajouté à la liste par défaut (2 : discipline Casin).
	$version = '2';
	if ( get_option( 'bcs_core_termes_version' ) === $version ) {
		return;
	}

	foreach ( bcs_core_termes_par_defaut() as $taxonomie => $termes ) {
		foreach ( $termes as $slug => $terme ) {
			if ( is_array( $terme ) ) {
				$parent = bcs_core_creer_terme( $taxonomie, $slug, $terme['nom'], 0, $terme['description'] ?? '' );
				foreach ( $terme['enfants'] as $slug_enfant => $nom_enfant ) {
					bcs_core_creer_terme( $taxonomie, $slug_enfant, $nom_enfant, $parent );
				}
				continue;
			}
			bcs_core_creer_terme( $taxonomie, $slug, $terme );
		}
	}

	update_option( 'bcs_core_termes_version', $version, false );
}
add_action( 'init', 'bcs_core_creer_termes', 20 );

/**
 * Crée un terme s'il n'existe pas encore et renvoie son ID.
 *
 * @param string $taxonomie   Taxonomie.
 * @param string $slug        Identifiant.
 * @param string $nom         Nom affiché.
 * @param int    $parent      Terme parent.
 * @param string $description Description.
 */
function bcs_core_creer_terme( string $taxonomie, string $slug, string $nom, int $parent = 0, string $description = '' ): int {
	$existant = get_term_by( 'slug', $slug, $taxonomie );
	if ( $existant ) {
		return (int) $existant->term_id;
	}
	$terme = wp_insert_term(
		$nom,
		$taxonomie,
		array(
			'slug'        => $slug,
			'parent'      => $parent,
			'description' => $description,
		)
	);
	return is_wp_error( $terme ) ? 0 : (int) $terme['term_id'];
}

/**
 * Terme de saison pour une date, créé au besoin (« 2027/2028 » à la rentrée suivante).
 *
 * @param string $date Date AAAA-MM-JJ.
 */
function bcs_core_terme_saison( string $date ): int {
	$saison = bcs_core_saison( $date );
	return '' === $saison ? 0 : bcs_core_creer_terme( 'bcs_saison', sanitize_title( $saison ), $saison );
}

/**
 * Formulaire de saisie, et non éditeur de blocs, pour les résultats et l'agenda.
 *
 * @param bool   $utiliser  Décision de WordPress.
 * @param string $post_type Type de contenu.
 */
function bcs_core_sans_editeur_de_blocs( bool $utiliser, string $post_type ): bool {
	return in_array( $post_type, array( 'bcs_resultat', 'bcs_agenda' ), true ) ? false : $utiliser;
}
add_filter( 'use_block_editor_for_post_type', 'bcs_core_sans_editeur_de_blocs', 10, 2 );

/**
 * Les archives des taxonomies partagées (discipline, niveau, équipe) ne listent que des résultats,
 * les plus récents d'abord (date de la compétition).
 *
 * @param WP_Query $requete Requête.
 */
function bcs_core_requete_archives( WP_Query $requete ): void {
	if ( is_admin() || ! $requete->is_main_query() ) {
		return;
	}
	if ( $requete->is_tax( array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ) ) ) {
		$requete->set( 'post_type', 'bcs_resultat' );
	}
}
add_action( 'pre_get_posts', 'bcs_core_requete_archives' );

/**
 * Régénère les adresses à l'activation de l'extension (nouvelles adresses /resultats/…).
 */
function bcs_core_activation(): void {
	bcs_core_enregistrer_types();
	flush_rewrite_rules( false );
}

/**
 * Régénère les adresses quand la version de l'extension change (mise à jour par copie des fichiers,
 * sans désactivation).
 */
function bcs_core_verifier_adresses(): void {
	if ( get_option( 'bcs_core_version' ) !== BCS_CORE_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'bcs_core_version', BCS_CORE_VERSION, false );
	}
}
add_action( 'init', 'bcs_core_verifier_adresses', 99 );
