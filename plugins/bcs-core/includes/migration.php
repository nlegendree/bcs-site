<?php
/**
 * Migration des anciennes pages de résultats vers le type Résultat (« wp bcs resultats migrer »).
 *
 * Chaque page garde son ID : elle change de type, reçoit un titre standard, ses champs (date, discipline,
 * équipe, lieu, rencontre, feuilles de match) et un contenu débarrassé de ce qui est repris dans les champs.
 * Tout ce qui est modifié est d'abord recopié dans la méta « bcs_origine » : l'annulation remet la page
 * exactement comme avant. À lancer d'abord dans WordPress Playground, jamais directement sur le site de production.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

require_once BCS_CORE_DIR . 'includes/extraction-joueurs.php';
require_once BCS_CORE_DIR . 'includes/extraction-resultats.php';

/**
 * Informations absentes d'une ancienne page de résultat, précisées depuis par le club : elles complètent
 * la migration (sans jamais remplacer ce que la page dit) et partent avec elle si on l'annule.
 * Filtre « bcs_core_complements_migration ».
 *
 * @return array<int, array<string, mixed>> ID de la page => champs (« matchs » : libellé, score BCS, score adverse).
 */
function bcs_core_complements_migration(): array {
	$aller_retour_0_6 = array(
		array(
			'libelle' => 'Aller',
			'bcs'     => 0,
			'adverse' => 6,
		),
		array(
			'libelle' => 'Retour',
			'bcs'     => 0,
			'adverse' => 6,
		),
	);
	$complements      = array(
		16082 => array( 'matchs' => $aller_retour_0_6 ), // JDS F4 à Bernay, 6 décembre 2025.
		16407 => array( 'matchs' => $aller_retour_0_6 ), // JDS F4 contre Bernay, 14 février 2026.
	);
	return (array) apply_filters( 'bcs_core_complements_migration', $complements );
}

/**
 * Pages de résultats à migrer (ou déjà migrées, avec --annuler).
 *
 * @param bool $migrees Vrai pour les résultats issus d'une migration.
 * @return int[]
 */
function bcs_core_pages_de_resultats( bool $migrees = false ): array {
	if ( $migrees ) {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'      => 'bcs_resultat',
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'orderby'        => 'ID',
					'order'          => 'ASC',
					'meta_key'       => 'bcs_origine', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'no_found_rows'  => true,
				)
			)
		);
	}

	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'orderby'        => 'ID',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);
	$pages = array();
	foreach ( $ids as $id ) {
		$page = get_post( $id );
		// Les pages de la vie du club (rubrique 35) racontent une journée, ce ne sont pas des résultats.
		if ( 35 === (int) $page->post_parent || in_array( 35, array_map( 'intval', get_post_ancestors( $page ) ), true ) ) {
			continue;
		}
		if ( bcs_core_est_page_resultat( (string) $page->post_title, (string) $page->post_content ) ) {
			$pages[] = (int) $id;
		}
	}
	return $pages;
}

/**
 * Adresse d'un fichier de l'ancien site, ramenée à l'adresse publique (https, www, sans l'adresse technique OVH).
 *
 * @param string $url Adresse.
 */
function bcs_core_adresse_publique( string $url ): string {
	return (string) preg_replace( '#^(?:https?:)?//(?:www\.)?(?:billard-club-sottevillais\.com|billardcf\.cluster010\.ovh\.net)/+#i', 'https://www.billard-club-sottevillais.com/', trim( $url ) );
}

/**
 * Média de la médiathèque correspondant à une adresse de l'ancien site (ou à un ID donné par la classe wp-image-N).
 *
 * @param string $url Adresse du fichier (taille réduite comprise : « -1024x724 »).
 * @param int    $id  ID présumé.
 * @return int 0 si le fichier n'est pas dans la médiathèque de ce site.
 */
function bcs_core_media_existant( string $url, int $id = 0 ): int {
	if ( $id && 'attachment' === get_post_type( $id ) ) {
		return $id;
	}
	if ( '' === $url ) {
		return 0;
	}
	$chemin = (string) wp_parse_url( $url, PHP_URL_PATH );
	$base   = wp_get_upload_dir();
	$media  = (int) attachment_url_to_postid( untrailingslashit( $base['baseurl'] ) . '/' . preg_replace( '#^.*?/wp-content/uploads/#', '', $chemin ) );
	return $media;
}

/**
 * Lieu repris d'un ancien résultat : une compétition à Sotteville-lès-Rouen se joue « Au club ».
 *
 * @param string $lieu Lieu.
 */
function bcs_core_lieu_migre( string $lieu ): string {
	return 'Sotteville-lès-Rouen' === $lieu ? 'Au club' : $lieu;
}

/**
 * Terme d'une taxonomie par son identifiant lisible.
 *
 * @param string $slug      Identifiant (« libre », « r4 », « d2 »).
 * @param string $taxonomie Taxonomie.
 */
function bcs_core_terme_par_slug( string $slug, string $taxonomie ): int {
	if ( '' === $slug ) {
		return 0;
	}
	$terme = get_term_by( 'slug', $slug, $taxonomie );
	return $terme ? (int) $terme->term_id : 0;
}

/**
 * Nom d'une équipe absente de la liste, d'après son identifiant (« jds-d4 » => « JDS D4 »).
 *
 * @param string $slug Identifiant.
 */
function bcs_core_nom_equipe_depuis_slug( string $slug ): string {
	return str_replace( 'BANDES', 'Bandes', strtoupper( str_replace( '-', ' ', $slug ) ) );
}

/**
 * Analyse une page de résultats et prépare tout ce que la migration écrira, sans rien écrire.
 *
 * @param WP_Post $page Page d'origine.
 * @return array{brut: array, titre: string, slug: string, contenu: string, date: string, date_publication: bool, equipe_a_creer: array, joueurs_cites: int[], joueurs_absents: string[], vainqueurs: array<string, string>, notes: string[], analyse: array}
 */
function bcs_core_preparer_migration_resultat( WP_Post $page ): array {
	$html     = (string) $page->post_content;
	$t        = bcs_core_analyser_titre_resultat( (string) $page->post_title );
	$equipe   = 'equipe' === $t['type'];
	$feuilles = bcs_core_analyser_feuilles( $html );
	$notes    = array();

	// Date de la compétition : celle du titre, sinon la date de publication de la page.
	$date             = (string) $t['date'];
	$date_publication = '' === $date;
	if ( $date_publication ) {
		$date    = substr( (string) $page->post_date, 0, 10 );
		$notes[] = 'date de publication (pas de date dans le titre)';
	}

	// Termes : discipline et niveau, ou équipe (créée si elle manque, rattachée à son championnat).
	$discipline     = $equipe ? 0 : bcs_core_terme_par_slug( (string) $t['discipline'], 'bcs_discipline' );
	$niveau         = $equipe ? 0 : bcs_core_terme_par_slug( (string) $t['niveau'], 'bcs_niveau' );
	$equipe_id      = $equipe ? bcs_core_terme_par_slug( (string) $t['equipe'], 'bcs_equipe' ) : 0;
	$equipe_a_creer = array();
	if ( $equipe && ! $equipe_id && '' !== (string) $t['equipe'] ) {
		$equipe_a_creer = array(
			'slug'    => (string) $t['equipe'],
			'nom'     => bcs_core_nom_equipe_depuis_slug( (string) $t['equipe'] ),
			'famille' => (string) $t['famille'],
		);
		$notes[]        = sprintf( 'équipe « %s » ajoutée à la liste', $equipe_a_creer['nom'] );
	}
	if ( ! $equipe && ! $discipline ) {
		$notes[] = 'mode de jeu non reconnu';
	}
	if ( $equipe && '' === (string) $t['equipe'] ) {
		$notes[] = 'équipe non reconnue';
	}

	// Rencontre par équipes : adversaire, domicile, scores, joueurs.
	$rencontre = $equipe ? bcs_core_analyser_rencontre( $html ) : array(
		'adversaire' => '',
		'domicile'   => null,
		'matchs'     => array(),
	);
	$lieu      = bcs_core_lieu_migre( bcs_core_analyser_lieu( $html, $feuilles ) );
	if ( $equipe ) {
		$ville = trim( (string) preg_replace( '/\s+[A-E]$/', '', $rencontre['adversaire'] ) );
		$lieu  = true === $rencontre['domicile'] ? 'Au club' : ( false === $rencontre['domicile'] ? $ville : $lieu );
		if ( '' === $rencontre['adversaire'] ) {
			$notes[] = 'adversaire non trouvé';
		}
		// Scores absents de l'ancienne page, précisés depuis par le club.
		$precise = bcs_core_complements_migration()[ (int) $page->ID ]['matchs'] ?? array();
		if ( ! $rencontre['matchs'] && $precise ) {
			$rencontre['matchs'] = $precise;
			$notes[]             = 'score précisé par le club';
		}
		if ( ! $rencontre['matchs'] ) {
			$notes[] = 'score non trouvé';
		}
	}
	$matchs = array();
	foreach ( $rencontre['matchs'] as $match ) {
		$matchs[] = array( 'adversaire' => $rencontre['adversaire'] ) + $match;
	}

	// Joueurs de l'équipe : ceux qui manquent à la liste des joueurs y seront ajoutés (joueurs du club).
	$joueurs_equipe = array();
	$absents        = array();
	if ( $equipe ) {
		foreach ( bcs_core_analyser_composition( $html ) as $nom ) {
			$joueur           = bcs_core_trouver_joueur( $nom );
			$joueurs_equipe[] = array( 'nom' => $joueur ? $joueur->name : bcs_core_nom_propre( $nom ) );
			if ( ! $joueur ) {
				$absents[] = bcs_core_nom_propre( $nom );
			}
		}
	}
	if ( $absents ) {
		$notes[] = 'joueurs ajoutés à la liste : ' . implode( ', ', $absents );
	}

	// Joueurs du club cités dans une compétition individuelle : le résultat apparaît sur leur fiche.
	$joueurs_cites = array();
	if ( ! $equipe ) {
		$contenu = array(
			'id'       => (int) $page->ID,
			'date'     => $date,
			'titre'    => (string) $page->post_title,
			'html'     => $html,
			'resultat' => true,
		);
		foreach ( bcs_core_extraire_joueurs( array( $contenu ) ) as $cite ) {
			$joueur = bcs_core_trouver_joueur( $cite['nom'] );
			if ( $joueur && bcs_core_club_defaut() === get_term_meta( $joueur->term_id, 'bcs_club', true ) ) {
				$joueurs_cites[] = (int) $joueur->term_id;
			}
		}
	}

	// Classement des joueurs du club et vainqueurs des poules, lus dans le texte (« Serge Petit remporte la poule
	// avec 3 victoires », « Laurent Miga de Oissel remporte cette poule »).
	$classement = $equipe ? array(
		'joueurs'    => array(),
		'vainqueurs' => array(),
	) : bcs_core_analyser_classement( $html, bcs_core_joueurs_du_club(), $feuilles );
	$libelles   = array_filter( array_column( $feuilles, 'libelle' ) );
	$precision  = str_starts_with( (string) $t['tour'], 'Finale' ) ? 'de la finale' : ( count( $feuilles ) > 1 || preg_grep( '/^Poule /', $libelles ) ? 'de poule' : 'du tour' );
	$joueurs    = array();
	foreach ( $classement['joueurs'] as $j ) {
		$joueurs[] = array( 'precision' => $precision ) + $j;
	}
	if ( $joueurs ) {
		$notes[] = sprintf( 'classement lu dans le texte : %d joueur(s), %d place(s)', count( $joueurs ), count( array_filter( array_column( $joueurs, 'place' ) ) ) );
	}

	// Feuilles : média de ce site s'il existe, sinon adresse du fichier sur le site du club.
	$lignes    = array();
	$nouveaux  = array();
	foreach ( $feuilles as $f ) {
		$ligne = array(
			'libelle' => $f['libelle'],
			'lieu'    => $equipe ? '' : $f['lieu'],
			'joueurs' => $equipe ? 0 : $f['joueurs'],
		);
		// Vainqueur de la poule venu d'un autre club. Un joueur déjà connu garde le club de sa fiche :
		// un ancien texte ne doit pas le faire changer de club.
		$vainqueur = $classement['vainqueurs'][ $f['libelle'] ] ?? ( 1 === count( $feuilles ) ? ( $classement['vainqueurs'][''] ?? null ) : null );
		$connu     = $vainqueur ? bcs_core_trouver_joueur( $vainqueur['nom'] ) : null;
		if ( $vainqueur && ( $connu || '' !== $vainqueur['club'] ) ) {
			$ligne['vainqueur_nom']  = $connu ? $connu->name : bcs_core_nom_propre( $vainqueur['nom'] );
			$ligne['vainqueur_club'] = '';
			if ( ! $connu ) {
				$nouveaux[ $ligne['vainqueur_nom'] ] = $vainqueur['club'];
			}
		}
		$image = bcs_core_adresse_publique( (string) $f['image'] );
		$pdf   = bcs_core_adresse_publique( (string) $f['pdf'] );
		$id_im = '' === $image ? 0 : bcs_core_media_existant( $image, (int) $f['image_id'] );
		if ( '' !== $pdf ) {
			$id_pdf = bcs_core_media_existant( $pdf );
			if ( $id_pdf ) {
				$ligne['fichier'] = $id_pdf;
			} else {
				$ligne['url'] = $pdf;
			}
			if ( $id_im ) {
				$ligne['apercu'] = $id_im;
			} elseif ( '' !== $image ) {
				$ligne['apercu_url'] = $image;
			}
		} elseif ( '' !== $image ) {
			if ( $id_im ) {
				$ligne['fichier'] = $id_im;
			} else {
				// Image seule : le fichier d'origine à ouvrir, la taille réduite pour l'affichage.
				$ligne['url']        = (string) preg_replace( '/-\d+x\d+(\.\w+)$/', '$1', $image );
				$ligne['apercu_url'] = $image;
			}
		}
		$lignes[] = $ligne;
	}

	$brut = array(
		'type'           => $equipe ? 'equipe' : 'individuel',
		'date'           => $date,
		'discipline'     => $discipline,
		'niveau'         => $niveau,
		'equipe'         => $equipe_id,
		'tour'           => (string) $t['tour'],
		'lieu'           => $lieu,
		'adversaire'     => $rencontre['adversaire'],
		'domicile'       => true === $rencontre['domicile'] ? 1 : 0,
		'matchs'         => $matchs,
		'joueurs_equipe' => $joueurs_equipe,
		'joueurs'        => $joueurs,
		'feuilles'       => $lignes,
		'photo'          => (int) get_post_thumbnail_id( $page ),
	);

	// Titre standard ; la variante (« Cadre 42/2 », « Féminines ») suit le mode de jeu.
	$d = bcs_core_normaliser( $brut, 'bcs_resultat' );
	if ( $equipe_a_creer ) {
		$d['equipe'] = ( 'pierre-lescaut' === $equipe_a_creer['famille'] ? 'PL ' : '' ) . $equipe_a_creer['nom'];
	}
	if ( '' !== (string) $t['variante'] && ! $equipe ) {
		$d['discipline'] = trim( $d['discipline'] . ' ' . $t['variante'] );
	}
	$titre = bcs_core_titre_resultat( $d );
	if ( '' === $titre ) {
		$titre   = bcs_core_titre_propre( (string) $page->post_title );
		$notes[] = 'titre d’origine gardé';
	}

	return array(
		'brut'             => $brut,
		'titre'            => $titre,
		'slug'             => sanitize_title( $titre . ' ' . bcs_core_date_longue( $date ) ),
		'contenu'          => bcs_core_nettoyer_contenu_resultat( $html, array_column( $joueurs, 'nom' ) ),
		'date'             => $date,
		'date_publication' => $date_publication,
		'equipe_a_creer'   => $equipe_a_creer,
		'joueurs_cites'    => $joueurs_cites,
		'joueurs_absents'  => $absents,
		'vainqueurs'       => $nouveaux,
		'notes'            => $notes,
		'analyse'          => $t,
	);
}

/**
 * Copie de tout ce que la migration modifie sur une page, pour l'annulation.
 *
 * @param WP_Post $page Page d'origine.
 */
function bcs_core_origine_page( WP_Post $page ): array {
	$id = (int) $page->ID;
	return array(
		'post_type'     => $page->post_type,
		'post_parent'   => (int) $page->post_parent,
		'post_title'    => $page->post_title,
		'post_name'     => $page->post_name,
		'post_content'  => $page->post_content,
		'post_excerpt'  => $page->post_excerpt,
		'menu_order'    => (int) $page->menu_order,
		'post_date'     => $page->post_date,
		'post_date_gmt' => $page->post_date_gmt,
		'template'      => (string) get_post_meta( $id, '_wp_page_template', true ),
		'thumbnail'     => (int) get_post_thumbnail_id( $page ),
		// Anciennes adresses et dates que WordPress retient lui-même quand elles changent.
		'old_slug'      => get_post_meta( $id, '_wp_old_slug' ),
		'old_date'      => get_post_meta( $id, '_wp_old_date' ),
	);
}

/**
 * Coupe le filtrage du HTML enregistré le temps d'une migration : le contenu d'origine (et son retour,
 * à l'annulation) doit être écrit tel quel, même lancé sans utilisateur (WP-CLI).
 *
 * @param bool $couper Vrai pour couper, faux pour rétablir.
 */
function bcs_core_filtrage_html( bool $couper ): void {
	static $actif = null;
	if ( $couper ) {
		$actif = (bool) has_filter( 'content_save_pre', 'wp_filter_post_kses' );
		kses_remove_filters();
	} elseif ( $actif ) {
		kses_init_filters();
	}
}

/**
 * Migre une page de résultats : même ID, type Résultat, champs remplis, page d'origine gardée pour l'annulation.
 *
 * @param int  $id    Page.
 * @param bool $essai Ne rien écrire.
 * @return array Ligne du rapport.
 */
function bcs_core_migrer_page_resultat( int $id, bool $essai ): array {
	$page = get_post( $id );
	if ( ! $page instanceof WP_Post || 'page' !== $page->post_type ) {
		return array(
			'id'   => $id,
			'etat' => 'ignorée (pas une page)',
		);
	}
	$p = bcs_core_preparer_migration_resultat( $page );

	$ligne = array(
		'id'          => $id,
		'ancien'      => bcs_core_titre_propre( (string) $page->post_title ),
		'titre'       => $p['titre'],
		'date'        => $p['date'],
		'type'        => $p['brut']['type'],
		'lieu'        => $p['brut']['lieu'],
		'adversaire'  => $p['brut']['adversaire'],
		'scores'      => implode( ' ; ', array_map( static fn( $m ) => trim( $m['libelle'] . ' ' . $m['bcs'] . '-' . $m['adverse'] ), $p['brut']['matchs'] ) ),
		'feuilles'    => count( $p['brut']['feuilles'] ),
		'medias'      => count( array_filter( $p['brut']['feuilles'], static fn( $f ) => ! empty( $f['fichier'] ) || ! empty( $f['apercu'] ) ) ),
		'joueurs'     => count( $p['brut']['joueurs_equipe'] ) + count( $p['brut']['joueurs'] ),
		'places'      => count( array_filter( array_column( $p['brut']['joueurs'], 'place' ) ) ),
		'notes'       => implode( ' ; ', $p['notes'] ),
		'etat'        => $essai ? 'serait migrée' : 'migrée',
	);
	if ( $essai ) {
		return $ligne;
	}

	// Équipe absente de la liste : créée et retenue, pour être retirée à l'annulation.
	if ( $p['equipe_a_creer'] ) {
		$famille = bcs_core_terme_par_slug( $p['equipe_a_creer']['famille'], 'bcs_equipe' );
		$terme   = bcs_core_creer_terme( 'bcs_equipe', $p['equipe_a_creer']['slug'], $p['equipe_a_creer']['nom'], $famille );
		if ( $terme ) {
			$crees = (array) get_option( 'bcs_core_termes_migration', array() );
			update_option( 'bcs_core_termes_migration', array_values( array_unique( array_merge( $crees, array( $terme ) ) ) ), false );
			$p['brut']['equipe'] = $terme;
		}
	}

	// Joueurs ajoutés à la liste : retenus, pour être retirés à l'annulation s'ils ne servent plus.
	// Les vainqueurs de poule inconnus rejoignent la liste avec leur club.
	if ( $p['joueurs_absents'] || $p['vainqueurs'] ) {
		$ajoutes = array();
		foreach ( array_fill_keys( $p['joueurs_absents'], null ) + $p['vainqueurs'] as $nom => $club ) {
			$joueur = bcs_core_joueur( (string) $nom, $club );
			if ( $joueur ) {
				update_term_meta( $joueur, 'bcs_import', true );
				$ajoutes[] = $joueur;
			}
		}
		$crees = (array) get_option( 'bcs_core_joueurs_migration', array() );
		update_option( 'bcs_core_joueurs_migration', array_values( array_unique( array_merge( $crees, $ajoutes ) ) ), false );
	}

	$origine = bcs_core_origine_page( $page );

	bcs_core_filtrage_html( true );
	add_post_meta( $id, 'bcs_origine', wp_slash( $origine ), true );
	$maj = array(
		'ID'           => $id,
		'post_type'    => 'bcs_resultat',
		'post_parent'  => 0,
		'menu_order'   => 0,
		'post_title'   => $p['titre'],
		'post_name'    => $p['slug'],
		'post_content' => $p['contenu'],
	);
	// Les listes « derniers résultats » suivent la date de la compétition.
	if ( ! $p['date_publication'] ) {
		$maj['post_date']     = $p['date'] . ' 12:00:00';
		$maj['post_date_gmt'] = get_gmt_from_date( $maj['post_date'] );
		$maj['edit_date']     = true;
	}
	$resultat = wp_update_post( wp_slash( $maj ), true );
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		delete_post_meta( $id, 'bcs_origine' );
		$ligne['etat'] = 'erreur : ' . $resultat->get_error_message();
		return $ligne;
	}
	delete_post_meta( $id, '_wp_page_template' );

	bcs_core_enregistrer_donnees_resultat( $id, $p['brut'] );
	if ( $p['joueurs_cites'] ) {
		wp_set_object_terms( $id, $p['joueurs_cites'], 'bcs_joueur', true );
	}
	clean_post_cache( $id );
	return $ligne;
}

/**
 * Remet une page migrée (fiche Résultat ou compte rendu) dans son état d'origine : type, parent, titre, adresse,
 * contenu, dates, modèle. Les champs et termes ajoutés sont retirés.
 *
 * @param int  $id    Contenu migré.
 * @param bool $essai Ne rien écrire.
 * @return string État.
 */
function bcs_core_annuler_migration( int $id, bool $essai ): string {
	$origine = get_post_meta( $id, 'bcs_origine', true );
	if ( ! is_array( $origine ) || empty( $origine['post_type'] ) ) {
		return 'ignoré (pas issu d’une migration)';
	}
	if ( $essai ) {
		return 'serait remise en page';
	}

	bcs_core_filtrage_html( true );
	$resultat = wp_update_post(
		wp_slash(
			array(
				'ID'            => $id,
				'post_type'     => $origine['post_type'],
				'post_parent'   => (int) $origine['post_parent'],
				'post_title'    => $origine['post_title'],
				'post_name'     => $origine['post_name'],
				'post_content'  => $origine['post_content'],
				'post_excerpt'  => $origine['post_excerpt'],
				'menu_order'    => (int) $origine['menu_order'],
				'post_date'     => $origine['post_date'],
				'post_date_gmt' => $origine['post_date_gmt'],
				'edit_date'     => true,
			)
		),
		true
	);
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		return 'erreur : ' . $resultat->get_error_message();
	}

	wp_delete_object_term_relationships( $id, array( 'bcs_type', 'bcs_saison', 'bcs_discipline', 'bcs_niveau', 'bcs_equipe', 'bcs_joueur', 'category', 'post_tag', 'post_format' ) );
	foreach ( array_keys( (array) get_post_meta( $id ) ) as $cle ) {
		if ( str_starts_with( (string) $cle, 'bcs_' ) ) {
			delete_post_meta( $id, $cle );
		}
	}
	foreach ( array( '_wp_old_slug' => 'old_slug', '_wp_old_date' => 'old_date' ) as $cle => $champ ) {
		delete_post_meta( $id, $cle );
		foreach ( (array) ( $origine[ $champ ] ?? array() ) as $valeur ) {
			add_post_meta( $id, $cle, wp_slash( $valeur ) );
		}
	}
	if ( '' !== (string) $origine['template'] ) {
		update_post_meta( $id, '_wp_page_template', $origine['template'] );
	}
	if ( (int) $origine['thumbnail'] ) {
		set_post_thumbnail( $id, (int) $origine['thumbnail'] );
	} else {
		delete_post_thumbnail( $id );
	}
	clean_post_cache( $id );
	return 'remise en page';
}

/**
 * Retire les équipes et les joueurs ajoutés par la migration, si plus aucun résultat ne les utilise.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de termes retirés.
 */
function bcs_core_retirer_termes_migration( bool $essai ): int {
	return bcs_core_retirer_termes_crees( 'bcs_core_termes_migration', 'bcs_equipe', $essai )
		+ bcs_core_retirer_termes_crees( 'bcs_core_joueurs_migration', 'bcs_joueur', $essai );
}

/**
 * Retire les termes créés par la migration et retenus dans une option, s'ils ne servent plus.
 *
 * @param string $option    Option qui les retient.
 * @param string $taxonomie Taxonomie.
 * @param bool   $essai     Ne rien écrire.
 * @return int Nombre de termes retirés.
 */
function bcs_core_retirer_termes_crees( string $option, string $taxonomie, bool $essai ): int {
	$retires = 0;
	$gardes  = array();
	foreach ( (array) get_option( $option, array() ) as $terme ) {
		$t = get_term( (int) $terme, $taxonomie );
		if ( ! $t instanceof WP_Term ) {
			continue;
		}
		if ( $t->count > 0 && ! $essai ) {
			$gardes[] = (int) $terme;
			continue;
		}
		if ( ! $essai ) {
			wp_delete_term( (int) $terme, $taxonomie );
		}
		++$retires;
	}
	if ( ! $essai ) {
		if ( $gardes ) {
			update_option( $option, $gardes, false );
		} else {
			delete_option( $option );
		}
	}
	return $retires;
}

/**
 * Sommaires de saison 2012 à 2016 dont les pages de résultats ont disparu : leurs lignes deviennent des fiches légères.
 *
 * @return int[]
 */
function bcs_core_sommaires_a_fiches(): array {
	return array( 3331, 4668, 5937, 7114 );
}

/**
 * Crée les fiches légères (titre, date, mode de jeu ou équipe, lieu) des lignes des sommaires 2012 à 2016.
 * Chaque fiche reprend l'ID de l'ancienne page s'il est libre, et le retient (« bcs_ancien_id ») :
 * l'ancienne adresse ?page_id= mène à la fiche.
 *
 * @param bool $essai Ne rien écrire.
 * @return array<int, array> Lignes du rapport.
 */
function bcs_core_creer_fiches_legeres( bool $essai ): array {
	$lignes = array();
	foreach ( bcs_core_sommaires_a_fiches() as $sommaire ) {
		$page = get_post( $sommaire );
		if ( ! $page instanceof WP_Post ) {
			continue;
		}
		foreach ( bcs_core_analyser_sommaire( (string) $page->post_content ) as $entree ) {
			$ancien = $entree['ancien_id'];
			$t      = bcs_core_analyser_titre_resultat( $entree['titre'] );
			$equipe = 'equipe' === $t['type'];
			$info   = bcs_core_analyser_ligne_sommaire( $entree['ligne'], $equipe );
			$ligne  = array(
				'id'         => $ancien,
				'ancien'     => $entree['titre'],
				'titre'      => '',
				'date'       => (string) $t['date'],
				'type'       => $t['type'],
				'lieu'       => bcs_core_lieu_migre( $info['lieu'] ),
				'adversaire' => $info['adversaire'],
				'scores'     => '',
				'feuilles'   => 0,
				'medias'     => 0,
				'joueurs'    => 0,
				'notes'      => 'fiche légère (sommaire ' . $sommaire . ')',
				'etat'       => '',
			);

			// Page encore là (ou fiche déjà créée) : rien à faire.
			$existant = get_post( $ancien );
			if ( $existant && in_array( $existant->post_type, array( 'page', 'post', 'bcs_resultat' ), true ) ) {
				$ligne['etat'] = 'ignorée (le contenu existe)';
				$lignes[]      = $ligne;
				continue;
			}
			if ( bcs_core_fiche_par_ancien_id( $ancien ) ) {
				$ligne['etat'] = 'ignorée (fiche déjà créée)';
				$lignes[]      = $ligne;
				continue;
			}
			if ( '' === $ligne['date'] ) {
				$ligne['etat'] = 'ignorée (sans date)';
				$lignes[]      = $ligne;
				continue;
			}

			$brut = array(
				'type'       => $equipe ? 'equipe' : 'individuel',
				'date'       => $ligne['date'],
				'discipline' => $equipe ? 0 : bcs_core_terme_par_slug( (string) $t['discipline'], 'bcs_discipline' ),
				'niveau'     => $equipe ? 0 : bcs_core_terme_par_slug( (string) $t['niveau'], 'bcs_niveau' ),
				'equipe'     => $equipe ? bcs_core_terme_par_slug( (string) $t['equipe'], 'bcs_equipe' ) : 0,
				'tour'       => '' !== (string) $t['tour'] ? (string) $t['tour'] : $info['tour'],
				'lieu'       => $ligne['lieu'],
				'adversaire' => $info['adversaire'],
				'domicile'   => true === $info['domicile'] ? 1 : 0,
			);
			$d    = bcs_core_normaliser( $brut, 'bcs_resultat' );
			if ( '' !== (string) $t['variante'] && ! $equipe ) {
				$d['discipline'] = trim( $d['discipline'] . ' ' . $t['variante'] );
			}
			$titre = bcs_core_titre_resultat( $d );
			if ( '' === $titre ) {
				$titre = bcs_core_titre_propre( $entree['titre'] );
			}
			$ligne['titre'] = $titre;
			$libre          = ! $existant;
			if ( ! $libre ) {
				$ligne['notes'] .= ' ; ancien ID occupé, nouvel ID';
			}
			if ( $essai ) {
				$ligne['etat'] = 'serait créée';
				$lignes[]      = $ligne;
				continue;
			}

			$nouvelle = array(
				'post_type'     => 'bcs_resultat',
				'post_status'   => 'publish',
				'post_title'    => $titre,
				'post_name'     => sanitize_title( $titre . ' ' . bcs_core_date_longue( $ligne['date'] ) ),
				'post_content'  => '',
				'post_date'     => $ligne['date'] . ' 12:00:00',
				'post_date_gmt' => get_gmt_from_date( $ligne['date'] . ' 12:00:00' ),
			);
			if ( $libre ) {
				$nouvelle['import_id'] = $ancien;
			}
			$id = wp_insert_post( wp_slash( $nouvelle ), true );
			if ( is_wp_error( $id ) ) {
				$ligne['etat'] = 'erreur : ' . $id->get_error_message();
				$lignes[]      = $ligne;
				continue;
			}
			bcs_core_enregistrer_donnees_resultat( (int) $id, $brut );
			update_post_meta( (int) $id, 'bcs_leger', true );
			update_post_meta( (int) $id, 'bcs_ancien_id', $ancien );
			update_post_meta( (int) $id, 'bcs_sommaire', $sommaire );
			$ligne['id']   = (int) $id;
			$ligne['etat'] = 'créée';
			$lignes[]      = $ligne;
		}
	}
	return $lignes;
}

/**
 * Fiche créée pour une ancienne page disparue.
 *
 * @param int $ancien ID de l'ancienne page.
 */
function bcs_core_fiche_par_ancien_id( int $ancien ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => 'bcs_ancien_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $ancien, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'no_found_rows'  => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Supprime les fiches légères créées depuis les sommaires.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de fiches supprimées.
 */
function bcs_core_supprimer_fiches_legeres( bool $essai ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => 'bcs_sommaire', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'no_found_rows'  => true,
		)
	);
	if ( ! $essai ) {
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
	}
	return count( $ids );
}

/**
 * Retire (dépublie) les sommaires de saison : l'archive des résultats, filtrée par saison, les remplace,
 * et leurs adresses y mènent (bcs_core_sommaires_saison()). Le statut d'origine est retenu pour l'annulation.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de sommaires retirés.
 */
function bcs_core_retirer_sommaires( bool $essai ): int {
	return bcs_core_retirer_pages( array_keys( bcs_core_sommaires_saison() ), $essai );
}

/**
 * Dépublie des pages remplacées par une liste automatique (sommaires de saison, archives des animations), en
 * retenant leur statut, leur adresse et leurs dates pour l'annulation.
 *
 * @param int[] $ids   Pages.
 * @param bool  $essai Ne rien écrire.
 * @return int Nombre de pages retirées.
 */
function bcs_core_retirer_pages( array $ids, bool $essai ): int {
	$retires = 0;
	foreach ( $ids as $id ) {
		if ( 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		if ( ! $essai ) {
			$page = get_post( $id );
			update_post_meta(
				$id,
				'bcs_sommaire_statut',
				array(
					'post_status'   => $page->post_status,
					'post_name'     => $page->post_name,
					'post_date'     => $page->post_date,
					'post_date_gmt' => $page->post_date_gmt,
				)
			);
			bcs_core_filtrage_html( true );
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			);
			bcs_core_filtrage_html( false );
		}
		++$retires;
	}
	return $retires;
}

/**
 * Remet en ligne les sommaires retirés par la migration.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de sommaires remis.
 */
function bcs_core_remettre_sommaires( bool $essai ): int {
	return bcs_core_remettre_pages( array_keys( bcs_core_sommaires_saison() ), $essai );
}

/**
 * Remet en ligne des pages retirées par bcs_core_retirer_pages().
 *
 * @param int[] $ids   Pages.
 * @param bool  $essai Ne rien écrire.
 * @return int Nombre de pages remises.
 */
function bcs_core_remettre_pages( array $ids, bool $essai ): int {
	$remis = 0;
	foreach ( $ids as $id ) {
		$avant = get_post_meta( $id, 'bcs_sommaire_statut', true );
		if ( ! is_array( $avant ) || empty( $avant['post_status'] ) ) {
			continue;
		}
		if ( ! $essai ) {
			bcs_core_filtrage_html( true );
			wp_update_post(
				wp_slash(
					array(
						'ID'            => $id,
						'post_status'   => $avant['post_status'],
						'post_name'     => $avant['post_name'],
						'post_date'     => $avant['post_date'],
						'post_date_gmt' => $avant['post_date_gmt'],
						'edit_date'     => true,
					)
				)
			);
			bcs_core_filtrage_html( false );
			delete_post_meta( $id, 'bcs_sommaire_statut' );
		}
		++$remis;
	}
	return $remis;
}

/**
 * Pages de la vie du club à convertir en comptes rendus (articles) : les pages rangées sous Vie du club (35),
 * et les pages à la racine qui racontent un évènement (soirée, galette, assemblée…). Les pages de structure
 * (Vie du club, archives de saison, sommaires) restent des pages.
 *
 * @param bool $migrees Vrai pour les comptes rendus issus d'une migration.
 * @return int[]
 */
function bcs_core_pages_comptes_rendus( bool $migrees = false ): array {
	$args = array(
		'post_type'      => $migrees ? 'post' : 'page',
		'post_status'    => $migrees ? 'any' : array( 'publish', 'private' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'orderby'        => 'ID',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);
	if ( $migrees ) {
		$args['meta_key'] = 'bcs_origine'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		return array_map( 'intval', get_posts( $args ) );
	}

	$structure = array_merge( array( 35, 7188, 15811 ), array_keys( bcs_core_sommaires_saison() ) );
	$evenement = '/\b(?:soiree|galette|assemblee|beaujolais|tac.?tac|quilles|petanque|casin|tournoi|visite|rentree|anniversaire|\d+\s+ans|ouvre\s+ses\s+portes|portes?\s+ouvertes?|carrefour|forum|randonnee|pot\s+d.accueil)\b/u';
	$pages     = array();
	foreach ( get_posts( $args ) as $id ) {
		$page  = get_post( $id );
		$titre = bcs_core_replier( wp_strip_all_tags( (string) $page->post_title ) );
		if ( in_array( (int) $id, $structure, true ) || preg_match( '/^archives?\b/u', $titre ) ) {
			continue;
		}
		$vie = in_array( 35, array_map( 'intval', get_post_ancestors( $page ) ), true );
		if ( ! $vie && ( 0 !== (int) $page->post_parent || ! preg_match( $evenement, $titre ) ) ) {
			continue;
		}
		if ( bcs_core_est_page_resultat( (string) $page->post_title, (string) $page->post_content ) ) {
			continue;
		}
		$pages[] = (int) $id;
	}
	return $pages;
}

/**
 * Mise en page et jeu d'un compte rendu, devinés d'après son titre (voir bcs_core_modeles_compte_rendu()).
 *
 * @param string $titre Titre.
 * @return array{modele: string, jeu: string}
 */
function bcs_core_deviner_compte_rendu( string $titre ): array {
	$t = bcs_core_replier( $titre );
	if ( preg_match( '/\bassemblee\b/u', $t ) ) {
		return array( 'modele' => 'assemblee', 'jeu' => '' );
	}
	if ( preg_match( '/\bgalette\b/u', $t ) ) {
		return array( 'modele' => 'galette', 'jeu' => '' );
	}
	if ( preg_match( '/\bbeaujolais\b|anniversaire|\b\d+\s+ans\b|pot\s+d.accueil/u', $t ) ) {
		return array( 'modele' => 'festive', 'jeu' => '' );
	}
	if ( preg_match( '/\bformation\b|sportifs|\bsport\b|carrefour|forum|portes?\s+ouvertes?|visite|randonnee|arbitrage|promotion/u', $t ) ) {
		return array( 'modele' => 'autre', 'jeu' => '' );
	}
	$jeux = array(
		'5-quilles' => '/\b5\s+quilles\b/u',
		'tac-tac'   => '/\btac.?tac\b/u',
		'petanque'  => '/\bpetanque\b/u',
		'casin'     => '/\bcasin\b/u',
		'4-billes'  => '/\b4\s+billes\b/u',
		'3-bandes'  => '/\b3\s+bandes\b/u',
	);
	foreach ( $jeux as $jeu => $motif ) {
		if ( preg_match( $motif, $t ) ) {
			return array( 'modele' => 'jeu', 'jeu' => $jeu );
		}
	}
	if ( preg_match( '/\btournoi\b|flechettes|cartes|bowling|bille\s+d.or|challenge/u', $t ) ) {
		return array( 'modele' => 'jeu', 'jeu' => 'autre' );
	}
	return array( 'modele' => 'autre', 'jeu' => '' );
}

/**
 * Convertit une page de la vie du club en compte rendu (article) : même ID, même titre, même adresse,
 * même texte, même date ; la page d'origine est gardée pour l'annulation.
 *
 * @param int  $id    Page.
 * @param bool $essai Ne rien écrire.
 * @return array Ligne du rapport.
 */
function bcs_core_migrer_compte_rendu( int $id, bool $essai ): array {
	$page = get_post( $id );
	if ( ! $page instanceof WP_Post || 'page' !== $page->post_type ) {
		return array(
			'id'   => $id,
			'etat' => 'ignorée (pas une page)',
		);
	}
	$devine = bcs_core_deviner_compte_rendu( (string) $page->post_title );
	$ligne  = array(
		'id'     => $id,
		'titre'  => wp_strip_all_tags( html_entity_decode( (string) $page->post_title, ENT_QUOTES, 'UTF-8' ) ),
		'date'   => substr( (string) $page->post_date, 0, 10 ),
		'modele' => bcs_core_modeles_compte_rendu()[ $devine['modele'] ],
		'jeu'    => '' === $devine['jeu'] ? '' : bcs_core_jeux()[ $devine['jeu'] ],
		'etat'   => $essai ? 'serait convertie' : 'convertie',
	);
	if ( $essai ) {
		return $ligne;
	}

	bcs_core_filtrage_html( true );
	add_post_meta( $id, 'bcs_origine', wp_slash( bcs_core_origine_page( $page ) ), true );
	$resultat = wp_update_post(
		wp_slash(
			array(
				'ID'          => $id,
				'post_type'   => 'post',
				'post_parent' => 0,
				'menu_order'  => 0,
			)
		),
		true
	);
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		delete_post_meta( $id, 'bcs_origine' );
		$ligne['etat'] = 'erreur : ' . $resultat->get_error_message();
		return $ligne;
	}
	delete_post_meta( $id, '_wp_page_template' );
	update_post_meta( $id, 'bcs_modele_cr', $devine['modele'] );
	if ( '' !== $devine['jeu'] ) {
		update_post_meta( $id, 'bcs_jeu', $devine['jeu'] );
	}
	clean_post_cache( $id );
	return $ligne;
}

/**
 * Premier jour de la saison d'une date (1er septembre) : « 2026-09-01 » pour le 6 décembre 2026.
 *
 * @param string $date Date AAAA-MM-JJ.
 */
function bcs_core_debut_saison( string $date ): string {
	$saison = bcs_core_saison( $date );
	return '' === $saison ? '' : substr( $saison, 0, 4 ) . '-09-01';
}

/**
 * Reprend dans l'agenda les dates de la saison en cours de l'ancienne page Agenda (140), passées comprises :
 * l'agenda de la saison est complet dès la mise en ligne. Une date passée est reliée au résultat du même jour.
 * Les dates créées sont marquées (« bcs_import_agenda ») : l'annulation les supprime.
 *
 * @param bool   $essai  Ne rien écrire.
 * @param string $depuis Première date reprise (AAAA-MM-JJ), le début de la saison en cours par défaut.
 * @return array<int, array> Lignes du rapport.
 */
function bcs_core_importer_agenda( bool $essai, string $depuis = '' ): array {
	require_once BCS_CORE_DIR . 'includes/extraction-agenda.php';
	$depuis = bcs_core_date_valide( $depuis ) ? $depuis : bcs_core_debut_saison( current_time( 'Y-m-d' ) );
	$page   = get_post( 140 );
	if ( ! $page instanceof WP_Post ) {
		return array();
	}

	$lignes  = array();
	$ajoutes = array();
	foreach ( bcs_core_analyser_page_agenda( (string) $page->post_content ) as $date ) {
		$equipe = 'equipe' === $date['type'];
		$brut   = array(
			'type'       => $date['type'],
			'date'       => $date['date'],
			'heure'      => '',
			'discipline' => 'individuel' === $date['type'] ? bcs_core_terme_par_slug( (string) $date['discipline'], 'bcs_discipline' ) : 0,
			'niveau'     => 'individuel' === $date['type'] ? bcs_core_terme_par_slug( (string) $date['niveau'], 'bcs_niveau' ) : 0,
			'equipe'     => $equipe ? bcs_core_terme_par_slug( (string) $date['equipe'], 'bcs_equipe' ) : 0,
			'tour'       => (string) ( $date['tour'] ?? '' ),
			'lieu'       => (string) $date['lieu'],
			'adversaire' => (string) ( $date['adversaire'] ?? '' ),
			'domicile'   => ! empty( $date['domicile'] ) ? 1 : 0,
			'poules'     => $date['poules'] ?? array(),
			'engages'    => $date['engages'] ?? array(),
			'groupes'    => $date['groupes'] ?? array(),
			'animateur'  => (string) ( $date['animateur'] ?? '' ),
		);
		$d     = bcs_core_normaliser( $brut, 'bcs_agenda' );
		$titre = bcs_core_titre_genere( $d, 'bcs_agenda' );
		$ligne = array(
			'date'  => $date['date'],
			'titre' => $titre,
			'lieu'  => $brut['lieu'],
			'texte' => $date['texte'],
			'etat'  => '',
		);

		if ( $date['date'] < $depuis ) {
			$ligne['etat'] = 'saison passée, non reprise';
		} elseif ( bcs_core_date_agenda_existante( $date['date'], $titre ) ) {
			$ligne['etat'] = 'déjà dans l’agenda';
		} elseif ( $essai ) {
			$ligne['etat'] = 'serait ajoutée';
		} else {
			// Joueurs engagés absents de la liste : ajoutés, et retenus pour l'annulation.
			foreach ( $brut['engages'] as $engage ) {
				if ( ! bcs_core_trouver_joueur( $engage['nom'] ) ) {
					$joueur = bcs_core_joueur( $engage['nom'] );
					if ( $joueur ) {
						update_term_meta( $joueur, 'bcs_import', true );
						$ajoutes[] = $joueur;
					}
				}
			}
			$id = wp_insert_post(
				array(
					'post_type'   => 'bcs_agenda',
					'post_status' => 'publish',
					'post_title'  => '',
					'bcs'         => wp_slash( $brut ),
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				$ligne['etat'] = 'erreur : ' . $id->get_error_message();
			} else {
				bcs_core_enregistrer_date_agenda( (int) $id, $brut );
				update_post_meta( (int) $id, 'bcs_import_agenda', 140 );
				$ligne['etat'] = bcs_core_relier_date_au_resultat( (int) $id ) ? 'ajoutée, reliée à son résultat' : 'ajoutée';
			}
		}
		$lignes[] = $ligne;
	}
	if ( $ajoutes ) {
		$crees = (array) get_option( 'bcs_core_joueurs_migration', array() );
		update_option( 'bcs_core_joueurs_migration', array_values( array_unique( array_merge( $crees, $ajoutes ) ) ), false );
	}
	return $lignes;
}

/**
 * Vrai si l'agenda a déjà une date ce jour-là sous ce titre.
 *
 * @param string $date  Date AAAA-MM-JJ.
 * @param string $titre Titre.
 */
function bcs_core_date_agenda_existante( string $date, string $titre ): bool {
	foreach ( get_posts(
		array(
			'post_type'      => 'bcs_agenda',
			'post_status'    => array( 'publish', 'future', 'draft', 'private' ),
			'posts_per_page' => -1,
			'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $date, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'no_found_rows'  => true,
		)
	) as $existante ) {
		if ( $existante->post_title === $titre ) {
			return true;
		}
	}
	return false;
}

/**
 * Supprime les dates reprises de l'ancienne page Agenda.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de dates supprimées.
 */
function bcs_core_supprimer_agenda_importe( bool $essai ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'bcs_agenda',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => 'bcs_import_agenda', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'no_found_rows'  => true,
		)
	);
	if ( ! $essai ) {
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
	}
	return count( $ids );
}

/*
 * ---------------------------------------------------------------------------
 * Dates de l'ancienne page Agenda reliées aux résultats du même jour
 * ---------------------------------------------------------------------------
 */

/**
 * Relie deux à deux une date d'agenda et un résultat (« Voir le résultat » dans l'agenda, date d'origine
 * du résultat), si ni l'un ni l'autre n'est déjà relié ailleurs.
 *
 * @param int $date     Date d'agenda.
 * @param int $resultat Résultat.
 */
function bcs_core_relier_date_et_resultat( int $date, int $resultat ): bool {
	if ( get_post_meta( $date, 'bcs_resultat_id', true ) || get_post_meta( $resultat, 'bcs_agenda_id', true ) ) {
		return false;
	}
	update_post_meta( $date, 'bcs_resultat_id', $resultat );
	update_post_meta( $resultat, 'bcs_agenda_id', $date );
	return true;
}

/**
 * Vrai si une date d'agenda et un résultat parlent de la même compétition : même jour, même genre, et même
 * discipline et niveau (individuel) ou même équipe (rencontre), quand l'un et l'autre les connaissent.
 *
 * @param int $date     Date d'agenda.
 * @param int $resultat Résultat.
 */
function bcs_core_date_du_resultat( int $date, int $resultat ): bool {
	$r = bcs_core_resultat( $resultat );
	if ( (string) get_post_meta( $date, 'bcs_date', true ) !== $r['date'] || bcs_core_terme( $date, 'bcs_genre', 'slug' ) !== $r['type'] ) {
		return false;
	}
	$taxonomies = 'equipe' === $r['type'] ? array( 'bcs_equipe' => $r['equipe'] ) : array(
		'bcs_discipline' => $r['discipline'],
		'bcs_niveau'     => $r['niveau'],
	);
	foreach ( $taxonomies as $taxonomie => $terme ) {
		$de_la_date = (int) bcs_core_terme( $date, $taxonomie, 'term_id' );
		if ( $terme && $de_la_date && $de_la_date !== (int) $terme->term_id ) {
			return false;
		}
	}
	return true;
}

/**
 * Relie une date d'agenda passée au résultat publié du même jour qui lui correspond, s'il n'en a pas déjà un.
 *
 * @param int $date Date d'agenda.
 * @return int Résultat relié, ou 0.
 */
function bcs_core_relier_date_au_resultat( int $date ): int {
	$jour = (string) get_post_meta( $date, 'bcs_date', true );
	if ( ! bcs_core_date_valide( $jour ) || $jour > current_time( 'Y-m-d' ) || get_post_meta( $date, 'bcs_resultat_id', true ) ) {
		return 0;
	}
	foreach ( get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => 'bcs_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $jour, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'no_found_rows'  => true,
		)
	) as $resultat ) {
		if ( bcs_core_date_du_resultat( $date, (int) $resultat ) && bcs_core_relier_date_et_resultat( $date, (int) $resultat ) ) {
			return (int) $resultat;
		}
	}
	return 0;
}

/*
 * ---------------------------------------------------------------------------
 * Dates reconstituées : l'agenda des saisons passées, tiré des résultats et des comptes rendus
 * ---------------------------------------------------------------------------
 */

/**
 * Donne une date d'agenda (meta bcs_reconstituee) à chaque résultat et à chaque compte rendu publié qui n'en a pas :
 * l'administration de l'agenda montre alors toutes les saisons, avec « Modifier le résultat » ou
 * « Modifier le compte rendu » sur chaque date passée. Sur le site, une date reconstituée s'affiche comme
 * son résultat ou son compte rendu (bcs_core_entrees_agenda()) : l'agenda public ne change pas.
 *
 * @param bool $essai Ne rien écrire.
 * @return array<int, array{date:string, titre:string, genre:string, etat:string}>
 */
function bcs_core_reconstituer_agenda( bool $essai ): array {
	$lignes   = array();
	$contenus = array();

	foreach ( get_posts(
		array(
			'post_type'      => 'bcs_resultat',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	) as $id ) {
		$r = bcs_core_resultat( (int) $id );
		$contenus[] = array(
			'id'     => (int) $id,
			'jour'   => $r['date'],
			'genre'  => $r['type'],
			'termes' => array(
				'bcs_discipline' => $r['discipline'] ? array( (int) $r['discipline']->term_id ) : array(),
				'bcs_niveau'     => $r['niveau'] ? array( (int) $r['niveau']->term_id ) : array(),
				'bcs_equipe'     => $r['equipe'] ? array( (int) $r['equipe']->term_id ) : array(),
			),
			'metas'  => array(
				'bcs_tour'        => $r['tour'],
				'bcs_lieu'        => $r['lieu'],
				'bcs_adversaire'  => $r['adversaire'],
				'bcs_domicile'    => $r['domicile'] ? '1' : '',
				'bcs_resultat_id' => (int) $id,
			),
		);
	}

	foreach ( get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
			'meta_key'       => 'bcs_modele_cr', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	) as $article ) {
		$contenus[] = array(
			'id'     => (int) $article->ID,
			'jour'   => bcs_core_jour_du_compte_rendu( $article ),
			'genre'  => 'vie-du-club',
			'termes' => array(),
			'metas'  => array(
				'bcs_modele_cr'       => bcs_core_modele_cr( get_post_meta( $article->ID, 'bcs_modele_cr', true ) ),
				'bcs_jeu'             => (string) get_post_meta( $article->ID, 'bcs_jeu', true ),
				'bcs_compte_rendu_id' => (int) $article->ID,
			),
		);
	}

	wp_defer_term_counting( true );
	foreach ( $contenus as $c ) {
		$titre = html_entity_decode( get_the_title( $c['id'] ), ENT_QUOTES, 'UTF-8' );
		$ligne = array(
			'date'  => $c['jour'],
			'titre' => $titre,
			'genre' => $c['genre'],
			'etat'  => 'créée',
		);
		$lie = (int) get_post_meta( $c['id'], 'bcs_agenda_id', true );
		if ( $lie && get_post( $lie ) ) {
			continue; // Déjà une date dans l'agenda (même en brouillon) : rien à reconstituer.
		}
		if ( ! bcs_core_date_valide( $c['jour'] ) || $c['jour'] > current_time( 'Y-m-d' ) ) {
			$ligne['etat'] = 'ignorée : date inconnue ou à venir';
			$lignes[]      = $ligne;
			continue;
		}
		if ( ! $essai ) {
			$date = wp_insert_post(
				array(
					'post_type'   => 'bcs_agenda',
					'post_status' => 'publish',
					'post_title'  => $titre,
					'post_date'   => $c['jour'] . ' 12:00:00',
					'meta_input'  => array_filter( $c['metas'] ) + array(
						'bcs_date'         => $c['jour'],
						'bcs_reconstituee' => 1,
					),
				),
				true
			);
			if ( is_wp_error( $date ) ) {
				$ligne['etat'] = 'erreur : ' . $date->get_error_message();
				$lignes[]      = $ligne;
				continue;
			}
			wp_set_object_terms( $date, array( $c['genre'] ), 'bcs_genre' );
			foreach ( $c['termes'] as $taxonomie => $termes ) {
				if ( $termes ) {
					wp_set_object_terms( $date, $termes, $taxonomie );
				}
			}
			update_post_meta( $c['id'], 'bcs_agenda_id', (int) $date );
		}
		$lignes[] = $ligne;
	}
	wp_defer_term_counting( false );
	usort( $lignes, static fn( $a, $b ) => strcmp( $a['date'], $b['date'] ) );
	return $lignes;
}

/**
 * Supprime les dates reconstituées ; leurs résultats et comptes rendus n'ont plus de date d'agenda.
 *
 * @param bool $essai Ne rien écrire.
 * @return int Nombre de dates (à) supprimer.
 */
function bcs_core_supprimer_agenda_reconstitue( bool $essai ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'bcs_agenda',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => 'bcs_reconstituee', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'no_found_rows'  => true,
		)
	);
	if ( ! $essai ) {
		foreach ( $ids as $id ) {
			foreach ( array( 'bcs_resultat_id', 'bcs_compte_rendu_id' ) as $cle ) {
				$contenu = (int) get_post_meta( (int) $id, $cle, true );
				if ( $contenu && (int) get_post_meta( $contenu, 'bcs_agenda_id', true ) === (int) $id ) {
					delete_post_meta( $contenu, 'bcs_agenda_id' );
				}
			}
			wp_delete_post( (int) $id, true );
		}
	}
	return count( $ids );
}
