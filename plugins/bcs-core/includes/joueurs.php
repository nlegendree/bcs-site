<?php
/**
 * Liste des joueurs (taxonomie bcs_joueur) et effectifs des équipes.
 *
 * Un joueur est retrouvé par son nom sans accents ni majuscules (« Cedric Legendre » et « Cédric Legendre »
 * sont la même personne). Son club est le Billard Club Sottevillais par défaut ; les joueurs des autres clubs
 * (vainqueurs de poule, adversaires cités) ont le leur. Aucune page publique par joueur pour l'instant.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Clé de recherche d'un nom de joueur : sans accents, sans majuscules, tirets et espaces confondus.
 *
 * @param string $nom Nom.
 */
function bcs_core_cle_joueur( string $nom ): string {
	return sanitize_title( remove_accents( str_replace( array( '’', "'" ), '-', $nom ) ) );
}

/**
 * Joueur existant portant ce nom (aux accents et majuscules près).
 *
 * @param string $nom Nom saisi.
 * @return WP_Term|null
 */
function bcs_core_trouver_joueur( string $nom ): ?WP_Term {
	$cle = bcs_core_cle_joueur( $nom );
	if ( '' === $cle ) {
		return null;
	}
	$terme = get_term_by( 'slug', $cle, 'bcs_joueur' );
	if ( $terme instanceof WP_Term ) {
		return $terme;
	}
	// Variante d'écriture connue (« Pascal Ipolitto » pour « Pascal Ippolito »), retenue à l'import.
	$termes = get_terms(
		array(
			'taxonomy'   => 'bcs_joueur',
			'hide_empty' => false,
			'number'     => 1,
			'meta_key'   => 'bcs_variante', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => $cle, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	return ! is_wp_error( $termes ) && $termes && $termes[0] instanceof WP_Term ? $termes[0] : null;
}

/**
 * Variantes d'écriture connues : clé repliée => nom de la liste.
 *
 * @return array<string, string>
 */
function bcs_core_variantes_joueurs(): array {
	$termes = get_terms(
		array(
			'taxonomy'   => 'bcs_joueur',
			'hide_empty' => false,
			'meta_key'   => 'bcs_variante', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	);
	$variantes = array();
	foreach ( is_wp_error( $termes ) ? array() : $termes as $terme ) {
		foreach ( (array) get_term_meta( $terme->term_id, 'bcs_variante' ) as $cle ) {
			$variantes[ (string) $cle ] = $terme->name;
		}
	}
	return $variantes;
}

/**
 * Identifiant du joueur portant ce nom, créé au besoin dans la liste des joueurs.
 *
 * @param string      $nom  Nom saisi.
 * @param string|null $club Club saisi : null pour ne pas y toucher, vide pour le club par défaut à la création.
 * @return int 0 si le nom est vide.
 */
function bcs_core_joueur( string $nom, ?string $club = null ): int {
	$nom = bcs_core_nom_propre( bcs_core_texte( $nom ) );
	if ( '' === $nom ) {
		return 0;
	}
	$club    = null === $club ? null : bcs_core_texte( $club );
	$terme   = bcs_core_trouver_joueur( $nom );
	if ( $terme ) {
		if ( $club && get_term_meta( $terme->term_id, 'bcs_club', true ) !== $club ) {
			update_term_meta( $terme->term_id, 'bcs_club', $club );
		}
		return (int) $terme->term_id;
	}
	$cree = wp_insert_term( $nom, 'bcs_joueur', array( 'slug' => bcs_core_cle_joueur( $nom ) ) );
	if ( is_wp_error( $cree ) ) {
		$existant = $cree->get_error_data( 'term_exists' );
		return $existant ? (int) $existant : 0;
	}
	$id = (int) $cree['term_id'];
	update_term_meta( $id, 'bcs_club', $club ? $club : bcs_core_club_defaut() );
	$feminin = bcs_core_prenom_feminin( $nom );
	if ( $feminin ) {
		update_term_meta( $id, 'bcs_feminin', true );
	}
	return $id;
}

/**
 * Vrai si le prénom est d'usage féminin (pour accorder « championne » sans rien demander).
 * La fiche du joueur permet de corriger.
 *
 * @param string $nom Prénom et nom.
 */
function bcs_core_prenom_feminin( string $nom ): bool {
	$prenom = strtolower( remove_accents( strtok( $nom, ' ' ) ) );
	return in_array( $prenom, array( 'alice', 'amandine', 'andree', 'anne', 'annie', 'anne-marie', 'aurelie', 'brigitte', 'camille', 'carole', 'caroline', 'catherine', 'celine', 'chantal', 'chloe', 'christiane', 'christine', 'claudine', 'colette', 'corinne', 'daniele', 'denise', 'elisabeth', 'emilie', 'emma', 'evelyne', 'florence', 'francine', 'francoise', 'ginette', 'helene', 'isabelle', 'jacqueline', 'jeanne', 'jeannine', 'josiane', 'julie', 'karine', 'laetitia', 'laure', 'lea', 'louise', 'lucie', 'marie', 'marie-claude', 'marie-france', 'martine', 'michele', 'mireille', 'monique', 'nadine', 'nathalie', 'nicole', 'pascale', 'rose', 'sandrine', 'sarah', 'sophie', 'sylviane', 'sylvie', 'valerie', 'virginie' ), true );
}

/**
 * Donne à chaque ligne l'identifiant de son joueur (créé au besoin) et le nom tel qu'il est écrit
 * dans la liste des joueurs.
 *
 * @param array  $lignes Lignes saisies.
 * @param string $champ  Champ du nom.
 * @param string $id     Champ de l'identifiant.
 * @return array
 */
function bcs_core_relier_joueurs( array $lignes, string $champ = 'nom', string $id = 'joueur' ): array {
	foreach ( $lignes as $k => $ligne ) {
		if ( ! is_array( $ligne ) ) {
			continue;
		}
		$nom = bcs_core_texte( $ligne[ $champ ] ?? '' );
		if ( '' === $nom ) {
			$lignes[ $k ][ $id ] = 0;
			continue;
		}
		$club                   = 'vainqueur_nom' === $champ ? bcs_core_texte( $ligne['vainqueur_club'] ?? '' ) : null;
		$joueur                 = bcs_core_joueur( $nom, '' === $club ? null : $club );
		$lignes[ $k ][ $id ]    = $joueur;
		$terme                  = $joueur ? get_term( $joueur, 'bcs_joueur' ) : null;
		$lignes[ $k ][ $champ ] = $terme instanceof WP_Term ? $terme->name : $nom;
	}
	return $lignes;
}

/**
 * Joueurs du club, pour reconnaître leurs noms dans un texte : clé du nom (bcs_core_cle_nom) => nom de la liste.
 * Les variantes d'écriture connues (« Pascal Ipolitto ») mènent au même nom.
 *
 * @return array<string, string>
 */
function bcs_core_joueurs_du_club(): array {
	$club = array();
	foreach ( bcs_core_tous_les_joueurs() as $id => $j ) {
		if ( bcs_core_club_defaut() !== $j['club'] ) {
			continue;
		}
		$club[ bcs_core_cle_nom( $j['nom'] ) ] = $j['nom'];
		foreach ( (array) get_term_meta( $id, 'bcs_variante' ) as $variante ) {
			$club[ bcs_core_cle_nom( (string) $variante ) ] = $j['nom'];
		}
	}
	return $club;
}

/**
 * Tous les joueurs, avec leur club : pour les suggestions et le module JavaScript.
 *
 * @return array<int, array{nom: string, club: string}> Indexé par identifiant.
 */
function bcs_core_tous_les_joueurs(): array {
	$termes = get_terms(
		array(
			'taxonomy'   => 'bcs_joueur',
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	);
	$joueurs = array();
	foreach ( is_wp_error( $termes ) ? array() : $termes as $terme ) {
		$club                         = (string) get_term_meta( $terme->term_id, 'bcs_club', true );
		$joueurs[ $terme->term_id ] = array(
			'nom'  => $terme->name,
			'club' => '' === $club ? bcs_core_club_defaut() : $club,
		);
	}
	return $joueurs;
}

/**
 * Effectif d'une équipe : [ { joueur, nom, mode } ].
 *
 * @param int $equipe Équipe.
 * @return array<int, array{joueur: int, nom: string, mode: int}>
 */
function bcs_core_effectif( int $equipe ): array {
	$effectif = array();
	foreach ( bcs_core_nettoyer_effectif( get_term_meta( $equipe, 'bcs_effectif', true ) ) as $ligne ) {
		$terme = get_term( $ligne['joueur'], 'bcs_joueur' );
		if ( $terme instanceof WP_Term ) {
			$effectif[] = array(
				'joueur' => $ligne['joueur'],
				'nom'    => $terme->name,
				'mode'   => $ligne['mode'],
			);
		}
	}
	return $effectif;
}

/**
 * Effectif d'une équipe qui n'en a pas de renseigné : les joueurs de ses derniers résultats, les plus présents
 * d'abord, avec le mode de jeu qu'ils y ont joué en dernier.
 *
 * @param int $equipe Équipe.
 * @param int $nombre Nombre de résultats lus.
 * @return array<int, array{joueur: int, nom: string, mode: int}>
 */
function bcs_core_effectif_recent( int $equipe, int $nombre = 6 ): array {
	$resultats = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => 'publish',
			'posts_per_page' => $nombre,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'bcs_equipe',
					'terms'    => $equipe,
				),
			),
		)
	);
	$joueurs   = array();
	foreach ( $resultats as $id ) {
		foreach ( (array) get_post_meta( $id, 'bcs_joueurs_equipe', true ) as $ligne ) {
			$terme = is_array( $ligne ) && ! empty( $ligne['joueur'] ) ? get_term( (int) $ligne['joueur'], 'bcs_joueur' ) : null;
			if ( ! $terme instanceof WP_Term ) {
				continue;
			}
			if ( ! isset( $joueurs[ $terme->term_id ] ) ) {
				$joueurs[ $terme->term_id ] = array(
					'joueur' => $terme->term_id,
					'nom'    => $terme->name,
					'mode'   => (int) ( $ligne['mode'] ?? 0 ),
					'fois'   => 0,
				);
			}
			++$joueurs[ $terme->term_id ]['fois'];
		}
	}
	uasort( $joueurs, fn( $a, $b ) => $b['fois'] <=> $a['fois'] );
	return array_values(
		array_map(
			fn( $j ) => array(
				'joueur' => $j['joueur'],
				'nom'    => $j['nom'],
				'mode'   => $j['mode'],
			),
			$joueurs
		)
	);
}

/**
 * Effectifs de toutes les équipes, pour la case « Qui a joué ? » du formulaire Résultat
 * (à défaut d'effectif renseigné : les joueurs des derniers résultats de l'équipe).
 *
 * @return array<int, array> Équipe => effectif.
 */
function bcs_core_effectifs(): array {
	$effectifs = array();
	$equipes   = get_terms(
		array(
			'taxonomy'   => 'bcs_equipe',
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	foreach ( is_wp_error( $equipes ) ? array() : $equipes as $equipe ) {
		$effectif = bcs_core_effectif( (int) $equipe );
		if ( ! $effectif ) {
			$effectif = bcs_core_effectif_recent( (int) $equipe );
		}
		if ( $effectif ) {
			$effectifs[ (int) $equipe ] = $effectif;
		}
	}
	return $effectifs;
}

/*
 * ---------------------------------------------------------------------------
 * Écrans de la liste des joueurs : club et accord au féminin.
 * ---------------------------------------------------------------------------
 */

/**
 * Champs de la fiche d'un joueur, à l'ajout.
 */
function bcs_core_champs_ajout_joueur(): void {
	wp_nonce_field( 'bcs_core_joueur', 'bcs_core_jeton_terme' );
	echo '<div class="form-field"><label for="bcs-club">' . esc_html__( 'Club', 'bcs-core' ) . '</label>';
	echo '<input type="text" id="bcs-club" name="bcs_club" value="' . esc_attr( bcs_core_club_defaut() ) . '" list="bcs-clubs">';
	bcs_core_liste_clubs();
	echo '<p>' . esc_html__( 'Le Billard Club Sottevillais par défaut. Changez-le pour un joueur d’un autre club.', 'bcs-core' ) . '</p></div>';
	echo '<div class="form-field"><label><input type="checkbox" name="bcs_feminin" value="1"> ' . esc_html__( 'Joueuse (accorde « championne », « qualifiée »)', 'bcs-core' ) . '</label></div>';
}
add_action( 'bcs_joueur_add_form_fields', 'bcs_core_champs_ajout_joueur' );

/**
 * Champs de la fiche d'un joueur, à la modification.
 *
 * @param WP_Term $terme Joueur.
 */
function bcs_core_champs_modif_joueur( WP_Term $terme ): void {
	$club = (string) get_term_meta( $terme->term_id, 'bcs_club', true );
	wp_nonce_field( 'bcs_core_joueur', 'bcs_core_jeton_terme' );
	echo '<tr class="form-field"><th scope="row"><label for="bcs-club">' . esc_html__( 'Club', 'bcs-core' ) . '</label></th><td>';
	echo '<input type="text" id="bcs-club" name="bcs_club" value="' . esc_attr( '' === $club ? bcs_core_club_defaut() : $club ) . '" list="bcs-clubs">';
	bcs_core_liste_clubs();
	echo '</td></tr>';
	echo '<tr class="form-field"><th scope="row">' . esc_html__( 'Accord', 'bcs-core' ) . '</th><td>';
	echo '<label><input type="checkbox" name="bcs_feminin" value="1"' . checked( (bool) get_term_meta( $terme->term_id, 'bcs_feminin', true ), true, false ) . '> ' . esc_html__( 'Joueuse (accorde « championne », « qualifiée »)', 'bcs-core' ) . '</label></td></tr>';
}
add_action( 'bcs_joueur_edit_form_fields', 'bcs_core_champs_modif_joueur' );

/**
 * Liste des clubs proposés pendant la frappe.
 */
function bcs_core_liste_clubs(): void {
	$clubs = bcs_core_clubs_connus();
	foreach ( bcs_core_tous_les_joueurs() as $joueur ) {
		$clubs[] = $joueur['club'];
	}
	$clubs = array_values( array_unique( $clubs ) );
	echo '<datalist id="bcs-clubs">';
	foreach ( $clubs as $club ) {
		echo '<option value="' . esc_attr( $club ) . '"></option>';
	}
	echo '</datalist>';
}

/**
 * Enregistre le club et l'accord d'un joueur.
 *
 * @param int $term_id Joueur.
 */
function bcs_core_enregistrer_joueur( int $term_id ): void {
	$jeton = isset( $_POST['bcs_core_jeton_terme'] ) ? sanitize_text_field( wp_unslash( $_POST['bcs_core_jeton_terme'] ) ) : '';
	if ( ! $jeton || ! wp_verify_nonce( $jeton, 'bcs_core_joueur' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$club = isset( $_POST['bcs_club'] ) ? bcs_core_texte( wp_unslash( $_POST['bcs_club'] ) ) : '';
	update_term_meta( $term_id, 'bcs_club', '' === $club ? bcs_core_club_defaut() : $club );
	update_term_meta( $term_id, 'bcs_feminin', ! empty( $_POST['bcs_feminin'] ) );
	// Un joueur ajouté ou corrigé à la main n'est plus « importé » : l'annulation de l'import le garde.
	delete_term_meta( $term_id, 'bcs_import' );
}
add_action( 'created_bcs_joueur', 'bcs_core_enregistrer_joueur' );
add_action( 'edited_bcs_joueur', 'bcs_core_enregistrer_joueur' );

/**
 * Colonne « Club » de la liste des joueurs (à la place de la description et du slug).
 *
 * @param array $colonnes Colonnes.
 * @return array
 */
function bcs_core_colonnes_joueurs( array $colonnes ): array {
	unset( $colonnes['description'], $colonnes['slug'] );
	$colonnes['posts'] = __( 'Citations', 'bcs-core' );
	return array_slice( $colonnes, 0, 2, true ) + array( 'bcs_club' => __( 'Club', 'bcs-core' ) ) + array_slice( $colonnes, 2, null, true );
}
add_filter( 'manage_edit-bcs_joueur_columns', 'bcs_core_colonnes_joueurs' );

/**
 * Contenu de la colonne « Club ».
 *
 * @param string $contenu Contenu.
 * @param string $colonne Colonne.
 * @param int    $term_id Joueur.
 */
function bcs_core_colonne_joueur( string $contenu, string $colonne, int $term_id ): string {
	if ( 'bcs_club' !== $colonne ) {
		return $contenu;
	}
	$club = (string) get_term_meta( $term_id, 'bcs_club', true );
	return esc_html( '' === $club ? bcs_core_club_defaut() : $club );
}
add_filter( 'manage_bcs_joueur_custom_column', 'bcs_core_colonne_joueur', 10, 3 );

/*
 * ---------------------------------------------------------------------------
 * Effectif d'une équipe (écran de modification de l'équipe).
 * ---------------------------------------------------------------------------
 */

/**
 * Ligne de l'effectif : joueur et mode de jeu habituel.
 *
 * @param string $i     Index.
 * @param array  $ligne Ligne { nom, mode }.
 */
function bcs_core_ligne_effectif( string $i, array $ligne ): void {
	$n = 'bcs_effectif[' . $i . ']';
	echo '<div class="bcs-ligne bcs-ligne--effectif">';
	bcs_core_champ(
		array(
			'id'        => 'bcs-effectif-' . $i . '-nom',
			'nom'       => $n . '[nom]',
			'libelle'   => __( 'Joueur', 'bcs-core' ),
			'valeur'    => $ligne['nom'] ?? '',
			'liste'     => 'bcs-noms',
			'classe'    => 'bcs-champ--large',
			'attributs' => array( 'data-bcs-joueur' => '' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-effectif-' . $i . '-mode',
			'nom'     => $n . '[mode]',
			'libelle' => __( 'Mode de jeu habituel', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => ! empty( $ligne['mode'] ) ? $ligne['mode'] : '',
			'options' => bcs_core_options_termes( 'bcs_discipline', '—' ),
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce joueur de l’effectif', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Bloc « Effectif » de l'écran d'une équipe.
 *
 * @param WP_Term $terme Équipe.
 */
function bcs_core_champs_effectif( WP_Term $terme ): void {
	wp_nonce_field( 'bcs_core_effectif', 'bcs_core_jeton_effectif' );
	echo '<tr class="form-field"><th scope="row">' . esc_html__( 'Effectif', 'bcs-core' ) . '</th><td>';
	echo '<div' . bcs_core_attributs_formulaire( 'effectif' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
	bcs_core_listes_suggestions();
	echo '<p class="bcs-aide">' . esc_html__( 'Les joueurs de l’équipe cette saison, remplaçants compris. À la saisie d’un résultat, il suffira de cocher ceux qui ont joué ; leur mode de jeu sera pré-rempli, et reste modifiable.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'effectif', bcs_core_effectif( (int) $terme->term_id ), 'bcs_core_ligne_effectif', __( '+ Ajouter un joueur', 'bcs-core' ), true );
	echo '</div></td></tr>';
}
add_action( 'bcs_equipe_edit_form_fields', 'bcs_core_champs_effectif' );

/**
 * Enregistre l'effectif d'une équipe (les joueurs nouveaux rejoignent la liste des joueurs, club BCS).
 *
 * @param int $term_id Équipe.
 */
function bcs_core_enregistrer_effectif( int $term_id ): void {
	$jeton = isset( $_POST['bcs_core_jeton_effectif'] ) ? sanitize_text_field( wp_unslash( $_POST['bcs_core_jeton_effectif'] ) ) : '';
	if ( ! $jeton || ! wp_verify_nonce( $jeton, 'bcs_core_effectif' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$lignes = isset( $_POST['bcs_effectif'] ) && is_array( $_POST['bcs_effectif'] ) ? (array) wp_unslash( $_POST['bcs_effectif'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé ligne à ligne.
	$lignes = bcs_core_relier_joueurs( array_values( array_filter( $lignes, 'is_array' ) ) );
	$vus    = array();
	$propre = array();
	foreach ( bcs_core_nettoyer_effectif( $lignes ) as $ligne ) {
		if ( isset( $vus[ $ligne['joueur'] ] ) ) {
			continue;
		}
		$vus[ $ligne['joueur'] ] = true;
		$ligne['mode']           = bcs_core_terme_envoye( $ligne['mode'], 'bcs_discipline' );
		$propre[]                = $ligne;
	}
	update_term_meta( $term_id, 'bcs_effectif', $propre );
}
add_action( 'edited_bcs_equipe', 'bcs_core_enregistrer_effectif' );
