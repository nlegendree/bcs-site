<?php
/**
 * Liste des dates de l'agenda (administration) : filtres Genre, Lieu, État, Mois et Année au-dessus du tableau,
 * tri sur toutes les colonnes. La liste des mois de WordPress est remplacée par deux listes, Mois et Année.
 * Les listes prennent l'aspect de celles du site avec assets/listes.js (sans ce module : listes natives).
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * États proposés dans le filtre « État » (celui du résultat ou du compte rendu de la date).
 *
 * @return array<string,string>
 */
function bcs_core_etats_agenda(): array {
	return array(
		'publie'  => __( 'Publié', 'bcs-core' ),
		'commence' => __( 'Commencé (brouillon, relecture, programmé)', 'bcs-core' ),
		'a-faire' => __( 'À faire (date passée, rien de saisi)', 'bcs-core' ),
		'sans'    => __( 'Sans résultat ni compte rendu', 'bcs-core' ),
	);
}

/**
 * Filtres choisis dans la liste de l'agenda (paramètres de l'adresse), nettoyés.
 *
 * @return array{genre:string,lieu:string,etat:string,mois:int,annee:int}
 */
function bcs_core_filtres_agenda(): array {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- simples filtres d'affichage.
	$lire  = static fn( string $cle ): string => isset( $_GET[ $cle ] ) ? sanitize_text_field( wp_unslash( $_GET[ $cle ] ) ) : '';
	$etat  = sanitize_key( $lire( 'bcs_f_etat' ) );
	$mois  = absint( $lire( 'bcs_f_mois' ) );
	$annee = absint( $lire( 'bcs_f_annee' ) );
	// phpcs:enable
	return array(
		'genre' => sanitize_title( $lire( 'bcs_f_genre' ) ),
		'lieu'  => trim( $lire( 'bcs_f_lieu' ) ),
		'etat'  => isset( bcs_core_etats_agenda()[ $etat ] ) ? $etat : '',
		'mois'  => $mois >= 1 && $mois <= 12 ? $mois : 0,
		'annee' => $annee >= 1990 && $annee <= 2100 ? $annee : 0,
	);
}

/**
 * Un mois ou une année est choisi : la période (À venir, Passées) ne s'applique plus, on cherche dans toutes les dates.
 * De même pour l'état « À faire », qui ne concerne que des dates passées.
 */
function bcs_core_filtre_agenda_toutes_dates(): bool {
	$f = bcs_core_filtres_agenda();
	return $f['mois'] || $f['annee'] || 'a-faire' === $f['etat'];
}

/**
 * Lieux et années connus de l'agenda, pour les listes des filtres (gardés en cache, effacés à chaque enregistrement).
 *
 * @return array{lieux:string[],annees:int[]}
 */
function bcs_core_valeurs_liste_agenda(): array {
	$cache = get_transient( 'bcs_core_valeurs_liste_agenda' );
	if ( is_array( $cache ) && isset( $cache['lieux'], $cache['annees'] ) ) {
		return $cache;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'bcs_agenda',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	update_meta_cache( 'post', $ids );
	$lieux  = array();
	$annees = array();
	foreach ( $ids as $id ) {
		$lieu = trim( (string) get_post_meta( $id, 'bcs_lieu', true ) );
		if ( '' !== $lieu ) {
			$lieux[ strtolower( remove_accents( $lieu ) ) ] ??= $lieu;
		}
		$date = (string) get_post_meta( $id, 'bcs_date', true );
		if ( preg_match( '/^(\d{4})-/', $date, $m ) ) {
			$annees[ (int) $m[1] ] = (int) $m[1];
		}
	}
	ksort( $lieux );
	krsort( $annees );
	$valeurs = array(
		'lieux'  => array_values( $lieux ),
		'annees' => array_values( $annees ),
	);
	set_transient( 'bcs_core_valeurs_liste_agenda', $valeurs, DAY_IN_SECONDS );
	return $valeurs;
}

/**
 * Efface le cache des lieux et années quand une date change.
 */
function bcs_core_oublier_valeurs_liste_agenda(): void {
	delete_transient( 'bcs_core_valeurs_liste_agenda' );
}
add_action( 'save_post_bcs_agenda', 'bcs_core_oublier_valeurs_liste_agenda' );
add_action( 'deleted_post', 'bcs_core_oublier_valeurs_liste_agenda' );

/**
 * Pas de liste des mois de WordPress (« Toutes les dates ») sur l'agenda : elle porte sur la date de publication.
 * Les listes Mois et Année la remplacent, sur le jour de la date.
 *
 * @param bool   $desactiver Désactiver la liste.
 * @param string $type       Type de contenu.
 */
function bcs_core_sans_liste_des_mois( bool $desactiver, string $type ): bool {
	return 'bcs_agenda' === $type ? true : $desactiver;
}
add_filter( 'disable_months_dropdown', 'bcs_core_sans_liste_des_mois', 10, 2 );

/**
 * Une liste de filtre : libellé visible, liste déroulante.
 *
 * @param string               $nom      Nom du paramètre.
 * @param string               $libelle  Libellé.
 * @param string               $tous     Premier choix (aucun filtre).
 * @param array<string,string> $choix    Valeur => texte.
 * @param string               $courant  Valeur choisie.
 */
function bcs_core_liste_filtre_agenda( string $nom, string $libelle, string $tous, array $choix, string $courant ): void {
	echo '<div class="bcs-champ bcs-filtre-admin">';
	printf( '<label for="%1$s">%2$s</label>', esc_attr( $nom ), esc_html( $libelle ) );
	printf( '<select name="%1$s" id="%1$s">', esc_attr( $nom ) );
	printf( '<option value="">%s</option>', esc_html( $tous ) );
	foreach ( $choix as $valeur => $texte ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( (string) $valeur ), selected( (string) $valeur, $courant, false ), esc_html( $texte ) );
	}
	echo '</select></div>';
}

/**
 * Filtres au-dessus de la liste de l'agenda : Genre, Lieu, État, Mois, Année.
 *
 * @param string $type  Type de contenu.
 * @param string $ou    « top » ou « bottom ».
 */
function bcs_core_afficher_filtres_agenda( string $type, string $ou = 'top' ): void {
	if ( 'bcs_agenda' !== $type || 'top' !== $ou ) {
		return;
	}
	$f       = bcs_core_filtres_agenda();
	$valeurs = bcs_core_valeurs_liste_agenda();

	$genres = array();
	foreach ( get_terms( array( 'taxonomy' => 'bcs_genre', 'hide_empty' => false ) ) as $terme ) {
		if ( $terme instanceof WP_Term ) {
			$genres[ $terme->slug ] = $terme->name;
		}
	}
	$mois = array();
	foreach ( bcs_core_mois() as $n => $nom ) {
		$mois[ (string) $n ] = ucfirst( $nom );
	}
	$annees = array();
	foreach ( $valeurs['annees'] as $a ) {
		$annees[ (string) $a ] = (string) $a;
	}

	echo '<div class="bcs-filtres-admin">';
	// La période choisie par les onglets (À venir, Passées, Toutes) est gardée.
	printf( '<input type="hidden" name="bcs_periode" value="%s">', esc_attr( bcs_core_periode_agenda() ) );
	bcs_core_liste_filtre_agenda( 'bcs_f_genre', __( 'Genre', 'bcs-core' ), __( 'Tous les genres', 'bcs-core' ), $genres, $f['genre'] );

	echo '<div class="bcs-champ bcs-filtre-admin bcs-filtre-admin--lieu">';
	printf( '<label for="bcs_f_lieu">%s</label>', esc_html__( 'Lieu', 'bcs-core' ) );
	printf(
		'<input type="text" name="bcs_f_lieu" id="bcs_f_lieu" value="%1$s" list="bcs-lieux-agenda" placeholder="%2$s" autocomplete="off">',
		esc_attr( $f['lieu'] ),
		esc_attr__( 'Tous les lieux', 'bcs-core' )
	);
	echo '<datalist id="bcs-lieux-agenda">';
	foreach ( $valeurs['lieux'] as $lieu ) {
		printf( '<option value="%s"></option>', esc_attr( $lieu ) );
	}
	echo '</datalist></div>';

	bcs_core_liste_filtre_agenda( 'bcs_f_etat', __( 'État', 'bcs-core' ), __( 'Tous les états', 'bcs-core' ), bcs_core_etats_agenda(), $f['etat'] );
	bcs_core_liste_filtre_agenda( 'bcs_f_mois', __( 'Mois', 'bcs-core' ), __( 'Tous les mois', 'bcs-core' ), $mois, $f['mois'] ? (string) $f['mois'] : '' );
	bcs_core_liste_filtre_agenda( 'bcs_f_annee', __( 'Année', 'bcs-core' ), __( 'Toutes les années', 'bcs-core' ), $annees, $f['annee'] ? (string) $f['annee'] : '' );

	if ( array_filter( $f ) ) {
		printf(
			'<a class="bcs-filtres-admin__effacer" href="%1$s">%2$s</a>',
			esc_url( add_query_arg( array( 'post_type' => 'bcs_agenda', 'bcs_periode' => bcs_core_periode_agenda() ), admin_url( 'edit.php' ) ) ),
			esc_html__( 'Effacer les filtres', 'bcs-core' )
		);
	}
	echo '</div>';
}
add_action( 'restrict_manage_posts', 'bcs_core_afficher_filtres_agenda', 10, 2 );

/**
 * Applique les filtres Genre, Lieu, Mois et Année à la requête de la liste de l'agenda.
 * (L'état et les tris qui ne sont pas en base se font ensuite, par bcs_core_tri_et_etat_agenda().)
 *
 * @param WP_Query $requete Requête principale de la liste.
 */
function bcs_core_appliquer_filtres_agenda( WP_Query $requete ): void {
	$f = bcs_core_filtres_agenda();

	if ( $f['genre'] ) {
		$taxonomies   = (array) $requete->get( 'tax_query' );
		$taxonomies[] = array(
			'taxonomy' => 'bcs_genre',
			'field'    => 'slug',
			'terms'    => $f['genre'],
		);
		$requete->set( 'tax_query', $taxonomies );
	}

	$metas = (array) $requete->get( 'meta_query' );
	if ( '' !== $f['lieu'] ) {
		$metas[] = array(
			'key'     => 'bcs_lieu',
			'value'   => $f['lieu'],
			'compare' => 'LIKE',
		);
	}
	if ( $f['annee'] && $f['mois'] ) {
		$debut   = sprintf( '%04d-%02d-01', $f['annee'], $f['mois'] );
		$metas[] = array(
			'key'     => 'bcs_date',
			'value'   => array( $debut, gmdate( 'Y-m-t', (int) strtotime( $debut ) ) ),
			'compare' => 'BETWEEN',
			'type'    => 'DATE',
		);
	} elseif ( $f['annee'] ) {
		$metas[] = array(
			'key'     => 'bcs_date',
			'value'   => array( $f['annee'] . '-01-01', $f['annee'] . '-12-31' ),
			'compare' => 'BETWEEN',
			'type'    => 'DATE',
		);
	} elseif ( $f['mois'] ) {
		$metas[] = array(
			'key'     => 'bcs_date',
			'value'   => sprintf( '-%02d-', $f['mois'] ),
			'compare' => 'LIKE',
		);
	}
	if ( $metas ) {
		$requete->set( 'meta_query', $metas );
	}
}

/**
 * Rang d'une date pour le filtre et le tri « État » : 0 publié, 1 programmé, 2 en relecture, 3 brouillon,
 * 4 à faire (date passée, rien de saisi), 5 rien.
 *
 * @param int $id Date d'agenda.
 */
function bcs_core_rang_etat_agenda( int $id ): int {
	$lie = bcs_core_contenu_lie_date( $id );
	if ( $lie ) {
		return array(
			'publish' => 0,
			'future'  => 1,
			'pending' => 2,
		)[ (string) get_post_status( $lie[0] ) ] ?? 3;
	}
	return bcs_core_date_a_faire( $id ) ? 4 : 5;
}

/**
 * Date passée qui attend son résultat ou son compte rendu (compétition ou vie du club, rien de saisi).
 *
 * @param int $id Date d'agenda.
 */
function bcs_core_date_a_faire( int $id ): bool {
	$genre = (string) bcs_core_terme( $id, 'bcs_genre', 'slug' );
	return in_array( $genre, array( 'individuel', 'equipe', 'vie-du-club' ), true )
		&& (string) get_post_meta( $id, 'bcs_date', true ) < current_time( 'Y-m-d' )
		&& ! bcs_core_contenu_lie_date( $id );
}

/**
 * La date correspond-elle à l'état choisi dans le filtre ?
 *
 * @param int    $id   Date d'agenda.
 * @param string $etat Clé de bcs_core_etats_agenda().
 */
function bcs_core_date_dans_etat( int $id, string $etat ): bool {
	$rang = bcs_core_rang_etat_agenda( $id );
	return match ( $etat ) {
		'publie'   => 0 === $rang,
		'commence' => $rang >= 1 && $rang <= 3,
		'a-faire'  => 4 === $rang,
		'sans'     => $rang >= 4,
		default    => true,
	};
}

/**
 * Colonnes de la liste de l'agenda triables : toutes (Date et Jour sont en base, les autres triées ici).
 *
 * @param array $colonnes Colonnes triables.
 * @return array
 */
function bcs_core_colonnes_triables_agenda( array $colonnes ): array {
	$colonnes['title']        = array( 'title', false );
	$colonnes['bcs_genre']    = array( 'bcs_genre', false );
	$colonnes['bcs_lieu']     = array( 'bcs_lieu', false );
	$colonnes['bcs_resultat'] = array( 'bcs_resultat', false );
	$colonnes['bcs_etat']     = array( 'bcs_etat', false );
	return $colonnes;
}
add_filter( 'manage_edit-bcs_agenda_sortable_columns', 'bcs_core_colonnes_triables_agenda', 20 );

/**
 * Clé de tri d'une date pour une colonne qui n'est pas en base.
 *
 * @param int    $id      Date d'agenda.
 * @param string $colonne Colonne.
 * @return string|int
 */
function bcs_core_cle_tri_agenda( int $id, string $colonne ) {
	$texte = static fn( string $t ): string => strtolower( remove_accents( trim( $t ) ) );
	switch ( $colonne ) {
		case 'bcs_genre':
			return $texte( (string) bcs_core_terme( $id, 'bcs_genre' ) );
		case 'bcs_lieu':
			// Sans lieu : à la fin.
			$lieu = $texte( (string) get_post_meta( $id, 'bcs_lieu', true ) );
			return '' === $lieu ? "\u{10FFFF}" : $lieu;
		case 'bcs_resultat':
			// Résultat, compte rendu, à faire, rien.
			$lie = bcs_core_contenu_lie_date( $id );
			if ( $lie ) {
				return 'resultat' === $lie[1] ? 0 : 1;
			}
			return bcs_core_date_a_faire( $id ) ? 2 : 3;
		case 'bcs_etat':
			return bcs_core_rang_etat_agenda( $id );
	}
	return 0;
}

/**
 * Filtre « État » et tris par Genre, Lieu, Résultat ou État : ces valeurs ne sont pas en base (ou pas triables
 * par WordPress), la liste complète des dates retenues est donc rangée ici, puis la page affiche ce rang (post__in).
 *
 * @param WP_Query $requete Requête principale de la liste, déjà filtrée.
 * @param string   $sens    Sens par défaut de la date (ASC pour les dates à venir).
 */
function bcs_core_tri_et_etat_agenda( WP_Query $requete, string $sens ): void {
	$f       = bcs_core_filtres_agenda();
	$colonne = (string) $requete->get( 'orderby' );
	$trie    = in_array( $colonne, array( 'bcs_genre', 'bcs_lieu', 'bcs_resultat', 'bcs_etat' ), true );
	if ( ! $f['etat'] && ! $trie ) {
		return;
	}

	// Les dates retenues, dans l'ordre demandé (pour un tri ici : par jour, qui départage les égalités).
	$vars = $requete->query_vars;
	unset( $vars['paged'], $vars['posts_per_page'], $vars['fields'], $vars['post__in'] );
	if ( $trie ) {
		unset( $vars['order'] );
		$vars['meta_key'] = 'bcs_date'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- tri secondaire par jour.
		$vars['orderby']  = array(
			'meta_value' => $sens, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- tri secondaire par jour.
			'ID'         => $sens,
		);
	}
	$ids = ( new WP_Query(
		array_merge(
			$vars,
			array(
				'fields'                 => 'ids',
				'posts_per_page'         => -1,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
			)
		)
	) )->posts;
	$ids = array_map( 'intval', $ids );
	update_meta_cache( 'post', $ids );
	update_object_term_cache( $ids, 'bcs_agenda' );
	$lies = array();
	foreach ( $ids as $id ) {
		$lies[] = (int) get_post_meta( $id, 'bcs_resultat_id', true );
		$lies[] = (int) get_post_meta( $id, 'bcs_compte_rendu_id', true );
	}
	_prime_post_caches( array_filter( array_unique( $lies ) ), false, false );

	if ( $f['etat'] ) {
		$ids = array_values( array_filter( $ids, static fn( $id ) => bcs_core_date_dans_etat( $id, $f['etat'] ) ) );
	}
	if ( $trie ) {
		// Tri stable : à clé égale, l'ordre des jours est gardé.
		$rang = array_flip( $ids );
		$cles = array();
		foreach ( $ids as $id ) {
			$cles[ $id ] = bcs_core_cle_tri_agenda( $id, $colonne );
		}
		$inverse = 'DESC' === strtoupper( (string) $requete->get( 'order' ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $cles, $rang, $inverse ) {
				$c = $cles[ $a ] <=> $cles[ $b ];
				if ( 0 !== $c ) {
					return $inverse ? -$c : $c;
				}
				return $rang[ $a ] <=> $rang[ $b ];
			}
		);
	}

	$requete->set( 'post__in', $ids ? $ids : array( 0 ) );
	$requete->set( 'orderby', 'post__in' );
	$requete->set( 'order', '' );
	$requete->set( 'meta_key', '' );
}
