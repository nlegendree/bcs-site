<?php
/**
 * Administration simplifiée pour les rôles Éditeur et inférieurs.
 *
 * Les administrateurs gardent l'administration complète de WordPress. Pour les autres rôles :
 * menu réduit à ce que le club utilise, « + Créer » qui mène à « Ajouter un résultat », liste
 * « Pages du site » limitée aux pages du site (dans l'ordre du menu), blocs proposés réduits,
 * mise en page des pages fixes protégée (compositions verrouillées en « contenu seulement »).
 * Rien n'est supprimé : les écrans masqués restent là, seulement retirés du menu.
 *
 * Les articles de WordPress s'appellent « Comptes rendus » pour tout le monde.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Vrai si l'utilisateur connecté a l'administration simplifiée (tout rôle sans le droit manage_options).
 */
function bcs_core_admin_simplifiee(): bool {
	$simple = is_user_logged_in() && ! current_user_can( 'manage_options' );

	/**
	 * Filtre l'administration simplifiée de l'utilisateur connecté.
	 *
	 * @param bool $simple Vrai pour l'administration simplifiée.
	 */
	return (bool) apply_filters( 'bcs_core_admin_simplifiee', $simple );
}

/*
 * ---------------------------------------------------------------------------
 * Articles = Comptes rendus
 * ---------------------------------------------------------------------------
 */

/**
 * Les articles de WordPress s'appellent « Comptes rendus » (le club n'écrit plus d'articles de blog).
 *
 * @param object $libelles Libellés du type « post ».
 */
function bcs_core_libelles_comptes_rendus( object $libelles ): object {
	$nouveaux = array(
		'name'                  => __( 'Comptes rendus', 'bcs-core' ),
		'singular_name'         => __( 'Compte rendu', 'bcs-core' ),
		'menu_name'             => __( 'Comptes rendus', 'bcs-core' ),
		'name_admin_bar'        => __( 'Compte rendu', 'bcs-core' ),
		'add_new'               => __( 'Écrire un compte rendu', 'bcs-core' ),
		'add_new_item'          => __( 'Écrire un compte rendu', 'bcs-core' ),
		'edit_item'             => __( 'Modifier le compte rendu', 'bcs-core' ),
		'new_item'              => __( 'Nouveau compte rendu', 'bcs-core' ),
		'view_item'             => __( 'Voir le compte rendu', 'bcs-core' ),
		'view_items'            => __( 'Voir les comptes rendus', 'bcs-core' ),
		'search_items'          => __( 'Rechercher un compte rendu', 'bcs-core' ),
		'not_found'             => __( 'Aucun compte rendu.', 'bcs-core' ),
		'not_found_in_trash'    => __( 'Aucun compte rendu dans la corbeille.', 'bcs-core' ),
		'all_items'             => __( 'Tous les comptes rendus', 'bcs-core' ),
		'item_published'        => __( 'Compte rendu publié.', 'bcs-core' ),
		'item_updated'          => __( 'Compte rendu mis à jour.', 'bcs-core' ),
		'item_scheduled'        => __( 'Compte rendu programmé.', 'bcs-core' ),
		'item_reverted_to_draft' => __( 'Compte rendu repassé en brouillon.', 'bcs-core' ),
	);
	foreach ( $nouveaux as $cle => $texte ) {
		$libelles->$cle = $texte;
	}
	return $libelles;
}
add_filter( 'post_type_labels_post', 'bcs_core_libelles_comptes_rendus' );

/*
 * ---------------------------------------------------------------------------
 * Menu et barre d'administration
 * ---------------------------------------------------------------------------
 */

/**
 * Menu réduit : Tableau de bord, Résultats, Agenda, Comptes rendus, Pages du site, Infos du club, Médias, Contact,
 * Profil.
 * Commentaires, Outils, Liens et les menus d'autres extensions sont masqués (pas supprimés).
 */
function bcs_core_menu_simplifie(): void {
	global $menu, $submenu;
	if ( ! bcs_core_admin_simplifiee() || ! is_array( $menu ) ) {
		return;
	}

	$gardes = array(
		'index.php',
		'edit.php?post_type=bcs_resultat',
		'edit.php?post_type=bcs_agenda',
		'edit.php',
		'edit.php?post_type=page',
		'bcs-infos',
		'upload.php',
		'profile.php',
	);
	foreach ( $menu as $position => $element ) {
		$page = (string) ( $element[2] ?? '' );
		if ( '' === $page || str_starts_with( $page, 'separator' ) ) {
			continue;
		}
		$contact = str_starts_with( $page, 'wpcf7' );
		if ( ! $contact && ! in_array( $page, $gardes, true ) ) {
			unset( $menu[ $position ] );
		}
		if ( 'edit.php?post_type=page' === $page ) {
			$menu[ $position ][0] = __( 'Pages du site', 'bcs-core' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- libellé du menu.
		}
		if ( $contact ) {
			$menu[ $position ][0] = __( 'Contact', 'bcs-core' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- libellé du menu.
		}
	}

	// Sous-menus : seulement ce que le club utilise.
	$retires = array(
		'index.php'                       => array( 'update-core.php', 'my-sites.php' ),
		'edit.php'                        => array( 'edit-tags.php?taxonomy=category', 'edit-tags.php?taxonomy=post_tag', 'edit-tags.php?taxonomy=bcs_joueur&amp;post_type=post' ),
		'edit.php?post_type=page'         => array( 'post-new.php?post_type=page' ),
		'edit.php?post_type=bcs_resultat' => array( 'edit-tags.php?taxonomy=bcs_discipline&amp;post_type=bcs_resultat', 'edit-tags.php?taxonomy=bcs_niveau&amp;post_type=bcs_resultat' ),
		'edit.php?post_type=bcs_agenda'   => array( 'edit-tags.php?taxonomy=bcs_discipline&amp;post_type=bcs_agenda', 'edit-tags.php?taxonomy=bcs_niveau&amp;post_type=bcs_agenda', 'edit-tags.php?taxonomy=bcs_equipe&amp;post_type=bcs_agenda', 'edit-tags.php?taxonomy=bcs_joueur&amp;post_type=bcs_agenda' ),
	);
	foreach ( $retires as $parent => $pages ) {
		foreach ( $pages as $page ) {
			remove_submenu_page( $parent, $page );
		}
	}
	if ( isset( $submenu['edit.php?post_type=page'] ) ) {
		foreach ( $submenu['edit.php?post_type=page'] as $i => $element ) {
			if ( 'edit.php?post_type=page' === ( $element[2] ?? '' ) ) {
				$submenu['edit.php?post_type=page'][ $i ][0] = __( 'Pages du site', 'bcs-core' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- libellé du sous-menu.
			}
		}
	}
}
add_action( 'admin_menu', 'bcs_core_menu_simplifie', 999 );

/**
 * Ordre du menu simplifié : d'abord ce qui sert le plus souvent.
 *
 * @param bool $actif Ordre personnalisé demandé.
 */
function bcs_core_ordre_menu_actif( $actif ) {
	return bcs_core_admin_simplifiee() ? true : $actif;
}
add_filter( 'custom_menu_order', 'bcs_core_ordre_menu_actif' );

/**
 * Ordre du menu simplifié.
 *
 * @param array $ordre Pages du menu, dans l'ordre.
 */
function bcs_core_ordre_menu( $ordre ) {
	if ( ! bcs_core_admin_simplifiee() || ! is_array( $ordre ) ) {
		return $ordre;
	}
	$voulu = array( 'index.php', 'edit.php?post_type=bcs_resultat', 'edit.php?post_type=bcs_agenda', 'edit.php', 'edit.php?post_type=page', 'bcs-infos', 'upload.php' );
	return array_merge( array_values( array_intersect( $voulu, $ordre ) ), array_values( array_diff( $ordre, $voulu ) ) );
}
add_filter( 'menu_order', 'bcs_core_ordre_menu' );

/**
 * Barre d'administration : « + Créer » mène à « Ajouter un résultat » et ne propose que résultat, date
 * d'agenda et compte rendu ; plus de logo WordPress ni de commentaires.
 *
 * @param WP_Admin_Bar $barre Barre d'administration.
 */
function bcs_core_barre_simplifiee( WP_Admin_Bar $barre ): void {
	if ( ! bcs_core_admin_simplifiee() ) {
		return;
	}
	foreach ( array( 'wp-logo', 'comments', 'new-page', 'new-media', 'new-user', 'search' ) as $noeud ) {
		$barre->remove_node( $noeud );
	}
	$creer = $barre->get_node( 'new-content' );
	if ( $creer && post_type_exists( 'bcs_resultat' ) && current_user_can( get_post_type_object( 'bcs_resultat' )->cap->create_posts ) ) {
		$creer->href = admin_url( 'post-new.php?post_type=bcs_resultat' );
		$barre->add_node( (array) $creer );
	}
	// Ordre des propositions : résultat, date d'agenda, compte rendu.
	$ordre = array( 'new-bcs_resultat', 'new-bcs_agenda', 'new-post' );
	foreach ( $ordre as $id ) {
		$noeud = $barre->get_node( $id );
		if ( $noeud ) {
			$barre->remove_node( $id );
			$barre->add_node( (array) $noeud );
		}
	}
}
add_action( 'admin_bar_menu', 'bcs_core_barre_simplifiee', 999 );

/*
 * ---------------------------------------------------------------------------
 * Liste « Pages du site »
 * ---------------------------------------------------------------------------
 */

/**
 * Nom de chaque page du site dans le menu (« Formation »), dans l'ordre du menu : le titre de la page est
 * souvent le grand titre du bandeau (« Apprendre et progresser, à tout âge »).
 *
 * @return array<int, string> ID => nom.
 */
function bcs_core_noms_pages_du_site(): array {
	return array(
		12321 => __( 'Accueil', 'bcs-core' ),
		3510  => __( 'Jouer au BCS (tarifs et horaires)', 'bcs-core' ),
		5     => __( 'Formation', 'bcs-core' ),
		39    => __( 'Fiches techniques', 'bcs-core' ),
		213   => __( 'Fiches : les 5 quilles', 'bcs-core' ),
		215   => __( 'Fiches : les 3 bandes', 'bcs-core' ),
		219   => __( 'Fiches : Jean-Noël Mary', 'bcs-core' ),
		222   => __( 'Fiches : Jean Sancho', 'bcs-core' ),
		43    => __( 'Compétitions', 'bcs-core' ),
		14934 => __( 'Calendriers et classements', 'bcs-core' ),
		7193  => __( 'Archives des compétitions', 'bcs-core' ),
		127   => __( 'Ancien site', 'bcs-core' ),
		75    => __( 'Le club', 'bcs-core' ),
		188   => __( 'Histoire du club', 'bcs-core' ),
		195   => __( 'Histoire du billard', 'bcs-core' ),
		35    => __( 'Vie du club', 'bcs-core' ),
		7188  => __( 'Archives des animations', 'bcs-core' ),
		520   => __( 'Contact', 'bcs-core' ),
		142   => __( 'Plan du site', 'bcs-core' ),
	);
}

/**
 * Pages du site proposées à la modification, dans l'ordre du menu du site (sous-pages sous leur rubrique) :
 * ni les résultats, ni les comptes rendus, ni les pages retirées, ni les anciennes pages d'archives.
 *
 * @return int[] IDs des pages.
 */
function bcs_core_pages_du_site(): array {
	// Les pages Résultats (14916) et Agenda (140) n'y sont pas : leur contenu vient de BCS Core.
	$ids = array_keys( bcs_core_noms_pages_du_site() );
	foreach ( array( 'mentions-legales', 'politique-de-cookies' ) as $chemin ) {
		$page = get_page_by_path( $chemin );
		if ( $page ) {
			$ids[] = (int) $page->ID;
		}
	}

	/**
	 * Filtre les pages de la liste « Pages du site » (administration simplifiée).
	 *
	 * @param int[] $ids IDs des pages, dans l'ordre d'affichage.
	 */
	return array_values( array_unique( array_map( 'intval', (array) apply_filters( 'bcs_core_pages_du_site', $ids ) ) ) );
}

/**
 * La liste des pages ne montre que les pages du site, dans l'ordre du menu. WordPress les affiche
 * en arbre (sous-pages sous leur page parente, précédées d'un tiret).
 *
 * @param WP_Query $requete Requête de la liste.
 */
function bcs_core_liste_pages_du_site( WP_Query $requete ): void {
	if ( ! is_admin() || ! $requete->is_main_query() || ! bcs_core_admin_simplifiee() ) {
		return;
	}
	$ecran = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $ecran || 'edit-page' !== $ecran->id ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple lecture du tri demandé.
	$tri = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
	$requete->set( 'post__in', bcs_core_pages_du_site() );
	if ( '' === $tri ) {
		$requete->set( 'orderby', 'post__in' );
	}
}
add_action( 'pre_get_posts', 'bcs_core_liste_pages_du_site' );

/**
 * Pas de compteurs « Tous / Publiés / Brouillons » sur la liste « Pages du site » : ils compteraient
 * aussi les anciennes pages masquées.
 *
 * @param array $vues Vues de la liste.
 */
function bcs_core_vues_pages_du_site( array $vues ): array {
	return bcs_core_admin_simplifiee() ? array() : $vues;
}
add_filter( 'views_edit-page', 'bcs_core_vues_pages_du_site' );

/**
 * Dans la liste « Pages du site », le nom de la page dans le menu s'affiche après son titre.
 *
 * @param string[] $etats États affichés après le titre.
 * @param WP_Post  $post  Page.
 */
function bcs_core_nom_page_du_site( array $etats, WP_Post $post ): array {
	if ( ! is_admin() || 'page' !== $post->post_type ) {
		return $etats;
	}
	$noms = bcs_core_noms_pages_du_site();
	if ( isset( $noms[ $post->ID ] ) && 0 !== strcasecmp( $noms[ $post->ID ], $post->post_title ) ) {
		$etats = array( 'bcs_menu' => $noms[ $post->ID ] ) + $etats;
	}
	return $etats;
}
add_filter( 'display_post_states', 'bcs_core_nom_page_du_site', 10, 2 );

/**
 * Liste « Pages du site » : toutes les pages sur un seul écran.
 *
 * @param int $nombre Pages par écran.
 */
function bcs_core_nombre_pages_du_site( $nombre ) {
	return bcs_core_admin_simplifiee() ? 100 : $nombre;
}
add_filter( 'edit_page_per_page', 'bcs_core_nombre_pages_du_site' );

/**
 * Liste « Pages du site » : le titre seulement (pas d'auteur, de commentaires ni de date).
 *
 * @param string[] $colonnes Colonnes.
 */
function bcs_core_colonnes_pages_du_site( array $colonnes ): array {
	if ( ! bcs_core_admin_simplifiee() ) {
		return $colonnes;
	}
	unset( $colonnes['author'], $colonnes['comments'], $colonnes['date'] );
	return $colonnes;
}
add_filter( 'manage_pages_columns', 'bcs_core_colonnes_pages_du_site' );

/**
 * Liste « Pages du site » : pas de bouton « Ajouter une page » ni de filtre par date (les pages du site
 * sont fixes ; une nouvelle page se crée avec l'administrateur).
 */
function bcs_core_styles_pages_du_site(): void {
	$ecran = get_current_screen();
	if ( ! bcs_core_admin_simplifiee() || ! $ecran || 'edit-page' !== $ecran->id ) {
		return;
	}
	echo '<style>.post-type-page .page-title-action,.post-type-page #filter-by-date,.post-type-page #post-query-submit{display:none}</style>';
}
add_action( 'admin_head', 'bcs_core_styles_pages_du_site' );

/*
 * ---------------------------------------------------------------------------
 * Éditeur de blocs
 * ---------------------------------------------------------------------------
 */

/**
 * Blocs proposés dans l'éditeur, pour l'administration simplifiée : texte, titres, listes, images, galeries,
 * boutons, tableaux, fichiers, vidéos et la mise en page des compositions du thème. Les blocs déjà présents
 * dans le contenu restent modifiables.
 *
 * @param bool|string[]           $permis   Blocs permis (true : tous).
 * @param WP_Block_Editor_Context $contexte Contexte de l'éditeur.
 * @return bool|string[]
 */
function bcs_core_blocs_permis( $permis, WP_Block_Editor_Context $contexte ) {
	if ( ! bcs_core_admin_simplifiee() || empty( $contexte->post ) ) {
		return $permis;
	}
	$blocs = array(
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/quote',
		'core/pullquote',
		'core/image',
		'core/gallery',
		'core/media-text',
		'core/file',
		'core/video',
		'core/embed',
		'core/buttons',
		'core/button',
		'core/table',
		'core/details',
		'core/separator',
		'core/group',
		'core/columns',
		'core/column',
		'core/shortcode',
		'core/freeform',
		'core/pattern',
		'core/block',
	);

	/**
	 * Filtre les blocs proposés à l'administration simplifiée.
	 *
	 * @param string[] $blocs Noms des blocs.
	 * @param WP_Post  $post  Contenu modifié.
	 */
	return (array) apply_filters( 'bcs_core_blocs_simplifies', $blocs, $contexte->post );
}
add_filter( 'allowed_block_types_all', 'bcs_core_blocs_permis', 10, 2 );

/**
 * Réglages de l'éditeur pour l'administration simplifiée : pas de verrouillage ni de déverrouillage
 * des blocs, pas d'éditeur de code, pas de bibliothèques d'images extérieures, et la structure des
 * pages du site figée.
 *
 * @param array $reglages Réglages de l'éditeur.
 */
function bcs_core_reglages_editeur( array $reglages, $contexte = null ): array {
	if ( ! bcs_core_admin_simplifiee() ) {
		return $reglages;
	}
	$reglages['canLockBlocks']                = false;
	$reglages['codeEditingEnabled']           = false;
	$reglages['enableOpenverseMediaCategory'] = false;

	// Pages du site : on ne peut ni ajouter, ni déplacer, ni supprimer de section (le contenu reste modifiable ;
	// les listes qui s'allongent, comme les fiches techniques, s'ouvrent elles-mêmes à l'ajout).
	$post = $contexte instanceof WP_Block_Editor_Context ? $contexte->post : null;
	if ( $post && 'page' === $post->post_type ) {
		$reglages['templateLock'] = 'all';
	}
	return $reglages;
}
add_filter( 'block_editor_settings_all', 'bcs_core_reglages_editeur', 10, 2 );

/**
 * Pas de bibliothèque de blocs à télécharger pour l'administration simplifiée.
 */
function bcs_core_sans_repertoire_blocs(): void {
	if ( bcs_core_admin_simplifiee() ) {
		remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
	}
}
add_action( 'admin_init', 'bcs_core_sans_repertoire_blocs' );

/**
 * Éditeur : un rappel de ce qui se modifie sur une page du site (pour tous) ; pour l'administration simplifiée,
 * pas de bouton « Modifier la composition » (il déverrouillerait la mise en page des sections), pas d'outil
 * d'ajout général sur les pages, pas de réglages d'adresse ou de modèle, pas de guide de bienvenue.
 */
function bcs_core_editeur_simplifie(): void {
	$simple = bcs_core_admin_simplifiee();
	$post   = get_post();
	$page   = $post && 'page' === $post->post_type;
	// Pas de guide de bienvenue : le rappel ci-dessous dit l'essentiel.
	$js     = 'try{d("core/preferences").set("core/edit-post","welcomeGuide",false);}catch(e){}';

	if ( $simple ) {
		// Le bouton du panneau latéral a sa classe ; celui de la barre d'outils (comme « Styles aléatoires ») est un
		// bouton de texte seul dans son groupe, sans menu, ce qui le distingue de « Remplacer » ou « Options ».
		wp_add_inline_style(
			'wp-edit-post',
			'.block-editor-block-inspector-edit-contents,'
			. '.block-editor-block-toolbar .components-toolbar-group:has(> .components-toolbar-button.is-compact:not(.has-icon):not([aria-expanded]):only-child)'
			. ( $page ? ',.editor-document-tools__inserter-toggle' : '' )
			. '{display:none!important}'
		);
		if ( $page ) {
			$js .= wp_json_encode( array( 'post-link', 'page-attributes', 'template', 'discussion-panel' ) ) . '.forEach(function(p){try{d("core/editor").removeEditorPanel(p);}catch(e){}});';
		}
	}

	if ( $page && $post->ID !== (int) get_option( 'page_for_posts' ) ) {
		$aide = __( 'Cliquez sur un texte, une photo ou une case de tableau pour le modifier, puis sur « Enregistrer ». Le texte sous le grand titre est l’« Extrait », dans la colonne de droite. Les listes de l’agenda et des résultats se remplissent toutes seules ; l’adresse, les horaires, le téléphone et l’e-mail se changent dans « Infos du club ».', 'bcs-core' );
		if ( str_contains( $post->post_content, 'bcs-fiches' ) ) {
			$aide .= ' ' . __( 'Pour ajouter une fiche : cliquez sur une fiche, puis sur « Fiche » en bas de l\'écran, sur « ⋮ » et « Dupliquer » ; modifiez ensuite la copie.', 'bcs-core' );
		}
		$js .= 'd("core/notices").createInfoNotice(' . wp_json_encode( $aide ) . ',{id:"bcs-aide-page",isDismissible:true});';
	}

	wp_add_inline_script( 'wp-edit-post', 'wp.domReady(function(){var d=wp.data.dispatch;' . $js . '});' );
}
add_action( 'enqueue_block_editor_assets', 'bcs_core_editeur_simplifie' );

/**
 * Compositions proposées dans l'outil d'ajout de l'administration simplifiée : seulement celles qui servent
 * à compléter une liste ouverte à l'ajout (une fiche technique), jamais une page entière ni les compositions
 * de WordPress.org. Les compositions restent enregistrées : celles déjà présentes dans les pages s'affichent.
 *
 * @return string[]
 */
function bcs_core_compositions_simplifiees(): array {
	/**
	 * Filtre les compositions proposées aux rôles Éditeur et inférieurs.
	 *
	 * @param string[] $noms Noms des compositions (« bcs/fiche-technique »).
	 */
	return (array) apply_filters( 'bcs_core_compositions_simplifiees', array( 'bcs/fiche-technique' ) );
}

/**
 * Masque les autres compositions dans la réponse de l'API lue par l'éditeur.
 *
 * @param WP_HTTP_Response $reponse Réponse.
 * @param WP_REST_Server   $serveur Serveur.
 * @param WP_REST_Request  $requete Requête.
 * @return WP_HTTP_Response
 */
function bcs_core_filtrer_compositions( $reponse, $serveur, $requete ) {
	if ( '/wp/v2/block-patterns/patterns' !== $requete->get_route() || ! bcs_core_admin_simplifiee() || ! $reponse instanceof WP_REST_Response ) {
		return $reponse;
	}
	$permises = bcs_core_compositions_simplifiees();
	$donnees  = $reponse->get_data();
	if ( is_array( $donnees ) ) {
		foreach ( $donnees as $i => $composition ) {
			if ( is_array( $composition ) && ! in_array( $composition['name'] ?? '', $permises, true ) ) {
				$donnees[ $i ]['inserter'] = false;
			}
		}
		$reponse->set_data( $donnees );
	}
	return $reponse;
}
add_filter( 'rest_post_dispatch', 'bcs_core_filtrer_compositions', 10, 3 );

/**
 * Pas de compositions téléchargées depuis WordPress.org pour l'administration simplifiée.
 *
 * @param bool $charger Charger les compositions distantes.
 * @return bool
 */
function bcs_core_sans_compositions_distantes( bool $charger ): bool {
	return bcs_core_admin_simplifiee() ? false : $charger;
}
add_filter( 'should_load_remote_block_patterns', 'bcs_core_sans_compositions_distantes' );

/**
 * Les pages du site ne se mettent pas à la corbeille depuis l'administration simplifiée : une page disparue
 * casserait le menu et les liens. Leur contenu reste modifiable.
 *
 * @param string[] $caps    Capacités requises.
 * @param string   $cap     Capacité demandée.
 * @param int      $user_id Utilisateur.
 * @param array    $args    Arguments (ID de la page).
 * @return string[]
 */
function bcs_core_pages_du_site_protegees( array $caps, string $cap, int $user_id, array $args ): array {
	if ( 'delete_post' !== $cap || empty( $args[0] ) || user_can( $user_id, 'manage_options' ) ) {
		return $caps;
	}
	if ( bcs_core_page_protegee( (int) $args[0] ) ) {
		$caps[] = 'do_not_allow';
	}
	return $caps;
}

/**
 * Page du site dont l'administration simplifiée ne change ni l'existence, ni l'adresse, ni la place :
 * celles de « Pages du site », plus Résultats et Agenda.
 *
 * @param int $id Page.
 * @return bool
 */
function bcs_core_page_protegee( int $id ): bool {
	$post = get_post( $id );
	return $post && 'page' === $post->post_type && in_array( $post->ID, array_merge( bcs_core_pages_du_site(), array( 14916, 140 ) ), true );
}

/**
 * À l'enregistrement d'une page du site par l'administration simplifiée, l'adresse (slug), la page
 * parente et l'état restent ceux d'avant : seul le contenu change.
 *
 * @param array $donnees Données nettoyées.
 * @param array $postarr Données reçues.
 * @return array
 */
function bcs_core_garder_adresse_page( array $donnees, array $postarr ): array {
	$id = (int) ( $postarr['ID'] ?? 0 );
	if ( ! $id || ! bcs_core_admin_simplifiee() || ! bcs_core_page_protegee( $id ) ) {
		return $donnees;
	}
	$avant = get_post( $id );
	foreach ( array( 'post_name', 'post_parent', 'post_status' ) as $champ ) {
		$donnees[ $champ ] = $avant->$champ;
	}
	return $donnees;
}
add_filter( 'wp_insert_post_data', 'bcs_core_garder_adresse_page', 10, 2 );
add_filter( 'map_meta_cap', 'bcs_core_pages_du_site_protegees', 10, 4 );

/**
 * Le modèle d'une page du site (souvent propre à la page, comme page-5.html) ne change pas depuis
 * l'administration simplifiée : la page garderait son contenu mais perdrait sa mise en page.
 *
 * @param null|bool $court    Valeur de court-circuit.
 * @param int       $id       Objet.
 * @param string    $cle      Clé de la métadonnée.
 * @return null|bool
 */
function bcs_core_garder_modele_page( $court, $id, $cle ) {
	if ( '_wp_page_template' === $cle && bcs_core_admin_simplifiee() && bcs_core_page_protegee( (int) $id ) ) {
		return false;
	}
	return $court;
}
add_filter( 'update_post_metadata', 'bcs_core_garder_modele_page', 10, 3 );
add_filter( 'add_post_metadata', 'bcs_core_garder_modele_page', 10, 3 );
add_filter( 'delete_post_metadata', 'bcs_core_garder_modele_page', 10, 3 );
