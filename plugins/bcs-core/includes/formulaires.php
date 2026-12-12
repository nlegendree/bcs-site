<?php
/**
 * Formulaires de saisie des résultats et des dates d'agenda (écran d'édition classique, sans éditeur de blocs).
 *
 * Pensés pour le téléphone autant que pour l'ordinateur : une colonne, grands champs, clavier numérique pour
 * les nombres, appareil photo pour les feuilles de match. Tout fonctionne sans JavaScript ; le module
 * assets/formulaire.js ajoute le titre en direct, l'ajout de lignes, la médiathèque et le total des matchs.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valeurs proposées pendant la frappe : joueurs du BCS, tous les joueurs (avec leur club), clubs,
 * lieux et adversaires déjà saisis.
 *
 * @return array{noms: string[], joueurs: array<string, string>, clubs: string[], lieux: string[], adversaires: string[]}
 */
function bcs_core_suggestions(): array {
	$suggestions = get_transient( 'bcs_core_suggestions' );
	if ( is_array( $suggestions ) && isset( $suggestions['variantes'] ) ) {
		return $suggestions;
	}

	$ids = get_posts(
		array(
			'post_type'      => array( 'bcs_resultat', 'bcs_agenda' ),
			'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	update_meta_cache( 'post', $ids );

	$lieux       = array();
	$adversaires = array();
	foreach ( $ids as $id ) {
		$lieux[]       = (string) get_post_meta( $id, 'bcs_lieu', true );
		$adversaires[] = (string) get_post_meta( $id, 'bcs_adversaire', true );
		foreach ( array( 'bcs_feuilles', 'bcs_poules' ) as $cle ) {
			foreach ( (array) get_post_meta( $id, $cle, true ) as $ligne ) {
				$lieux[] = is_array( $ligne ) ? (string) ( $ligne['lieu'] ?? '' ) : '';
			}
		}
	}

	$noms    = array();
	$joueurs = array();
	$clubs   = bcs_core_clubs_connus();
	foreach ( bcs_core_tous_les_joueurs() as $joueur ) {
		$joueurs[ $joueur['nom'] ] = $joueur['club'];
		$clubs[]                   = $joueur['club'];
		if ( bcs_core_club_defaut() === $joueur['club'] ) {
			$noms[] = $joueur['nom'];
		}
	}

	$trier       = static function ( array $valeurs ): array {
		$valeurs = array_values( array_unique( array_filter( array_map( 'trim', $valeurs ) ) ) );
		natcasesort( $valeurs );
		return array_values( $valeurs );
	};
	$suggestions = array(
		'noms'        => $trier( $noms ),
		'joueurs'     => $joueurs,
		'variantes'   => bcs_core_variantes_joueurs(),
		'clubs'       => array_values( array_unique( $clubs ) ),
		'lieux'       => $trier( array_merge( array( 'Sotteville-lès-Rouen' ), bcs_core_lieux(), $lieux ) ),
		'adversaires' => $trier( $adversaires ),
	);
	set_transient( 'bcs_core_suggestions', $suggestions, DAY_IN_SECONDS );
	return $suggestions;
}

/**
 * Les suggestions sont recalculées quand la liste des joueurs change.
 */
function bcs_core_vider_suggestions(): void {
	delete_transient( 'bcs_core_suggestions' );
}
add_action( 'created_bcs_joueur', 'bcs_core_vider_suggestions' );
add_action( 'edited_bcs_joueur', 'bcs_core_vider_suggestions' );
add_action( 'delete_bcs_joueur', 'bcs_core_vider_suggestions' );

/**
 * Valeurs du formulaire Résultat : celles du résultat, sinon celles de la date d'agenda d'origine
 * (« Saisir le résultat »), sinon les choix précédents de l'utilisateur et la date du jour.
 *
 * @param WP_Post $post Résultat.
 * @return array
 */
function bcs_core_valeurs_resultat( WP_Post $post ): array {
	$id = (int) $post->ID;

	if ( 'auto-draft' !== $post->post_status ) {
		return array(
			'type'           => bcs_core_terme( $id, 'bcs_type', 'slug' ) ? bcs_core_terme( $id, 'bcs_type', 'slug' ) : 'individuel',
			'date'           => (string) get_post_meta( $id, 'bcs_date', true ),
			'discipline'     => (int) bcs_core_terme( $id, 'bcs_discipline', 'term_id' ),
			'niveau'         => (int) bcs_core_terme( $id, 'bcs_niveau', 'term_id' ),
			'equipe'         => (int) bcs_core_terme( $id, 'bcs_equipe', 'term_id' ),
			'tour'           => (string) get_post_meta( $id, 'bcs_tour', true ),
			'lieu'           => (string) get_post_meta( $id, 'bcs_lieu', true ),
			'adversaire'     => (string) get_post_meta( $id, 'bcs_adversaire', true ),
			'domicile'       => (bool) get_post_meta( $id, 'bcs_domicile', true ),
			'joueurs'        => (array) get_post_meta( $id, 'bcs_joueurs', true ),
			'matchs'         => (array) get_post_meta( $id, 'bcs_matchs', true ),
			'joueurs_equipe' => (array) get_post_meta( $id, 'bcs_joueurs_equipe', true ),
			'distinction'    => (string) get_post_meta( $id, 'bcs_distinction', true ),
			'classement'     => (int) get_post_meta( $id, 'bcs_classement', true ),
			'feuilles'       => (array) get_post_meta( $id, 'bcs_feuilles', true ),
			'photo'          => (int) get_post_thumbnail_id( $id ),
			'agenda_id'      => (int) get_post_meta( $id, 'bcs_agenda_id', true ),
			'titre'          => $post->post_title,
		);
	}

	$derniers = (array) get_user_meta( get_current_user_id(), 'bcs_core_derniers_choix', true );
	$valeurs  = array(
		'type'           => in_array( $derniers['type'] ?? '', array( 'individuel', 'equipe' ), true ) ? $derniers['type'] : 'individuel',
		'date'           => current_time( 'Y-m-d' ),
		'discipline'     => (int) ( $derniers['discipline'] ?? 0 ),
		'niveau'         => (int) ( $derniers['niveau'] ?? 0 ),
		'equipe'         => (int) ( $derniers['equipe'] ?? 0 ),
		'tour'           => '',
		'lieu'           => '',
		'adversaire'     => '',
		'domicile'       => true,
		'joueurs'        => array(),
		'matchs'         => array(),
		'joueurs_equipe' => array(),
		'distinction'    => '',
		'classement'     => 0,
		'feuilles'       => array(),
		'photo'          => 0,
		'agenda_id'      => 0,
		'titre'          => '',
	);

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple pré-remplissage, rien n'est enregistré.
	$agenda = isset( $_GET['bcs_depuis'] ) ? absint( wp_unslash( $_GET['bcs_depuis'] ) ) : 0;
	if ( $agenda && 'bcs_agenda' === get_post_type( $agenda ) && current_user_can( 'read_post', $agenda ) ) {
		$genre   = (string) bcs_core_terme( $agenda, 'bcs_genre', 'slug' );
		$engages = (array) get_post_meta( $agenda, 'bcs_engages', true );
		$poules  = (array) get_post_meta( $agenda, 'bcs_poules', true );
		// Poules prévues, et à défaut celles des joueurs engagés : une ligne de feuille chacune, sans fichier.
		$connues = array_column( $poules, 'nom' );
		foreach ( array_unique( array_filter( array_column( $engages, 'poule' ) ) ) as $nom ) {
			if ( ! in_array( $nom, $connues, true ) ) {
				$poules[] = array( 'nom' => $nom );
			}
		}
		$valeurs = array_merge(
			$valeurs,
			array(
				'type'       => 'equipe' === $genre ? 'equipe' : 'individuel',
				'date'       => (string) get_post_meta( $agenda, 'bcs_date', true ),
				'discipline' => (int) bcs_core_terme( $agenda, 'bcs_discipline', 'term_id' ),
				'niveau'     => (int) bcs_core_terme( $agenda, 'bcs_niveau', 'term_id' ),
				'equipe'     => (int) bcs_core_terme( $agenda, 'bcs_equipe', 'term_id' ),
				'tour'       => (string) get_post_meta( $agenda, 'bcs_tour', true ),
				'lieu'       => (string) get_post_meta( $agenda, 'bcs_lieu', true ),
				'adversaire' => (string) get_post_meta( $agenda, 'bcs_adversaire', true ),
				'domicile'   => (bool) get_post_meta( $agenda, 'bcs_domicile', true ),
				'joueurs'    => array_map(
					static fn( $e ) => array(
						'nom'       => $e['nom'] ?? '',
						'poule'     => $e['poule'] ?? '',
						'precision' => 'de poule',
					),
					$engages
				),
				'feuilles'   => array_map(
					static fn( $p ) => array(
						'libelle' => $p['nom'] ?? '',
						'lieu'    => $p['lieu'] ?? '',
						'joueurs' => $p['joueurs'] ?? 0,
					),
					$poules ? $poules : array( array() )
				),
				'agenda_id'  => $agenda,
			)
		);
	}

	return $valeurs;
}

/**
 * Valeurs du formulaire Agenda.
 *
 * @param WP_Post $post Date d'agenda.
 * @return array
 */
function bcs_core_valeurs_agenda( WP_Post $post ): array {
	$id = (int) $post->ID;
	if ( 'auto-draft' === $post->post_status ) {
		$derniers  = (array) get_user_meta( get_current_user_id(), 'bcs_core_derniers_choix', true );
		$animateur = (string) get_user_meta( get_current_user_id(), 'bcs_core_animateur', true );
		return array(
			'type'            => 'individuel',
			'date'            => '',
			'heure'           => '',
			'discipline'      => (int) ( $derniers['discipline'] ?? 0 ),
			'niveau'          => (int) ( $derniers['niveau'] ?? 0 ),
			'equipe'          => (int) ( $derniers['equipe'] ?? 0 ),
			'tour'            => '',
			'lieu'            => '',
			'adversaire'      => '',
			'domicile'        => true,
			'poules'          => array(),
			'engages'         => array(),
			'groupes'         => array(
				array( 'groupe' => 'debutants' ),
				array( 'groupe' => 'inities' ),
			),
			'animateur'       => '' === $animateur ? 'Hervé' : $animateur,
			'modele_cr'       => '',
			'jeu'             => '',
			'seance'          => '',
			'note'            => '',
			'resultat_id'     => 0,
			'compte_rendu_id' => 0,
			'titre'           => '',
		);
	}
	$genre = (string) bcs_core_terme( $id, 'bcs_genre', 'slug' );
	return array(
		'type'            => $genre ? $genre : 'individuel',
		'date'            => (string) get_post_meta( $id, 'bcs_date', true ),
		'heure'           => (string) get_post_meta( $id, 'bcs_heure', true ),
		'discipline'      => (int) bcs_core_terme( $id, 'bcs_discipline', 'term_id' ),
		'niveau'          => (int) bcs_core_terme( $id, 'bcs_niveau', 'term_id' ),
		'equipe'          => (int) bcs_core_terme( $id, 'bcs_equipe', 'term_id' ),
		'tour'            => (string) get_post_meta( $id, 'bcs_tour', true ),
		'lieu'            => (string) get_post_meta( $id, 'bcs_lieu', true ),
		'adversaire'      => (string) get_post_meta( $id, 'bcs_adversaire', true ),
		'domicile'        => (bool) get_post_meta( $id, 'bcs_domicile', true ),
		'poules'          => (array) get_post_meta( $id, 'bcs_poules', true ),
		'engages'         => (array) get_post_meta( $id, 'bcs_engages', true ),
		'groupes'         => (array) get_post_meta( $id, 'bcs_groupes', true ),
		'animateur'       => (string) get_post_meta( $id, 'bcs_animateur', true ),
		'modele_cr'       => bcs_core_modele_cr( get_post_meta( $id, 'bcs_modele_cr', true ) ),
		'jeu'             => (string) get_post_meta( $id, 'bcs_jeu', true ),
		'seance'          => (string) get_post_meta( $id, 'bcs_seance', true ),
		'note'            => (string) get_post_meta( $id, 'bcs_note', true ),
		'resultat_id'     => (int) get_post_meta( $id, 'bcs_resultat_id', true ),
		'compte_rendu_id' => (int) get_post_meta( $id, 'bcs_compte_rendu_id', true ),
		'titre'           => $post->post_title,
	);
}

/**
 * Affiche un champ avec son étiquette.
 *
 * @param array $c id, nom, libelle, type (text, date, number, decimal, select, case), valeur, options (select),
 *                 liste (datalist), classe, aide, attributs, modifier (partie de l'écran Listes où la liste
 *                 proposée se modifie : tours, lieux).
 */
function bcs_core_champ( array $c ): void {
	$c = array_merge(
		array(
			'type'      => 'text',
			'valeur'    => '',
			'classe'    => '',
			'aide'      => '',
			'liste'     => '',
			'options'   => array(),
			'attributs' => array(),
			'modifier'  => '',
		),
		$c
	);
	$attributs = $c['attributs'];
	if ( 'number' === $c['type'] ) {
		$attributs += array(
			'min'       => '0',
			'step'      => '1',
			'inputmode' => 'numeric',
		);
	}
	if ( 'decimal' === $c['type'] ) {
		$attributs += array(
			'inputmode' => 'decimal',
			'pattern'   => '[0-9]+([,.][0-9]+)?',
		);
		$c['type']  = 'text';
	}
	if ( $c['liste'] ) {
		$attributs['list']         = $c['liste'];
		$attributs['autocomplete'] = 'off';
	}
	if ( $c['aide'] || $c['modifier'] ) {
		$attributs['aria-describedby'] = $c['id'] . '-aide';
	}
	$html_attributs = '';
	foreach ( $attributs as $nom => $valeur ) {
		$html_attributs .= ' ' . esc_attr( $nom ) . '="' . esc_attr( (string) $valeur ) . '"';
	}

	if ( 'case' === $c['type'] ) {
		echo '<p class="bcs-champ bcs-champ--case ' . esc_attr( $c['classe'] ) . '">';
		echo '<label class="bcs-case" for="' . esc_attr( $c['id'] ) . '"><input type="checkbox" id="' . esc_attr( $c['id'] ) . '" name="' . esc_attr( $c['nom'] ) . '" value="1"' . checked( ! empty( $c['valeur'] ), true, false ) . $html_attributs . '> ' . esc_html( $c['libelle'] ) . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés plus haut.
		if ( $c['aide'] ) {
			echo '<span class="bcs-aide" id="' . esc_attr( $c['id'] ) . '-aide">' . esc_html( $c['aide'] ) . '</span>';
		}
		echo '</p>';
		return;
	}

	// Libellé, aide, puis champ : les champs d'une même ligne s'alignent par le bas, même si un libellé
	// ou une aide tient sur deux lignes.
	echo '<p class="bcs-champ ' . esc_attr( $c['classe'] ) . '">';
	echo '<label for="' . esc_attr( $c['id'] ) . '">' . esc_html( $c['libelle'] ) . '</label>';
	$modifier = $c['modifier'] && function_exists( 'bcs_core_url_listes' ) && current_user_can( bcs_core_droit_listes() );
	if ( $c['aide'] || $modifier ) {
		echo '<span class="bcs-aide" id="' . esc_attr( $c['id'] ) . '-aide">' . esc_html( $c['aide'] );
		if ( $modifier ) {
			echo ( $c['aide'] ? ' ' : '' ) . '<a href="' . esc_url( bcs_core_url_listes( $c['modifier'] ) ) . '">' . esc_html__( 'Modifier la liste', 'bcs-core' ) . '</a>';
		}
		echo '</span>';
	}
	if ( 'select' === $c['type'] ) {
		echo '<select id="' . esc_attr( $c['id'] ) . '" name="' . esc_attr( $c['nom'] ) . '"' . $html_attributs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés plus haut.
		foreach ( $c['options'] as $valeur => $libelle ) {
			echo '<option value="' . esc_attr( (string) $valeur ) . '"' . selected( (string) $c['valeur'], (string) $valeur, false ) . '>' . esc_html( $libelle ) . '</option>';
		}
		echo '</select>';
	} else {
		echo '<input type="' . esc_attr( $c['type'] ) . '" id="' . esc_attr( $c['id'] ) . '" name="' . esc_attr( $c['nom'] ) . '" value="' . esc_attr( (string) $c['valeur'] ) . '"' . $html_attributs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés plus haut.
	}
	echo '</p>';
}

/**
 * Options d'une liste de termes : ID => nom, avec un premier choix vide.
 *
 * @param string $taxonomie Taxonomie.
 * @param string $vide      Libellé du choix vide.
 * @return array<int|string, string>
 */
function bcs_core_options_termes( string $taxonomie, string $vide ): array {
	$termes = get_terms(
		array(
			'taxonomy'   => $taxonomie,
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	$options = array( '' => $vide );
	foreach ( is_wp_error( $termes ) ? array() : $termes as $terme ) {
		$options[ $terme->term_id ] = $terme->name;
	}
	return $options;
}

/**
 * Liste des équipes, groupées par championnat, avec « Autre équipe… » pour en créer une à la volée.
 *
 * @param string $prefixe Préfixe des identifiants (resultat ou agenda).
 * @param int    $choisie Équipe choisie.
 */
function bcs_core_champ_equipe( string $prefixe, int $choisie ): void {
	$familles = get_terms(
		array(
			'taxonomy'   => 'bcs_equipe',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'term_id',
		)
	);
	$familles = is_wp_error( $familles ) ? array() : $familles;
	$creer    = current_user_can( get_taxonomy( 'bcs_equipe' )->cap->edit_terms );
	$id       = 'bcs-' . $prefixe . '-equipe';

	echo '<p class="bcs-champ bcs-pour-equipe">';
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html__( 'Équipe', 'bcs-core' ) . '</label>';
	echo '<select id="' . esc_attr( $id ) . '" name="bcs[equipe]" data-bcs-equipe>';
	echo '<option value="">' . esc_html__( 'Choisir l’équipe', 'bcs-core' ) . '</option>';
	foreach ( $familles as $famille ) {
		$equipes = get_terms(
			array(
				'taxonomy'   => 'bcs_equipe',
				'hide_empty' => false,
				'parent'     => $famille->term_id,
				'orderby'    => 'term_id',
			)
		);
		if ( is_wp_error( $equipes ) || ! $equipes ) {
			echo '<option value="' . esc_attr( (string) $famille->term_id ) . '"' . selected( $choisie, $famille->term_id, false ) . '>' . esc_html( $famille->name ) . '</option>';
			continue;
		}
		echo '<optgroup label="' . esc_attr( $famille->name ) . '">';
		foreach ( $equipes as $equipe ) {
			echo '<option value="' . esc_attr( (string) $equipe->term_id ) . '" data-libelle="' . esc_attr( bcs_core_libelle_equipe( $equipe ) ) . '"' . selected( $choisie, $equipe->term_id, false ) . '>' . esc_html( $equipe->name ) . '</option>';
		}
		echo '</optgroup>';
	}
	if ( $creer ) {
		echo '<option value="__nouvelle">' . esc_html__( 'Autre équipe…', 'bcs-core' ) . '</option>';
	}
	echo '</select></p>';

	if ( ! $creer ) {
		return;
	}
	echo '<div class="bcs-nouvelle-equipe bcs-pour-equipe">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-' . $prefixe . '-nouvelle-equipe',
			'nom'     => 'bcs[nouvelle_equipe]',
			'libelle' => __( 'Nom de la nouvelle équipe', 'bcs-core' ),
			'aide'    => __( 'Par exemple « 3 Bandes D3 ». Elle sera proposée dans la liste la prochaine fois.', 'bcs-core' ),
		)
	);
	$options = array();
	foreach ( $familles as $famille ) {
		$options[ $famille->term_id ] = $famille->name;
	}
	bcs_core_champ(
		array(
			'id'      => 'bcs-' . $prefixe . '-famille',
			'nom'     => 'bcs[famille]',
			'libelle' => __( 'Championnat', 'bcs-core' ),
			'aide'    => __( 'Le championnat ou la coupe de cette rencontre.', 'bcs-core' ),
			'type'    => 'select',
			'options' => $options,
		)
	);
	echo '</div>';
}

/**
 * Boutons radio en gros pavés (type de résultat, genre de date).
 *
 * @param string                $legende Légende.
 * @param array<string, string> $choix   Valeur => libellé.
 * @param string                $valeur  Valeur choisie.
 */
function bcs_core_choix( string $legende, array $choix, string $valeur ): void {
	echo '<fieldset class="bcs-bloc bcs-choix" data-bcs-choix><legend>' . esc_html( $legende ) . '</legend><div class="bcs-choix__options">';
	foreach ( $choix as $cle => $libelle ) {
		echo '<label class="bcs-choix__option"><input type="radio" name="bcs[type]" value="' . esc_attr( $cle ) . '"' . checked( $valeur, $cle, false ) . '> <span>' . esc_html( $libelle ) . '</span></label>';
	}
	echo '</div></fieldset>';
}

/**
 * Listes de suggestions (joueurs, clubs, lieux, adversaires, libellés de feuilles).
 */
function bcs_core_listes_suggestions(): void {
	$suggestions = bcs_core_suggestions();
	$listes      = array(
		'bcs-noms'        => array_fill_keys( $suggestions['noms'], '' ),
		'bcs-joueurs'     => $suggestions['joueurs'],
		'bcs-clubs'       => array_fill_keys( $suggestions['clubs'], '' ),
		'bcs-lieux'       => array_fill_keys( $suggestions['lieux'], '' ),
		'bcs-adversaires' => array_fill_keys( $suggestions['adversaires'], '' ),
		'bcs-libelles'    => array_fill_keys( array( 'Poule A', 'Poule B', 'Poule C', 'Poule D', 'Finale', 'Match aller', 'Match retour' ), '' ),
		'bcs-matchs'      => array_fill_keys( array( 'Aller', 'Retour' ), '' ),
		'bcs-poules'      => array_fill_keys( array( 'Poule A', 'Poule B', 'Poule C', 'Poule D', 'Poule E' ), '' ),
	);
	foreach ( $listes as $id => $valeurs ) {
		echo '<datalist id="' . esc_attr( $id ) . '">';
		foreach ( $valeurs as $valeur => $precision ) {
			echo '<option value="' . esc_attr( (string) $valeur ) . '"' . ( '' !== $precision ? ' label="' . esc_attr( $precision ) . '"' : '' ) . '></option>';
		}
		echo '</datalist>';
	}
}

/**
 * Bloc de lignes répétables : lignes existantes, une ligne vide pour saisir (même sans JavaScript),
 * et le modèle utilisé par le bouton « + ».
 *
 * @param string   $cle      Clé des lignes (joueurs, matchs…).
 * @param array    $lignes   Lignes existantes.
 * @param callable $afficher Fonction qui affiche une ligne : ( string $index, array $ligne ).
 * @param string   $ajouter  Libellé du bouton d'ajout.
 * @param bool     $vide     Ajouter une ligne vide à la fin.
 */
function bcs_core_lignes( string $cle, array $lignes, callable $afficher, string $ajouter, bool $vide = true ): void {
	echo '<div class="bcs-lignes" data-bcs-lignes="' . esc_attr( $cle ) . '">';
	$index = 0;
	foreach ( $lignes as $ligne ) {
		$afficher( (string) $index++, (array) $ligne );
	}
	if ( $vide || ! $lignes ) {
		$afficher( (string) $index, array() );
	} else {
		// Ligne vide pour compléter sans JavaScript ; le module la retire et propose le bouton « + ».
		echo '<div class="bcs-sans-js">';
		$afficher( (string) $index, array() );
		echo '</div>';
	}
	echo '</div>';
	echo '<template data-bcs-modele="' . esc_attr( $cle ) . '">';
	$afficher( '__i__', array() );
	echo '</template>';
	echo '<button type="button" class="button bcs-ajouter bcs-js" data-bcs-ajouter="' . esc_attr( $cle ) . '">' . esc_html( $ajouter ) . '</button>';
}

/**
 * Bouton qui retire une ligne (avec JavaScript ; sans, il suffit de vider la ligne).
 *
 * @param string $libelle Texte lu par les lecteurs d'écran.
 */
function bcs_core_bouton_retirer( string $libelle ): void {
	echo '<button type="button" class="bcs-retirer bcs-js" data-bcs-retirer aria-label="' . esc_attr( $libelle ) . '"><span aria-hidden="true">×</span></button>';
}

/**
 * Champs facultatifs « Plus de chiffres » : moyenne générale (MG), moyenne particulière (MP),
 * meilleure série (MS), et points pour un résultat individuel. Ouverts d'office s'ils sont remplis.
 *
 * @param string $n      Préfixe des noms.
 * @param string $p      Préfixe des identifiants.
 * @param array  $j      Ligne.
 * @param bool   $points Proposer aussi les points.
 */
function bcs_core_plus_de_chiffres( string $n, string $p, array $j, bool $points ): void {
	$ouvert = ! empty( $j['mg'] ) || ! empty( $j['mp'] ) || ! empty( $j['serie'] ) || ! empty( $j['points'] );
	echo '<details class="bcs-plus"' . ( $ouvert ? ' open' : '' ) . '><summary>' . esc_html__( 'Plus de chiffres : moyennes, série (facultatif)', 'bcs-core' ) . '</summary><div class="bcs-plus__champs">';
	foreach ( array(
		'mg' => __( 'MG (moyenne générale)', 'bcs-core' ),
		'mp' => __( 'MP (moyenne particulière)', 'bcs-core' ),
	) as $cle => $libelle ) {
		bcs_core_champ(
			array(
				'id'        => $p . '-' . $cle,
				'nom'       => $n . '[' . $cle . ']',
				'libelle'   => $libelle,
				'type'      => 'decimal',
				'valeur'    => bcs_core_moyenne_saisie( $j[ $cle ] ?? 0 ),
				'attributs' => array( 'placeholder' => __( 'ex. 1,843', 'bcs-core' ) ),
				'classe'    => 'bcs-champ--court',
			)
		);
	}
	bcs_core_champ(
		array(
			'id'      => $p . '-serie',
			'nom'     => $n . '[serie]',
			'libelle' => __( 'MS (meilleure série)', 'bcs-core' ),
			'aide'    => __( 'Le plus grand nombre de points marqués d’affilée.', 'bcs-core' ),
			'type'    => 'number',
			'valeur'  => ! empty( $j['serie'] ) ? $j['serie'] : '',
			'classe'  => 'bcs-champ--court',
		)
	);
	if ( $points ) {
		bcs_core_champ(
			array(
				'id'      => $p . '-points',
				'nom'     => $n . '[points]',
				'libelle' => __( 'Points', 'bcs-core' ),
				'type'    => 'number',
				'valeur'  => ! empty( $j['points'] ) ? $j['points'] : '',
				'classe'  => 'bcs-champ--court',
			)
		);
	}
	echo '</div></details>';
}

/**
 * Ligne « joueur » d'un résultat individuel : poule, place, bilan, distinction, forfait, chiffres, petit mot.
 *
 * @param string $i Index.
 * @param array  $j Joueur.
 */
function bcs_core_ligne_joueur( string $i, array $j ): void {
	$n = 'bcs[joueurs][' . $i . ']';
	$p = 'bcs-joueur-' . $i;
	echo '<div class="bcs-ligne bcs-ligne--joueur">';
	bcs_core_champ(
		array(
			'id'        => $p . '-nom',
			'nom'       => $n . '[nom]',
			'libelle'   => __( 'Nom du joueur', 'bcs-core' ),
			'valeur'    => $j['nom'] ?? '',
			'liste'     => 'bcs-noms',
			'classe'    => 'bcs-champ--large',
			'attributs' => array( 'data-bcs-joueur' => '' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-poule',
			'nom'     => $n . '[poule]',
			'libelle' => __( 'Poule', 'bcs-core' ),
			'valeur'  => $j['poule'] ?? '',
			'liste'   => 'bcs-poules',
			'classe'  => 'bcs-champ--court',
		)
	);
	bcs_core_champ(
		array(
			'id'        => $p . '-place',
			'nom'       => $n . '[place]',
			'libelle'   => __( 'Place', 'bcs-core' ),
			'type'      => 'number',
			'valeur'    => ! empty( $j['place'] ) ? $j['place'] : '',
			'attributs' => array( 'min' => '1' ),
			'classe'    => 'bcs-champ--court',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-precision',
			'nom'     => $n . '[precision]',
			'libelle' => __( 'Classement', 'bcs-core' ),
			'aide'    => __( 'De poule, de finale… : à quoi correspond la place.', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $j['precision'] ?? 'de poule',
			'options' => array_combine( bcs_core_precisions(), bcs_core_precisions() ),
			'classe'  => 'bcs-champ--moyen',
		)
	);
	foreach ( array(
		'victoires' => __( 'Victoires', 'bcs-core' ),
		'nuls'      => __( 'Nuls', 'bcs-core' ),
		'defaites'  => __( 'Défaites', 'bcs-core' ),
	) as $cle => $libelle ) {
		bcs_core_champ(
			array(
				'id'      => $p . '-' . $cle,
				'nom'     => $n . '[' . $cle . ']',
				'libelle' => $libelle,
				'type'    => 'number',
				'valeur'  => ! empty( $j[ $cle ] ) ? $j[ $cle ] : '',
				'classe'  => 'bcs-champ--court bcs-champ--bilan',
			)
		);
	}
	bcs_core_champ(
		array(
			'id'      => $p . '-distinction',
			'nom'     => $n . '[distinction]',
			'libelle' => __( 'Distinction', 'bcs-core' ),
			'aide'    => __( 'Champion, médaille… Laisser « — » s’il n’y en a pas.', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $j['distinction'] ?? '',
			'options' => array( '' => '—' ) + bcs_core_distinctions(),
			'classe'  => 'bcs-champ--moyen bcs-champ--distinction',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-forfait',
			'nom'     => $n . '[forfait]',
			'libelle' => __( 'Forfait', 'bcs-core' ),
			'type'    => 'case',
			'valeur'  => ! empty( $j['forfait'] ),
			'classe'  => 'bcs-champ--court',
		)
	);
	bcs_core_plus_de_chiffres( $n, $p, $j, true );
	bcs_core_champ(
		array(
			'id'      => $p . '-note',
			'nom'     => $n . '[note]',
			'libelle' => __( 'Un petit mot sur ce joueur (facultatif)', 'bcs-core' ),
			'aide'    => __( 'Une phrase affichée sous son résultat.', 'bcs-core' ),
			'valeur'  => $j['note'] ?? '',
			'classe'  => 'bcs-champ--large bcs-champ--note',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce joueur', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne « match » d'une rencontre par équipes.
 *
 * @param string $i Index.
 * @param array  $m Match.
 */
function bcs_core_ligne_match( string $i, array $m ): void {
	$n = 'bcs[matchs][' . $i . ']';
	$p = 'bcs-match-' . $i;
	echo '<div class="bcs-ligne bcs-ligne--match">';
	bcs_core_champ(
		array(
			'id'      => $p . '-adversaire',
			'nom'     => $n . '[adversaire]',
			'libelle' => __( 'Club rencontré', 'bcs-core' ),
			'valeur'  => $m['adversaire'] ?? '',
			'liste'   => 'bcs-adversaires',
			'aide'    => __( 'Vide : l’adversaire de la rencontre.', 'bcs-core' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-libelle',
			'nom'     => $n . '[libelle]',
			'libelle' => __( 'Match', 'bcs-core' ),
			'valeur'  => $m['libelle'] ?? '',
			'liste'   => 'bcs-matchs',
			'aide'    => __( 'Aller, Retour, ou vide pour un match unique.', 'bcs-core' ),
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-bcs',
			'nom'     => $n . '[bcs]',
			'libelle' => __( 'Points du BCS', 'bcs-core' ),
			'type'    => 'number',
			'valeur'  => isset( $m['bcs'] ) ? $m['bcs'] : '',
			'classe'  => 'bcs-champ--court',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-adverse',
			'nom'     => $n . '[adverse]',
			'libelle' => __( 'Points de l’adversaire', 'bcs-core' ),
			'type'    => 'number',
			'valeur'  => isset( $m['adverse'] ) ? $m['adverse'] : '',
			'classe'  => 'bcs-champ--court',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce match', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne « joueur » d'une rencontre par équipes : mode de jeu, bilan de la journée, belle performance.
 *
 * @param string $i Index.
 * @param array  $j Joueur.
 */
function bcs_core_ligne_joueur_equipe( string $i, array $j ): void {
	$n = 'bcs[joueurs_equipe][' . $i . ']';
	$p = 'bcs-joueur-equipe-' . $i;
	echo '<div class="bcs-ligne bcs-ligne--joueur-equipe">';
	bcs_core_champ(
		array(
			'id'        => $p . '-nom',
			'nom'       => $n . '[nom]',
			'libelle'   => __( 'Nom du joueur', 'bcs-core' ),
			'valeur'    => $j['nom'] ?? '',
			'liste'     => 'bcs-noms',
			'classe'    => 'bcs-champ--large',
			'attributs' => array( 'data-bcs-joueur' => '' ),
		)
	);
	bcs_core_champ(
		array(
			'id'        => $p . '-mode',
			'nom'       => $n . '[mode]',
			'libelle'   => __( 'Mode de jeu', 'bcs-core' ),
			'type'      => 'select',
			'valeur'    => ! empty( $j['mode'] ) ? $j['mode'] : '',
			'options'   => bcs_core_options_termes( 'bcs_discipline', '—' ),
			'classe'    => 'bcs-champ--moyen',
			'attributs' => array( 'data-bcs-mode' => '' ),
		)
	);
	foreach ( array(
		'victoires' => __( 'Victoires', 'bcs-core' ),
		'nuls'      => __( 'Nuls', 'bcs-core' ),
		'defaites'  => __( 'Défaites', 'bcs-core' ),
	) as $cle => $libelle ) {
		bcs_core_champ(
			array(
				'id'      => $p . '-' . $cle,
				'nom'     => $n . '[' . $cle . ']',
				'libelle' => $libelle,
				'type'    => 'number',
				'valeur'  => ! empty( $j[ $cle ] ) ? $j[ $cle ] : '',
				'classe'  => 'bcs-champ--court bcs-champ--bilan',
			)
		);
	}
	bcs_core_champ(
		array(
			'id'      => $p . '-avant',
			'nom'     => $n . '[avant]',
			'libelle' => __( '⭐ Belle performance à mettre en avant', 'bcs-core' ),
			'aide'    => __( 'Le joueur est mis en valeur sur la page du résultat.', 'bcs-core' ),
			'type'    => 'case',
			'valeur'  => ! empty( $j['avant'] ),
			'classe'  => 'bcs-champ--large bcs-champ--etoile',
		)
	);
	bcs_core_plus_de_chiffres( $n, $p, $j, false );
	bcs_core_champ(
		array(
			'id'        => $p . '-note',
			'nom'       => $n . '[note]',
			'libelle'   => __( 'Un petit mot sur ce joueur (facultatif)', 'bcs-core' ),
			'aide'      => __( 'Une phrase affichée sous son résultat.', 'bcs-core' ),
			'valeur'    => $j['note'] ?? '',
			'attributs' => array( 'placeholder' => __( 'Par exemple « série de 12 au retour »', 'bcs-core' ) ),
			'classe'    => 'bcs-champ--large bcs-champ--note',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce joueur', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Aperçu d'un média déjà choisi (vignette d'une image, nom d'un PDF), ou de son ancienne adresse.
 *
 * @param int    $media ID du média.
 * @param string $url   Ancienne adresse (résultats migrés).
 */
function bcs_core_apercu_fichier( int $media, string $url = '' ): void {
	echo '<span class="bcs-fichier__apercu" data-bcs-apercu>';
	if ( $media && wp_attachment_is_image( $media ) ) {
		echo wp_get_attachment_image( $media, 'thumbnail', false, array( 'class' => 'bcs-fichier__vignette' ) );
		echo '<span class="bcs-fichier__nom">' . esc_html( wp_basename( (string) get_attached_file( $media ) ) ) . '</span>';
	} elseif ( $media ) {
		echo '<span class="bcs-fichier__pdf" aria-hidden="true">' . esc_html( strtoupper( (string) wp_check_filetype( (string) get_attached_file( $media ) )['ext'] ) ) . '</span>';
		echo '<a class="bcs-fichier__nom" href="' . esc_url( (string) wp_get_attachment_url( $media ) ) . '" target="_blank" rel="noopener">' . esc_html( wp_basename( (string) get_attached_file( $media ) ) ) . '</a>';
	} elseif ( $url ) {
		echo '<a class="bcs-fichier__nom" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ) ) . '</a>';
	} else {
		echo '<span class="bcs-etat bcs-etat--attente">' . esc_html__( 'Pas encore de fichier', 'bcs-core' ) . '</span>';
	}
	echo '</span>';
}

/**
 * Ligne « feuille de match » : libellé, fichier déposé (photo, PDF ou Excel). Sans fichier, rien sur le site.
 *
 * @param string $i Index.
 * @param array  $f Feuille.
 */
function bcs_core_ligne_feuille( string $i, array $f ): void {
	$n      = 'bcs[feuilles][' . $i . ']';
	$p      = 'bcs-feuille-' . $i;
	$media  = (int) ( $f['fichier'] ?? 0 );
	$url    = (string) ( $f['url'] ?? '' );
	$existe = $media || $url;
	$fichier = $media ? (string) get_attached_file( $media ) : (string) wp_parse_url( $url, PHP_URL_PATH );
	$tableur = isset( array_diff_key( bcs_core_types_feuilles(), array( 'pdf' => 1 ) )[ strtolower( pathinfo( $fichier, PATHINFO_EXTENSION ) ) ] );
	echo '<div class="bcs-ligne bcs-ligne--feuille"' . ( $tableur ? ' data-tableur' : '' ) . '>';
	bcs_core_champ(
		array(
			'id'      => $p . '-libelle',
			'nom'     => $n . '[libelle]',
			'libelle' => __( 'Poule ou match', 'bcs-core' ),
			'valeur'  => $f['libelle'] ?? '',
			'liste'   => 'bcs-libelles',
			'aide'    => __( '« Poule B », « Match aller », « BCS – Club Exemple »… Facultatif.', 'bcs-core' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-lieu',
			'nom'     => $n . '[lieu]',
			'libelle' => __( 'Lieu de la poule', 'bcs-core' ),
			'aide'    => __( 'Ville ou salle.', 'bcs-core' ),
			'valeur'  => $f['lieu'] ?? '',
			'liste'   => 'bcs-lieux',
			'classe'  => 'bcs-champ--moyen bcs-pour-individuel',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-joueurs',
			'nom'     => $n . '[joueurs]',
			'libelle' => __( 'Nombre de joueurs', 'bcs-core' ),
			'aide'    => __( 'Dans la poule, Sottevillais compris.', 'bcs-core' ),
			'type'    => 'number',
			'valeur'  => ! empty( $f['joueurs'] ) ? $f['joueurs'] : '',
			'classe'  => 'bcs-champ--court bcs-pour-individuel',
		)
	);
	// Vainqueur de la poule : plus saisi (la feuille le montre), mais gardé s'il a été importé.
	foreach ( array( 'vainqueur_nom', 'vainqueur_club' ) as $cle ) {
		$valeur = 'vainqueur_club' === $cle && ! empty( $f['vainqueur'] ) ? (string) get_term_meta( (int) $f['vainqueur'], 'bcs_club', true ) : (string) ( $f[ $cle ] ?? '' );
		if ( '' !== $valeur ) {
			echo '<input type="hidden" name="' . esc_attr( $n . '[' . $cle . ']' ) . '" value="' . esc_attr( $valeur ) . '">';
		}
	}
	echo '<div class="bcs-champ bcs-champ--large bcs-fichier" data-bcs-fichier>';
	echo '<span class="bcs-fichier__tete"><span class="bcs-fichier__titre" id="' . esc_attr( $p . '-titre' ) . '">' . esc_html__( 'Feuille de match', 'bcs-core' ) . '</span>';
	bcs_core_apercu_fichier( $media, $url );
	echo '</span><span class="bcs-fichier__actions">';
	echo '<label class="bcs-fichier__deposer"><span>' . esc_html( $existe ? __( 'Remplacer le fichier (photo, PDF ou Excel)', 'bcs-core' ) : __( 'Déposer la feuille (photo, PDF ou Excel)', 'bcs-core' ) ) . '</span>';
	echo '<input type="file" name="bcs_feuille_' . esc_attr( $i ) . '" accept="image/*,.pdf,.xlsx,.xls,.ods" data-bcs-depot></label>';
	echo '<button type="button" class="button-link bcs-js bcs-fichier__mediatheque" data-bcs-media="feuille">' . esc_html__( 'ou choisir dans la médiathèque', 'bcs-core' ) . '</button></span>';
	echo '<input type="hidden" name="' . esc_attr( $n . '[fichier]' ) . '" value="' . esc_attr( (string) $media ) . '" data-bcs-media-id>';
	echo '<input type="hidden" name="' . esc_attr( $n . '[url]' ) . '" value="' . esc_url( $url ) . '">';
	echo '</div>';

	// Image de la feuille : un fichier Excel ne s'affiche pas dans le navigateur ; une photo ou une capture
	// de la feuille s'affiche à sa place sur la page (le fichier reste téléchargeable). Visible pour un tableur.
	$apercu     = (int) ( $f['apercu'] ?? 0 );
	$apercu_url = (string) ( $f['apercu_url'] ?? '' );
	echo '<div class="bcs-champ bcs-champ--large bcs-fichier bcs-fichier--image" data-bcs-fichier>';
	echo '<span class="bcs-fichier__tete"><span class="bcs-fichier__titre">' . esc_html__( 'Image de la feuille Excel', 'bcs-core' ) . '</span>';
	if ( $apercu || $apercu_url ) {
		bcs_core_apercu_fichier( $apercu, $apercu_url );
	} else {
		echo '<span class="bcs-fichier__apercu" data-bcs-apercu></span>';
	}
	echo '</span><span class="bcs-aide">' . esc_html__( 'Un fichier Excel ne s’affiche pas sur la page : ajoutez une photo ou une capture d’écran de la feuille, elle s’affichera à sa place. Le fichier Excel reste téléchargeable.', 'bcs-core' ) . '</span>';
	echo '<span class="bcs-fichier__actions"><label class="bcs-fichier__deposer"><span>' . esc_html( $apercu || $apercu_url ? __( 'Remplacer l’image', 'bcs-core' ) : __( 'Déposer l’image', 'bcs-core' ) ) . '</span>';
	echo '<input type="file" name="bcs_apercu_' . esc_attr( $i ) . '" accept="image/*" data-bcs-depot></label>';
	echo '<button type="button" class="button-link bcs-js bcs-fichier__mediatheque" data-bcs-media="apercu">' . esc_html__( 'ou choisir dans la médiathèque', 'bcs-core' ) . '</button></span>';
	echo '<input type="hidden" name="' . esc_attr( $n . '[apercu]' ) . '" value="' . esc_attr( (string) $apercu ) . '" data-bcs-media-id>';
	echo '<input type="hidden" name="' . esc_attr( $n . '[apercu_url]' ) . '" value="' . esc_url( $apercu_url ) . '">';
	echo '</div>';
	bcs_core_bouton_retirer( __( 'Retirer cette feuille', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne « joueur engagé » d'une date d'agenda.
 *
 * @param string $i Index.
 * @param array  $e Engagé.
 */
function bcs_core_ligne_engage( string $i, array $e ): void {
	$n = 'bcs[engages][' . $i . ']';
	$p = 'bcs-engage-' . $i;
	echo '<div class="bcs-ligne bcs-ligne--engage">';
	bcs_core_champ(
		array(
			'id'        => $p . '-nom',
			'nom'       => $n . '[nom]',
			'libelle'   => __( 'Nom du joueur', 'bcs-core' ),
			'valeur'    => $e['nom'] ?? '',
			'liste'     => 'bcs-noms',
			'classe'    => 'bcs-champ--large',
			'attributs' => array( 'data-bcs-joueur' => '' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-poule',
			'nom'     => $n . '[poule]',
			'libelle' => __( 'Poule', 'bcs-core' ),
			'valeur'  => $e['poule'] ?? '',
			'liste'   => 'bcs-poules',
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer ce joueur', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Ligne « poule » d'une date d'agenda : nom, lieu, nombre de joueurs.
 *
 * @param string $i Index.
 * @param array  $q Poule.
 */
function bcs_core_ligne_poule( string $i, array $q ): void {
	$n = 'bcs[poules][' . $i . ']';
	$p = 'bcs-poule-' . $i;
	echo '<div class="bcs-ligne bcs-ligne--poule">';
	bcs_core_champ(
		array(
			'id'      => $p . '-nom',
			'nom'     => $n . '[nom]',
			'libelle' => __( 'Poule', 'bcs-core' ),
			'valeur'  => $q['nom'] ?? '',
			'liste'   => 'bcs-poules',
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-lieu',
			'nom'     => $n . '[lieu]',
			'libelle' => __( 'Lieu', 'bcs-core' ),
			'valeur'  => $q['lieu'] ?? '',
			'liste'   => 'bcs-lieux',
			'classe'  => 'bcs-champ--moyen',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . '-joueurs',
			'nom'     => $n . '[joueurs]',
			'libelle' => __( 'Nombre de joueurs', 'bcs-core' ),
			'aide'    => __( 'Dans la poule, Sottevillais compris.', 'bcs-core' ),
			'type'    => 'number',
			'valeur'  => ! empty( $q['joueurs'] ) ? $q['joueurs'] : '',
			'classe'  => 'bcs-champ--court',
		)
	);
	bcs_core_bouton_retirer( __( 'Retirer cette poule', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Champs communs de la compétition : discipline, niveau, équipe, tour, lieu, adversaire, réception.
 *
 * @param string $prefixe resultat ou agenda.
 * @param array  $v       Valeurs.
 */
function bcs_core_champs_competition( string $prefixe, array $v ): void {
	$p = 'bcs-' . $prefixe . '-';
	bcs_core_champ(
		array(
			'id'      => $p . 'discipline',
			'nom'     => 'bcs[discipline]',
			'libelle' => __( 'Discipline', 'bcs-core' ),
			'aide'    => __( 'Le mode de jeu : libre, cadre, 3 bandes…', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $v['discipline'] ? $v['discipline'] : '',
			'options' => bcs_core_options_termes( 'bcs_discipline', __( 'Choisir la discipline', 'bcs-core' ) ),
			'classe'  => 'bcs-pour-individuel',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . 'niveau',
			'nom'     => 'bcs[niveau]',
			'libelle' => __( 'Niveau', 'bcs-core' ),
			'aide'    => __( 'R1, R2, N3… « Sans niveau » s’il n’y en a pas.', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $v['niveau'] ? $v['niveau'] : '',
			'options' => bcs_core_options_termes( 'bcs_niveau', __( 'Sans niveau', 'bcs-core' ) ),
			'classe'  => 'bcs-pour-individuel',
		)
	);
	bcs_core_champ_equipe( $prefixe, (int) $v['equipe'] );
	bcs_core_champ(
		array(
			'id'      => $p . 'tour',
			'nom'     => 'bcs[tour]',
			'libelle' => __( 'Tour ou journée', 'bcs-core' ),
			'aide'    => __( '« Tour 2 », « Journée 3 »… Il complète le titre.', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $v['tour'],
			'options'  => bcs_core_options_tours( (string) $v['tour'] ),
			'classe'   => 'bcs-pour-competition',
			'modifier' => 'tours',
		)
	);
	bcs_core_champ(
		array(
			'id'      => $p . 'adversaire',
			'nom'     => 'bcs[adversaire]',
			'libelle' => __( 'Adversaire', 'bcs-core' ),
			'valeur'  => $v['adversaire'],
			'liste'   => 'bcs-adversaires',
			'aide'    => __( 'Par exemple « La Saussaye A ».', 'bcs-core' ),
			'classe'  => 'bcs-pour-equipe',
		)
	);
	echo '<fieldset class="bcs-champ bcs-pour-equipe bcs-domicile"><legend>' . esc_html__( 'Où ?', 'bcs-core' ) . '</legend>';
	echo '<label class="bcs-case"><input type="radio" name="bcs[domicile]" value="1"' . checked( $v['domicile'], true, false ) . '> ' . esc_html__( 'Réception au club', 'bcs-core' ) . '</label>';
	echo '<label class="bcs-case"><input type="radio" name="bcs[domicile]" value=""' . checked( $v['domicile'], false, false ) . '> ' . esc_html__( 'Déplacement', 'bcs-core' ) . '</label>';
	echo '</fieldset>';
}

/**
 * Champ du titre, rempli automatiquement et modifiable.
 *
 * @param string $titre Titre actuel.
 * @param string $aide  Texte d'aide.
 */
function bcs_core_champ_titre( string $titre, string $aide ): void {
	echo '<div class="bcs-bloc bcs-bloc--titre">';
	bcs_core_champ(
		array(
			'id'        => 'bcs-titre',
			'nom'       => 'post_title',
			'libelle'   => __( 'Titre', 'bcs-core' ),
			'valeur'    => $titre,
			'aide'      => $aide,
			'classe'    => 'bcs-champ--large',
			'attributs' => array(
				'data-bcs-titre' => '',
				'spellcheck'     => 'true',
			),
		)
	);
	echo '</div>';
}

/**
 * Affiche le formulaire sous le titre de l'écran d'édition.
 *
 * @param WP_Post $post Contenu modifié.
 */
function bcs_core_afficher_formulaire( WP_Post $post ): void {
	if ( 'bcs_resultat' === $post->post_type ) {
		bcs_core_formulaire_resultat( $post );
	} elseif ( 'bcs_agenda' === $post->post_type ) {
		bcs_core_formulaire_agenda( $post );
	}
}
add_action( 'edit_form_after_title', 'bcs_core_afficher_formulaire' );

/**
 * Données utiles au module JavaScript : titre en direct, joueurs connus (nom exact et club),
 * effectifs des équipes, groupes de la formation.
 *
 * @param string $formulaire resultat, agenda ou effectif.
 */
function bcs_core_attributs_formulaire( string $formulaire ): string {
	$groupes = array();
	foreach ( bcs_core_groupes_formation() as $cle => $groupe ) {
		$groupes[ $cle ] = $groupe['libelle'];
	}
	$donnees = array(
		'tours'      => bcs_core_tours(),
		'mois'       => array_values( bcs_core_mois() ),
		'joueurs'    => (object) bcs_core_suggestions()['joueurs'],
		'variantes'  => (object) bcs_core_suggestions()['variantes'],
		'clubDefaut' => bcs_core_club_defaut(),
		'effectifs'  => 'resultat' === $formulaire ? (object) bcs_core_effectifs() : new stdClass(),
		'groupes'    => $groupes,
	);
	return ' class="bcs-form" data-bcs-formulaire="' . esc_attr( $formulaire ) . '" data-bcs-donnees="' . esc_attr( (string) wp_json_encode( $donnees ) ) . '"';
}

/**
 * Formulaire Résultat.
 *
 * @param WP_Post $post Résultat.
 */
function bcs_core_formulaire_resultat( WP_Post $post ): void {
	$v = bcs_core_valeurs_resultat( $post );

	echo '<div' . bcs_core_attributs_formulaire( 'resultat' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
	wp_nonce_field( 'bcs_core_enregistrer_' . $post->ID, 'bcs_core_jeton' );
	bcs_core_listes_suggestions();

	if ( $v['agenda_id'] ) {
		echo '<input type="hidden" name="bcs[agenda_id]" value="' . esc_attr( (string) $v['agenda_id'] ) . '">';
		if ( 'auto-draft' === $post->post_status ) {
			echo '<p class="bcs-encart">' . esc_html(
				sprintf(
					/* translators: %s: titre de la date d'agenda. */
					__( 'Pré-rempli depuis l’agenda : « %s ». Vérifiez, complétez, publiez.', 'bcs-core' ),
					get_the_title( $v['agenda_id'] )
				)
			) . '</p>';
		}
	}

	bcs_core_choix(
		__( 'Type de résultat', 'bcs-core' ),
		array(
			'individuel' => __( 'Individuel', 'bcs-core' ),
			'equipe'     => __( 'Équipes', 'bcs-core' ),
		),
		$v['type']
	);

	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre">' . esc_html__( 'La compétition', 'bcs-core' ) . '</h2><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-resultat-date',
			'nom'     => 'bcs[date]',
			'libelle' => __( 'Date', 'bcs-core' ),
			'aide'    => __( 'Le jour de la compétition (le premier, si elle dure plusieurs jours).', 'bcs-core' ),
			'type'    => 'date',
			'valeur'  => $v['date'],
		)
	);
	bcs_core_champs_competition( 'resultat', $v );
	bcs_core_champ(
		array(
			'id'      => 'bcs-resultat-lieu',
			'nom'     => 'bcs[lieu]',
			'libelle' => __( 'Lieu', 'bcs-core' ),
			'valeur'  => $v['lieu'],
			'liste'    => 'bcs-lieux',
			'aide'     => __( 'Ville ou salle. Facultatif.', 'bcs-core' ),
			'modifier' => 'lieux',
		)
	);
	echo '</div></div>';

	// Individuel : les joueurs.
	echo '<div class="bcs-bloc bcs-pour-individuel"><h2 class="bcs-bloc__titre">' . esc_html__( 'Les joueurs du BCS', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Une ligne par joueur : une nouvelle ligne s’ajoute dès qu’un joueur est nommé. Seul le nom est obligatoire. Pour la poule, la lettre suffit (« B ») : elle passe au joueur suivant et ajoute sa ligne dans « Poules et feuilles de match ».', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'joueurs', $v['joueurs'], 'bcs_core_ligne_joueur', __( '+ Ajouter un joueur', 'bcs-core' ), ! $v['joueurs'] );
	echo '</div>';

	// Équipes : le score et les joueurs.
	echo '<div class="bcs-bloc bcs-pour-equipe"><h2 class="bcs-bloc__titre">' . esc_html__( 'Le score', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Une ligne par match. Aller et retour contre le même club : deux lignes. Journée à trois équipes : une ligne par club rencontré. Les totaux et les victoires sont calculés.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'matchs', $v['matchs'], 'bcs_core_ligne_match', __( '+ Ajouter un match', 'bcs-core' ), ! $v['matchs'] );
	echo '<p class="bcs-total" data-bcs-total aria-live="polite"></p>';
	echo '<h3 class="bcs-bloc__sous-titre">' . esc_html__( 'Les joueurs du BCS (facultatif)', 'bcs-core' ) . '</h3>';
	echo '<p class="bcs-aide">' . esc_html__( 'Chaque joueur : son mode de jeu et, si vous les avez, ses victoires, nuls et défaites de la journée. Cochez ⭐ pour mettre en avant une belle performance (moyenne, grosse série) : précisez-la dans « Plus de chiffres » ou le petit mot.', 'bcs-core' ) . '</p>';
	echo '<fieldset class="bcs-qui" data-bcs-effectif hidden><legend>' . esc_html__( 'Qui a joué ?', 'bcs-core' ) . '</legend>';
	echo '<p class="bcs-aide">' . esc_html__( 'Cochez les joueurs de l’effectif qui ont joué : leur ligne s’ajoute avec leur mode de jeu habituel.', 'bcs-core' ) . '</p>';
	echo '<div class="bcs-qui__cases" data-bcs-effectif-cases></div></fieldset>';
	bcs_core_lignes(
		'joueurs_equipe',
		$v['joueurs_equipe'],
		'bcs_core_ligne_joueur_equipe',
		__( '+ Ajouter un joueur', 'bcs-core' ),
		! $v['joueurs_equipe']
	);
	echo '<h3 class="bcs-bloc__sous-titre">' . esc_html__( 'Fin de championnat (facultatif)', 'bcs-core' ) . '</h3><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'        => 'bcs-resultat-classement',
			'nom'       => 'bcs[classement]',
			'libelle'   => __( 'Classement final de l’équipe', 'bcs-core' ),
			'aide'      => __( 'La place de l’équipe à la fin du championnat. Facultatif.', 'bcs-core' ),
			'type'      => 'number',
			'valeur'    => $v['classement'] ? $v['classement'] : '',
			'attributs' => array( 'min' => '1' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-resultat-distinction',
			'nom'     => 'bcs[distinction]',
			'libelle' => __( 'Distinction de l’équipe', 'bcs-core' ),
			'aide'    => __( 'Laisser « — » s’il n’y en a pas.', 'bcs-core' ),
			'type'    => 'select',
			'valeur'  => $v['distinction'],
			'options' => array( '' => '—' ) + bcs_core_distinctions_equipe(),
		)
	);
	echo '</div></div>';

	// Feuilles de match.
	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre"><span class="bcs-pour-individuel">' . esc_html__( 'Poules et feuilles de match', 'bcs-core' ) . '</span><span class="bcs-pour-equipe">' . esc_html__( 'Feuilles de match', 'bcs-core' ) . '</span></h2>';
	echo '<p class="bcs-aide">' . esc_html(
		sprintf(
			/* translators: %s: taille maximale d'un fichier. */
			__( 'Une ligne par poule ou par match. Une photo prise au téléphone ou le PDF reçu suffit, renommé automatiquement. Sans fichier, la feuille n’apparaît pas sur le site : vous la déposerez plus tard. Taille maximale : %s.', 'bcs-core' ),
			size_format( wp_max_upload_size() )
		)
	) . '</p>';
	bcs_core_lignes( 'feuilles', $v['feuilles'], 'bcs_core_ligne_feuille', __( '+ Ajouter une poule ou une feuille', 'bcs-core' ), ! $v['feuilles'] );
	echo '</div>';

	// Photo de la journée.
	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre">' . esc_html__( 'Photo de la journée (facultative)', 'bcs-core' ) . '</h2>';
	echo '<div class="bcs-champ bcs-champ--large bcs-fichier" data-bcs-fichier>';
	if ( $v['photo'] ) {
		bcs_core_apercu_fichier( $v['photo'] );
	} else {
		echo '<span class="bcs-fichier__apercu" data-bcs-apercu></span>';
	}
	echo '<span class="bcs-fichier__actions"><label class="bcs-fichier__deposer"><span>' . esc_html( $v['photo'] ? __( 'Remplacer la photo', 'bcs-core' ) : __( 'Déposer une photo', 'bcs-core' ) ) . '</span>';
	echo '<input type="file" name="bcs_photo_fichier" accept="image/*" data-bcs-depot></label>';
	echo '<button type="button" class="button-link bcs-js bcs-fichier__mediatheque" data-bcs-media="photo">' . esc_html__( 'ou choisir dans la médiathèque', 'bcs-core' ) . '</button></span>';
	if ( $v['photo'] ) {
		echo '<label class="bcs-case"><input type="checkbox" name="bcs[photo_retirer]" value="1"> ' . esc_html__( 'Retirer la photo', 'bcs-core' ) . '</label>';
	}
	echo '<input type="hidden" name="bcs[photo]" value="' . esc_attr( (string) $v['photo'] ) . '" data-bcs-media-id>';
	echo '</div></div>';

	// Le mot du club : contenu de la fiche, cherchable par la recherche du site.
	echo '<div class="bcs-bloc bcs-bloc--mot"><h2 class="bcs-bloc__titre"><label for="content">' . esc_html__( 'Le mot du club (facultatif)', 'bcs-core' ) . '</label></h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Deux ou trois phrases sur la journée, si vous voulez dire un petit mot en plus.', 'bcs-core' ) . '</p>';
	wp_editor(
		$post->post_content,
		'content',
		array(
			'media_buttons' => false,
			'teeny'         => true,
			'quicktags'     => false,
			'textarea_rows' => 6,
			'tinymce'       => array(
				'toolbar1'      => 'bold,italic,link,unlink,bullist,undo,redo',
				'toolbar2'      => '',
				'block_formats' => 'Paragraphe=p',
				'resize'        => true,
			),
		)
	);
	echo '</div>';

	bcs_core_champ_titre( $v['titre'], __( 'Rempli automatiquement, comme dans l’agenda : mode de jeu, catégorie et phase (« Libre R4 – Tour 2 », « PL D1 – Journée 3 »). Vous pouvez l’écrire autrement.', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Formulaire Agenda.
 *
 * @param WP_Post $post Date d'agenda.
 */
function bcs_core_formulaire_agenda( WP_Post $post ): void {
	$v = bcs_core_valeurs_agenda( $post );

	echo '<div' . bcs_core_attributs_formulaire( 'agenda' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
	wp_nonce_field( 'bcs_core_enregistrer_' . $post->ID, 'bcs_core_jeton' );
	bcs_core_listes_suggestions();

	bcs_core_encart_resultat( $post, $v );
	bcs_core_encart_compte_rendu( $post, $v );

	bcs_core_choix( __( 'Genre de date', 'bcs-core' ), bcs_core_termes_par_defaut()['bcs_genre'], $v['type'] );

	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre">' . esc_html__( 'Quand et où', 'bcs-core' ) . '</h2><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'        => 'bcs-agenda-date',
			'nom'       => 'bcs[date]',
			'libelle'   => __( 'Date', 'bcs-core' ),
			'aide'      => __( 'Le jour de l’évènement.', 'bcs-core' ),
			'type'      => 'date',
			'valeur'    => $v['date'],
			'attributs' => array( 'required' => 'required' ),
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-agenda-heure',
			'nom'     => 'bcs[heure]',
			'libelle' => __( 'Horaire (facultatif)', 'bcs-core' ),
			'valeur'  => $v['heure'],
			'aide'    => __( 'Texte libre : « 14 h », « 9 h – 17 h ».', 'bcs-core' ),
			'classe'  => 'bcs-sauf-formation bcs-pour-stage',
		)
	);
	bcs_core_champs_competition( 'agenda', $v );
	bcs_core_champ(
		array(
			'id'      => 'bcs-agenda-lieu',
			'nom'     => 'bcs[lieu]',
			'libelle' => __( 'Lieu', 'bcs-core' ),
			'valeur'  => $v['lieu'],
			'liste'    => 'bcs-lieux',
			'aide'     => __( 'Ville ou salle. « Au club » si c’est à Sotteville.', 'bcs-core' ),
			'modifier' => 'lieux',
		)
	);
	echo '</div></div>';

	// Compétition individuelle : poules prévues et joueurs du BCS engagés.
	echo '<div class="bcs-bloc bcs-pour-individuel"><h2 class="bcs-bloc__titre">' . esc_html__( 'Poules (facultatif)', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Quand le tour se joue en plusieurs poules : une ligne par poule. « Saisir le résultat » en fera les lignes des feuilles de match, à compléter avec leurs fichiers.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'poules', $v['poules'], 'bcs_core_ligne_poule', __( '+ Ajouter une poule', 'bcs-core' ), ! $v['poules'] );
	echo '<h3 class="bcs-bloc__sous-titre">' . esc_html__( 'Joueurs du BCS engagés (facultatif)', 'bcs-core' ) . '</h3>';
	echo '<p class="bcs-aide">' . esc_html__( 'Saisis une seule fois : « Saisir le résultat » les reprendra. Une nouvelle ligne s’ajoute dès qu’un joueur est nommé ; pour la poule, la lettre suffit (« B ») et elle passe au joueur suivant.', 'bcs-core' ) . '</p>';
	bcs_core_lignes( 'engages', $v['engages'], 'bcs_core_ligne_engage', __( '+ Ajouter un joueur', 'bcs-core' ), ! $v['engages'] );
	echo '</div>';

	// Formation : groupes et horaires, animateur, répétition chaque semaine.
	$coches = array();
	foreach ( $v['groupes'] as $groupe ) {
		$coches[ (string) ( $groupe['groupe'] ?? '' ) ] = (string) ( $groupe['horaire'] ?? '' );
	}
	echo '<div class="bcs-bloc bcs-pour-formation"><h2 class="bcs-bloc__titre">' . esc_html__( 'La séance', 'bcs-core' ) . '</h2>';
	echo '<fieldset class="bcs-champ bcs-seance"><legend>' . esc_html__( 'Quel genre de séance ?', 'bcs-core' ) . '</legend>';
	echo '<label class="bcs-case"><input type="radio" name="bcs[seance]" value=""' . checked( 'stage' !== $v['seance'], true, false ) . '> ' . esc_html__( 'Séance de formation, par groupes', 'bcs-core' ) . '</label>';
	echo '<label class="bcs-case"><input type="radio" name="bcs[seance]" value="stage"' . checked( $v['seance'], 'stage', false ) . '> ' . esc_html__( 'Stage ou journée ponctuelle', 'bcs-core' ) . '</label>';
	echo '<span class="bcs-aide bcs-pour-stage">' . esc_html__( 'Écrivez l’intitulé dans le titre (« Stage 3 bandes ») et l’horaire en haut du formulaire (« 9 h – 17 h »). Le public, les places ou le tarif vont dans la précision.', 'bcs-core' ) . '</span>';
	echo '</fieldset>';
	echo '<fieldset class="bcs-groupes bcs-pour-groupes"><legend class="bcs-aide">' . esc_html__( 'Cochez les groupes de la séance ; l’horaire habituel est pré-rempli.', 'bcs-core' );
	if ( function_exists( 'bcs_core_url_listes' ) && current_user_can( bcs_core_droit_listes() ) ) {
		echo ' <a href="' . esc_url( bcs_core_url_listes( 'groupes' ) ) . '">' . esc_html__( 'Modifier les groupes', 'bcs-core' ) . '</a>';
	}
	echo '</legend>';
	foreach ( bcs_core_groupes_formation() as $cle => $groupe ) {
		$coche = array_key_exists( $cle, $coches );
		echo '<div class="bcs-ligne bcs-ligne--groupe">';
		bcs_core_champ(
			array(
				'id'        => 'bcs-groupe-' . $cle,
				'nom'       => 'bcs[groupes][' . $cle . '][coche]',
				'libelle'   => $groupe['libelle'],
				'type'      => 'case',
				'valeur'    => $coche,
				'classe'    => 'bcs-champ--moyen',
				'attributs' => array( 'data-bcs-groupe' => $cle ),
			)
		);
		bcs_core_champ(
			array(
				'id'      => 'bcs-groupe-' . $cle . '-horaire',
				'nom'     => 'bcs[groupes][' . $cle . '][horaire]',
				/* translators: %s: groupe de la formation. */
				'libelle' => sprintf( __( 'Horaire des %s', 'bcs-core' ), mb_strtolower( $groupe['libelle'] ) ),
				'valeur'  => $coche && '' !== (string) $coches[ $cle ] ? $coches[ $cle ] : $groupe['horaire'],
				'classe'  => 'bcs-champ--moyen',
			)
		);
		echo '</div>';
	}
	echo '</fieldset><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-agenda-animateur',
			'nom'     => 'bcs[animateur]',
			'libelle' => __( 'Animée par', 'bcs-core' ),
			'aide'    => __( 'Nom de l’animateur. Facultatif.', 'bcs-core' ),
			'valeur'  => $v['animateur'],
			'liste'   => 'bcs-noms',
		)
	);
	bcs_core_champ(
		array(
			'id'      => 'bcs-agenda-repeter',
			'nom'     => 'bcs[repeter]',
			'libelle' => __( 'Répéter chaque semaine jusqu’au (facultatif)', 'bcs-core' ),
			'type'    => 'date',
			'aide'    => __( 'Une séance identique est ajoutée chaque semaine, chacune modifiable.', 'bcs-core' ),
		)
	);
	echo '</div></div>';

	// Vie du club : mise en page du futur compte rendu.
	echo '<div class="bcs-bloc bcs-pour-vie-du-club"><h2 class="bcs-bloc__titre">' . esc_html__( 'Compte rendu', 'bcs-core' ) . '</h2><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'        => 'bcs-agenda-modele',
			'nom'       => 'bcs[modele_cr]',
			'libelle'   => __( 'Type d’évènement', 'bcs-core' ),
			'type'      => 'select',
			'valeur'    => '' === $v['modele_cr'] ? 'autre' : $v['modele_cr'],
			'options'   => bcs_core_modeles_compte_rendu(),
			'aide'      => __( 'Proposé d’après le titre. « Écrire le compte rendu » ouvrira un article déjà mis en page pour ce type d’évènement : il n’y aura qu’à remplir.', 'bcs-core' ),
			'attributs' => array( 'data-bcs-modele' => $v['modele_cr'] ? 'choisi' : '' ),
		)
	);
	bcs_core_champ(
		array(
			'id'        => 'bcs-agenda-jeu',
			'nom'       => 'bcs[jeu]',
			'libelle'   => __( 'Jeu (tournoi ou soirée de jeu)', 'bcs-core' ),
			'aide'      => __( 'Le jeu proposé ce jour-là.', 'bcs-core' ),
			'type'      => 'select',
			'valeur'    => $v['jeu'],
			'options'   => array( '' => __( '— Choisir —', 'bcs-core' ) ) + bcs_core_jeux(),
			'classe'    => 'bcs-pour-jeu',
			'attributs' => array( 'data-bcs-jeu' => $v['jeu'] ? 'choisi' : '' ),
		)
	);
	echo '</div></div>';

	echo '<div class="bcs-bloc"><div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-agenda-note',
			'nom'     => 'bcs[note]',
			'libelle' => __( 'Précision (facultative)', 'bcs-core' ),
			'valeur'  => $v['note'],
			'aide'    => __( 'Une phrase affichée sous le titre : « poules A et D sans Sottevillais », « séance annulée (vacances) ».', 'bcs-core' ),
			'classe'  => 'bcs-champ--large',
		)
	);
	echo '</div></div>';

	bcs_core_champ_titre( $v['titre'], __( 'Compétitions et formation : rempli automatiquement (« Libre R4 – Tour 2 », « PL D1 – Journée 3 », « Formation débutants et initiés »). Vie du club et stage : écrivez l’intitulé (« Galette des rois », « Stage 3 bandes »).', 'bcs-core' ) );
	echo '</div>';
}

/**
 * Encart « résultat » d'une date d'agenda : « Voir le résultat » s'il existe, « Saisir le résultat » sinon.
 *
 * @param WP_Post $post Date d'agenda.
 * @param array   $v    Valeurs.
 */
function bcs_core_encart_resultat( WP_Post $post, array $v ): void {
	if ( 'auto-draft' === $post->post_status || ! in_array( $v['type'], array( 'individuel', 'equipe' ), true ) ) {
		return;
	}
	$resultat = (int) $v['resultat_id'];
	if ( $resultat && get_post( $resultat ) && 'trash' !== get_post_status( $resultat ) ) {
		echo '<p class="bcs-encart">' . esc_html__( 'Le résultat de cette date est saisi.', 'bcs-core' ) . ' ';
		echo bcs_core_liens_contenu_lie( $resultat, 'resultat', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
		echo '</p>';
		return;
	}
	if ( current_user_can( get_post_type_object( 'bcs_resultat' )->cap->create_posts ) ) {
		echo '<p class="bcs-encart">' . esc_html__( 'Une fois la compétition passée :', 'bcs-core' ) . ' ';
		echo '<a class="button button-primary" href="' . esc_url( bcs_core_lien_saisir_resultat( (int) $post->ID ) ) . '">' . esc_html__( 'Saisir le résultat', 'bcs-core' ) . '</a></p>';
	}
}

/**
 * Encart « compte rendu » d'une date de formation ou de vie du club.
 *
 * @param WP_Post $post Date d'agenda.
 * @param array   $v    Valeurs.
 */
function bcs_core_encart_compte_rendu( WP_Post $post, array $v ): void {
	if ( 'auto-draft' === $post->post_status || ! in_array( $v['type'], array( 'formation', 'vie-du-club' ), true ) ) {
		return;
	}
	$article = (int) $v['compte_rendu_id'];
	if ( $article && get_post( $article ) && 'trash' !== get_post_status( $article ) ) {
		echo '<p class="bcs-encart">' . esc_html__( 'Le compte rendu de cette date est commencé.', 'bcs-core' ) . ' ';
		echo bcs_core_liens_contenu_lie( $article, 'compte-rendu', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction.
		echo '</p>';
		return;
	}
	if ( current_user_can( get_post_type_object( 'post' )->cap->create_posts ) ) {
		echo '<p class="bcs-encart">' . esc_html__( 'Après l’évènement :', 'bcs-core' ) . ' ';
		echo '<a class="button button-primary" href="' . esc_url( bcs_core_lien_ecrire_compte_rendu( (int) $post->ID ) ) . '">' . esc_html__( 'Écrire le compte rendu', 'bcs-core' ) . '</a></p>';
	}
}

/**
 * Adresse du formulaire de résultat pré-rempli depuis une date d'agenda.
 *
 * @param int $agenda Date d'agenda.
 */
function bcs_core_lien_saisir_resultat( int $agenda ): string {
	return add_query_arg(
		array(
			'post_type'  => 'bcs_resultat',
			'bcs_depuis' => $agenda,
		),
		admin_url( 'post-new.php' )
	);
}

/**
 * Le formulaire envoie des fichiers (feuilles de match, photo).
 *
 * @param WP_Post $post Contenu modifié.
 */
function bcs_core_formulaire_fichiers( WP_Post $post ): void {
	if ( 'bcs_resultat' === $post->post_type ) {
		echo ' enctype="multipart/form-data"';
	}
}
add_action( 'post_edit_form_tag', 'bcs_core_formulaire_fichiers' );

/**
 * Sur l'écran de saisie seulement, le titre et le texte natifs laissent la place au formulaire
 * (qui a ses propres champs « Titre » et « Le mot du club »). Ailleurs (API REST, blocs, recherche),
 * les résultats gardent titre et contenu.
 */
function bcs_core_ecran_formulaire(): void {
	$ecran = get_current_screen();
	if ( $ecran && in_array( $ecran->post_type, array( 'bcs_resultat', 'bcs_agenda' ), true ) ) {
		remove_post_type_support( $ecran->post_type, 'title' );
		remove_post_type_support( $ecran->post_type, 'editor' );
	}
}
add_action( 'load-post.php', 'bcs_core_ecran_formulaire' );
add_action( 'load-post-new.php', 'bcs_core_ecran_formulaire' );

/**
 * Retire les boîtes inutiles de l'écran d'édition (champs personnalisés bruts, identifiant, image à la une :
 * tout est dans le formulaire).
 *
 * @param string $post_type Type de contenu.
 */
function bcs_core_boites( string $post_type ): void {
	if ( ! in_array( $post_type, array( 'bcs_resultat', 'bcs_agenda' ), true ) ) {
		return;
	}
	remove_meta_box( 'postcustom', $post_type, 'normal' );
	remove_meta_box( 'slugdiv', $post_type, 'normal' );
	remove_meta_box( 'postimagediv', $post_type, 'side' );
	remove_meta_box( 'pageparentdiv', $post_type, 'side' );
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_meta_box( 'authordiv', $post_type, 'normal' );
	}
}
add_action( 'add_meta_boxes', 'bcs_core_boites', 99 );
