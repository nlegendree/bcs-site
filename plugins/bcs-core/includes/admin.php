<?php
/**
 * Administration des résultats et de l'agenda : feuilles de style et module des formulaires, colonnes des listes,
 * « Dupliquer » une date, « Ajouter plusieurs dates », messages après enregistrement.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Feuille de style et modules JavaScript des formulaires (modules natifs, aucune bibliothèque) :
 * formulaire.js (titre, lignes, médiathèque…) et listes.js (listes déroulantes au style du site, aussi pour
 * les filtres de la liste de l'agenda).
 *
 * @param string $ecran Écran courant.
 */
function bcs_core_scripts_admin( string $ecran ): void {
	$courant = get_current_screen();
	if ( $courant && in_array( $courant->taxonomy, array( 'bcs_equipe', 'bcs_joueur' ), true ) && in_array( $ecran, array( 'term.php', 'edit-tags.php' ), true ) ) {
		wp_enqueue_style( 'bcs-core-admin', BCS_CORE_URL . 'assets/admin.css', array(), BCS_CORE_VERSION );
		wp_enqueue_script_module( 'bcs-core-formulaire', BCS_CORE_URL . 'assets/formulaire.js', array(), BCS_CORE_VERSION );
		wp_enqueue_script_module( 'bcs-core-listes', BCS_CORE_URL . 'assets/listes.js', array(), BCS_CORE_VERSION );
		return;
	}
	// Formulaire d'un compte rendu (pas l'éditeur de blocs).
	if ( $courant && 'post' === $courant->base && 'post' === $courant->post_type && ! $courant->is_block_editor() ) {
		wp_enqueue_style( 'bcs-core-admin', BCS_CORE_URL . 'assets/admin.css', array(), BCS_CORE_VERSION );
		if ( current_user_can( 'upload_files' ) ) {
			wp_enqueue_media();
		}
		wp_enqueue_script_module( 'bcs-core-formulaire', BCS_CORE_URL . 'assets/formulaire.js', array(), BCS_CORE_VERSION );
		return;
	}
	if ( ! $courant || ! in_array( $courant->post_type, array( 'bcs_resultat', 'bcs_agenda' ), true ) ) {
		return;
	}
	$formulaire = in_array( $ecran, array( 'post.php', 'post-new.php' ), true );
	$plusieurs  = in_array( $courant->id, array( 'bcs_agenda_page_bcs-plusieurs-dates', 'bcs_agenda_page_bcs-listes' ), true );
	if ( ! $formulaire && ! $plusieurs && 'edit.php' !== $ecran ) {
		return;
	}

	wp_enqueue_style( 'bcs-core-admin', BCS_CORE_URL . 'assets/admin.css', array(), BCS_CORE_VERSION );
	// Liste de l'agenda : les filtres au-dessus du tableau ont les listes du site.
	if ( 'edit.php' === $ecran && 'bcs_agenda' === $courant->post_type ) {
		wp_enqueue_script_module( 'bcs-core-listes', BCS_CORE_URL . 'assets/listes.js', array(), BCS_CORE_VERSION );
	}
	if ( $formulaire || $plusieurs ) {
		if ( $formulaire && current_user_can( 'upload_files' ) ) {
			wp_enqueue_media();
		}
		wp_enqueue_script_module( 'bcs-core-formulaire', BCS_CORE_URL . 'assets/formulaire.js', array(), BCS_CORE_VERSION );
		wp_enqueue_script_module( 'bcs-core-listes', BCS_CORE_URL . 'assets/listes.js', array(), BCS_CORE_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'bcs_core_scripts_admin' );

/**
 * Messages laissés par l'enregistrement (fichier refusé…).
 */
function bcs_core_afficher_avis(): void {
	$cle  = 'bcs_core_avis_' . get_current_user_id();
	$avis = get_transient( $cle );
	if ( ! $avis ) {
		return;
	}
	delete_transient( $cle );
	foreach ( (array) $avis as $message ) {
		wp_admin_notice(
			esc_html( (string) $message ),
			array(
				'type'        => 'error',
				'dismissible' => true,
			)
		);
	}
}
add_action( 'admin_notices', 'bcs_core_afficher_avis' );

/**
 * Messages après enregistrement, au vocabulaire du club (« Résultat publié. Voir le résultat »).
 *
 * @param array $messages Messages par type de contenu.
 * @return array
 */
function bcs_core_messages( array $messages ): array {
	$post = get_post();
	$voir = $post ? ' <a href="' . esc_url( (string) get_permalink( $post ) ) . '">' . esc_html__( 'Voir le résultat', 'bcs-core' ) . '</a>' : '';

	$messages['bcs_resultat'] = array(
		1  => esc_html__( 'Résultat mis à jour.', 'bcs-core' ) . $voir,
		4  => esc_html__( 'Résultat mis à jour.', 'bcs-core' ),
		6  => esc_html__( 'Résultat publié.', 'bcs-core' ) . $voir,
		7  => esc_html__( 'Résultat enregistré.', 'bcs-core' ),
		8  => esc_html__( 'Résultat envoyé pour relecture.', 'bcs-core' ),
		9  => esc_html__( 'Résultat programmé.', 'bcs-core' ),
		10 => esc_html__( 'Brouillon du résultat mis à jour.', 'bcs-core' ),
	);
	$messages['bcs_agenda']   = array(
		1  => esc_html__( 'Date mise à jour.', 'bcs-core' ),
		4  => esc_html__( 'Date mise à jour.', 'bcs-core' ),
		6  => esc_html__( 'Date publiée dans l’agenda.', 'bcs-core' ),
		7  => esc_html__( 'Date enregistrée.', 'bcs-core' ),
		8  => esc_html__( 'Date envoyée pour relecture.', 'bcs-core' ),
		9  => esc_html__( 'Date programmée.', 'bcs-core' ),
		10 => esc_html__( 'Brouillon de la date mis à jour.', 'bcs-core' ),
	);
	return $messages;
}
add_filter( 'post_updated_messages', 'bcs_core_messages' );

/**
 * Colonnes de la liste des résultats.
 *
 * @param array $colonnes Colonnes.
 * @return array
 */
function bcs_core_colonnes_resultats( array $colonnes ): array {
	return array(
		'cb'             => $colonnes['cb'] ?? '',
		'title'          => __( 'Résultat', 'bcs-core' ),
		'bcs_date'       => __( 'Date', 'bcs-core' ),
		'bcs_categorie'  => __( 'Compétition', 'bcs-core' ),
		'bcs_feuilles'   => __( 'Feuilles de match', 'bcs-core' ),
		'bcs_mot'        => __( 'Mot du club', 'bcs-core' ),
	);
}
add_filter( 'manage_bcs_resultat_posts_columns', 'bcs_core_colonnes_resultats' );

/**
 * Colonnes de la liste des dates d'agenda.
 *
 * @param array $colonnes Colonnes.
 * @return array
 */
function bcs_core_colonnes_agenda( array $colonnes ): array {
	return array(
		'cb'           => $colonnes['cb'] ?? '',
		'title'        => __( 'Date', 'bcs-core' ),
		'bcs_date'     => __( 'Jour', 'bcs-core' ),
		'bcs_genre'    => __( 'Genre', 'bcs-core' ),
		'bcs_lieu'     => __( 'Lieu', 'bcs-core' ),
		'bcs_resultat' => __( 'Résultat ou compte rendu', 'bcs-core' ),
		'bcs_etat'     => __( 'État', 'bcs-core' ),
	);
}
add_filter( 'manage_bcs_agenda_posts_columns', 'bcs_core_colonnes_agenda' );

/**
 * Contenu des colonnes.
 *
 * @param string $colonne Colonne.
 * @param int    $post_id Contenu.
 */
function bcs_core_contenu_colonne( string $colonne, int $post_id ): void {
	switch ( $colonne ) {
		case 'bcs_date':
			$date = (string) get_post_meta( $post_id, 'bcs_date', true );
			echo esc_html( $date ? bcs_core_date_longue( $date ) : '—' );
			$heure = (string) get_post_meta( $post_id, 'bcs_heure', true );
			if ( $heure ) {
				echo '<br><span class="bcs-discret">' . esc_html( $heure ) . '</span>';
			}
			break;

		case 'bcs_categorie':
			$parties = 'equipe' === bcs_core_terme( $post_id, 'bcs_type', 'slug' )
				? array( __( 'Équipe', 'bcs-core' ), bcs_core_terme( $post_id, 'bcs_equipe' ), get_post_meta( $post_id, 'bcs_adversaire', true ) )
				: array( bcs_core_terme( $post_id, 'bcs_discipline' ), bcs_core_terme( $post_id, 'bcs_niveau' ), get_post_meta( $post_id, 'bcs_tour', true ) );
			echo esc_html( implode( ' · ', array_filter( array_map( 'strval', $parties ) ) ) );
			break;

		case 'bcs_feuilles':
			$feuilles = (array) get_post_meta( $post_id, 'bcs_feuilles', true );
			$attente  = count( array_filter( $feuilles, static fn( $f ) => ! empty( $f['attente'] ) ) );
			if ( ! $feuilles ) {
				echo '—';
			} elseif ( $attente ) {
				/* translators: %d: nombre de feuilles sans fichier. */
				echo '<span class="bcs-etat bcs-etat--attente">' . esc_html( sprintf( _n( '%d feuille à déposer', '%d feuilles à déposer', $attente, 'bcs-core' ), $attente ) ) . '</span>';
			} else {
				/* translators: %d: nombre de feuilles. */
				echo '<span class="bcs-etat bcs-etat--ok">' . esc_html( sprintf( _n( '%d feuille', '%d feuilles', count( $feuilles ), 'bcs-core' ), count( $feuilles ) ) ) . '</span>';
			}
			break;

		case 'bcs_mot':
			echo '' !== trim( (string) get_post_field( 'post_content', $post_id ) ) ? esc_html__( 'Oui', 'bcs-core' ) : '—';
			break;

		case 'bcs_genre':
			echo esc_html( (string) bcs_core_terme( $post_id, 'bcs_genre' ) );
			break;

		case 'bcs_lieu':
			echo esc_html( (string) get_post_meta( $post_id, 'bcs_lieu', true ) );
			break;

		case 'bcs_resultat':
			$genre = (string) bcs_core_terme( $post_id, 'bcs_genre', 'slug' );
			$lie   = bcs_core_contenu_lie_date( $post_id );
			$passee = (string) get_post_meta( $post_id, 'bcs_date', true ) <= current_time( 'Y-m-d' );
			if ( $lie ) {
				echo bcs_core_liens_contenu_lie( $lie[0], $lie[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
			} elseif ( in_array( $genre, array( 'individuel', 'equipe' ), true ) && current_user_can( get_post_type_object( 'bcs_resultat' )->cap->create_posts ) ) {
				echo '<a class="button' . ( $passee ? ' button-primary' : '' ) . '" href="' . esc_url( bcs_core_lien_saisir_resultat( $post_id ) ) . '">' . esc_html__( 'Saisir le résultat', 'bcs-core' ) . '</a>';
			} elseif ( 'vie-du-club' === $genre && current_user_can( get_post_type_object( 'post' )->cap->create_posts ) ) {
				echo '<a class="button' . ( $passee ? ' button-primary' : '' ) . '" href="' . esc_url( bcs_core_lien_ecrire_compte_rendu( $post_id ) ) . '">' . esc_html__( 'Écrire le compte rendu', 'bcs-core' ) . '</a>';
			} else {
				echo '—';
			}
			break;

		case 'bcs_etat':
			$lie = bcs_core_contenu_lie_date( $post_id );
			if ( $lie ) {
				echo bcs_core_etat_contenu( $lie[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
			} elseif ( bcs_core_date_a_faire( $post_id ) ) {
				echo '<span class="bcs-etat bcs-etat--a-faire">' . esc_html__( 'À faire', 'bcs-core' ) . '</span>';
			} else {
				echo '—';
			}
			break;
	}
}
add_action( 'manage_bcs_resultat_posts_custom_column', 'bcs_core_contenu_colonne', 10, 2 );
add_action( 'manage_bcs_agenda_posts_custom_column', 'bcs_core_contenu_colonne', 10, 2 );

/**
 * Résultat ou compte rendu relié à une date d'agenda (hors corbeille).
 *
 * @param int $date Date d'agenda.
 * @return array{0:int,1:string}|array{} Identifiant et « resultat » ou « compte-rendu », ou rien.
 */
function bcs_core_contenu_lie_date( int $date ): array {
	$genre = (string) bcs_core_terme( $date, 'bcs_genre', 'slug' );
	$cle   = in_array( $genre, array( 'formation', 'vie-du-club' ), true ) ? 'bcs_compte_rendu_id' : 'bcs_resultat_id';
	$id    = (int) get_post_meta( $date, $cle, true );
	if ( ! $id || ! get_post( $id ) || 'trash' === get_post_status( $id ) ) {
		return array();
	}
	return array( $id, 'bcs_resultat_id' === $cle ? 'resultat' : 'compte-rendu' );
}

/**
 * La colonne Date se trie.
 *
 * @param array $colonnes Colonnes triables.
 * @return array
 */
function bcs_core_colonnes_triables( array $colonnes ): array {
	$colonnes['bcs_date'] = array( 'bcs_date', true );
	return $colonnes;
}
add_filter( 'manage_edit-bcs_resultat_sortable_columns', 'bcs_core_colonnes_triables' );
add_filter( 'manage_edit-bcs_agenda_sortable_columns', 'bcs_core_colonnes_triables' );

/**
 * Période affichée dans la liste de l'agenda : « a-venir » (par défaut), « passees » ou « toutes ».
 */
function bcs_core_periode_agenda(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple filtre d'affichage.
	$periode = isset( $_GET['bcs_periode'] ) ? sanitize_key( wp_unslash( $_GET['bcs_periode'] ) ) : 'a-venir';
	return in_array( $periode, array( 'a-venir', 'passees', 'toutes' ), true ) ? $periode : 'a-venir';
}

/**
 * Listes de l'admin triées par date de la compétition : les résultats les plus récents d'abord ;
 * dans l'agenda, les dates à venir, la plus proche d'abord (ou les dates passées, la plus récente d'abord).
 *
 * @param WP_Query $requete Requête.
 */
function bcs_core_tri_admin( WP_Query $requete ): void {
	if ( ! is_admin() || ! $requete->is_main_query() ) {
		return;
	}
	$type = $requete->get( 'post_type' );
	if ( ! in_array( $type, array( 'bcs_resultat', 'bcs_agenda' ), true ) ) {
		return;
	}

	$sens = 'DESC';
	$agenda = 'bcs_agenda' === $type;
	if ( $agenda && ! $requete->get( 's' ) && ! bcs_core_filtre_agenda_toutes_dates() && in_array( (string) $requete->get( 'post_status' ), array( '', 'all' ), true ) ) {
		$periode = bcs_core_periode_agenda();
		if ( 'toutes' !== $periode ) {
			$requete->set(
				'meta_query',
				array(
					array(
						'key'     => 'bcs_date',
						'value'   => current_time( 'Y-m-d' ),
						'compare' => 'a-venir' === $periode ? '>=' : '<',
						'type'    => 'DATE',
					),
				)
			);
			$sens = 'a-venir' === $periode ? 'ASC' : 'DESC';
		}
	}

	if ( $agenda ) {
		bcs_core_appliquer_filtres_agenda( $requete );
	}

	$tri = (string) $requete->get( 'orderby' );
	if ( '' === $tri || 'bcs_date' === $tri ) {
		$ordre = strtoupper( (string) $requete->get( 'order' ) );
		$requete->set( 'meta_key', 'bcs_date' );
		$requete->set(
			'orderby',
			array(
				'meta_value' => in_array( $ordre, array( 'ASC', 'DESC' ), true ) ? $ordre : $sens, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- tri par date de compétition.
				'ID'         => $sens,
			)
		);
	}
	if ( $agenda ) {
		bcs_core_tri_et_etat_agenda( $requete, $sens );
	}
}
add_action( 'pre_get_posts', 'bcs_core_tri_admin' );

/**
 * Onglets « À venir », « Passées », « Toutes » en tête de la liste de l'agenda.
 *
 * @param array $vues Vues de la liste.
 * @return array
 */
function bcs_core_vues_agenda( array $vues ): array {
	$courante = bcs_core_periode_agenda();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple filtre d'affichage.
	$statut  = isset( $_GET['post_status'] ) ? sanitize_key( wp_unslash( $_GET['post_status'] ) ) : '';
	$statut  = 'all' === $statut ? '' : $statut; // Le formulaire des filtres envoie « all ».
	$periodes = array(
		'a-venir' => __( 'À venir', 'bcs-core' ),
		'passees' => __( 'Passées', 'bcs-core' ),
		'toutes'  => __( 'Toutes', 'bcs-core' ),
	);
	// Les onglets gardent les filtres Genre, Lieu et État (pas le mois ni l'année, qui portent sur toutes les dates).
	$f       = bcs_core_filtres_agenda();
	$filtres = array_filter(
		array(
			'bcs_f_genre' => $f['genre'],
			'bcs_f_lieu'  => rawurlencode( $f['lieu'] ),
			'bcs_f_etat'  => 'a-faire' === $f['etat'] ? '' : $f['etat'],
		)
	);
	$liens = array();
	foreach ( $periodes as $cle => $libelle ) {
		$actif         = '' === $statut && $cle === ( bcs_core_filtre_agenda_toutes_dates() ? 'toutes' : $courante );
		$liens[ $cle ] = sprintf(
			'<a href="%s"%s>%s</a>',
			esc_url( add_query_arg( array_merge( $filtres, array( 'post_type' => 'bcs_agenda', 'bcs_periode' => $cle ) ), admin_url( 'edit.php' ) ) ),
			$actif ? ' class="current" aria-current="page"' : '',
			esc_html( $libelle )
		);
	}
	unset( $vues['all'] );
	return $liens + $vues;
}
add_filter( 'views_edit-bcs_agenda', 'bcs_core_vues_agenda' );

/**
 * Action « Dupliquer » sur une date d'agenda (même compétition, autre jour ou autre poule).
 *
 * @param array   $actions Actions de la ligne.
 * @param WP_Post $post    Contenu.
 * @return array
 */
function bcs_core_action_dupliquer( array $actions, WP_Post $post ): array {
	if ( 'bcs_agenda' !== $post->post_type || ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}
	$adresse              = wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'bcs_dupliquer',
				'post'   => $post->ID,
			),
			admin_url( 'admin-post.php' )
		),
		'bcs_dupliquer_' . $post->ID
	);
	$actions['bcs_dupliquer'] = '<a href="' . esc_url( $adresse ) . '">' . esc_html__( 'Dupliquer', 'bcs-core' ) . '</a>';
	return $actions;
}
add_filter( 'post_row_actions', 'bcs_core_action_dupliquer', 10, 2 );

/**
 * Duplique une date d'agenda en brouillon, sans son lien de résultat, et ouvre la copie.
 */
function bcs_core_dupliquer(): void {
	$source = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	check_admin_referer( 'bcs_dupliquer_' . $source );
	$original = get_post( $source );
	if ( ! $original || 'bcs_agenda' !== $original->post_type || ! current_user_can( 'edit_post', $source ) ) {
		wp_die( esc_html__( 'Cette date ne peut pas être dupliquée.', 'bcs-core' ), 403 );
	}

	$copie = wp_insert_post(
		array(
			'post_type'   => 'bcs_agenda',
			'post_status' => 'draft',
			'post_title'  => wp_slash( $original->post_title ),
			'post_author' => get_current_user_id(),
		),
		true
	);
	if ( is_wp_error( $copie ) ) {
		wp_die( esc_html( $copie->get_error_message() ) );
	}

	foreach ( array( 'bcs_genre', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_joueur' ) as $taxonomie ) {
		$termes = get_the_terms( $source, $taxonomie );
		wp_set_object_terms( $copie, is_array( $termes ) ? wp_list_pluck( $termes, 'term_id' ) : array(), $taxonomie );
	}
	foreach ( array( 'bcs_date', 'bcs_heure', 'bcs_tour', 'bcs_lieu', 'bcs_adversaire', 'bcs_domicile', 'bcs_poules', 'bcs_engages', 'bcs_groupes', 'bcs_seance', 'bcs_animateur', 'bcs_modele_cr', 'bcs_jeu', 'bcs_note' ) as $cle ) {
		update_post_meta( $copie, $cle, get_post_meta( $source, $cle, true ) );
	}

	bcs_core_avis_info( __( 'Copie créée en brouillon : changez la date (ou ce qui diffère), puis publiez.', 'bcs-core' ) );
	wp_safe_redirect( (string) get_edit_post_link( $copie, 'url' ) );
	exit;
}
add_action( 'admin_post_bcs_dupliquer', 'bcs_core_dupliquer' );

/**
 * Message d'information pour l'écran suivant.
 *
 * @param string $message Message.
 */
function bcs_core_avis_info( string $message ): void {
	set_transient( 'bcs_core_info_' . get_current_user_id(), $message, 5 * MINUTE_IN_SECONDS );
}

/**
 * Affiche le message d'information laissé par l'écran précédent.
 */
function bcs_core_afficher_info(): void {
	$cle     = 'bcs_core_info_' . get_current_user_id();
	$message = get_transient( $cle );
	if ( ! $message ) {
		return;
	}
	delete_transient( $cle );
	wp_admin_notice(
		esc_html( (string) $message ),
		array(
			'type'        => 'success',
			'dismissible' => true,
		)
	);
}
add_action( 'admin_notices', 'bcs_core_afficher_info' );

/**
 * Sous-menu « Ajouter plusieurs dates » de l'Agenda.
 */
function bcs_core_menu_plusieurs_dates(): void {
	add_submenu_page(
		'edit.php?post_type=bcs_agenda',
		__( 'Ajouter plusieurs dates', 'bcs-core' ),
		__( 'Ajouter plusieurs dates', 'bcs-core' ),
		get_post_type_object( 'bcs_agenda' )->cap->create_posts,
		'bcs-plusieurs-dates',
		'bcs_core_page_plusieurs_dates',
		2
	);
}
add_action( 'admin_menu', 'bcs_core_menu_plusieurs_dates' );

/**
 * Page « Ajouter plusieurs dates » : un tableau, une ligne par date (le calendrier de la Ligue en début de saison).
 */
function bcs_core_page_plusieurs_dates(): void {
	$lignes = 8;
	$genres = bcs_core_termes_par_defaut()['bcs_genre'];
	$tours  = bcs_core_options_tours();

	echo '<div class="wrap bcs-plusieurs">';
	echo '<h1>' . esc_html__( 'Ajouter plusieurs dates', 'bcs-core' ) . '</h1>';
	echo '<p class="bcs-aide">' . esc_html__( 'Une ligne par date. Les lignes sans date sont ignorées. Les titres sont faits automatiquement ; pour la formation et la vie du club, écrivez l’intitulé. Les joueurs engagés s’ajoutent ensuite, date par date.', 'bcs-core' ) . '</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="bcs-form" data-bcs-formulaire="plusieurs">';
	echo '<input type="hidden" name="action" value="bcs_plusieurs_dates">';
	wp_nonce_field( 'bcs_plusieurs_dates', 'bcs_core_jeton' );
	bcs_core_listes_suggestions();

	echo '<div class="bcs-lignes" data-bcs-lignes="dates">';
	for ( $i = 0; $i < $lignes; $i++ ) {
		bcs_core_ligne_plusieurs( (string) $i, $genres, $tours );
	}
	echo '</div>';
	echo '<template data-bcs-modele="dates">';
	bcs_core_ligne_plusieurs( '__i__', $genres, $tours );
	echo '</template>';
	echo '<p><button type="button" class="button bcs-ajouter bcs-js" data-bcs-ajouter="dates">' . esc_html__( '+ Ajouter une ligne', 'bcs-core' ) . '</button></p>';
	submit_button( __( 'Ajouter ces dates à l’agenda', 'bcs-core' ) );
	echo '</form></div>';
}

/**
 * Ligne du tableau « Ajouter plusieurs dates ».
 *
 * @param string $i      Index.
 * @param array  $genres Genres de date.
 * @param array  $tours  Tours.
 */
function bcs_core_ligne_plusieurs( string $i, array $genres, array $tours ): void {
	$n = 'dates[' . $i . ']';
	$p = 'bcs-dates-' . $i;
	echo '<fieldset class="bcs-ligne bcs-ligne--date"><legend class="screen-reader-text">' . esc_html__( 'Date', 'bcs-core' ) . '</legend>';
	bcs_core_champ(
		array(
			'id'      => $p . '-date',
			'nom'     => $n . '[date]',
			'libelle' => __( 'Date', 'bcs-core' ),
			'type'    => 'date',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-genre',
			'nom'     => $n . '[type]',
			'libelle' => __( 'Genre', 'bcs-core' ),
			'type'    => 'select',
			'options' => $genres,
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-discipline',
			'nom'     => $n . '[discipline]',
			'libelle' => __( 'Discipline', 'bcs-core' ),
			'type'    => 'select',
			'options' => bcs_core_options_termes( 'bcs_discipline', '—' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-niveau',
			'nom'     => $n . '[niveau]',
			'libelle' => __( 'Niveau', 'bcs-core' ),
			'type'    => 'select',
			'options' => bcs_core_options_termes( 'bcs_niveau', '—' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-equipe',
			'nom'     => $n . '[equipe]',
			'libelle' => __( 'Équipe', 'bcs-core' ),
			'type'    => 'select',
			'options' => array_filter(
				bcs_core_options_termes( 'bcs_equipe', '—' ),
				static fn( $nom, $id ) => '' === $id || get_term( (int) $id, 'bcs_equipe' )->parent,
				ARRAY_FILTER_USE_BOTH
			),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-tour',
			'nom'     => $n . '[tour]',
			'libelle' => __( 'Tour', 'bcs-core' ),
			'type'    => 'select',
			'options' => $tours,
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-adversaire',
			'nom'     => $n . '[adversaire]',
			'libelle' => __( 'Adversaire', 'bcs-core' ),
			'liste'   => 'bcs-adversaires',
		)
	);
	echo '<p class="bcs-champ"><label class="bcs-case"><input type="checkbox" name="' . esc_attr( $n . '[domicile]' ) . '" value="1"> ' . esc_html__( 'Réception au club', 'bcs-core' ) . '</label></p>';
	bcs_core_champ(
		array(
			'id'      => $p . '-lieu',
			'nom'     => $n . '[lieu]',
			'libelle' => __( 'Lieu', 'bcs-core' ),
			'liste'   => 'bcs-lieux',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-heure',
			'nom'     => $n . '[heure]',
			'libelle' => __( 'Horaire', 'bcs-core' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-titre',
			'nom'     => $n . '[titre]',
			'libelle' => __( 'Intitulé (formation, vie du club)', 'bcs-core' ),
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer cette ligne', 'bcs-core' ) );
	echo '</fieldset>';
}

/**
 * Crée les dates du tableau « Ajouter plusieurs dates ».
 */
function bcs_core_creer_plusieurs_dates(): void {
	check_admin_referer( 'bcs_plusieurs_dates', 'bcs_core_jeton' );
	$type = get_post_type_object( 'bcs_agenda' );
	if ( ! current_user_can( $type->cap->create_posts ) ) {
		wp_die( esc_html__( 'Votre compte ne permet pas d’ajouter des dates.', 'bcs-core' ), 403 );
	}

	$dates  = isset( $_POST['dates'] ) && is_array( $_POST['dates'] ) ? (array) wp_unslash( $_POST['dates'] ) : array();
	$statut = current_user_can( $type->cap->publish_posts ) ? 'publish' : 'pending';
	$crees  = 0;
	foreach ( $dates as $ligne ) {
		$ligne = (array) $ligne;
		if ( ! bcs_core_date_valide( (string) ( $ligne['date'] ?? '' ) ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'bcs_agenda',
				'post_status' => $statut,
				'post_title'  => wp_slash( bcs_core_texte( $ligne['titre'] ?? '' ) ),
				'post_author' => get_current_user_id(),
				'bcs'         => wp_slash( $ligne ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		bcs_core_enregistrer_date_agenda( (int) $id, $ligne );
		++$crees;
	}

	bcs_core_avis_info(
		$crees
			/* translators: %d: nombre de dates ajoutées. */
			? sprintf( _n( '%d date ajoutée à l’agenda.', '%d dates ajoutées à l’agenda.', $crees, 'bcs-core' ), $crees )
			: __( 'Aucune date ajoutée : remplissez au moins la date d’une ligne.', 'bcs-core' )
	);
	wp_safe_redirect( admin_url( $crees ? 'edit.php?post_type=bcs_agenda' : 'edit.php?post_type=bcs_agenda&page=bcs-plusieurs-dates' ) );
	exit;
}
add_action( 'admin_post_bcs_plusieurs_dates', 'bcs_core_creer_plusieurs_dates' );

/**
 * Boutons d'un résultat ou d'un compte rendu relié à une date d'agenda : « Modifier le … », « Voir » (s'il est
 * publié), « Supprimer le … ». Supprimer le met à la corbeille, d'où il se rétablit : la date est libérée
 * (« Saisir le résultat » ou « Écrire le compte rendu » y reviennent), et s'y relie de nouveau s'il est rétabli.
 * L'état (brouillon, en attente…) n'y est pas : il a sa colonne (`bcs_core_etat_contenu()`), sauf avec $etat.
 *
 * @param int    $id   Résultat ou compte rendu.
 * @param string $quoi « resultat » ou « compte-rendu ».
 * @param bool   $etat Ajouter l'étiquette d'état avant les boutons (encarts de la fiche d'une date).
 * @return string HTML échappé.
 */
function bcs_core_liens_contenu_lie( int $id, string $quoi, bool $etat = false ): string {
	$textes = 'resultat' === $quoi
		? array( __( 'Modifier le résultat', 'bcs-core' ), __( 'Supprimer le résultat', 'bcs-core' ) )
		: array( __( 'Modifier le compte rendu', 'bcs-core' ), __( 'Supprimer le compte rendu', 'bcs-core' ) );
	$liens = array();
	if ( $etat ) {
		$liens[] = bcs_core_etat_contenu( $id );
	}
	if ( current_user_can( 'edit_post', $id ) ) {
		$liens[] = '<a class="button" href="' . esc_url( (string) get_edit_post_link( $id ) ) . '">' . esc_html( $textes[0] ) . '</a>';
	}
	if ( 'publish' === get_post_status( $id ) ) {
		$liens[] = '<a class="button bcs-bouton-voir" href="' . esc_url( (string) get_permalink( $id ) ) . '">' . esc_html__( 'Voir', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html( get_the_title( $id ) ) . '</span></a>';
	}
	if ( current_user_can( 'delete_post', $id ) ) {
		$liens[] = '<a class="button bcs-bouton-supprimer" href="' . esc_url( (string) get_delete_post_link( $id ) ) . '">' . esc_html( $textes[1] ) . '</a>';
	}
	return '<span class="bcs-actions-lie">' . implode( ' ', $liens ) . '</span>';
}

/**
 * Phrase de l'encart d'une date : « Le compte rendu de cette date est publié », « … est en brouillon »…
 *
 * @param int    $id   Résultat ou compte rendu.
 * @param string $quoi « resultat » ou « compte-rendu ».
 */
function bcs_core_phrase_contenu_lie( int $id, string $quoi ): string {
	$resultat = 'resultat' === $quoi;
	switch ( (string) get_post_status( $id ) ) {
		case 'publish':
			return $resultat ? __( 'Le résultat de cette date est publié.', 'bcs-core' ) : __( 'Le compte rendu de cette date est publié.', 'bcs-core' );
		case 'pending':
			return $resultat ? __( 'Le résultat de cette date attend sa relecture.', 'bcs-core' ) : __( 'Le compte rendu de cette date attend sa relecture.', 'bcs-core' );
		case 'future':
			return $resultat ? __( 'Le résultat de cette date est programmé.', 'bcs-core' ) : __( 'Le compte rendu de cette date est programmé.', 'bcs-core' );
		default:
			return $resultat ? __( 'Le résultat de cette date est en brouillon.', 'bcs-core' ) : __( 'Le compte rendu de cette date est en brouillon.', 'bcs-core' );
	}
}

/**
 * Étiquette d'état d'un contenu : Publié, Brouillon, En attente de relecture, Programmé, Privé.
 *
 * @param int $id Contenu.
 * @return string HTML échappé.
 */
function bcs_core_etat_contenu( int $id ): string {
	$statut  = (string) get_post_status( $id );
	$libelle = array(
		'publish' => __( 'Publié', 'bcs-core' ),
		'draft'   => __( 'Brouillon', 'bcs-core' ),
		'pending' => __( 'En attente de relecture', 'bcs-core' ),
		'future'  => __( 'Programmé', 'bcs-core' ),
		'private' => __( 'Privé', 'bcs-core' ),
	)[ $statut ] ?? ( get_post_status_object( $statut )->label ?? $statut );
	return '<span class="bcs-etat bcs-etat--' . ( 'publish' === $statut ? 'ok' : 'attente' ) . '">' . esc_html( $libelle ) . '</span>';
}
