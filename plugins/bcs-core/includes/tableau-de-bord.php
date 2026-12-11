<?php
/**
 * Tableau de bord « Que voulez-vous faire ? ».
 *
 * Gros boutons (saisir un résultat, déposer une feuille en attente, ajouter une date, écrire un compte rendu,
 * modifier une page du site, voir le site), puis ce qui reste à faire : feuilles de match à déposer (dépôt
 * direct depuis le tableau de bord, en trois clics), résultats à saisir et comptes rendus à écrire pour les
 * dates passées de l'agenda, et les cinq derniers résultats.
 *
 * Administration simplifiée (Éditeur et inférieurs) : ce panneau remplace tout le tableau de bord.
 * Administrateurs : il s'ajoute en tête de leur tableau de bord habituel.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nombre de jours pendant lesquels une date passée sans résultat ou sans compte rendu est signalée.
 */
function bcs_core_jours_a_faire(): int {
	/**
	 * Filtre le nombre de jours pendant lesquels une date passée reste « à faire ».
	 *
	 * @param int $jours Nombre de jours.
	 */
	return max( 1, (int) apply_filters( 'bcs_core_jours_a_faire', 60 ) );
}

/**
 * Feuilles de match en attente (résultat publié ou brouillon, feuille sans fichier), des plus récentes
 * aux plus anciennes, depuis le début de la saison précédente : au-delà, la feuille ne sera plus déposée.
 *
 * @return array<int, array{resultat: int, index: int, libelle: string}>
 */
function bcs_core_feuilles_en_attente(): array {
	$depuis = (string) ( (int) substr( bcs_core_saison( current_time( 'Y-m-d' ) ), 0, 4 ) - 1 ) . '-09-01';
	$ids    = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'orderby'        => 'meta_value',
			'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- liste courte du tableau de bord.
			'order'          => 'DESC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- idem.
				array(
					'key'     => 'bcs_feuilles',
					'value'   => 's:7:"attente";b:1;',
					'compare' => 'LIKE',
				),
				array(
					'key'     => 'bcs_date',
					'value'   => $depuis,
					'compare' => '>=',
				),
			),
		)
	);

	$feuilles = array();
	foreach ( $ids as $id ) {
		foreach ( (array) get_post_meta( (int) $id, 'bcs_feuilles', true ) as $index => $feuille ) {
			if ( ! empty( $feuille['attente'] ) ) {
				$feuilles[] = array(
					'resultat' => (int) $id,
					'index'    => (int) $index,
					'libelle'  => (string) ( $feuille['libelle'] ?? '' ),
				);
			}
		}
	}
	return $feuilles;
}

/**
 * Dates passées de l'agenda (depuis bcs_core_jours_a_faire() jours) sans résultat saisi ou sans compte rendu.
 *
 * @param string $quoi « resultat » (compétitions) ou « compte-rendu » (vie du club).
 * @return int[] IDs des dates, de la plus récente à la plus ancienne.
 */
function bcs_core_dates_a_completer( string $quoi ): array {
	$genres = 'resultat' === $quoi ? array( 'individuel', 'equipe' ) : array( 'vie-du-club' );
	$cle    = 'resultat' === $quoi ? 'bcs_resultat_id' : 'bcs_compte_rendu_id';
	$ids    = get_posts(
		array(
			'post_type'      => 'bcs_agenda',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'orderby'        => 'meta_value',
			'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- liste courte du tableau de bord.
			'order'          => 'DESC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- idem.
				array(
					'key'     => 'bcs_date',
					'value'   => array( wp_date( 'Y-m-d', strtotime( '-' . bcs_core_jours_a_faire() . ' days' ) ), current_time( 'Y-m-d' ) ),
					'compare' => 'BETWEEN',
				),
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- idem.
				array(
					'taxonomy' => 'bcs_genre',
					'field'    => 'slug',
					'terms'    => $genres,
				),
			),
		)
	);

	return array_values(
		array_filter(
			array_map( 'intval', $ids ),
			static function ( int $id ) use ( $cle ): bool {
				$lie = (int) get_post_meta( $id, $cle, true );
				return ! $lie || ! get_post( $lie ) || 'trash' === get_post_status( $lie );
			}
		)
	);
}

/**
 * Titre et date d'un résultat ou d'une date d'agenda (« Libre R4 – Tour 2 · 6 décembre 2026 »).
 *
 * @param int $id Contenu.
 */
function bcs_core_libelle_a_faire( int $id ): string {
	$date = (string) get_post_meta( $id, 'bcs_date', true );
	$jour = bcs_core_date_valide( $date ) ? bcs_core_date_longue( $date ) : '';
	return trim( get_the_title( $id ) . ( $jour ? ' · ' . $jour : '' ) );
}

/**
 * Panneau du tableau de bord.
 */
function bcs_core_widgets_tableau_de_bord(): void {
	if ( ! post_type_exists( 'bcs_resultat' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'bcs_core_que_faire', __( 'Que voulez-vous faire ?', 'bcs-core' ), 'bcs_core_afficher_que_faire', null, null, 'normal', 'high' );

	if ( ! bcs_core_admin_simplifiee() ) {
		return;
	}
	// Administration simplifiée : ce panneau seul.
	global $wp_meta_boxes;
	foreach ( (array) ( $wp_meta_boxes['dashboard'] ?? array() ) as $contexte => $priorites ) {
		foreach ( (array) $priorites as $priorite => $boites ) {
			foreach ( array_keys( (array) $boites ) as $boite ) {
				if ( 'bcs_core_que_faire' !== $boite ) {
					unset( $wp_meta_boxes['dashboard'][ $contexte ][ $priorite ][ $boite ] );
				}
			}
		}
	}
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
}
add_action( 'wp_dashboard_setup', 'bcs_core_widgets_tableau_de_bord', 999 );

/**
 * Pas de panneau de bienvenue de WordPress pour l'administration simplifiée.
 *
 * @param mixed  $valeur Valeur lue.
 * @param int    $id     Utilisateur.
 * @param string $cle    Réglage.
 * @return mixed
 */
function bcs_core_sans_bienvenue( $valeur, $id, $cle ) {
	return 'show_welcome_panel' === $cle && bcs_core_admin_simplifiee() ? array( 0 ) : $valeur;
}
add_filter( 'get_user_metadata', 'bcs_core_sans_bienvenue', 10, 3 );

/**
 * Styles du tableau de bord.
 *
 * @param string $ecran Écran.
 */
function bcs_core_styles_tableau_de_bord( string $ecran ): void {
	if ( 'index.php' !== $ecran ) {
		return;
	}
	wp_enqueue_style( 'bcs-core-admin', BCS_CORE_URL . 'assets/admin.css', array(), BCS_CORE_VERSION );
	if ( bcs_core_admin_simplifiee() ) {
		wp_add_inline_style( 'bcs-core-admin', '#dashboard-widgets .postbox-container{width:100%!important}#dashboard-widgets #postbox-container-2,#dashboard-widgets #postbox-container-3,#dashboard-widgets #postbox-container-4,#dashboard-widgets .empty-container{display:none!important}#bcs_core_que_faire .postbox-header .handle-actions{display:none}' );
	}
}
add_action( 'admin_enqueue_scripts', 'bcs_core_styles_tableau_de_bord' );

/**
 * Gros bouton du tableau de bord.
 *
 * @param string $url    Adresse (vide : bouton inactif).
 * @param string $icone  Dashicon, sans le préfixe.
 * @param string $titre  Libellé.
 * @param string $detail Précision.
 * @param bool   $fort   Bouton principal.
 */
function bcs_core_tuile_que_faire( string $url, string $icone, string $titre, string $detail, bool $fort = false ): void {
	$classes = 'bcs-tuile' . ( $fort ? ' bcs-tuile--fort' : '' ) . ( '' === $url ? ' bcs-tuile--inactive' : '' );
	echo '' === $url ? '<span class="' . esc_attr( $classes ) . '">' : '<a class="' . esc_attr( $classes ) . '" href="' . esc_url( $url ) . '">';
	echo '<span class="dashicons dashicons-' . esc_attr( $icone ) . '" aria-hidden="true"></span>';
	echo '<span class="bcs-tuile__titre">' . esc_html( $titre ) . '</span>';
	echo '<span class="bcs-tuile__detail">' . esc_html( $detail ) . '</span>';
	echo '' === $url ? '</span>' : '</a>';
}

/**
 * Pages proposées en accès direct sur le tableau de bord : les rubriques du menu.
 *
 * @return int[]
 */
function bcs_core_pages_principales(): array {
	/**
	 * Filtre les pages en accès direct du tableau de bord.
	 *
	 * @param int[] $ids IDs des pages.
	 */
	return (array) apply_filters( 'bcs_core_pages_principales', array( 12321, 3510, 5, 43, 75, 35, 520 ) );
}

/**
 * Contenu du panneau « Que voulez-vous faire ? ».
 */
function bcs_core_afficher_que_faire(): void {
	$peut_resultat = current_user_can( get_post_type_object( 'bcs_resultat' )->cap->create_posts );
	$peut_agenda   = current_user_can( get_post_type_object( 'bcs_agenda' )->cap->create_posts );
	$peut_article  = current_user_can( get_post_type_object( 'post' )->cap->create_posts );
	$feuilles      = bcs_core_feuilles_en_attente();
	$sans_resultat = bcs_core_dates_a_completer( 'resultat' );
	$sans_cr       = bcs_core_dates_a_completer( 'compte-rendu' );
	$nombre        = count( $feuilles );

	$nb_cr         = count( $sans_cr );

	echo '<div class="bcs-que-faire">';
	echo '<p class="bcs-que-faire__site"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Voir le site', 'bcs-core' ) . ' <span aria-hidden="true">↗</span></a></p>';
	echo '<div class="bcs-tuiles">';
	if ( $peut_agenda ) {
		bcs_core_tuile_que_faire( admin_url( 'post-new.php?post_type=bcs_agenda' ), 'calendar-alt', __( 'Ajouter une date', 'bcs-core' ), __( 'À l’agenda : compétition, formation, vie du club', 'bcs-core' ), true );
	}
	if ( $peut_resultat ) {
		bcs_core_tuile_que_faire( admin_url( 'post-new.php?post_type=bcs_resultat' ), 'awards', __( 'Ajouter un résultat', 'bcs-core' ), __( 'Compétition individuelle ou par équipes', 'bcs-core' ), true );
		bcs_core_tuile_que_faire(
			$nombre ? '#bcs-feuilles' : '',
			'media-document',
			__( 'Déposer une feuille de match', 'bcs-core' ),
			$nombre
				/* translators: %d: nombre de feuilles de match sans fichier. */
				? sprintf( _n( '%d feuille en attente', '%d feuilles en attente', $nombre, 'bcs-core' ), $nombre )
				: __( 'Aucune feuille en attente', 'bcs-core' ),
			$nombre > 0
		);
	}
	if ( $peut_article && $peut_agenda ) {
		// Un compte rendu s'écrit depuis la date de l'évènement : il s'y relie et reprend sa mise en page.
		bcs_core_tuile_que_faire(
			$nb_cr ? '#bcs-comptes-rendus' : admin_url( 'edit.php?post_type=bcs_agenda' ),
			'format-aside',
			__( 'Écrire un compte rendu', 'bcs-core' ),
			$nb_cr
				/* translators: %d: nombre d'évènements passés sans compte rendu. */
				? sprintf( _n( '%d évènement à raconter', '%d évènements à raconter', $nb_cr, 'bcs-core' ), $nb_cr )
				: __( 'Choisir l’évènement dans l’agenda', 'bcs-core' ),
			$nb_cr > 0
		);
	}
	if ( current_user_can( 'edit_pages' ) ) {
		bcs_core_tuile_que_faire( '#bcs-pages', 'edit-page', __( 'Modifier une page', 'bcs-core' ), __( 'Accueil, tarifs, horaires, formation…', 'bcs-core' ) );
	}
	if ( function_exists( 'bcs_core_droit_infos' ) && current_user_can( bcs_core_droit_infos() ) ) {
		bcs_core_tuile_que_faire( admin_url( 'admin.php?page=bcs-infos' ), 'location', __( 'Infos du club', 'bcs-core' ), __( 'Adresse, horaires, téléphone, e-mail, réseaux', 'bcs-core' ) );
	}
	echo '</div>';

	echo '<div class="bcs-a-faire">';

	// Feuilles de match à déposer : un formulaire par feuille (choisir le fichier, puis Déposer).
	if ( $feuilles && $peut_resultat ) {
		echo '<section id="bcs-feuilles" class="bcs-a-faire__bloc"><h3>' . esc_html__( 'Feuilles de match à déposer', 'bcs-core' ) . '</h3>';
		echo '<p class="bcs-aide">' . esc_html__( 'Choisissez la photo, le PDF ou le fichier Excel de la feuille, puis « Déposer » : elle s’affiche aussitôt sur la page du résultat.', 'bcs-core' ) . '</p><ul class="bcs-liste-a-faire">';
		foreach ( $feuilles as $f ) {
			if ( ! current_user_can( 'edit_post', $f['resultat'] ) ) {
				continue;
			}
			$champ = 'bcs-feuille-' . $f['resultat'] . '-' . $f['index'];
			echo '<li><form method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="bcs-depot-rapide">';
			echo '<input type="hidden" name="action" value="bcs_deposer_feuille"><input type="hidden" name="resultat" value="' . esc_attr( (string) $f['resultat'] ) . '"><input type="hidden" name="index" value="' . esc_attr( (string) $f['index'] ) . '">';
			wp_nonce_field( 'bcs_deposer_feuille_' . $f['resultat'], 'bcs_core_jeton' );
			echo '<label for="' . esc_attr( $champ ) . '"><strong>' . esc_html( bcs_core_libelle_a_faire( $f['resultat'] ) ) . '</strong>';
			if ( '' !== $f['libelle'] ) {
				echo ' — ' . esc_html( $f['libelle'] );
			}
			echo '</label>';
			echo '<input type="file" id="' . esc_attr( $champ ) . '" name="bcs_fichier" accept="image/*,.pdf,.xlsx,.xls,.ods" required>';
			echo '<button type="submit" class="button button-primary">' . esc_html__( 'Déposer', 'bcs-core' ) . '</button>';
			echo ' <a href="' . esc_url( (string) get_edit_post_link( $f['resultat'] ) ) . '">' . esc_html__( 'Ouvrir le résultat', 'bcs-core' ) . '</a>';
			echo '</form></li>';
		}
		echo '</ul></section>';
	}

	if ( $sans_cr && $peut_article ) {
		echo '<section id="bcs-comptes-rendus" class="bcs-a-faire__bloc"><h3>' . esc_html__( 'Comptes rendus à écrire', 'bcs-core' ) . '</h3><ul class="bcs-liste-a-faire">';
		foreach ( $sans_cr as $id ) {
			echo '<li><span>' . esc_html( bcs_core_libelle_a_faire( $id ) ) . '</span> <a class="button" href="' . esc_url( bcs_core_lien_ecrire_compte_rendu( $id ) ) . '">' . esc_html__( 'Écrire le compte rendu', 'bcs-core' ) . '</a></li>';
		}
		echo '</ul></section>';
	}

	if ( $sans_resultat && $peut_resultat ) {
		echo '<section class="bcs-a-faire__bloc"><h3>' . esc_html__( 'Résultats à saisir', 'bcs-core' ) . '</h3><ul class="bcs-liste-a-faire">';
		foreach ( $sans_resultat as $id ) {
			echo '<li><span>' . esc_html( bcs_core_libelle_a_faire( $id ) ) . '</span> <a class="button" href="' . esc_url( bcs_core_lien_saisir_resultat( $id ) ) . '">' . esc_html__( 'Saisir le résultat', 'bcs-core' ) . '</a></li>';
		}
		echo '</ul></section>';
	}

	// Les pages principales, à un clic de l'éditeur.
	if ( current_user_can( 'edit_pages' ) && function_exists( 'bcs_core_noms_pages_du_site' ) ) {
		$noms = bcs_core_noms_pages_du_site();
		echo '<section id="bcs-pages" class="bcs-a-faire__bloc"><h3>' . esc_html__( 'Pages du site', 'bcs-core' ) . '</h3>';
		echo '<p class="bcs-aide">' . esc_html__( 'La page s’ouvre en entier, comme sur le site : les textes, les photos et les tableaux se modifient d’un clic.', 'bcs-core' ) . '</p><ul class="bcs-pages-principales">';
		foreach ( bcs_core_pages_principales() as $id ) {
			if ( isset( $noms[ $id ] ) && get_post( $id ) && current_user_can( 'edit_post', $id ) ) {
				echo '<li><a class="button" href="' . esc_url( (string) get_edit_post_link( $id ) ) . '">' . esc_html( $noms[ $id ] ) . '</a></li>';
			}
		}
		echo '</ul><p><a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">' . esc_html__( 'Toutes les pages du site', 'bcs-core' ) . '</a></p></section>';
	}

	// Les cinq derniers résultats.
	$derniers = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 5,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	if ( $derniers ) {
		echo '<section class="bcs-a-faire__bloc"><h3>' . esc_html__( 'Derniers résultats', 'bcs-core' ) . '</h3><ul class="bcs-liste-a-faire">';
		foreach ( $derniers as $resultat ) {
			echo '<li><span>' . esc_html( bcs_core_libelle_a_faire( $resultat->ID ) ) . '</span> <span class="bcs-liens">';
			if ( current_user_can( 'edit_post', $resultat->ID ) ) {
				echo '<a href="' . esc_url( (string) get_edit_post_link( $resultat->ID ) ) . '">' . esc_html__( 'Modifier', 'bcs-core' ) . '</a>';
			}
			if ( 'publish' === $resultat->post_status ) {
				echo ' · <a href="' . esc_url( (string) get_permalink( $resultat ) ) . '">' . esc_html__( 'Voir', 'bcs-core' ) . '</a>';
			} else {
				echo ' <span class="bcs-etat bcs-etat--attente">' . esc_html( (string) get_post_status_object( $resultat->post_status )->label ) . '</span>';
			}
			echo '</span></li>';
		}
		echo '</ul><p><a href="' . esc_url( admin_url( 'edit.php?post_type=bcs_resultat' ) ) . '">' . esc_html__( 'Tous les résultats', 'bcs-core' ) . '</a></p></section>';
	}

	echo '</div></div>';
}

/**
 * Dépôt d'une feuille de match depuis le tableau de bord.
 */
function bcs_core_deposer_feuille_rapide(): void {
	$resultat = isset( $_POST['resultat'] ) ? absint( wp_unslash( $_POST['resultat'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié juste après.
	$index    = isset( $_POST['index'] ) ? absint( wp_unslash( $_POST['index'] ) ) : -1; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié juste après.
	check_admin_referer( 'bcs_deposer_feuille_' . $resultat, 'bcs_core_jeton' );

	$retour = admin_url( 'index.php' );
	if ( 'bcs_resultat' !== get_post_type( $resultat ) || ! current_user_can( 'edit_post', $resultat ) ) {
		wp_die( esc_html__( 'Vous ne pouvez pas modifier ce résultat.', 'bcs-core' ), '', array( 'response' => 403 ) );
	}
	$feuilles = (array) get_post_meta( $resultat, 'bcs_feuilles', true );
	if ( ! isset( $feuilles[ $index ] ) ) {
		wp_safe_redirect( $retour );
		exit;
	}

	$nom   = sanitize_title( get_post_meta( $resultat, 'bcs_date', true ) . ' ' . get_the_title( $resultat ) . ' ' . ( $feuilles[ $index ]['libelle'] ?? '' ) );
	$media = bcs_core_deposer( 'bcs_fichier', $resultat, $nom );
	if ( $media > 0 ) {
		$feuilles[ $index ]['fichier']    = $media;
		$feuilles[ $index ]['url']        = '';
		$feuilles[ $index ]['apercu']     = 0;
		$feuilles[ $index ]['apercu_url'] = '';
		update_post_meta( $resultat, 'bcs_feuilles', bcs_core_nettoyer_feuilles( $feuilles ) );
		bcs_core_avis_info(
			sprintf(
				/* translators: %s: titre du résultat. */
				__( 'Feuille déposée pour « %s » : elle s’affiche maintenant sur la page du résultat.', 'bcs-core' ),
				get_the_title( $resultat )
			)
		);
	}
	wp_safe_redirect( $retour );
	exit;
}
add_action( 'admin_post_bcs_deposer_feuille', 'bcs_core_deposer_feuille_rapide' );
