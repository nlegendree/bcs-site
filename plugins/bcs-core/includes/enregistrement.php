<?php
/**
 * Enregistrement des formulaires Résultat et Agenda : champs, taxonomies, titre généré, date,
 * fichiers déposés (renommés automatiquement) et lien entre une date d'agenda et son résultat.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Données envoyées par le formulaire (tableau « bcs »), déjà déséchappées, ou tableau vide.
 *
 * Le jeton de sécurité est vérifié par bcs_core_formulaire_valide() avant tout enregistrement.
 *
 * @return array
 */
function bcs_core_donnees_envoyees(): array {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié par bcs_core_formulaire_valide().
	return isset( $_POST['bcs'] ) && is_array( $_POST['bcs'] ) ? (array) wp_unslash( $_POST['bcs'] ) : array();
}

/**
 * Vrai si le formulaire BCS du contenu a été envoyé par quelqu'un qui peut le modifier.
 *
 * @param int $post_id Contenu enregistré.
 */
function bcs_core_formulaire_valide( int $post_id ): bool {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return false;
	}
	$jeton = isset( $_POST['bcs_core_jeton'] ) ? sanitize_text_field( wp_unslash( $_POST['bcs_core_jeton'] ) ) : '';
	return $jeton && wp_verify_nonce( $jeton, 'bcs_core_enregistrer_' . $post_id ) && current_user_can( 'edit_post', $post_id );
}

/**
 * ID d'un terme saisi, s'il existe bien dans la taxonomie.
 *
 * @param mixed  $valeur    ID envoyé.
 * @param string $taxonomie Taxonomie.
 */
function bcs_core_terme_envoye( $valeur, string $taxonomie ): int {
	$id = absint( $valeur );
	return $id && term_exists( $id, $taxonomie ) ? $id : 0;
}

/**
 * Normalise les données d'un formulaire Résultat ou Agenda : identifiants des termes et leurs noms,
 * pour le titre et le nom des fichiers.
 *
 * @param array  $brut Données envoyées.
 * @param string $type bcs_resultat ou bcs_agenda.
 * @return array
 */
function bcs_core_normaliser( array $brut, string $type ): array {
	$genres = 'bcs_agenda' === $type ? array( 'individuel', 'equipe', 'formation', 'vie-du-club' ) : array( 'individuel', 'equipe' );
	$genre  = in_array( $brut['type'] ?? '', $genres, true ) ? $brut['type'] : 'individuel';
	$date   = bcs_core_date_valide( (string) ( $brut['date'] ?? '' ) ) ? (string) $brut['date'] : current_time( 'Y-m-d' );

	$d = array(
		'type'            => $genre,
		'genre'           => $genre,
		'date'            => $date,
		'discipline_id'   => 0,
		'niveau_id'       => 0,
		'equipe_id'       => 0,
		'nouvelle_equipe' => '',
		'famille_id'      => 0,
		'discipline'      => '',
		'niveau'          => '',
		'equipe'          => '',
		'tour'            => bcs_core_tour( $brut['tour'] ?? '' ),
		'lieu'            => bcs_core_texte( $brut['lieu'] ?? '' ),
		'adversaire'      => '',
		'domicile'        => false,
		'groupes'         => array(),
		'seance'          => '',
	);

	if ( 'individuel' === $genre ) {
		$d['discipline_id'] = bcs_core_terme_envoye( $brut['discipline'] ?? 0, 'bcs_discipline' );
		$d['niveau_id']     = bcs_core_terme_envoye( $brut['niveau'] ?? 0, 'bcs_niveau' );
	} elseif ( 'equipe' === $genre ) {
		if ( '__nouvelle' === ( $brut['equipe'] ?? '' ) ) {
			$d['nouvelle_equipe'] = bcs_core_texte( $brut['nouvelle_equipe'] ?? '' );
			$d['famille_id']      = bcs_core_terme_envoye( $brut['famille'] ?? 0, 'bcs_equipe' );
			$d['equipe']          = '' === $d['nouvelle_equipe'] ? '' : bcs_core_sigle_famille( $d['famille_id'] ) . $d['nouvelle_equipe'];
		} else {
			$d['equipe_id'] = bcs_core_terme_envoye( $brut['equipe'] ?? 0, 'bcs_equipe' );
		}
		$d['adversaire'] = bcs_core_texte( $brut['adversaire'] ?? '' );
		$d['domicile']   = ! empty( $brut['domicile'] );
		// Réception au club : le lieu est le club, s'il n'est pas déjà écrit.
		if ( $d['domicile'] && '' === $d['lieu'] ) {
			$d['lieu'] = __( 'Au club', 'bcs-core' );
		}
	} else {
		$d['tour'] = '';
		if ( 'formation' === $genre ) {
			// Séance de groupe (groupes et horaires habituels) ou stage ponctuel (intitulé et horaire libres).
			$d['seance']  = 'stage' === ( $brut['seance'] ?? '' ) ? 'stage' : '';
			$d['groupes'] = 'stage' === $d['seance'] ? array() : bcs_core_nettoyer_groupes( $brut['groupes'] ?? array() );
		}
		if ( 'vie-du-club' === $genre ) {
			$d['modele_cr'] = bcs_core_modele_cr( $brut['modele_cr'] ?? '' );
		}
	}

	foreach ( array(
		'discipline' => 'bcs_discipline',
		'niveau'     => 'bcs_niveau',
		'equipe'     => 'bcs_equipe',
	) as $cle => $taxonomie ) {
		if ( $d[ $cle . '_id' ] ) {
			$terme     = get_term( $d[ $cle . '_id' ], $taxonomie );
			$nom       = 'equipe' === $cle ? bcs_core_libelle_equipe( $terme instanceof WP_Term ? $terme : null ) : ( $terme instanceof WP_Term ? $terme->name : '' );
			$d[ $cle ] = $nom;
		}
	}

	return $d;
}

/**
 * Titre généré quand il est laissé vide, et date de publication alignée sur la date de la compétition
 * (les listes « derniers résultats » restent ainsi dans l'ordre des compétitions).
 *
 * @param array $donnees Données du contenu, prêtes à être écrites.
 * @param array $postarr Données envoyées.
 * @return array
 */
function bcs_core_titre_et_date( array $donnees, array $postarr ): array {
	$type = $donnees['post_type'] ?? '';
	if ( ! in_array( $type, array( 'bcs_resultat', 'bcs_agenda' ), true ) || empty( $postarr['bcs'] ) || ! is_array( $postarr['bcs'] ) ) {
		return $donnees;
	}
	if ( 'auto-draft' === ( $donnees['post_status'] ?? '' ) ) {
		return $donnees;
	}

	$d = bcs_core_normaliser( (array) wp_unslash( $postarr['bcs'] ), $type );

	// Titre vide, ou resté celui généré à l'enregistrement précédent : il suit les données.
	// Un titre écrit à la main (différent du titre généré) est gardé tel quel.
	$saisi = trim( (string) wp_unslash( $donnees['post_title'] ) );
	$auto  = ! empty( $postarr['ID'] ) ? (string) get_post_meta( (int) $postarr['ID'], 'bcs_titre_auto', true ) : '';
	if ( '' === $saisi || ( '' !== $auto && $saisi === $auto ) ) {
		$titre = bcs_core_titre_genere( $d, $type );
		if ( '' !== $titre ) {
			$donnees['post_title'] = wp_slash( $titre );
		}
	}

	// Adresse d'un résultat : son titre et sa date (« /resultats/libre-r4-tour-2-6-decembre-2026/ »), à la publication.
	// WordPress a déjà tiré une adresse du seul titre : elle est remplacée tant que le résultat n'en avait pas
	// (une adresse écrite à la main, ou celle d'un résultat déjà publié, est gardée).
	$adresse_avant = ! empty( $postarr['ID'] ) ? (string) get_post_field( 'post_name', (int) $postarr['ID'] ) : '';
	$adresse_titre = sanitize_title( wp_unslash( $donnees['post_title'] ) );
	$adresse_auto  = '' === (string) ( $donnees['post_name'] ?? '' ) || ( '' === $adresse_avant && '' === trim( (string) ( $postarr['post_name'] ?? '' ) ) && str_starts_with( (string) $donnees['post_name'], $adresse_titre ) );
	if ( 'bcs_resultat' === $type && $adresse_auto && in_array( $donnees['post_status'], array( 'publish', 'private', 'future' ), true ) ) {
		// Unique : deux résultats de même titre et même date ne doivent pas partager une adresse (suffixe « -2 »).
		$donnees['post_name'] = wp_unique_post_slug(
			sanitize_title( wp_unslash( $donnees['post_title'] ) . ' ' . bcs_core_date_longue( $d['date'] ) ),
			(int) ( $postarr['ID'] ?? 0 ),
			$donnees['post_status'],
			$type,
			(int) ( $donnees['post_parent'] ?? 0 )
		);
	}

	if ( 'bcs_resultat' === $type
		&& in_array( $donnees['post_status'], array( 'publish', 'private' ), true )
		&& $d['date'] <= current_time( 'Y-m-d' ) ) {
		$donnees['post_date']     = $d['date'] . ' 12:00:00';
		$donnees['post_date_gmt'] = get_gmt_from_date( $donnees['post_date'] );
	}

	return $donnees;
}
add_filter( 'wp_insert_post_data', 'bcs_core_titre_et_date', 10, 2 );

/**
 * Titre généré d'un résultat ou d'une date d'agenda.
 *
 * @param array  $d    Données normalisées.
 * @param string $type bcs_resultat ou bcs_agenda.
 */
function bcs_core_titre_genere( array $d, string $type ): string {
	if ( 'bcs_resultat' === $type ) {
		return bcs_core_titre_resultat( $d );
	}
	$titre = bcs_core_titre_agenda( $d );
	if ( '' === $titre ) {
		$genres = bcs_core_termes_par_defaut()['bcs_genre'];
		$titre  = $genres[ $d['genre'] ] . ' – ' . bcs_core_date_longue( $d['date'] );
	}
	return $titre;
}

/**
 * Retient le titre généré quand le contenu le porte : il suivra alors les données aux enregistrements suivants.
 *
 * @param int    $post_id Contenu.
 * @param array  $d       Données normalisées.
 * @param string $type    bcs_resultat ou bcs_agenda.
 */
function bcs_core_retenir_titre_auto( int $post_id, array $d, string $type ): void {
	$genere = bcs_core_titre_genere( $d, $type );
	if ( '' !== $genere && get_post_field( 'post_title', $post_id, 'raw' ) === $genere ) {
		update_post_meta( $post_id, 'bcs_titre_auto', $genere );
	} else {
		delete_post_meta( $post_id, 'bcs_titre_auto' );
	}
}

/**
 * Nom de base des fichiers déposés : « 2025-01-19-libre-r4-t3 », « 2026-12-01-d1-lisieux ».
 *
 * @param array $d Données normalisées.
 */
function bcs_core_base_fichier( array $d ): string {
	if ( 'equipe' === $d['type'] ) {
		$parties = array( $d['equipe'], $d['adversaire'] );
	} else {
		$parties = array( $d['discipline'], $d['niveau'], bcs_core_abreviation_tour( $d['tour'] ) );
	}
	return sanitize_title( implode( ' ', array_merge( array( $d['date'] ), array_filter( $parties ) ) ) );
}

/**
 * Dépose un fichier envoyé par le formulaire dans la médiathèque, renommé.
 *
 * @param string $champ   Nom du champ de fichier.
 * @param int    $post_id Contenu auquel rattacher le fichier.
 * @param string $nom     Nom de fichier souhaité, sans extension.
 * @param bool   $image   Vrai pour n'accepter que des images.
 * @return int ID du média, 0 si rien n'a été envoyé, -1 en cas d'erreur (signalée à l'utilisateur).
 */
function bcs_core_deposer( string $champ, int $post_id, string $nom, bool $image = false ): int {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié par bcs_core_formulaire_valide().
	if ( empty( $_FILES[ $champ ]['name'] ) || ! is_string( $_FILES[ $champ ]['name'] ) ) {
		return 0;
	}
	if ( ! current_user_can( 'upload_files' ) ) {
		bcs_core_avis( __( 'Votre compte ne permet pas de déposer des fichiers.', 'bcs-core' ) );
		return -1;
	}
	if ( ! function_exists( 'media_handle_upload' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$mimes = array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'heic'         => 'image/heic',
		'gif'          => 'image/gif',
	);
	if ( ! $image ) {
		$mimes += bcs_core_types_feuilles();
	}

	$origine  = sanitize_file_name( wp_unslash( $_FILES[ $champ ]['name'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$controle = wp_check_filetype( $origine, $mimes );
	if ( ! $controle['ext'] ) {
		bcs_core_avis(
			sprintf(
				/* translators: %s: nom du fichier. */
				$image ? __( '« %s » n’a pas été déposé : choisissez une photo (JPEG, PNG, WebP).', 'bcs-core' ) : __( '« %s » n’a pas été déposé : choisissez une photo, un PDF ou un fichier Excel.', 'bcs-core' ),
				$origine
			)
		);
		return -1;
	}

	$_FILES[ $champ ]['name'] = ( $nom ? $nom : pathinfo( $origine, PATHINFO_FILENAME ) ) . '.' . $controle['ext'];

	$media = media_handle_upload(
		$champ,
		$post_id,
		array(),
		array(
			'test_form' => false,
			'mimes'     => $mimes,
		)
	);
	if ( is_wp_error( $media ) ) {
		bcs_core_avis(
			sprintf(
				/* translators: 1: nom du fichier, 2: message d'erreur. */
				__( '« %1$s » n’a pas été déposé : %2$s', 'bcs-core' ),
				$origine,
				$media->get_error_message()
			)
		);
		return -1;
	}
	return (int) $media;
}

/**
 * Message à afficher à l'utilisateur après l'enregistrement.
 *
 * @param string $message Message.
 */
function bcs_core_avis( string $message ): void {
	$cle    = 'bcs_core_avis_' . get_current_user_id();
	$avis   = (array) get_transient( $cle );
	$avis[] = $message;
	set_transient( $cle, array_values( array_filter( $avis ) ), 10 * MINUTE_IN_SECONDS );
}

/**
 * Attache les termes d'un formulaire (et crée une nouvelle équipe saisie à la volée).
 *
 * @param int   $post_id Contenu.
 * @param array $d       Données normalisées.
 */
function bcs_core_attacher_termes( int $post_id, array $d ): void {
	if ( $d['nouvelle_equipe'] && current_user_can( get_taxonomy( 'bcs_equipe' )->cap->edit_terms ) ) {
		$existant = term_exists( $d['nouvelle_equipe'], 'bcs_equipe', $d['famille_id'] );
		if ( ! $existant ) {
			$existant = wp_insert_term( $d['nouvelle_equipe'], 'bcs_equipe', array( 'parent' => $d['famille_id'] ) );
		}
		if ( is_array( $existant ) ) {
			$d['equipe_id'] = (int) $existant['term_id'];
		}
	}

	$individuel = 'individuel' === $d['type'];
	$equipe     = 'equipe' === $d['type'];
	wp_set_object_terms( $post_id, $individuel && $d['discipline_id'] ? array( $d['discipline_id'] ) : array(), 'bcs_discipline' );
	wp_set_object_terms( $post_id, $individuel && $d['niveau_id'] ? array( $d['niveau_id'] ) : array(), 'bcs_niveau' );
	wp_set_object_terms( $post_id, $equipe && $d['equipe_id'] ? array( $d['equipe_id'] ) : array(), 'bcs_equipe' );

	if ( 'bcs_resultat' === get_post_type( $post_id ) ) {
		wp_set_object_terms( $post_id, array( $d['type'] ), 'bcs_type' );
		$saison = bcs_core_terme_saison( $d['date'] );
		wp_set_object_terms( $post_id, $saison ? array( $saison ) : array(), 'bcs_saison' );
	} else {
		wp_set_object_terms( $post_id, array( $d['genre'] ), 'bcs_genre' );
	}

	update_user_meta(
		get_current_user_id(),
		'bcs_core_derniers_choix',
		array_filter(
			array(
				'type'       => $d['type'],
				'discipline' => $d['discipline_id'],
				'niveau'     => $d['niveau_id'],
				'equipe'     => $d['equipe_id'],
			)
		)
	);
}

/**
 * Enregistre le formulaire d'un résultat.
 *
 * @param int $post_id Résultat.
 */
function bcs_core_enregistrer_resultat( int $post_id ): void {
	if ( ! bcs_core_formulaire_valide( $post_id ) ) {
		return;
	}
	$brut = bcs_core_donnees_envoyees();
	if ( ! $brut ) {
		return;
	}
	bcs_core_enregistrer_donnees_resultat( $post_id, $brut );
}
add_action( 'save_post_bcs_resultat', 'bcs_core_enregistrer_resultat' );

/**
 * Enregistre les champs, termes, feuilles et photo d'un résultat, à partir des données du formulaire
 * (formulaire de l'administration, migration ou exemples de l'aperçu).
 *
 * @param int   $post_id Résultat.
 * @param array $brut    Données au format du formulaire (tableau « bcs »).
 */
function bcs_core_enregistrer_donnees_resultat( int $post_id, array $brut ): void {
	$d = bcs_core_normaliser( $brut, 'bcs_resultat' );
	bcs_core_attacher_termes( $post_id, $d );
	bcs_core_retenir_titre_auto( $post_id, $d, 'bcs_resultat' );

	$equipe = 'equipe' === $d['type'];
	update_post_meta( $post_id, 'bcs_date', $d['date'] );
	update_post_meta( $post_id, 'bcs_tour', $d['tour'] );
	update_post_meta( $post_id, 'bcs_lieu', $d['lieu'] );
	update_post_meta( $post_id, 'bcs_adversaire', $d['adversaire'] );
	update_post_meta( $post_id, 'bcs_domicile', $d['domicile'] );

	// Joueurs : chaque nom rejoint la liste des joueurs (créé au besoin), écrit comme dans la liste.
	$joueurs        = $equipe ? array() : bcs_core_nettoyer_joueurs( bcs_core_relier_joueurs( (array) ( $brut['joueurs'] ?? array() ) ) );
	$joueurs_equipe = $equipe ? bcs_core_nettoyer_joueurs_equipe( bcs_core_relier_joueurs( (array) ( $brut['joueurs_equipe'] ?? array() ) ) ) : array();
	foreach ( $joueurs_equipe as $k => $ligne ) {
		$joueurs_equipe[ $k ]['mode'] = bcs_core_terme_envoye( $ligne['mode'], 'bcs_discipline' );
	}
	update_post_meta( $post_id, 'bcs_joueurs', $joueurs );
	update_post_meta( $post_id, 'bcs_matchs', $equipe ? bcs_core_nettoyer_matchs( $brut['matchs'] ?? array() ) : array() );
	update_post_meta( $post_id, 'bcs_joueurs_equipe', $joueurs_equipe );
	update_post_meta( $post_id, 'bcs_distinction', $equipe ? bcs_core_parmi( $brut['distinction'] ?? '', array_keys( bcs_core_distinctions_equipe() ) ) : '' );
	update_post_meta( $post_id, 'bcs_classement', $equipe ? absint( $brut['classement'] ?? 0 ) : 0 );

	// Feuilles de match : fichier déposé depuis le téléphone ou l'ordinateur, renommé d'après le résultat.
	$base     = bcs_core_base_fichier( $d );
	$feuilles = array();
	foreach ( (array) ( $brut['feuilles'] ?? array() ) as $index => $ligne ) {
		$ligne = (array) $ligne;
		if ( $equipe ) {
			$ligne['lieu']          = '';
			$ligne['joueurs']       = 0;
			$ligne['vainqueur_nom'] = '';
		}
		$nom   = trim( $base . '-' . sanitize_title( (string) ( $ligne['libelle'] ?? '' ) ), '-' );
		$media = bcs_core_deposer( 'bcs_feuille_' . sanitize_key( (string) $index ), $post_id, $nom );
		if ( $media > 0 ) {
			$ligne['fichier']    = $media;
			$ligne['apercu']     = 0;
			$ligne['url']        = '';
			$ligne['apercu_url'] = '';
		}
		// Image de la feuille (fichier Excel) : déposée (elle remplace la précédente) ou gardée.
		$apercu = bcs_core_deposer( 'bcs_apercu_' . sanitize_key( (string) $index ), $post_id, $nom . '-apercu', true );
		if ( $apercu > 0 ) {
			$ligne['apercu']     = $apercu;
			$ligne['apercu_url'] = '';
		}
		$feuilles[] = $ligne;
	}
	$feuilles = bcs_core_nettoyer_feuilles( bcs_core_relier_joueurs( $feuilles, 'vainqueur_nom', 'vainqueur' ) );
	update_post_meta( $post_id, 'bcs_feuilles', $feuilles );

	// Les joueurs cités sont rattachés au résultat (liste des joueurs : nombre de citations).
	$cites = array_merge( array_column( $joueurs, 'joueur' ), array_column( $joueurs_equipe, 'joueur' ), array_column( $feuilles, 'vainqueur' ) );
	wp_set_object_terms( $post_id, array_values( array_unique( array_filter( array_map( 'intval', $cites ) ) ) ), 'bcs_joueur' );

	// Photo de la journée : image mise en avant (reprise telle quelle par les listes du site).
	$photo = bcs_core_deposer( 'bcs_photo_fichier', $post_id, $base . '-photo', true );
	if ( $photo <= 0 ) {
		$photo = ! empty( $brut['photo_retirer'] ) ? 0 : absint( $brut['photo'] ?? 0 );
	}
	if ( $photo && wp_attachment_is_image( $photo ) ) {
		set_post_thumbnail( $post_id, $photo );
	} else {
		delete_post_thumbnail( $post_id );
	}

	// Lien avec la date d'agenda dont le résultat est issu (« Saisir le résultat »).
	$agenda = absint( $brut['agenda_id'] ?? 0 );
	if ( $agenda && 'bcs_agenda' === get_post_type( $agenda ) ) {
		update_post_meta( $post_id, 'bcs_agenda_id', $agenda );
		if ( current_user_can( 'edit_post', $agenda ) ) {
			update_post_meta( $agenda, 'bcs_resultat_id', $post_id );
		}
	}

	delete_transient( 'bcs_core_suggestions' );
}

/**
 * Enregistre le formulaire d'une date d'agenda.
 *
 * @param int $post_id Date.
 */
function bcs_core_enregistrer_agenda( int $post_id ): void {
	if ( ! bcs_core_formulaire_valide( $post_id ) ) {
		return;
	}
	$brut = bcs_core_donnees_envoyees();
	if ( ! $brut ) {
		return;
	}
	bcs_core_enregistrer_date_agenda( $post_id, $brut );
	bcs_core_repeter_chaque_semaine( $post_id, $brut );
}
add_action( 'save_post_bcs_agenda', 'bcs_core_enregistrer_agenda' );

/**
 * « Répéter chaque semaine jusqu'au… » : à la publication, crée une date identique chaque semaine
 * (séances de formation). Un jour qui a déjà une date du même genre et du même titre est sauté.
 *
 * @param int   $post_id Date publiée.
 * @param array $brut    Données envoyées.
 */
function bcs_core_repeter_chaque_semaine( int $post_id, array $brut ): void {
	$fin    = (string) ( $brut['repeter'] ?? '' );
	$debut  = (string) get_post_meta( $post_id, 'bcs_date', true );
	$statut = (string) get_post_status( $post_id );
	if ( ! bcs_core_date_valide( $fin ) || ! bcs_core_date_valide( $debut ) || $fin <= $debut || ! in_array( $statut, array( 'publish', 'future', 'private' ), true ) ) {
		return;
	}

	remove_action( 'save_post_bcs_agenda', 'bcs_core_enregistrer_agenda' );
	$titre = get_post_field( 'post_title', $post_id, 'raw' );
	$genre = (string) bcs_core_terme( $post_id, 'bcs_genre', 'slug' );
	$jour  = new DateTimeImmutable( $debut );
	$crees = 0;
	for ( $n = 1; $n <= 60; $n++ ) {
		$date = $jour->modify( '+' . ( 7 * $n ) . ' days' )->format( 'Y-m-d' );
		if ( $date > $fin ) {
			break;
		}
		$existantes = get_posts(
			array(
				'post_type'      => 'bcs_agenda',
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'title'          => $titre,
				'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $date, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'bcs_genre',
						'field'    => 'slug',
						'terms'    => $genre,
					),
				),
				'fields'         => 'ids',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		if ( $existantes ) {
			continue;
		}
		$copie = array_merge( $brut, array( 'date' => $date ) );
		unset( $copie['repeter'] );
		$id = wp_insert_post(
			array(
				'post_type'   => 'bcs_agenda',
				'post_status' => $statut,
				'post_title'  => wp_slash( $titre ),
				'post_author' => (int) get_post_field( 'post_author', $post_id ),
				'bcs'         => wp_slash( $copie ),
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			bcs_core_enregistrer_date_agenda( (int) $id, $copie );
			++$crees;
		}
	}
	add_action( 'save_post_bcs_agenda', 'bcs_core_enregistrer_agenda' );

	if ( $crees && function_exists( 'bcs_core_avis_info' ) ) {
		bcs_core_avis_info(
			sprintf(
				/* translators: 1: nombre de dates, 2: date de fin. */
				_n( '%1$d date ajoutée, chaque semaine jusqu’au %2$s.', '%1$d dates ajoutées, chaque semaine jusqu’au %2$s.', $crees, 'bcs-core' ),
				$crees,
				bcs_core_date_longue( $fin )
			)
		);
	}
}

/**
 * Écrit les champs et les termes d'une date d'agenda (formulaire, ou tableau « Ajouter plusieurs dates »).
 *
 * @param int   $post_id Date.
 * @param array $brut    Données envoyées pour cette date.
 */
function bcs_core_enregistrer_date_agenda( int $post_id, array $brut ): void {
	$d = bcs_core_normaliser( $brut, 'bcs_agenda' );
	bcs_core_attacher_termes( $post_id, $d );
	bcs_core_retenir_titre_auto( $post_id, $d, 'bcs_agenda' );

	$individuel = 'individuel' === $d['genre'];
	$engages    = $individuel ? bcs_core_nettoyer_engages( bcs_core_relier_joueurs( (array) ( $brut['engages'] ?? array() ) ) ) : array();
	$animateur  = 'formation' === $d['genre'] ? bcs_core_nom_propre( bcs_core_texte( $brut['animateur'] ?? '' ) ) : '';
	update_post_meta( $post_id, 'bcs_date', $d['date'] );
	update_post_meta( $post_id, 'bcs_heure', bcs_core_texte( $brut['heure'] ?? '' ) );
	update_post_meta( $post_id, 'bcs_tour', $d['tour'] );
	update_post_meta( $post_id, 'bcs_lieu', $d['lieu'] );
	update_post_meta( $post_id, 'bcs_adversaire', $d['adversaire'] );
	update_post_meta( $post_id, 'bcs_domicile', $d['domicile'] );
	update_post_meta( $post_id, 'bcs_poules', $individuel ? bcs_core_nettoyer_poules( $brut['poules'] ?? array() ) : array() );
	update_post_meta( $post_id, 'bcs_engages', $engages );
	update_post_meta( $post_id, 'bcs_groupes', $d['groupes'] );
	update_post_meta( $post_id, 'bcs_seance', $d['seance'] );
	update_post_meta( $post_id, 'bcs_animateur', $animateur );
	$modele_cr  = 'vie-du-club' === $d['genre'] ? bcs_core_modele_cr( $brut['modele_cr'] ?? '' ) : ( 'formation' === $d['genre'] ? 'autre' : '' );
	update_post_meta( $post_id, 'bcs_modele_cr', $modele_cr );
	update_post_meta( $post_id, 'bcs_jeu', 'jeu' === $modele_cr ? bcs_core_parmi( $brut['jeu'] ?? '', array_keys( bcs_core_jeux() ) ) : '' );
	update_post_meta( $post_id, 'bcs_note', bcs_core_texte( $brut['note'] ?? '' ) );
	wp_set_object_terms( $post_id, array_values( array_filter( array_column( $engages, 'joueur' ) ) ), 'bcs_joueur' );
	if ( $animateur ) {
		update_user_meta( get_current_user_id(), 'bcs_core_animateur', $animateur );
	}

	delete_transient( 'bcs_core_suggestions' );
}

/**
 * Supprimer un résultat libère sa date d'agenda (« Saisir le résultat » y redevient possible).
 *
 * @param int $post_id Contenu supprimé ou mis à la corbeille.
 */
function bcs_core_liberer_agenda( int $post_id ): void {
	if ( 'bcs_resultat' !== get_post_type( $post_id ) ) {
		return;
	}
	$agenda = (int) get_post_meta( $post_id, 'bcs_agenda_id', true );
	if ( $agenda && (int) get_post_meta( $agenda, 'bcs_resultat_id', true ) === $post_id ) {
		delete_post_meta( $agenda, 'bcs_resultat_id' );
	}
}
add_action( 'wp_trash_post', 'bcs_core_liberer_agenda' );
add_action( 'before_delete_post', 'bcs_core_liberer_agenda' );

/**
 * Supprimer définitivement une date d'agenda libère son résultat et son compte rendu (ils ne pointent plus
 * vers une date qui n'existe plus). La corbeille, elle, garde les liens : la date peut être rétablie.
 *
 * @param int $post_id Contenu supprimé.
 */
function bcs_core_liberer_contenus_de_la_date( int $post_id ): void {
	if ( 'bcs_agenda' !== get_post_type( $post_id ) ) {
		return;
	}
	foreach ( array( 'bcs_resultat_id', 'bcs_compte_rendu_id' ) as $cle ) {
		$lie = (int) get_post_meta( $post_id, $cle, true );
		if ( $lie && (int) get_post_meta( $lie, 'bcs_agenda_id', true ) === $post_id ) {
			delete_post_meta( $lie, 'bcs_agenda_id' );
		}
	}
}
add_action( 'before_delete_post', 'bcs_core_liberer_contenus_de_la_date' );

/**
 * Rétablir un résultat de la corbeille le relie de nouveau à sa date d'agenda.
 *
 * @param int $post_id Contenu rétabli.
 */
function bcs_core_relier_agenda( int $post_id ): void {
	if ( 'bcs_resultat' !== get_post_type( $post_id ) ) {
		return;
	}
	$agenda = (int) get_post_meta( $post_id, 'bcs_agenda_id', true );
	if ( $agenda && 'bcs_agenda' === get_post_type( $agenda ) && ! get_post_meta( $agenda, 'bcs_resultat_id', true ) ) {
		update_post_meta( $agenda, 'bcs_resultat_id', $post_id );
	}
}
add_action( 'untrashed_post', 'bcs_core_relier_agenda' );
