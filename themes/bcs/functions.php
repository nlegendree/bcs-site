<?php
/**
 * Fonctions du thème BCS, thème enfant de Twenty Twenty-Five.
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Charge la feuille de style du thème enfant sur le site.
 *
 * Un thème à blocs ne charge pas automatiquement le style.css du thème enfant.
 */
function bcs_enqueue_styles(): void {
	wp_enqueue_style(
		'bcs-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bcs_enqueue_styles' );

/**
 * Bannière de cookies et contenus tiers (module consentement.js) : le fil Facebook et la carte Google Maps
 * ne se chargent qu'après accord. Petit module natif, sans bibliothèque ; sans JavaScript, les liens restent.
 */
function bcs_enqueue_consentement(): void {
	wp_enqueue_script_module(
		'bcs-consentement',
		get_theme_file_uri( 'assets/js/consentement.js' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bcs_enqueue_consentement' );

/**
 * Petits modules chargés seulement sur les pages qui en ont besoin, au moment où le bloc s'affiche
 * (les modèles à blocs sont rendus avant l'en-tête de la page : le module y est bien imprimé).
 *
 * - accordeons.js : sur ordinateur, ouvrir une question referme les autres (bloc Détails) ;
 * - formulaire.js : liste déroulante aux couleurs du site et objet choisi d'après l'adresse.
 */
function bcs_enregistrer_modules(): void {
	foreach ( array( 'accordeons', 'formulaire' ) as $module ) {
		wp_register_script_module(
			'bcs-' . $module,
			get_theme_file_uri( 'assets/js/' . $module . '.js' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'init', 'bcs_enregistrer_modules' );

/**
 * Charge le module des accordéons avec le premier bloc Détails de la page.
 *
 * @param string $html Rendu du bloc.
 */
function bcs_module_accordeons( string $html ): string {
	wp_enqueue_script_module( 'bcs-accordeons' );
	return $html;
}
add_filter( 'render_block_core/details', 'bcs_module_accordeons' );

/**
 * Charge le module du formulaire avec un formulaire Contact Form 7 (code court ou bloc de l'extension).
 *
 * @param string $html Rendu du code court.
 * @param string $tag  Nom du code court.
 */
function bcs_module_formulaire( $html, $tag ) {
	if ( 'contact-form-7' === $tag || 'contact-form' === $tag ) {
		wp_enqueue_script_module( 'bcs-formulaire' );
	}
	return $html;
}
add_filter( 'do_shortcode_tag', 'bcs_module_formulaire', 10, 2 );

/**
 * Applique la même feuille de style dans l'éditeur de blocs.
 */
function bcs_setup(): void {
	add_editor_style( 'style.css' );

	// L'extrait d'une page sert de chapeau dans son bandeau (voir bcs_chapeau()).
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'after_setup_theme', 'bcs_setup' );

/**
 * Catégorie « Billard Club Sottevillais » pour les compositions du thème.
 */
function bcs_register_pattern_categories(): void {
	register_block_pattern_category(
		'bcs',
		array(
			'label'       => __( 'Billard Club Sottevillais', 'bcs' ),
			'description' => __( 'Compositions du thème BCS.', 'bcs' ),
		)
	);
}
add_action( 'init', 'bcs_register_pattern_categories' );

/*
 * ---------------------------------------------------------------------------
 * Adresses des pages
 *
 * Les IDs des pages du site ne changent jamais (docs/adresses-des-pages.md) :
 * tous les liens du thème partent de l'ID, et suivent donc l'adresse réelle
 * de la page, quel que soit le réglage des permaliens. Si la page n'existe pas
 * (thème installé sur un autre site), le lien prend l'adresse claire prévue.
 * ---------------------------------------------------------------------------
 */

/**
 * Pages du site auxquelles le thème renvoie : clé => array( ID, adresse claire ).
 *
 * @return array<string, array{0: int, 1: string}>
 */
function bcs_pages(): array {
	$pages = array(
		'accueil'      => array( 12321, '/' ),
		'jouer'        => array( 3510, '/jouer-au-bcs/' ),
		'formation'    => array( 5, '/formation/' ),
		'competitions' => array( 43, '/competitions/' ),
		'club'         => array( 75, '/le-club/' ),
		'vie'          => array( 35, '/vie-du-club/' ),
		'contact'      => array( 520, '/contact/' ),
		'resultats'    => array( 14916, '/resultats/' ),
		'agenda'       => array( 140, '/agenda/' ),
		'histoire'     => array( 188, '/le-club/histoire-du-club/' ),
		'billard'      => array( 195, '/le-club/histoire-du-billard/' ),
		'fiches'       => array( 39, '/formation/fiches-techniques/' ),
		'quilles'      => array( 213, '/formation/fiches-techniques/5-quilles/' ),
		'bandes'       => array( 215, '/formation/fiches-techniques/3-bandes/' ),
		'jean-noel'    => array( 219, '/formation/fiches-techniques/jean-noel/' ),
		'jean-sancho'  => array( 222, '/formation/fiches-techniques/jean-sancho/' ),
		'calendriers'  => array( 14934, '/competitions/calendriers/' ),
		'archives'     => array( 7193, '/competitions/archives/' ),
		'ancien-site'  => array( 127, '/competitions/archives/ancien-site/' ),
		'animations'   => array( 7188, '/vie-du-club/archives/' ),
		'plan'         => array( 142, '/plan-du-site/' ),
	);

	/**
	 * Filtre la liste des pages auxquelles le thème renvoie.
	 *
	 * @param array $pages Clé => array( ID, adresse claire ).
	 */
	return (array) apply_filters( 'bcs_pages', $pages );
}

/**
 * ID d'une page du site si elle est publiée, sinon 0.
 *
 * @param string $cle Clé de bcs_pages().
 */
function bcs_page_id( string $cle ): int {
	$pages = bcs_pages();
	$id    = isset( $pages[ $cle ] ) ? (int) $pages[ $cle ][0] : 0;

	return ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

/**
 * Adresse d'une page du site, avec une ancre éventuelle (« Voir les tarifs » → #tarifs).
 *
 * @param string $cle   Clé de bcs_pages().
 * @param string $ancre Ancre, sans le #.
 */
function bcs_url( string $cle, string $ancre = '' ): string {
	$id  = bcs_page_id( $cle );
	$url = $id ? (string) get_permalink( $id ) : '';

	if ( '' === $url ) {
		$pages = bcs_pages();
		$url   = home_url( $pages[ $cle ][1] ?? '/' );
	}

	return '' === $ancre ? $url : $url . '#' . $ancre;
}

/**
 * Adresse du formulaire de contact, avec l'objet déjà choisi.
 *
 * Le formulaire Contact Form 7 lit l'objet dans l'adresse (option « default:get » de la liste
 * « objet ») ; le module formulaire.js fait de même si l'option manque. L'objet doit être
 * l'un des choix de la liste, écrit à l'identique.
 *
 * @param string $objet Objet du message (« Essai », « Inscription », « Formation »...), ou rien.
 */
function bcs_url_contact( string $objet = '' ): string {
	$url = bcs_url( 'contact' );

	if ( '' !== $objet ) {
		$url = add_query_arg( 'objet', rawurlencode( $objet ), $url );
	}

	return $url . '#formulaire';
}

/**
 * Adresse d'une page repérée par son chemin (« mentions-legales »), ou chaîne vide si elle n'existe pas.
 *
 * @param string $chemin Chemin de la page.
 */
function bcs_url_par_chemin( string $chemin ): string {
	$page = get_page_by_path( $chemin );

	return ( $page && 'publish' === $page->post_status ) ? (string) get_permalink( $page ) : '';
}

/**
 * Adresse de la page Facebook du club (modifiable par le filtre bcs_facebook_url ; chaîne vide : pas de page).
 */
function bcs_facebook_url(): string {
	return (string) apply_filters( 'bcs_facebook_url', 'https://www.facebook.com/Perefouras1234/' );
}

/**
 * Adresse d'une photo de la médiathèque, repérée par son nom de fichier sans extension
 * (« herve-famchon » pour herve-famchon.jpg), ou chaîne vide si elle n'a pas été téléversée.
 *
 * Sert aux compositions de contenu : la photo est prise au moment où la composition est insérée.
 *
 * @param string $nom Identifiant (slug) de la photo dans la médiathèque.
 */
function bcs_photo_url( string $nom ): string {
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'name'           => sanitize_title( $nom ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return $ids ? (string) wp_get_attachment_image_url( $ids[0], 'large' ) : '';
}

/**
 * Balisage d'un lien du menu principal (bloc Lien de navigation) vers une page du site.
 *
 * L'ID de la page permet à WordPress de marquer la page en cours (aria-current).
 *
 * @param string $cle     Clé de bcs_pages().
 * @param string $libelle Libellé du lien, déjà traduit.
 * @param string $classe  Classe CSS supplémentaire.
 * @param bool   $marquer Marquer le lien quand on est sur la page (faux pour un doublon, comme « Venir essayer »).
 * @param string $url     Adresse à utiliser à la place de celle de la page (« Venir essayer » ouvre le formulaire).
 */
function bcs_lien_menu( string $cle, string $libelle, string $classe = '', bool $marquer = true, string $url = '' ): string {
	$attributs = array(
		'label' => $libelle,
		'url'   => '' !== $url ? $url : bcs_url( $cle ),
	);

	$id = $marquer ? bcs_page_id( $cle ) : 0;
	if ( $id ) {
		$attributs += array(
			'type' => 'page',
			'id'   => $id,
			'kind' => 'post-type',
		);
	}

	if ( '' !== $classe ) {
		$attributs['className'] = $classe;
	}

	return '<!-- wp:navigation-link ' . wp_json_encode( $attributs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . ' /-->';
}

/**
 * Marque aussi la rubrique de la page en cours dans le menu : sur « Le bureau directeur »,
 * « Le club » est souligné (classe current-menu-ancestor).
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 */
function bcs_menu_rubrique_active( string $html, array $block ): string {
	if ( empty( $block['attrs']['id'] ) || ! is_page() ) {
		return $html;
	}

	$ancetres = array_map( 'intval', get_post_ancestors( get_queried_object_id() ) );
	if ( ! in_array( (int) $block['attrs']['id'], $ancetres, true ) ) {
		return $html;
	}

	$balises = new WP_HTML_Tag_Processor( $html );
	if ( $balises->next_tag( 'li' ) ) {
		$balises->add_class( 'current-menu-ancestor' );
	}
	if ( $balises->next_tag( 'a' ) ) {
		$balises->set_attribute( 'aria-current', 'true' );
	}

	return $balises->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'bcs_menu_rubrique_active', 10, 2 );

/**
 * Ajoute à chaque lien du menu la barre qui souligne l'onglet (élément décoratif).
 *
 * Une vraie balise plutôt qu'un pseudo-élément : d'une page à l'autre, la barre de l'onglet
 * en cours glisse vers le nouvel onglet (transition de vue entre documents, voir style.css).
 *
 * @param string $html Rendu du bloc.
 */
function bcs_menu_barre_onglet( string $html ): string {
	$fin = strrpos( $html, '</a>' );
	if ( false === $fin ) {
		return $html;
	}

	return substr_replace( $html, '<span class="bcs-onglet" aria-hidden="true"></span>', $fin, 0 );
}
add_filter( 'render_block_core/navigation-link', 'bcs_menu_barre_onglet', 20 );

/*
 * ---------------------------------------------------------------------------
 * Derniers résultats (zone AUTO de l'accueil)
 *
 * La boucle de requête de la composition bcs/accueil-agenda-resultats porte
 * l'indicateur "bcsResultats". Dès que l'extension BCS Core publie des fiches
 * Résultat, la boucle les affiche. D'ici là, elle reprend les pages de résultats
 * dans l'ordre de la liste tenue par le club (page « Résultats sportifs »).
 * ---------------------------------------------------------------------------
 */

/**
 * IDs des pages de résultats les plus récentes, dans l'ordre de la page « Résultats sportifs ».
 *
 * @param int $nombre Nombre de pages voulues.
 * @return int[]
 */
function bcs_resultats_recents( int $nombre ): array {
	$liste_id = bcs_page_id( 'resultats' );
	if ( ! $liste_id ) {
		return array();
	}

	preg_match_all( '/href=["\']([^"\']+)["\']/i', (string) get_post_field( 'post_content', $liste_id ), $liens );

	$ids = array();
	foreach ( $liens[1] as $lien ) {
		$lien = html_entity_decode( $lien, ENT_QUOTES );
		$id   = preg_match( '/[?&](?:page_id|p)=(\d+)/', $lien, $n ) ? (int) $n[1] : url_to_postid( $lien );

		if ( $id && $id !== $liste_id && ! in_array( $id, $ids, true ) && 'publish' === get_post_status( $id ) ) {
			$ids[] = $id;
		}
		if ( count( $ids ) >= $nombre ) {
			break;
		}
	}

	return $ids;
}

/**
 * Oriente la boucle « Derniers résultats » vers les fiches Résultat, ou à défaut vers les pages de résultats.
 *
 * @param array    $query Arguments de WP_Query.
 * @param WP_Block $block Bloc Modèle de publication.
 */
function bcs_requete_resultats( array $query, WP_Block $block ): array {
	if ( empty( $block->context['query']['bcsResultats'] ) ) {
		return $query;
	}

	$nombre = max( 1, (int) ( $query['posts_per_page'] ?? 3 ) );

	if ( post_type_exists( 'bcs_resultat' ) && (int) wp_count_posts( 'bcs_resultat' )->publish > 0 ) {
		$query['post_type'] = 'bcs_resultat';
		return $query;
	}

	$ids = bcs_resultats_recents( $nombre );

	$query['post_type']           = 'page';
	$query['post__in']            = $ids ? $ids : array( 0 );
	$query['orderby']             = 'post__in';
	$query['ignore_sticky_posts'] = true;

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'bcs_requete_resultats', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Bandeau des pages intérieures (zone FIXE, composition bcs/page-bandeau)
 *
 * Le bandeau ne contient aucun texte figé : le surtitre est le nom de la
 * rubrique de la page, le titre est celui de la page, le chapeau est son
 * extrait (champ « Extrait » de l'éditeur, facultatif). Ces deux textes
 * passent par des liaisons de blocs (Block Bindings), lues à l'affichage.
 * ---------------------------------------------------------------------------
 */

/**
 * Rubriques du site : clé de bcs_pages() => surtitre affiché dans le bandeau.
 *
 * @return array<string, string>
 */
function bcs_rubriques(): array {
	$rubriques = array(
		'jouer'        => __( 'Jouer au BCS', 'bcs' ),
		'formation'    => __( 'Formation', 'bcs' ),
		'competitions' => __( 'Compétitions', 'bcs' ),
		'club'         => __( 'Le club', 'bcs' ),
		'vie'          => __( 'Vie du club', 'bcs' ),
		'contact'      => __( 'Contact & accès', 'bcs' ),
		'resultats'    => __( 'Résultats', 'bcs' ),
		'agenda'       => __( 'Agenda', 'bcs' ),
	);

	/**
	 * Filtre les rubriques du site.
	 *
	 * @param array $rubriques Clé de bcs_pages() => surtitre.
	 */
	return (array) apply_filters( 'bcs_rubriques', $rubriques );
}

/**
 * Rubrique d'une page : celle de la page elle-même, sinon celle de son plus proche parent,
 * sinon le nom du site (« Le bureau directeur » → « Le club »).
 *
 * @param int $page_id ID de la page.
 */
function bcs_rubrique( int $page_id ): string {
	if ( 'post' === get_post_type( $page_id ) ) {
		return __( 'Articles', 'bcs' );
	}

	$ids = array_map( 'intval', array_merge( array( $page_id ), get_post_ancestors( $page_id ) ) );

	foreach ( $ids as $id ) {
		foreach ( bcs_rubriques() as $cle => $libelle ) {
			if ( $id && bcs_page_id( $cle ) === $id ) {
				return $libelle;
			}
		}
	}

	// Pages rangées à la racine (résultats, comptes rendus) : la rubrique de la liste qui les recense.
	foreach ( array(
		'resultats'  => array( 'resultats', 'archives' ),
		'vie'        => array( 'animations' ),
	) as $rubrique => $listes ) {
		foreach ( $listes as $liste ) {
			if ( in_array( $page_id, bcs_pages_listees( bcs_page_id( $liste ) ), true ) ) {
				return bcs_rubriques()[ $rubrique ] ?? get_bloginfo( 'name' );
			}
		}
	}

	return get_bloginfo( 'name' );
}

/**
 * IDs des pages vers lesquelles pointe une page de liste (liens ?page_id=), et celles vers lesquelles
 * pointent ces pages à leur tour : Archives › saison 2024/2025 › résultats de la saison.
 *
 * @param int $liste_id   ID de la page de liste.
 * @param int $profondeur Niveaux de listes à suivre.
 * @return int[]
 */
function bcs_pages_listees( int $liste_id, int $profondeur = 2 ): array {
	static $cache = array();

	if ( ! $liste_id || $profondeur < 1 ) {
		return array();
	}
	if ( isset( $cache[ $liste_id ][ $profondeur ] ) ) {
		return $cache[ $liste_id ][ $profondeur ];
	}

	preg_match_all( '/[?&](?:#038;|amp;)?page_id=(\d+)/', (string) get_post_field( 'post_content', $liste_id ), $liens );
	$ids = array_values( array_diff( array_unique( array_map( 'intval', $liens[1] ) ), array( $liste_id ) ) );

	$tous = $ids;
	foreach ( $ids as $id ) {
		$tous = array_merge( $tous, bcs_pages_listees( $id, $profondeur - 1 ) );
	}

	$cache[ $liste_id ][ $profondeur ] = array_values( array_unique( $tous ) );

	return $cache[ $liste_id ][ $profondeur ];
}

/**
 * Chapeau d'une page : son extrait saisi à la main, ou une chaîne vide.
 *
 * Un extrait automatique (début du texte) n'aurait pas sa place dans le bandeau.
 *
 * @param int $page_id ID de la page.
 */
function bcs_chapeau( int $page_id ): string {
	return $page_id && has_excerpt( $page_id ) ? (string) get_post_field( 'post_excerpt', $page_id, 'raw' ) : '';
}

/**
 * ID de la page affichée par un bloc : celle du contexte, sinon la page demandée.
 *
 * @param WP_Block $bloc Bloc lié.
 */
function bcs_page_du_bloc( WP_Block $bloc ): int {
	return (int) ( $bloc->context['postId'] ?? get_queried_object_id() );
}

/**
 * Sources de liaison du bandeau : « bcs/rubrique » (surtitre) et « bcs/chapeau » (chapeau).
 */
function bcs_register_block_bindings(): void {
	register_block_bindings_source(
		'bcs/rubrique',
		array(
			'label'              => __( 'Rubrique de la page', 'bcs' ),
			'uses_context'       => array( 'postId' ),
			'get_value_callback' => static function ( array $args, WP_Block $bloc ): string {
				return esc_html( bcs_rubrique( bcs_page_du_bloc( $bloc ) ) );
			},
		)
	);

	register_block_bindings_source(
		'bcs/chapeau',
		array(
			'label'              => __( 'Extrait de la page', 'bcs' ),
			'uses_context'       => array( 'postId' ),
			'get_value_callback' => static function ( array $args, WP_Block $bloc ): string {
				return esc_html( bcs_chapeau( bcs_page_du_bloc( $bloc ) ) );
			},
		)
	);
}
add_action( 'init', 'bcs_register_block_bindings' );

/*
 * ---------------------------------------------------------------------------
 * Formulaire de contact
 *
 * La page Contact affiche le formulaire de Contact Form 7 par un bloc Code court.
 * Si l'extension est absente ou désactivée, un message de repli remplace le code
 * court, au lieu d'afficher « [contact-form-7 ...] » tel quel. Les messages
 * d'erreur et de confirmation sont ceux du thème, en français.
 * ---------------------------------------------------------------------------
 */

/**
 * Remplace un formulaire Contact Form 7 indisponible par un message de repli.
 *
 * @param string $html Rendu du bloc Code court.
 */
function bcs_formulaire_de_repli( string $html ): string {
	if ( false === strpos( $html, '[contact-form-7' ) || shortcode_exists( 'contact-form-7' ) ) {
		return $html;
	}

	return sprintf(
		'<p class="bcs-vide">%s <a href="tel:+33964441397">09 64 44 13 97</a></p>',
		esc_html__( 'Le formulaire est momentanément indisponible. Appelez-nous ou passez au club :', 'bcs' )
	);
}
add_filter( 'render_block_core/shortcode', 'bcs_formulaire_de_repli' );

/**
 * Messages du formulaire de contact : en français, courts et explicites, quelle que soit
 * la langue dans laquelle le formulaire a été créé. S'affichent sous le champ concerné
 * (validation) ou sous le formulaire (envoi).
 *
 * @return array<string, string> Statut de Contact Form 7 => message.
 */
function bcs_messages_formulaire(): array {
	$messages = array(
		'mail_sent_ok'      => __( 'Merci, votre message est bien parti. Le club vous répond dès que possible.', 'bcs' ),
		'mail_sent_ng'      => __( 'Le message n\'a pas pu partir, à cause d\'un problème technique. Réessayez plus tard, ou appelez le club au 09 64 44 13 97.', 'bcs' ),
		'validation_error'  => __( 'Le message n\'est pas parti : corrigez les champs signalés en rouge, puis renvoyez-le.', 'bcs' ),
		'spam'              => __( 'Le message n\'a pas pu partir. Réessayez plus tard, ou appelez le club au 09 64 44 13 97.', 'bcs' ),
		'accept_terms'      => __( 'Cochez la case d\'accord pour envoyer votre message.', 'bcs' ),
		'invalid_required'  => __( 'Ce champ est obligatoire.', 'bcs' ),
		'invalid_too_long'  => __( 'Ce texte est trop long : raccourcissez-le.', 'bcs' ),
		'invalid_too_short' => __( 'Ce texte est trop court : complétez-le.', 'bcs' ),
		'invalid_email'     => __( 'Cette adresse e-mail n\'est pas valide. Exemple : prenom.nom@exemple.fr', 'bcs' ),
		'invalid_tel'       => __( 'Ce numéro de téléphone n\'est pas valide. Exemple : 06 12 34 56 78', 'bcs' ),
		'invalid_url'       => __( 'Cette adresse web n\'est pas valide. Exemple : https://www.exemple.fr', 'bcs' ),
		'invalid_date'      => __( 'Cette date n\'est pas valide. Exemple : 14/03/2027', 'bcs' ),
		'invalid_number'    => __( 'Indiquez un nombre.', 'bcs' ),
		'upload_failed'            => __( 'La pièce jointe n\'a pas pu être envoyée. Réessayez, ou envoyez-la par e-mail au club.', 'bcs' ),
		'upload_failed_php_error'  => __( 'La pièce jointe n\'a pas pu être envoyée. Réessayez, ou envoyez-la par e-mail au club.', 'bcs' ),
		'upload_file_type_invalid' => __( 'Ce type de fichier n\'est pas accepté : joignez un PDF, une image (JPG, PNG) ou un document (Word, LibreOffice).', 'bcs' ),
		'upload_file_too_large'    => __( 'Ce fichier est trop lourd : 10 Mo au plus. Réduisez-le, ou envoyez-le par e-mail au club.', 'bcs' ),
	);

	/**
	 * Filtre les messages du formulaire de contact.
	 *
	 * @param array $messages Statut de Contact Form 7 => message. Retirer une entrée rend la main au message réglé dans l'extension.
	 */
	return (array) apply_filters( 'bcs_messages_formulaire', $messages );
}

/**
 * Remplace le message de Contact Form 7 par celui du thème, quand il en a un pour ce statut.
 *
 * @param string $message Message réglé dans le formulaire.
 * @param string $status  Statut (mail_sent_ok, invalid_required...).
 */
function bcs_message_formulaire( $message, $status = '' ) {
	$messages = bcs_messages_formulaire();

	return isset( $messages[ $status ] ) ? $messages[ $status ] : $message;
}
add_filter( 'wpcf7_display_message', 'bcs_message_formulaire', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Contenus tiers (Facebook, Google Maps), chargés après accord
 * ---------------------------------------------------------------------------
 */

/**
 * Contenus tiers : classe du bloc qui les accueille => service, nom affiché et adresse du cadre (iframe).
 *
 * @return array<string, array{service: string, nom: string, description: string, src: string, titre: string}>
 */
function bcs_contenus_tiers(): array {
	$tiers    = array();
	$facebook = bcs_facebook_url();

	if ( '' !== $facebook ) {
		$tiers['bcs-facebook'] = array(
			'service'     => 'facebook',
			'nom'         => 'Facebook',
			'description' => __( 'Le fil des publications du club, sur l\'accueil et la page Vie du club.', 'bcs' ),
			'titre'       => __( 'Fil Facebook du Billard Club Sottevillais', 'bcs' ),
			'src'         => add_query_arg(
				array(
					'href'                  => rawurlencode( $facebook ),
					'tabs'                  => 'timeline',
					'width'                 => '500',
					'height'                => '640',
					'small_header'          => 'true',
					'adapt_container_width' => 'true',
					'hide_cover'            => 'false',
					'show_facepile'         => 'false',
					'locale'                => 'fr_FR',
				),
				'https://www.facebook.com/plugins/page.php'
			),
		);
	}

	$tiers['bcs-carte-google'] = array(
		'service'     => 'google-maps',
		'nom'         => 'Google Maps',
		'description' => __( 'Le plan d\'accès au club, sur la page Contact.', 'bcs' ),
		'titre'       => __( 'Plan d\'accès au Billard Club Sottevillais', 'bcs' ),
		'src'         => 'https://www.google.com/maps?q=' . rawurlencode( '123 rue Pierre-Jean de Béranger, 76300 Sotteville-lès-Rouen' ) . '&z=16&output=embed',
	);

	/**
	 * Filtre les contenus tiers chargés après accord.
	 *
	 * @param array $tiers Classe du bloc => service, nom, titre et adresse du cadre.
	 */
	return (array) apply_filters( 'bcs_contenus_tiers', $tiers );
}

/**
 * Marque les blocs qui accueillent un contenu tiers (classes bcs-facebook, bcs-carte-google) :
 * le module consentement.js y ajoute le bouton d'accord, puis le cadre une fois l'accord donné.
 *
 * @param string $html Rendu du bloc.
 */
function bcs_marquer_contenu_tiers( string $html ): string {
	if ( ! str_contains( $html, 'bcs-facebook' ) && ! str_contains( $html, 'bcs-carte-google' ) ) {
		return $html;
	}

	$balises = new WP_HTML_Tag_Processor( $html );
	while ( $balises->next_tag() ) {
		foreach ( bcs_contenus_tiers() as $classe => $tiers ) {
			if ( $balises->has_class( $classe ) && null === $balises->get_attribute( 'data-bcs-service' ) ) {
				$balises->set_attribute( 'data-bcs-service', $tiers['service'] );
				$balises->set_attribute( 'data-bcs-nom', $tiers['nom'] );
				$balises->set_attribute( 'data-bcs-titre', $tiers['titre'] );
				$balises->set_attribute( 'data-bcs-src', $tiers['src'] );
			}
		}
	}

	return $balises->get_updated_html();
}
add_filter( 'render_block_core/group', 'bcs_marquer_contenu_tiers' );

/**
 * Données du module de consentement : textes traduisibles et liste des services.
 * WordPress les publie dans la page (script JSON « wp-script-module-data-bcs-consentement »).
 *
 * @param array $donnees Données déjà prévues pour le module.
 */
function bcs_donnees_consentement( array $donnees ): array {
	$services = array();
	foreach ( bcs_contenus_tiers() as $tiers ) {
		$services[ $tiers['service'] ] = array(
			'nom'         => $tiers['nom'],
			'description' => $tiers['description'] ?? '',
		);
	}

	$politique = bcs_url_par_chemin( 'politique-de-cookies' );

	return array_merge(
		$donnees,
		array(
			'services'  => $services,
			'politique' => $politique,
			'textes'    => array(
				'titre'         => __( 'Vos choix sur les cookies', 'bcs' ),
				'texte'         => __( 'Le site du club ne dépose aucun cookie de mesure d\'audience ni de publicité. Seuls le fil Facebook et la carte Google Maps déposent leurs propres cookies, et ne s\'affichent que si vous les acceptez. Votre choix est gardé six mois.', 'bcs' ),
				'plus'          => __( 'En savoir plus', 'bcs' ),
				'refuser'       => __( 'Tout refuser', 'bcs' ),
				'accepter'      => __( 'Tout accepter', 'bcs' ),
				'personnaliser' => __( 'Personnaliser', 'bcs' ),
				'enregistrer'   => __( 'Enregistrer mes choix', 'bcs' ),
				'gerer'         => __( 'Gérer les cookies', 'bcs' ),
				'modifier'      => __( 'Modifier mes choix', 'bcs' ),
				'autorise'      => __( 'Accepté', 'bcs' ),
				'refuse'        => __( 'Refusé', 'bcs' ),
				'attente'       => __( 'Pas encore choisi', 'bcs' ),
			),
		)
	);
}
add_filter( 'script_module_data_bcs-consentement', 'bcs_donnees_consentement' );
