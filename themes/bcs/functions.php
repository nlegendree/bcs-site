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
 * - liste.js : liste déroulante aux couleurs du site (listes <select data-bcs-liste>, filtres des résultats) ;
 * - formulaire.js : la même liste dans le formulaire de contact, et l'objet choisi d'après l'adresse ;
 * - carrousel.js : flèches « précédentes / suivantes » d'une rangée de vidéos (classe bcs-videos).
 */
function bcs_enregistrer_modules(): void {
	$dependances = array(
		'accordeons'     => array(),
		'liste'          => array(),
		'formulaire'     => array( 'bcs-liste' ),
		'carrousel'      => array(),
		'choix-multiple' => array(),
		'feuille'        => array(),
	);
	foreach ( $dependances as $module => $requis ) {
		wp_register_script_module(
			'bcs-' . $module,
			get_theme_file_uri( 'assets/js/' . $module . '.js' ),
			$requis,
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
 * Charge la liste déroulante du thème avec les filtres des résultats et de l'agenda (extension BCS Core).
 *
 * @param string $html Rendu du bloc.
 */
function bcs_module_liste( string $html ): string {
	if ( str_contains( $html, 'data-bcs-liste' ) ) {
		wp_enqueue_script_module( 'bcs-liste' );
	}
	return $html;
}
add_filter( 'render_block_bcs/resultats-filtres', 'bcs_module_liste' );
add_filter( 'render_block_bcs/agenda', 'bcs_module_liste' );

/**
 * Charge les flèches du carrousel avec une rangée de vidéos (groupe de classe bcs-videos).
 *
 * @param string $html Rendu du bloc.
 */
function bcs_module_carrousel( string $html ): string {
	if ( str_contains( $html, 'bcs-videos' ) ) {
		wp_enqueue_script_module( 'bcs-carrousel' );
	}
	return $html;
}
add_filter( 'render_block_core/group', 'bcs_module_carrousel' );

/**
 * Charge le module des listes à cocher (composant bcs-choix-multiple) avec la fenêtre d'abonnement à l'agenda
 * ou un exemple du design system.
 *
 * @param string $html Rendu du bloc.
 */
function bcs_module_choix_multiple( string $html ): string {
	if ( str_contains( $html, 'bcs-choix-multiple' ) ) {
		wp_enqueue_script_module( 'bcs-choix-multiple' );
	}
	return $html;
}
add_filter( 'render_block_bcs/agenda-abonnement', 'bcs_module_choix_multiple' );
add_filter( 'render_block_core/html', 'bcs_module_choix_multiple' );

/**
 * Charge le module des panneaux du bas de l'écran (on les referme en les tirant vers le bas) avec les filtres
 * des résultats et de l'agenda et la fenêtre d'abonnement à l'agenda.
 *
 * @param string $html Rendu du bloc.
 */
function bcs_module_feuille( string $html ): string {
	if ( str_contains( $html, 'bcs-panneau' ) || str_contains( $html, 'bcs-abonnement' ) ) {
		wp_enqueue_script_module( 'bcs-feuille' );
	}
	return $html;
}
add_filter( 'render_block_bcs/agenda-abonnement', 'bcs_module_feuille' );
add_filter( 'render_block_bcs/resultats-filtres', 'bcs_module_feuille' );
add_filter( 'render_block_bcs/agenda', 'bcs_module_feuille' );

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

/*
 * ---------------------------------------------------------------------------
 * Infos du club
 *
 * Adresse, horaires, téléphone, e-mail et réseaux, écrits une seule fois : l'écran « Infos du club » de
 * BCS Core les enregistre dans l'option bcs_infos, et le site les affiche partout où ils reviennent
 * (pied de page, accueil, Jouer, Contact, mentions légales) par la liaison de blocs « bcs/infos ».
 * Sans l'extension, ou tant que l'écran n'a pas été enregistré, les valeurs ci-dessous s'affichent.
 * ---------------------------------------------------------------------------
 */

/**
 * Infos du club par défaut. Les horaires tiennent en trois champs (jours, ouverture, fermeture) et une liste
 * d'autres moments (« Samedi matin » : « Salle réservée au Ludosport ») : tout le reste en découle.
 *
 * @return array<string, string|array<int, array{quand: string, precision: string}>>
 */
function bcs_infos_par_defaut(): array {
	return array(
		'adresse'   => __( '123 rue Pierre-Jean de Béranger', 'bcs' ),
		'ville'     => __( '76300 Sotteville-lès-Rouen', 'bcs' ),
		'jours'     => __( 'Du lundi au vendredi', 'bcs' ),
		'ouverture' => __( '14 h', 'bcs' ),
		'fermeture' => __( '20 h', 'bcs' ),
		'creneaux'  => array(
			array(
				'quand'     => __( 'Samedi matin', 'bcs' ),
				'precision' => __( 'Salle réservée au Ludosport', 'bcs' ),
			),
			array(
				'quand'     => __( 'Samedi après-midi', 'bcs' ),
				'precision' => __( 'Ouvert aux adhérents qui ont la clé du club', 'bcs' ),
			),
			array(
				'quand'     => __( 'Dimanche', 'bcs' ),
				'precision' => __( 'Jour des compétitions', 'bcs' ),
			),
		),
		'telephone' => '09 64 44 13 97',
		'email'     => '76300bcs@gmail.com',
		'facebook'  => 'https://www.facebook.com/Perefouras1234/',
		'instagram' => 'https://www.instagram.com/billard_club_sottevillais/',
	);
}

/**
 * Infos du club : celles enregistrées dans l'écran « Infos du club », sinon celles par défaut.
 * Un champ vidé dans l'écran reste vide (l'info ne s'affiche plus).
 *
 * @return array<string, string|array<int, array{quand: string, precision: string}>>
 */
function bcs_infos(): array {
	$defaut      = bcs_infos_par_defaut();
	$enregistres = get_option( 'bcs_infos', array() );
	$infos       = $defaut;
	if ( is_array( $enregistres ) ) {
		foreach ( array_keys( $defaut ) as $cle ) {
			if ( 'creneaux' === $cle && isset( $enregistres[ $cle ] ) && is_array( $enregistres[ $cle ] ) ) {
				$infos[ $cle ] = array();
				foreach ( $enregistres[ $cle ] as $creneau ) {
					$quand = trim( (string) ( $creneau['quand'] ?? '' ) );
					if ( '' !== $quand ) {
						$infos[ $cle ][] = array(
							'quand'     => $quand,
							'precision' => trim( (string) ( $creneau['precision'] ?? '' ) ),
						);
					}
				}
			} elseif ( 'creneaux' !== $cle && isset( $enregistres[ $cle ] ) && is_string( $enregistres[ $cle ] ) ) {
				$infos[ $cle ] = trim( $enregistres[ $cle ] );
			}
		}
	}

	/**
	 * Filtre les infos du club.
	 *
	 * @param array $infos Adresse, ville, jours, ouverture, fermeture, creneaux, telephone, email, facebook, instagram.
	 */
	return (array) apply_filters( 'bcs_infos', $infos );
}

/**
 * Une info du club, prête à afficher : texte échappé, lien (téléphone, e-mail) ou adresse web (plans).
 *
 * Clés simples : adresse, ville, telephone, email, facebook, instagram.
 * Horaires : horaires (« Du lundi au vendredi, de 14 h à 20 h »), horaires_jours, horaires_courts
 * (« 14 h – 20 h »), horaires_autres (les autres moments, une ligne chacun).
 * Clés composées : adresse_complete (une ligne), adresse_lignes (deux lignes), telephone_lien, email_lien,
 * email_libelle (« E-mail : » et le lien), coordonnees (mentions légales), telephone_url, itineraire et plan
 * (adresses Google Maps, pour l'attribut url d'un bouton).
 *
 * @param string $cle Clé de l'info.
 */
function bcs_info( string $cle ): string {
	$infos     = bcs_infos();
	$texte     = static fn( string $c ): string => is_string( $infos[ $c ] ?? null ) ? $infos[ $c ] : '';
	$adresse   = trim( $texte( 'adresse' ) . ', ' . $texte( 'ville' ), ', ' );
	$chiffres  = preg_replace( '/\D+/', '', $texte( 'telephone' ) );
	$tel       = ( 10 === strlen( $chiffres ) && '0' === $chiffres[0] ) ? '+33' . substr( $chiffres, 1 ) : $chiffres;
	$tel_lien  = '' === $tel ? '' : sprintf( '<a href="%s">%s</a>', esc_url( 'tel:' . $tel ), esc_html( $texte( 'telephone' ) ) );
	$mail_lien = is_email( $texte( 'email' ) ) ? sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $texte( 'email' ) ), esc_html( $texte( 'email' ) ) ) : '';
	$ouverture = $texte( 'ouverture' );
	$fermeture = $texte( 'fermeture' );

	switch ( $cle ) {
		case 'horaires':
			$heures = '';
			if ( '' !== $ouverture && '' !== $fermeture ) {
				/* translators: 1: heure d'ouverture (14 h), 2: heure de fermeture (20 h). */
				$heures = sprintf( __( 'de %1$s à %2$s', 'bcs' ), $ouverture, $fermeture );
			}
			return esc_html( implode( ', ', array_filter( array( $texte( 'jours' ), $heures ) ) ) );
		case 'horaires_jours':
			return esc_html( $texte( 'jours' ) );
		case 'horaires_courts':
			return esc_html( implode( ' – ', array_filter( array( $ouverture, $fermeture ) ) ) );
		case 'horaires_autres':
			$lignes = array();
			foreach ( (array) ( $infos['creneaux'] ?? array() ) as $creneau ) {
				$lignes[] = '<span class="bcs-creneau"><strong>' . esc_html( (string) $creneau['quand'] ) . '</strong>'
					. ( '' !== (string) $creneau['precision'] ? '<br>' . esc_html( (string) $creneau['precision'] ) : '' ) . '</span>';
			}
			return implode( '', $lignes );
		case 'adresse_complete':
			return esc_html( $adresse );
		case 'adresse_lignes':
			return implode( '<br>', array_map( 'esc_html', array_filter( array( $texte( 'adresse' ), $texte( 'ville' ) ) ) ) );
		case 'telephone_lien':
			return $tel_lien;
		case 'telephone_url':
			return '' === $tel ? '' : esc_url( 'tel:' . $tel );
		case 'email_lien':
			return $mail_lien;
		case 'email_libelle':
			return '' === $mail_lien ? '' : esc_html__( 'E-mail :', 'bcs' ) . ' ' . $mail_lien;
		case 'coordonnees':
			$lignes = array();
			if ( '' !== $adresse ) {
				/* translators: %s: adresse du club. */
				$lignes[] = esc_html( sprintf( __( 'Siège : %s.', 'bcs' ), $adresse ) );
			}
			if ( '' !== $tel_lien ) {
				$lignes[] = esc_html__( 'Téléphone :', 'bcs' ) . ' ' . $tel_lien;
			}
			if ( '' !== $mail_lien ) {
				$lignes[] = esc_html__( 'E-mail :', 'bcs' ) . ' ' . $mail_lien;
			}
			return implode( '<br>', $lignes );
		case 'itineraire':
			return '' === $adresse ? '' : esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $adresse ) );
		case 'plan':
			return '' === $adresse ? '' : esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $adresse ) );
		case 'facebook':
		case 'instagram':
			return esc_url( $texte( $cle ) );
	}
	return esc_html( $texte( $cle ) );
}

/**
 * Toutes les infos prêtes à afficher, par clé (éditeur : liaisons-editeur.js). L'éditeur ne garde pas les
 * balises span : les autres moments des horaires y sont séparés par un saut de ligne.
 *
 * @return array<string, string>
 */
function bcs_infos_affichees(): array {
	$cles   = array( 'adresse', 'ville', 'telephone', 'email', 'facebook', 'instagram', 'horaires', 'horaires_jours', 'horaires_courts', 'horaires_autres', 'adresse_complete', 'adresse_lignes', 'telephone_lien', 'telephone_url', 'email_lien', 'email_libelle', 'coordonnees', 'itineraire', 'plan' );
	$infos  = array_combine( $cles, array_map( 'bcs_info', $cles ) );
	$infos['horaires_autres'] = str_replace( array( '</span><span class="bcs-creneau">', '<span class="bcs-creneau">', '</span>' ), array( '<br>', '', '' ), $infos['horaires_autres'] );
	return $infos;
}

/**
 * Adresse de la page Facebook du club (infos du club, filtre bcs_facebook_url ; chaîne vide : pas de page).
 */
function bcs_facebook_url(): string {
	return (string) apply_filters( 'bcs_facebook_url', (string) ( bcs_infos()['facebook'] ?? '' ) );
}

/**
 * Adresse du compte Instagram du club (infos du club, filtre bcs_instagram_url), affichée dans le pied de page.
 */
function bcs_instagram_url(): string {
	return (string) apply_filters( 'bcs_instagram_url', (string) ( bcs_infos()['instagram'] ?? '' ) );
}

/**
 * Logos ronds des réseaux du club (pied de page, design system) : Facebook d'abord, puis Instagram.
 *
 * Balisage propre au thème plutôt que le bloc « Icônes de réseaux sociaux » : ses classes
 * (wp-social-link...) sont masquées par certains bloqueurs de contenu, sur iPhone notamment,
 * et les logos disparaissaient alors du pied de page. Chaque lien porte un nom accessible.
 */
function bcs_reseaux(): string {
	$reseaux = array(
		'facebook'  => array(
			'url'   => bcs_facebook_url(),
			'label' => __( 'Le club sur Facebook', 'bcs' ),
			'path'  => 'M12 2C6.5 2 2 6.5 2 12c0 5 3.7 9.1 8.4 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7C18.3 21.1 22 17 22 12c0-5.5-4.5-10-10-10z',
		),
		'instagram' => array(
			'url'   => bcs_instagram_url(),
			'label' => __( 'Le club sur Instagram', 'bcs' ),
			'path'  => 'M12,4.622c2.403,0,2.688,0.009,3.637,0.052c0.877,0.04,1.354,0.187,1.671,0.31c0.42,0.163,0.72,0.358,1.035,0.673 c0.315,0.315,0.51,0.615,0.673,1.035c0.123,0.317,0.27,0.794,0.31,1.671c0.043,0.949,0.052,1.234,0.052,3.637 s-0.009,2.688-0.052,3.637c-0.04,0.877-0.187,1.354-0.31,1.671c-0.163,0.42-0.358,0.72-0.673,1.035 c-0.315,0.315-0.615,0.51-1.035,0.673c-0.317,0.123-0.794,0.27-1.671,0.31c-0.949,0.043-1.233,0.052-3.637,0.052 s-2.688-0.009-3.637-0.052c-0.877-0.04-1.354-0.187-1.671-0.31c-0.42-0.163-0.72-0.358-1.035-0.673 c-0.315-0.315-0.51-0.615-0.673-1.035c-0.123-0.317-0.27-0.794-0.31-1.671C4.631,14.688,4.622,14.403,4.622,12 s0.009-2.688,0.052-3.637c0.04-0.877,0.187-1.354,0.31-1.671c0.163-0.42,0.358-0.72,0.673-1.035 c0.315-0.315,0.615-0.51,1.035-0.673c0.317-0.123,0.794-0.27,1.671-0.31C9.312,4.631,9.597,4.622,12,4.622 M12,3 C9.556,3,9.249,3.01,8.289,3.054C7.331,3.098,6.677,3.25,6.105,3.472C5.513,3.702,5.011,4.01,4.511,4.511 c-0.5,0.5-0.808,1.002-1.038,1.594C3.25,6.677,3.098,7.331,3.054,8.289C3.01,9.249,3,9.556,3,12c0,2.444,0.01,2.751,0.054,3.711 c0.044,0.958,0.196,1.612,0.418,2.185c0.23,0.592,0.538,1.094,1.038,1.594c0.5,0.5,1.002,0.808,1.594,1.038 c0.572,0.222,1.227,0.375,2.185,0.418C9.249,20.99,9.556,21,12,21s2.751-0.01,3.711-0.054c0.958-0.044,1.612-0.196,2.185-0.418 c0.592-0.23,1.094-0.538,1.594-1.038c0.5-0.5,0.808-1.002,1.038-1.594c0.222-0.572,0.375-1.227,0.418-2.185 C20.99,14.751,21,14.444,21,12s-0.01-2.751-0.054-3.711c-0.044-0.958-0.196-1.612-0.418-2.185c-0.23-0.592-0.538-1.094-1.038-1.594 c-0.5-0.5-1.002-0.808-1.594-1.038c-0.572-0.222-1.227-0.375-2.185-0.418C14.751,3.01,14.444,3,12,3L12,3z M12,7.378 c-2.552,0-4.622,2.069-4.622,4.622S9.448,16.622,12,16.622s4.622-2.069,4.622-4.622S14.552,7.378,12,7.378z M12,15 c-1.657,0-3-1.343-3-3s1.343-3,3-3s3,1.343,3,3S13.657,15,12,15z M16.804,6.116c-0.596,0-1.08,0.484-1.08,1.08 s0.484,1.08,1.08,1.08c0.596,0,1.08-0.484,1.08-1.08S17.401,6.116,16.804,6.116z',
		),
	);

	$html = '<ul class="bcs-reseaux" role="list">';
	foreach ( $reseaux as $service => $reseau ) {
		if ( '' === $reseau['url'] ) {
			continue;
		}
		$html .= sprintf(
			'<li><a class="bcs-reseau bcs-reseau--%1$s" href="%2$s" aria-label="%3$s">'
			. '<svg width="30" height="30" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="%4$s"/></svg></a></li>',
			esc_attr( $service ),
			esc_url( $reseau['url'] ),
			esc_attr( $reseau['label'] ),
			esc_attr( $reseau['path'] )
		);
	}
	return $html . '</ul>';
}

/**
 * Contenu d'une composition du thème, pour l'inclure dans une autre : les zones automatiques (agenda, résultats,
 * actualités) font partie des compositions de contenu des pages, pour que leurs titres et textes s'y modifient.
 *
 * @param string $slug Nom de la composition (« bcs/formation-agenda »).
 */
function bcs_composition( string $slug ): string {
	$composition = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );

	return $composition ? (string) $composition['content'] : '';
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
 * Rubrique des articles : le nom que leur donne le site (« Comptes rendus » avec BCS Core, « Articles » sinon).
 */
function bcs_libelle_articles(): string {
	$type = get_post_type_object( 'post' );
	return $type ? (string) $type->labels->name : __( 'Articles', 'bcs' );
}

/**
 * Rubrique d'une page : celle de la page elle-même, sinon celle de son plus proche parent,
 * sinon le nom du site (« Le bureau directeur » → « Le club »).
 *
 * @param int $page_id ID de la page.
 */
function bcs_rubrique( int $page_id ): string {
	if ( 'post' === get_post_type( $page_id ) ) {
		return bcs_libelle_articles();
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
 * Sources de liaison : « bcs/rubrique » (surtitre du bandeau), « bcs/chapeau » (chapeau du bandeau) et
 * « bcs/infos » (infos du club, argument « cle » : voir bcs_info()).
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
		'bcs/infos',
		array(
			'label'              => __( 'Infos du club', 'bcs' ),
			'get_value_callback' => static function ( array $args ): string {
				return bcs_info( (string) ( $args['cle'] ?? '' ) );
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
		'src'         => 'https://www.google.com/maps?q=' . rawurlencode( html_entity_decode( bcs_info( 'adresse_complete' ), ENT_QUOTES ) ) . '&z=16&output=embed',
	);

	$tiers['bcs-video'] = array(
		'service'     => 'youtube',
		'nom'         => 'YouTube',
		'description' => __( 'Les vidéos sur le billard choisies par le club, lues sur le site.', 'bcs' ),
		'titre'       => __( 'Vidéo YouTube', 'bcs' ),
		'src'         => '', // Chaque vidéo a la sienne (bcs_carte_youtube()).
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
			if ( '' !== $tiers['src'] && $balises->has_class( $classe ) && null === $balises->get_attribute( 'data-bcs-service' ) ) {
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

/*
 * ---------------------------------------------------------------------------
 * Vidéos YouTube : chargées seulement après accord, comme le fil Facebook.
 * ---------------------------------------------------------------------------
 */

/**
 * Identifiant d'une vidéo YouTube (watch?v=, youtu.be/, live/, shorts/, embed/), ou chaîne vide.
 *
 * @param string $url Adresse de la vidéo.
 */
function bcs_youtube_id( string $url ): string {
	return preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|live/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $trouve ) ? $trouve[1] : '';
}

/**
 * Carte d'une vidéo YouTube : un écran qui explique l'accord à donner, la légende et le lien « Voir sur YouTube »,
 * qui reste toujours. Le lecteur (youtube-nocookie.com) n'est chargé qu'après accord, par consentement.js.
 *
 * @param string $id      Identifiant de la vidéo.
 * @param string $legende Légende (titre de la vidéo), HTML déjà enregistré.
 * @param string $classes Classes en plus.
 */
function bcs_carte_youtube( string $id, string $legende = '', string $classes = '' ): string {
	$titre = trim( wp_strip_all_tags( $legende ) );
	$titre = '' !== $titre ? $titre : __( 'Vidéo YouTube', 'bcs' );
	$html  = '<figure class="' . esc_attr( trim( 'wp-block-embed is-type-video is-provider-youtube bcs-video ' . $classes ) ) . '"'
		. ' data-bcs-service="youtube" data-bcs-nom="YouTube" data-bcs-titre="' . esc_attr( $titre ) . '"'
		. ' data-bcs-src="' . esc_url( 'https://www.youtube-nocookie.com/embed/' . $id . '?rel=0&autoplay=1' ) . '"'
		. ' data-bcs-apercu="' . esc_url( 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg' ) . '"'
		. ' data-bcs-lire="' . esc_attr( sprintf( /* translators: %s: titre de la vidéo. */ __( 'Lire la vidéo : %s', 'bcs' ), $titre ) ) . '">';
	$html .= '<div class="bcs-video__ecran bcs-tiers-place"><span class="bcs-video__lecture" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" focusable="false"><path d="M8 5.5v13l11-6.5z"/></svg></span>';
	$html .= '<p class="bcs-consentement-texte">' . esc_html__( 'La vidéo se lit ici si vous acceptez les cookies de YouTube.', 'bcs' ) . '</p></div>';
	if ( '' !== trim( $legende ) ) {
		$html .= '<figcaption class="wp-element-caption">' . wp_kses_post( $legende ) . '</figcaption>';
	}
	$html .= '<p class="bcs-video__lien"><a href="' . esc_url( 'https://www.youtube.com/watch?v=' . $id ) . '" target="_blank" rel="noopener">' . esc_html__( 'Voir sur YouTube', 'bcs' ) . '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'bcs' ) . '</span></a></p>';
	return $html . '</figure>';
}

/**
 * Bloc Intégration YouTube : la carte de la vidéo à la place du lecteur, chargé après accord. L'adresse et la
 * légende viennent du bloc ; rien n'est demandé à YouTube tant que l'internaute n'a pas accepté.
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc.
 */
function bcs_bloc_youtube( string $html, array $block ): string {
	$id = bcs_youtube_id( (string) ( $block['attrs']['url'] ?? '' ) );
	if ( '' === $id ) {
		return $html;
	}
	$legende = preg_match( '~<figcaption[^>]*>(.*?)</figcaption>~s', (string) ( $block['innerHTML'] ?? '' ), $trouve ) ? $trouve[1] : '';
	return bcs_carte_youtube( $id, $legende, (string) ( $block['attrs']['className'] ?? '' ) );
}
add_filter( 'render_block_core/embed', 'bcs_bloc_youtube', 10, 2 );

/**
 * Adresses YouTube : le serveur ne demande rien à YouTube. Sur le site, la carte (lecteur après accord) ;
 * dans l'éditeur (aperçu du bloc Intégration), le lecteur youtube-nocookie.com, quand YouTube ne répond pas.
 *
 * @param array  $trouve Correspondances.
 * @param array  $attr   Attributs de l'intégration.
 * @param string $url    Adresse.
 */
function bcs_integration_youtube( $trouve, $attr, $url ): string {
	$id = bcs_youtube_id( (string) $url );
	if ( '' === $id ) {
		return '';
	}
	if ( wp_is_serving_rest_request() ) {
		return '<iframe width="560" height="315" src="' . esc_url( 'https://www.youtube-nocookie.com/embed/' . $id . '?rel=0' ) . '" title="' . esc_attr__( 'Vidéo YouTube', 'bcs' ) . '" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
	}
	return bcs_carte_youtube( $id );
}

/**
 * Inscrit les adresses YouTube auprès de WordPress, avant sa recherche oEmbed.
 */
function bcs_inscrire_youtube(): void {
	wp_embed_register_handler( 'bcs-youtube', '~https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch|live/|shorts/|embed/)|youtu\.be/)\S+~i', 'bcs_integration_youtube' );
}
add_action( 'init', 'bcs_inscrire_youtube' );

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
				'texte'         => __( 'Le site du club ne dépose aucun cookie de mesure d\'audience ni de publicité. Seuls le fil Facebook, la carte Google Maps et les vidéos YouTube déposent leurs propres cookies, et ne s\'affichent que si vous les acceptez. Votre choix est gardé six mois.', 'bcs' ),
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

/*
 * ---------------------------------------------------------------------------
 * Comptes rendus : mises en page prêtes à remplir (compositions bcs/compte-rendu-…).
 * ---------------------------------------------------------------------------
 */

/**
 * Partie d'un compte rendu : intertitre facultatif, paragraphes à remplir (texte d'aide, jamais de faux texte)
 * et galerie vide. Une partie laissée vide n'apparaît pas sur le site (voir bcs_masquer_partie_vide()).
 *
 * @param string   $titre   Intertitre (vide pour l'introduction).
 * @param string[] $aides   Textes d'aide des paragraphes, affichés seulement dans l'éditeur.
 * @param int      $galerie Colonnes de la galerie de photos (0 pour aucune).
 * @param bool     $fixe    Partie qu'on ne déplace pas (elle peut être supprimée).
 * @param string   $aide_titre Texte d'aide d'un intertitre laissé à écrire (à la place de $titre).
 */
function bcs_partie_compte_rendu( string $titre, array $aides, int $galerie = 0, bool $fixe = true, string $aide_titre = '' ): string {
	$attributs = array(
		'tagName'   => 'section',
		'className' => 'bcs-cr-partie',
		'layout'    => array( 'type' => 'default' ),
	);
	if ( $fixe ) {
		$attributs['lock'] = array( 'move' => true );
	}
	$html = '<!-- wp:group ' . serialize_block_attributes( $attributs ) . " -->\n<section class=\"wp-block-group bcs-cr-partie\">";
	if ( '' !== $titre ) {
		$html .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $titre ) . "</h2>\n<!-- /wp:heading -->\n";
	} elseif ( '' !== $aide_titre ) {
		$html .= '<!-- wp:heading ' . serialize_block_attributes( array( 'placeholder' => $aide_titre ) ) . " -->\n<h2 class=\"wp-block-heading\"></h2>\n<!-- /wp:heading -->\n";
	}
	foreach ( $aides as $aide ) {
		$html .= '<!-- wp:paragraph ' . serialize_block_attributes( array( 'placeholder' => $aide ) ) . " -->\n<p></p>\n<!-- /wp:paragraph -->\n";
	}
	if ( $galerie ) {
		$html .= '<!-- wp:gallery ' . serialize_block_attributes(
			array(
				'columns'   => $galerie,
				'linkTo'    => 'none',
				'className' => 'bcs-galerie',
			)
		) . " -->\n<figure class=\"wp-block-gallery has-nested-images columns-" . $galerie . " is-cropped bcs-galerie\"></figure>\n<!-- /wp:gallery -->\n";
	}
	return $html . "</section>\n<!-- /wp:group -->\n";
}

/**
 * Sur le site, une partie de compte rendu laissée vide disparaît, et avec elle les paragraphes vides
 * et la galerie sans photo : le contributeur remplit ce qu'il veut, le reste ne se voit pas.
 *
 * @param string $html  Rendu du groupe.
 * @param array  $block Bloc.
 */
function bcs_masquer_partie_vide( string $html, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'bcs-cr-partie' ) ) {
		return $html;
	}
	$html = (string) preg_replace( '#<(p|h[1-6])(?:\s[^>]*)?>\s*</\1>#', '', $html );
	$html = (string) preg_replace( '#<figure class="wp-block-gallery[^"]*">\s*</figure>#', '', $html );
	$sans_titres = (string) preg_replace( '#<h[1-6][^>]*>.*?</h[1-6]>#s', '', $html );
	if ( '' === trim( wp_strip_all_tags( $sans_titres ) ) && ! preg_match( '#<(img|video|iframe|table)\b#', $sans_titres ) ) {
		return '';
	}
	return $html;
}
add_filter( 'render_block_core/group', 'bcs_masquer_partie_vide', 5, 2 );

/*
 * ---------------------------------------------------------------------------
 * Galerie des animations (page Archives des animations, composition bcs/animations-contenu)
 *
 * Une boucle de requête (classe bcs-galerie-animations) : tous les comptes rendus, douze par page.
 * Au-dessus, le choix d'une saison (formulaire ordinaire, bouton « Afficher ») : ?saison=2024-2025
 * ne garde que les comptes rendus publiés du 1er septembre au 31 août de cette saison.
 * ---------------------------------------------------------------------------
 */

/**
 * Saisons qui ont au moins un compte rendu publié, de la plus récente à la plus ancienne.
 *
 * @return array<string, int> « 2024-2025 » => nombre de comptes rendus.
 */
function bcs_saisons_animations(): array {
	static $saisons = null;
	if ( null !== $saisons ) {
		return $saisons;
	}
	$saisons = array();
	foreach ( get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	) as $id ) {
		$mois  = (string) get_post_time( 'Y-m', false, $id );
		$debut = (int) substr( $mois, 0, 4 ) - ( (int) substr( $mois, 5, 2 ) < 9 ? 1 : 0 );
		$cle   = $debut . '-' . ( $debut + 1 );
		$saisons[ $cle ] = ( $saisons[ $cle ] ?? 0 ) + 1;
	}
	krsort( $saisons );
	return $saisons;
}

/**
 * Saison demandée à la galerie des animations (« 2024-2025 »), ou vide pour toutes.
 */
function bcs_saison_animations(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple choix d'affichage.
	$saison = isset( $_GET['saison'] ) ? sanitize_key( wp_unslash( $_GET['saison'] ) ) : '';
	return isset( bcs_saisons_animations()[ $saison ] ) ? $saison : '';
}

/**
 * Vrai pendant le rendu de la galerie des animations (pour filtrer sa requête par saison).
 *
 * @param bool|null $etat Nouvel état, ou null pour le lire.
 */
function bcs_galerie_animations_en_cours( ?bool $etat = null ): bool {
	static $en_cours = false;
	if ( null !== $etat ) {
		$en_cours = $etat;
	}
	return $en_cours;
}

/**
 * Le bloc est-il la galerie des animations ?
 *
 * @param array $block Bloc analysé.
 */
function bcs_est_galerie_animations( array $block ): bool {
	return 'core/query' === ( $block['blockName'] ?? '' ) && str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'bcs-galerie-animations' );
}

/**
 * Début du rendu de la galerie.
 *
 * @param string|null $avant Rendu court-circuité (inchangé).
 * @param array       $block Bloc.
 */
function bcs_debut_galerie_animations( $avant, array $block ) {
	if ( bcs_est_galerie_animations( $block ) ) {
		bcs_galerie_animations_en_cours( true );
	}
	return $avant;
}
add_filter( 'pre_render_block', 'bcs_debut_galerie_animations', 10, 2 );

/**
 * Requête de la galerie : seulement la saison choisie.
 *
 * @param array $requete Arguments de WP_Query.
 */
function bcs_requete_galerie_animations( array $requete ): array {
	$saison = bcs_galerie_animations_en_cours() ? bcs_saison_animations() : '';
	if ( '' !== $saison ) {
		$debut                 = (int) substr( $saison, 0, 4 );
		$requete['date_query'] = array(
			array(
				'after'     => $debut . '-09-01 00:00:00',
				'before'    => ( $debut + 1 ) . '-08-31 23:59:59',
				'inclusive' => true,
			),
		);
	}
	return $requete;
}
add_filter( 'query_loop_block_query_vars', 'bcs_requete_galerie_animations' );

/**
 * Au-dessus de la galerie, le choix de la saison : une liste et le bouton « Afficher ».
 *
 * @param string $html  Rendu de la boucle.
 * @param array  $block Bloc.
 */
function bcs_choix_saison_animations( string $html, array $block ): string {
	if ( ! bcs_est_galerie_animations( $block ) ) {
		return $html;
	}
	bcs_galerie_animations_en_cours( false );
	$saisons = bcs_saisons_animations();
	if ( count( $saisons ) < 2 ) {
		return $html;
	}
	$page    = 'query-' . (int) ( $block['attrs']['queryId'] ?? 0 ) . '-page';
	$action  = remove_query_arg( array( 'saison', $page ) );
	$choisie = bcs_saison_animations();
	$caches  = '';
	parse_str( (string) wp_parse_url( $action, PHP_URL_QUERY ), $parametres );
	foreach ( $parametres as $nom => $valeur ) {
		if ( is_scalar( $valeur ) ) {
			$caches .= '<input type="hidden" name="' . esc_attr( (string) $nom ) . '" value="' . esc_attr( (string) $valeur ) . '">';
		}
	}
	$options = '<option value="">' . esc_html__( 'Toutes les saisons', 'bcs' ) . '</option>';
	foreach ( $saisons as $saison => $nombre ) {
		/* translators: 1: saison (« 2024/2025 »), 2: nombre de comptes rendus. */
		$options .= '<option value="' . esc_attr( $saison ) . '"' . selected( $choisie, $saison, false ) . '>' . esc_html( sprintf( _n( '%1$s (%2$d compte rendu)', '%1$s (%2$d comptes rendus)', $nombre, 'bcs' ), str_replace( '-', '/', $saison ), $nombre ) ) . '</option>';
	}
	$form  = '<form class="bcs-agenda__saison bcs-galerie__saison" method="get" action="' . esc_url( strtok( $action, '?' ) . '#animations' ) . '">' . $caches;
	$form .= '<p class="bcs-filtres__champ"><label for="bcs-saison-animations">' . esc_html__( 'Saison', 'bcs' ) . '</label><select id="bcs-saison-animations" name="saison" data-bcs-liste>' . $options . '</select></p>';
	$form .= '<p class="bcs-filtres__actions"><button type="submit" class="wp-element-button">' . esc_html__( 'Afficher', 'bcs' ) . '</button></p></form>';
	return bcs_module_liste( $form . $html );
}
add_filter( 'render_block_core/query', 'bcs_choix_saison_animations', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Résultats et agenda (affichés par l'extension BCS Core)
 *
 * Les modèles placent les blocs « bcs/… » de l'extension dans des sections du thème.
 * Une section marquée bcs-si-rempli disparaît quand son bloc n'a rien affiché
 * (pas de score pour un résultat individuel, pas de mot du club…). Sans l'extension,
 * les zones Agenda gardent leur texte de repli (classe bcs-repli-agenda).
 * ---------------------------------------------------------------------------
 */

/**
 * Retire une section automatique restée vide.
 *
 * @param string $html  Rendu du groupe.
 * @param array  $block Bloc.
 */
function bcs_masquer_section_vide( string $html, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'bcs-si-rempli' ) ) {
		return $html;
	}
	return str_contains( $html, 'bcs-auto' ) ? $html : '';
}
add_filter( 'render_block_core/group', 'bcs_masquer_section_vide', 20, 2 );

/**
 * Le texte de repli d'une zone Agenda (et l'ancien agenda rédigé à la main, page 140)
 * s'efface dès que l'agenda de l'extension BCS Core est là.
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc.
 */
function bcs_repli_agenda( string $html, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'bcs-repli-agenda' ) ) {
		return $html;
	}
	return WP_Block_Type_Registry::get_instance()->is_registered( 'bcs/agenda' ) ? '' : $html;
}
add_filter( 'render_block', 'bcs_repli_agenda', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Temps forts de la vie du club (composition bcs/vie-temps-forts)
 * ---------------------------------------------------------------------------
 */

/**
 * Sans compte rendu publié, la section des temps forts disparaît.
 *
 * @param string $html  Rendu du groupe.
 * @param array  $block Bloc.
 */
function bcs_masquer_temps_forts_vides( string $html, array $block ): string {
	$classes = explode( ' ', (string) ( $block['attrs']['className'] ?? '' ) );
	if ( ! in_array( 'bcs-temps-forts', $classes, true ) ) {
		return $html;
	}
	return str_contains( $html, 'bcs-carte-recit' ) ? $html : '';
}
add_filter( 'render_block_core/group', 'bcs_masquer_temps_forts_vides', 20, 2 );

/**
 * Carte d'un compte rendu sans image mise en avant : la première photo de l'article la remplace
 * (les anciens comptes rendus n'ont pas d'image mise en avant). Sans photo, la carte reste sans image.
 *
 * @param string   $html     Rendu du bloc (vide sans image mise en avant).
 * @param array    $block    Bloc.
 * @param WP_Block $instance Bloc avec son contexte.
 */
function bcs_image_de_repli( string $html, array $block, WP_Block $instance ): string {
	$id = (int) ( $instance->context['postId'] ?? 0 );
	if ( '' !== trim( $html ) || ! $id || 'post' !== get_post_type( $id ) ) {
		return $html;
	}
	$balises = new WP_HTML_Tag_Processor( (string) get_post_field( 'post_content', $id ) );
	if ( ! $balises->next_tag( 'img' ) ) {
		return '';
	}
	$src = (string) $balises->get_attribute( 'src' );
	if ( '' === $src ) {
		return '';
	}
	$ratio = (string) ( $block['attrs']['aspectRatio'] ?? '' );
	$style = 'width:100%;height:100%;object-fit:cover;' . ( '' !== $ratio ? 'aspect-ratio:' . $ratio . ';' : '' );
	return '<figure class="wp-block-post-featured-image bcs-image-de-repli"><img src="' . esc_url( $src ) . '" alt="" loading="lazy" decoding="async" style="' . esc_attr( $style ) . '"/></figure>';
}
add_filter( 'render_block_core/post-featured-image', 'bcs_image_de_repli', 10, 3 );

/**
 * Les archives d'une saison, d'une discipline, d'un niveau ou d'une équipe reprennent le modèle
 * de l'archive des résultats (bandeau, filtres, liste par mois).
 *
 * @param string[] $modeles Modèles possibles, du plus précis au plus général.
 */
function bcs_modele_archives_resultats( array $modeles ): array {
	if ( is_tax( array( 'bcs_type', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_saison' ) ) ) {
		array_unshift( $modeles, 'archive-bcs_resultat.php' );
	}
	return $modeles;
}
add_filter( 'taxonomy_template_hierarchy', 'bcs_modele_archives_resultats' );

/**
 * Une page s'ouvre en entier dans l'éditeur, comme sur le site : en-tête, bandeau, zones automatiques
 * (agenda, résultats) et pied de page autour de son contenu, qui seul se modifie. Chacun peut revenir au
 * contenu seul (menu ⋮ > Afficher le modèle) ; WordPress retient ce choix.
 */
function bcs_pages_en_entier(): void {
	add_post_type_support( 'page', 'editor', array( 'default-mode' => 'template-locked' ) );
}
add_action( 'init', 'bcs_pages_en_entier', 20 );

/**
 * L'éditeur cherche le modèle d'une page par son identifiant (page-agenda), jamais par son ID : il ouvrirait
 * la page Agenda (140) ou Formation (5) dans le modèle générique. On ajoute page-{ID} juste après, comme sur le site.
 *
 * @param string[] $modeles Modèles candidats, du plus précis au plus général.
 * @return string[]
 */
function bcs_modele_page_par_id( array $modeles ): array {
	$premier = (string) ( $modeles[0] ?? '' );
	if ( ! str_starts_with( $premier, 'page-' ) || preg_grep( '/^page-\d+$/', $modeles ) ) {
		return $modeles;
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => substr( $premier, 5 ),
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 2,
			'fields'         => 'ids',
		)
	);
	if ( 1 === count( $pages ) ) {
		array_splice( $modeles, 1, 0, 'page-' . $pages[0] );
	}
	return $modeles;
}
add_filter( 'page_template_hierarchy', 'bcs_modele_page_par_id' );

/**
 * Sur une page du site, « Modifier le site » ouvre cette page dans l'éditeur du site (page entière, contenu
 * modifiable), et non son modèle, où le contenu n'est qu'un emplacement.
 *
 * @param WP_Admin_Bar $barre Barre d'administration.
 */
function bcs_modifier_le_site_sur_la_page( WP_Admin_Bar $barre ): void {
	$noeud = $barre->get_node( 'site-editor' );
	if ( ! $noeud || is_admin() || ! is_page() ) {
		return;
	}
	$barre->add_node(
		array(
			'id'   => 'site-editor',
			'href' => add_query_arg(
				array(
					'p'      => rawurlencode( '/page/' . get_queried_object_id() ),
					'canvas' => 'edit',
				),
				admin_url( 'site-editor.php' )
			),
		)
	);
}
add_action( 'admin_bar_menu', 'bcs_modifier_le_site_sur_la_page', 81 );

/**
 * Dans l'éditeur, le bandeau des pages montre la vraie rubrique et le vrai chapeau (extrait), comme sur le
 * site (module assets/js/liaisons-editeur.js, qui reçoit la liste des pages-rubriques).
 */
function bcs_liaisons_editeur(): void {
	$rubriques = array();
	foreach ( bcs_rubriques() as $cle => $libelle ) {
		$id = bcs_page_id( $cle );
		if ( $id ) {
			$rubriques[ $id ] = $libelle;
		}
	}
	wp_enqueue_script(
		'bcs-liaisons-editeur',
		get_theme_file_uri( 'assets/js/liaisons-editeur.js' ),
		array( 'wp-blocks', 'wp-data', 'wp-core-data' ),
		(string) wp_get_theme()->get( 'Version' ),
		true
	);
	wp_add_inline_script(
		'bcs-liaisons-editeur',
		'window.bcsLiaisons = ' . wp_json_encode(
			array(
				'rubriques' => (object) $rubriques,
				'articles'  => bcs_libelle_articles(),
				'site'      => get_bloginfo( 'name' ),
				'infos'     => bcs_infos_affichees(),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'bcs_liaisons_editeur' );
