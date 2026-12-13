<?php
/**
 * Commandes WP-CLI du club : « wp bcs joueurs importer », « wp bcs lieux importer », « wp bcs resultats migrer »,
 * « wp bcs comptes-rendus migrer », « wp bcs comptes-rendus formulaire », « wp bcs agenda importer »,
 * « wp bcs agenda reconstituer ».
 *
 * Toute commande qui modifie le contenu a un mode --dry-run (rien n'est écrit) et une annulation (--annuler).
 * À lancer d'abord dans WordPress Playground, jamais directement sur le site de production.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

require_once BCS_CORE_DIR . 'includes/extraction-joueurs.php';
require_once BCS_CORE_DIR . 'includes/formulaire-compte-rendu.php';
require_once BCS_CORE_DIR . 'includes/conversion-comptes-rendus.php';

/**
 * Contenus du site à analyser : pages, articles et résultats publiés ou privés.
 *
 * @return array<int, array{id: int, date: string, titre: string, html: string, resultat: bool}>
 */
function bcs_core_contenus_a_analyser(): array {
	$contenus = array();
	$ids      = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'bcs_resultat' ),
			'post_status'    => array( 'publish', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	foreach ( $ids as $id ) {
		$post       = get_post( $id );
		$titre      = (string) $post->post_title;
		$contenus[] = array(
			'id'       => (int) $id,
			'date'     => (string) $post->post_date,
			'titre'    => $titre,
			'html'     => (string) $post->post_content,
			// Un résultat cite sans club les joueurs du BCS (anciens résultats : pages titrées « Libre R4 T2 – … »).
			'resultat' => 'bcs_resultat' === $post->post_type || (bool) preg_match( '/\b(?:[TRNDJ]\d|Prologue|Finale)\b/iu', $titre ),
		);
	}
	return $contenus;
}

/**
 * Liste des joueurs du club.
 */
class BCS_Core_Commande_Joueurs {

	/**
	 * Remplit la liste des joueurs avec les noms cités dans les résultats, les comptes rendus et les pages.
	 *
	 * Un joueur déjà dans la liste (aux accents près) n'est pas modifié. Les joueurs ajoutés sont marqués
	 * « importés » : --annuler les retire, sauf ceux qui ont été utilisés ou corrigés depuis.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Retire les joueurs importés qui ne sont utilisés nulle part.
	 *
	 * [--rapport=<fichier>]
	 * : Écrit la liste complète (nom, club, citations, variantes fusionnées) dans un fichier CSV, pour relecture.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs joueurs importer --dry-run --rapport=joueurs.csv
	 *     wp bcs joueurs importer
	 *     wp bcs joueurs importer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function importer( array $args, array $assoc_args ): void {
		$essai = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		if ( \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false ) ) {
			$this->annuler( $essai );
			return;
		}

		$contenus = bcs_core_contenus_a_analyser();
		$joueurs = bcs_core_extraire_joueurs( $contenus );
		\WP_CLI::log( sprintf( '%d contenus lus, %d joueurs repérés.', count( $contenus ), count( $joueurs ) ) );

		$ajoutes  = 0;
		$presents = 0;
		$lignes   = array();
		foreach ( $joueurs as $joueur ) {
			$existant = bcs_core_trouver_joueur( $joueur['nom'] );
			foreach ( $joueur['variantes'] as $variante ) {
				$existant = $existant ? $existant : bcs_core_trouver_joueur( $variante );
			}
			$etat = $existant ? 'déjà dans la liste' : ( $essai ? 'serait ajouté' : 'ajouté' );
			if ( $existant ) {
				++$presents;
			} elseif ( ! $essai ) {
				$cree = wp_insert_term( $joueur['nom'], 'bcs_joueur', array( 'slug' => bcs_core_cle_joueur( $joueur['nom'] ) ) );
				if ( is_wp_error( $cree ) ) {
					$etat = 'erreur : ' . $cree->get_error_message();
				} else {
					update_term_meta( (int) $cree['term_id'], 'bcs_club', $joueur['club'] );
					update_term_meta( (int) $cree['term_id'], 'bcs_import', true );
					foreach ( $joueur['variantes'] as $variante ) {
						$cle = bcs_core_cle_joueur( $variante );
						if ( bcs_core_cle_joueur( $joueur['nom'] ) !== $cle ) {
							add_term_meta( (int) $cree['term_id'], 'bcs_variante', $cle );
						}
					}
					if ( bcs_core_prenom_feminin( $joueur['nom'] ) ) {
						update_term_meta( (int) $cree['term_id'], 'bcs_feminin', true );
					}
					++$ajoutes;
				}
			} else {
				++$ajoutes;
			}
			$lignes[] = array(
				'nom'       => $joueur['nom'],
				'club'      => $joueur['club'],
				'citations' => $joueur['documents'],
				'variantes' => implode( ' ; ', $joueur['variantes'] ),
				'etat'      => $etat,
			);
		}

		$rapport = (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'rapport', '' );
		if ( '' !== $rapport ) {
			$this->ecrire_rapport( $rapport, $lignes );
		} elseif ( $essai ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array( 'nom', 'club', 'citations', 'variantes', 'etat' ) );
		}

		\WP_CLI::success(
			sprintf(
				$essai ? 'Essai : %1$d joueurs seraient ajoutés, %2$d sont déjà dans la liste. Rien n’a été écrit.' : '%1$d joueurs ajoutés, %2$d déjà dans la liste.',
				$ajoutes,
				$presents
			)
		);
	}

	/**
	 * Retire les joueurs importés qui ne sont cités par aucun contenu ni aucun effectif.
	 *
	 * @param bool $essai Ne rien écrire.
	 */
	private function annuler( bool $essai ): void {
		$importes = get_terms(
			array(
				'taxonomy'   => 'bcs_joueur',
				'hide_empty' => false,
				'meta_key'   => 'bcs_import', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$effectifs = array();
		foreach ( bcs_core_effectifs() as $effectif ) {
			foreach ( $effectif as $ligne ) {
				$effectifs[ $ligne['joueur'] ] = true;
			}
		}

		$retires = 0;
		$gardes  = 0;
		foreach ( is_wp_error( $importes ) ? array() : $importes as $terme ) {
			if ( $terme->count > 0 || isset( $effectifs[ $terme->term_id ] ) ) {
				++$gardes;
				continue;
			}
			if ( ! $essai ) {
				wp_delete_term( $terme->term_id, 'bcs_joueur' );
			}
			++$retires;
		}
		\WP_CLI::success(
			sprintf(
				$essai ? 'Essai : %1$d joueurs importés seraient retirés, %2$d gardés car utilisés. Rien n’a été écrit.' : '%1$d joueurs importés retirés, %2$d gardés car utilisés.',
				$retires,
				$gardes
			)
		);
	}

	/**
	 * Écrit le rapport CSV (séparateur point-virgule, lisible par un tableur français).
	 *
	 * @param string $fichier Chemin.
	 * @param array  $lignes  Lignes.
	 */
	private function ecrire_rapport( string $fichier, array $lignes ): void {
		$flux = fopen( $fichier, 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
		if ( ! $flux ) {
			\WP_CLI::error( sprintf( 'Impossible d’écrire « %s ».', $fichier ) );
		}
		fwrite( $flux, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		fputcsv( $flux, array( 'Nom', 'Club', 'Contenus qui le citent', 'Variantes fusionnées', 'État' ), ';', '"', '\\' );
		foreach ( $lignes as $ligne ) {
			fputcsv( $flux, array_values( $ligne ), ';', '"', '\\' );
		}
		fclose( $flux ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		\WP_CLI::log( sprintf( 'Rapport écrit dans %s (%d lignes).', $fichier, count( $lignes ) ) );
	}
}

\WP_CLI::add_command( 'bcs joueurs', 'BCS_Core_Commande_Joueurs' );

/**
 * Lieux proposés à la saisie (écran Agenda › Listes).
 */
class BCS_Core_Commande_Lieux {

	/**
	 * Ajoute à la liste des lieux ceux que citent les anciens résultats (« à Cany-Barville », « salle de Louviers »).
	 *
	 * Les lieux déjà dans la liste ne sont pas touchés. Les lieux ajoutés sont mémorisés : --annuler les retire.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Retire de la liste les lieux ajoutés par cette commande.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs lieux importer --dry-run
	 *     wp bcs lieux importer
	 *     wp bcs lieux importer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function importer( array $args, array $assoc_args ): void {
		$essai    = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$listes   = get_option( 'bcs_core_listes', array() );
		$listes   = is_array( $listes ) ? $listes : array();
		$presents = array();
		foreach ( bcs_core_lieux() as $lieu ) {
			$presents[ bcs_core_cle_lieu( $lieu ) ] = $lieu;
		}
		$importes = (array) get_option( 'bcs_core_lieux_importes', array() );

		if ( \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false ) ) {
			$garder  = array_values( array_filter( bcs_core_lieux(), static fn( $lieu ) => ! in_array( $lieu, $importes, true ) ) );
			$retires = count( bcs_core_lieux() ) - count( $garder );
			if ( ! $essai ) {
				$listes['lieux'] = $garder;
				update_option( 'bcs_core_listes', $listes, false );
				delete_option( 'bcs_core_lieux_importes' );
				delete_transient( 'bcs_core_suggestions' );
			}
			\WP_CLI::success( sprintf( $essai ? 'Essai : %d lieux importés seraient retirés. Rien n’a été écrit.' : '%d lieux importés retirés.', $retires ) );
			return;
		}

		$lignes  = array();
		$ajoutes = array();
		foreach ( bcs_core_extraire_lieux( bcs_core_contenus_a_analyser() ) as $lieu => $citations ) {
			$deja     = isset( $presents[ bcs_core_cle_lieu( $lieu ) ] );
			$lignes[] = array(
				'lieu'      => $lieu,
				'citations' => $citations,
				'etat'      => $deja ? 'déjà dans la liste' : ( $essai ? 'serait ajouté' : 'ajouté' ),
			);
			if ( ! $deja ) {
				$ajoutes[] = $lieu;
			}
		}
		\WP_CLI\Utils\format_items( 'table', $lignes, array( 'lieu', 'citations', 'etat' ) );
		if ( ! $essai && $ajoutes ) {
			$listes['lieux'] = array_merge( bcs_core_lieux(), $ajoutes );
			update_option( 'bcs_core_listes', $listes, false );
			update_option( 'bcs_core_lieux_importes', array_values( array_unique( array_merge( $importes, $ajoutes ) ) ), false );
			delete_transient( 'bcs_core_suggestions' );
		}
		\WP_CLI::success( sprintf( $essai ? 'Essai : %d lieux seraient ajoutés. Rien n’a été écrit.' : '%d lieux ajoutés.', count( $ajoutes ) ) );
	}
}

\WP_CLI::add_command( 'bcs lieux', 'BCS_Core_Commande_Lieux' );

require_once BCS_CORE_DIR . 'includes/migration.php';

/**
 * Anciennes pages de résultats.
 */
class BCS_Core_Commande_Resultats {

	/**
	 * Transforme les anciennes pages de résultats en fiches Résultat, en gardant leur ID.
	 *
	 * Chaque page reçoit un titre standard (« Libre R4 – Tour 2 »), ses champs (date, mode de jeu, catégorie,
	 * équipe, lieu, adversaire, scores, joueurs, feuilles de match) et garde son texte, sans l'introduction
	 * commune ni les feuilles reprises dans les champs. La page d'origine est recopiée avant toute modification :
	 * --annuler la remet exactement comme avant. Les anciennes adresses (?page_id=) mènent à la fiche.
	 *
	 * Les lignes des sommaires 2012-2016, dont les pages ont disparu, deviennent des fiches légères (titre, date,
	 * lieu), à l'ID de l'ancienne page quand il est libre. Les sommaires de saison sont ensuite dépubliés :
	 * leurs adresses mènent à l'archive des résultats de leur saison. --annuler défait tout.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Remet en pages les résultats issus de la migration.
	 *
	 * [--ids=<ids>]
	 * : Limite la commande à ces pages (IDs séparés par des virgules).
	 *
	 * [--rapport=<fichier>]
	 * : Écrit le détail, page par page, dans un fichier CSV, pour relecture.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs resultats migrer --dry-run --rapport=resultats.csv
	 *     wp bcs resultats migrer
	 *     wp bcs resultats migrer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function migrer( array $args, array $assoc_args ): void {
		$essai   = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$annuler = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false );
		$limite  = array_filter( array_map( 'absint', explode( ',', (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'ids', '' ) ) ) );
		$ids     = bcs_core_pages_de_resultats( $annuler );
		if ( $limite ) {
			$ids = array_values( array_intersect( $ids, $limite ) );
		}

		$lignes = array();
		$compte = array();
		foreach ( $ids as $id ) {
			if ( $annuler ) {
				$ligne = array(
					'id'    => $id,
					'titre' => get_the_title( $id ),
					'etat'  => bcs_core_annuler_migration( $id, $essai ),
				);
			} else {
				$ligne = bcs_core_migrer_page_resultat( $id, $essai );
			}
			$etat            = str_starts_with( $ligne['etat'], 'erreur' ) ? 'erreur' : $ligne['etat'];
			$compte[ $etat ] = ( $compte[ $etat ] ?? 0 ) + 1;
			if ( str_starts_with( $ligne['etat'], 'erreur' ) ) {
				\WP_CLI::warning( sprintf( '%d : %s', $id, $ligne['etat'] ) );
			}
			$lignes[] = $ligne;
		}
		// Sommaires de saison et fiches légères (lignes des sommaires 2012-2016) : seulement sur l'ensemble du site.
		if ( ! $limite && $annuler ) {
			$compte[ $essai ? 'fiches légères qui seraient supprimées' : 'fiches légères supprimées' ] = bcs_core_supprimer_fiches_legeres( $essai );
			$compte[ $essai ? 'sommaires qui seraient remis en ligne' : 'sommaires remis en ligne' ]  = bcs_core_remettre_sommaires( $essai );
		} elseif ( ! $limite ) {
			foreach ( bcs_core_creer_fiches_legeres( $essai ) as $ligne ) {
				$etat            = str_starts_with( $ligne['etat'], 'erreur' ) ? 'erreur' : 'fiches légères : ' . $ligne['etat'];
				$compte[ $etat ] = ( $compte[ $etat ] ?? 0 ) + 1;
				$lignes[]        = $ligne;
			}
			$compte[ $essai ? 'sommaires de saison qui seraient retirés' : 'sommaires de saison retirés' ] = bcs_core_retirer_sommaires( $essai );
		}
		if ( $annuler ) {
			$retires = bcs_core_retirer_termes_migration( $essai );
			if ( $retires ) {
				$compte[ $essai ? 'équipes ou joueurs ajoutés qui seraient retirés' : 'équipes ou joueurs ajoutés retirés' ] = $retires;
			}
		}
		if ( ! $essai ) {
			delete_transient( 'bcs_core_suggestions' );
			flush_rewrite_rules( false );
		}

		$rapport = (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'rapport', '' );
		if ( '' !== $rapport && $lignes ) {
			bcs_core_rapport_csv( $rapport, $lignes );
		}

		$bilan = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		$fin = $essai ? ' Rien n’a été écrit.' : '';
		\WP_CLI::success( sprintf( '%d contenus : %s.%s', count( $ids ), $bilan ? implode( ', ', $bilan ) : 'rien à faire', $fin ) );
	}
}

\WP_CLI::add_command( 'bcs resultats', 'BCS_Core_Commande_Resultats' );

/**
 * Écrit un rapport CSV (séparateur point-virgule, lisible par un tableur français).
 *
 * @param string $fichier Chemin.
 * @param array  $lignes  Lignes (tableaux de mêmes clés).
 */
function bcs_core_rapport_csv( string $fichier, array $lignes ): void {
	if ( ! $lignes ) {
		return;
	}
	$flux = fopen( $fichier, 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	if ( ! $flux ) {
		\WP_CLI::error( sprintf( 'Impossible d’écrire « %s ».', $fichier ) );
	}
	fwrite( $flux, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
	fputcsv( $flux, array_keys( $lignes[0] ), ';', '"', '\\' );
	foreach ( $lignes as $ligne ) {
		fputcsv( $flux, array_values( $ligne ), ';', '"', '\\' );
	}
	fclose( $flux ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	\WP_CLI::log( sprintf( 'Rapport écrit dans %s (%d lignes).', $fichier, count( $lignes ) ) );
}

/**
 * Comptes rendus de la vie du club.
 */
class BCS_Core_Commande_Comptes_Rendus {

	/**
	 * Convertit les pages de la vie du club en comptes rendus (articles), en gardant leur ID, leur titre,
	 * leur adresse, leur texte et leur date. La mise en page (jeu, soirée festive, galette, assemblée, autre)
	 * et le jeu sont devinés d'après le titre. --annuler remet les pages exactement comme avant.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Remet en pages les comptes rendus issus de la conversion.
	 *
	 * [--rapport=<fichier>]
	 * : Écrit la liste des pages et de leur mise en page dans un fichier CSV, pour relecture.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs comptes-rendus migrer --dry-run --rapport=comptes-rendus.csv
	 *     wp bcs comptes-rendus migrer
	 *     wp bcs comptes-rendus migrer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function migrer( array $args, array $assoc_args ): void {
		$essai   = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$annuler = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false );
		$ids     = bcs_core_pages_comptes_rendus( $annuler );
		$lignes  = array();
		$compte  = array();
		foreach ( $ids as $id ) {
			$ligne = $annuler ? array(
				'id'    => $id,
				'titre' => get_the_title( $id ),
				'etat'  => bcs_core_annuler_migration( $id, $essai ),
			) : bcs_core_migrer_compte_rendu( $id, $essai );
			$etat            = str_starts_with( $ligne['etat'], 'erreur' ) ? 'erreur' : $ligne['etat'];
			$compte[ $etat ] = ( $compte[ $etat ] ?? 0 ) + 1;
			if ( 'erreur' === $etat ) {
				\WP_CLI::warning( sprintf( '%d : %s', $id, $ligne['etat'] ) );
			}
			$lignes[] = $ligne;
		}
		// Les pages « Archives saison… » : leurs listes deviennent la galerie de la page Archives des animations.
		$archives = $annuler ? bcs_core_remettre_pages( array_keys( bcs_core_archives_animations() ), $essai ) : bcs_core_retirer_pages( array_keys( bcs_core_archives_animations() ), $essai );
		\WP_CLI::log( sprintf( $annuler ? '%d pages « Archives saison » remises en ligne.' : '%d pages « Archives saison » retirées (galerie des animations).', $archives ) );
		if ( ! $essai ) {
			flush_rewrite_rules( false );
		}
		$rapport = (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'rapport', '' );
		if ( '' !== $rapport ) {
			bcs_core_rapport_csv( $rapport, $lignes );
		} elseif ( $essai && $lignes && ! $annuler ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array_keys( $lignes[0] ) );
		}
		$bilan = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		\WP_CLI::success( sprintf( '%d pages : %s.%s', count( $ids ), $bilan ? implode( ', ', $bilan ) : 'rien à faire', $essai ? ' Rien n’a été écrit.' : '' ) );
	}

	/**
	 * Passe les comptes rendus repris de l'ancien site au formulaire des comptes rendus : le texte est rangé dans
	 * les parties de la mise en page (ou dans des parties ajoutées, à leur place), les images deviennent les photos
	 * des parties. Un compte rendu qui a un tableau, une vidéo ou un code court reste tel quel, dans l'éditeur.
	 * --annuler remet le contenu d'avant (sauf s'il a été modifié depuis).
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Remet le contenu d'avant la conversion.
	 *
	 * [--id=<id>]
	 * : Un seul compte rendu.
	 *
	 * [--rapport=<fichier>]
	 * : Écrit la liste des comptes rendus et de ce qui en est fait dans un fichier CSV.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs comptes-rendus formulaire --dry-run
	 *     wp bcs comptes-rendus formulaire
	 *     wp bcs comptes-rendus formulaire --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function formulaire( array $args, array $assoc_args ): void {
		$essai   = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$annuler = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false );
		$seul    = absint( \WP_CLI\Utils\get_flag_value( $assoc_args, 'id', 0 ) );
		$ids     = $seul ? array( $seul ) : bcs_core_comptes_rendus_a_convertir();
		$lignes  = array();
		foreach ( $ids as $id ) {
			$ligne = $annuler ? array(
				'id'    => $id,
				'titre' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
				'etat'  => bcs_core_annuler_conversion_compte_rendu( $id, $essai ),
			) : bcs_core_convertir_compte_rendu( $id, $essai );
			if ( str_starts_with( $ligne['etat'], 'erreur' ) ) {
				\WP_CLI::warning( sprintf( '%d : %s', $id, $ligne['etat'] ) );
			}
			$lignes[] = $ligne;
		}
		$rapport = (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'rapport', '' );
		if ( '' !== $rapport ) {
			bcs_core_rapport_csv( $rapport, $lignes );
		} elseif ( $lignes && ( $essai || $seul || $annuler ) ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array_keys( $lignes[0] ) );
		} else {
			foreach ( $lignes as $ligne ) {
				if ( ! in_array( $ligne['etat'], array( 'converti', 'déjà au formulaire' ), true ) ) {
					\WP_CLI::log( sprintf( '%d %s : %s', $ligne['id'], $ligne['titre'], $ligne['etat'] ) );
				}
			}
		}
		$compte = array_count_values( array_map( static fn( $l ) => str_starts_with( $l['etat'], 'erreur' ) ? 'erreur' : ( str_starts_with( $l['etat'], 'gardé' ) ? 'gardés dans l’éditeur' : $l['etat'] ), $lignes ) );
		$bilan  = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		\WP_CLI::success( sprintf( '%d comptes rendus : %s.%s', count( $ids ), $bilan ? implode( ', ', $bilan ) : 'aucun', $essai ? ' Rien n’a été écrit.' : '' ) );
	}

	/**
	 * Donne leur titre standard aux comptes rendus des évènements annuels repris de l'ancien site :
	 * « Galette 2013 », « Galette des rois » ou « Assemblée Générale du 8 juin 2013 » deviennent
	 * « Galette des rois 2013 » et « Assemblée générale 2013 », comme le formulaire les nomme aujourd'hui.
	 * Leur date d'agenda, si elle porte le même titre, suit. Les adresses des pages ne changent pas.
	 * --annuler remet les anciens titres (sauf ceux changés depuis).
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Remet les anciens titres.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs comptes-rendus titres --dry-run
	 *     wp bcs comptes-rendus titres
	 *     wp bcs comptes-rendus titres --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function titres( array $args, array $assoc_args ): void {
		$essai   = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$annuler = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false );
		$lignes  = array();
		if ( $annuler ) {
			foreach ( bcs_core_titres_renommes() as $id ) {
				$garde    = get_post_meta( $id, 'bcs_titre_avant', true );
				$lignes[] = array(
					'id'    => $id,
					'avant' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
					'apres' => is_array( $garde ) ? (string) ( $garde['avant'] ?? '' ) : '',
					'etat'  => bcs_core_remettre_titre( $id, $essai ),
				);
			}
		} else {
			foreach ( bcs_core_comptes_rendus_a_convertir() as $id ) {
				$ligne = bcs_core_standardiser_titre_compte_rendu( $id, $essai );
				if ( 'pas un évènement annuel' !== $ligne['etat'] ) {
					$lignes[] = $ligne;
				}
			}
		}
		foreach ( $lignes as $ligne ) {
			if ( str_starts_with( $ligne['etat'], 'erreur' ) ) {
				\WP_CLI::warning( sprintf( '%d : %s', $ligne['id'], $ligne['etat'] ) );
			}
		}
		if ( $lignes ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array_keys( $lignes[0] ) );
		}
		$compte = array_count_values( array_map( static fn( $l ) => str_starts_with( $l['etat'], 'erreur' ) ? 'erreur' : $l['etat'], $lignes ) );
		$bilan  = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		\WP_CLI::success( sprintf( '%d titres : %s.%s', count( $lignes ), $bilan ? implode( ', ', $bilan ) : 'rien à faire', $essai ? ' Rien n’a été écrit.' : '' ) );
	}
}

\WP_CLI::add_command( 'bcs comptes-rendus', 'BCS_Core_Commande_Comptes_Rendus' );

/**
 * Agenda.
 */
class BCS_Core_Commande_Agenda {

	/**
	 * Reprend dans l'agenda les dates de la saison en cours de l'ancienne page Agenda (140) : séances de formation,
	 * rencontres par équipes, compétitions individuelles (poules et joueurs engagés). Une date déjà dans
	 * l'agenda (même jour, même titre) n'est pas reprise. --annuler supprime les dates reprises.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Supprime les dates reprises de la page Agenda.
	 *
	 * [--depuis=<date>]
	 * : Première date reprise (AAAA-MM-JJ). Par défaut : le début de la saison en cours (1er septembre).
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs agenda importer --dry-run
	 *     wp bcs agenda importer
	 *     wp bcs agenda importer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function importer( array $args, array $assoc_args ): void {
		$essai = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		if ( \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false ) ) {
			$supprimees = bcs_core_supprimer_agenda_importe( $essai );
			$joueurs    = bcs_core_retirer_termes_crees( 'bcs_core_joueurs_migration', 'bcs_joueur', $essai );
			\WP_CLI::success( sprintf( $essai ? 'Essai : %1$d dates seraient supprimées. Rien n’a été écrit.' : '%1$d dates supprimées, %2$d joueurs ajoutés retirés.', $supprimees, $joueurs ) );
			return;
		}
		$lignes = bcs_core_importer_agenda( $essai, (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'depuis', '' ) );
		if ( $lignes ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array( 'date', 'titre', 'lieu', 'etat' ) );
		}
		$compte = array_count_values( array_map( static fn( $l ) => str_starts_with( $l['etat'], 'erreur' ) ? 'erreur' : $l['etat'], $lignes ) );
		$bilan  = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		\WP_CLI::success( sprintf( '%d dates lues : %s.%s', count( $lignes ), $bilan ? implode( ', ', $bilan ) : 'aucune', $essai ? ' Rien n’a été écrit.' : '' ) );
	}

	/**
	 * Donne une date d'agenda à chaque résultat et compte rendu publié qui n'en a pas (saisons passées) :
	 * l'administration de l'agenda montre toutes les saisons, avec « Modifier le résultat » ou
	 * « Modifier le compte rendu » sur chaque date. L'agenda du site ne change pas. --annuler supprime ces dates.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Affiche ce qui serait fait, sans rien écrire.
	 *
	 * [--annuler]
	 * : Supprime les dates reconstituées.
	 *
	 * [--detail]
	 * : Affiche chaque date.
	 *
	 * ## EXAMPLES
	 *
	 *     wp bcs agenda reconstituer --dry-run
	 *     wp bcs agenda reconstituer
	 *     wp bcs agenda reconstituer --annuler
	 *
	 * @param array $args       Arguments.
	 * @param array $assoc_args Options.
	 */
	public function reconstituer( array $args, array $assoc_args ): void {
		$essai = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		if ( \WP_CLI\Utils\get_flag_value( $assoc_args, 'annuler', false ) ) {
			$supprimees = bcs_core_supprimer_agenda_reconstitue( $essai );
			\WP_CLI::success( sprintf( $essai ? 'Essai : %d dates reconstituées seraient supprimées. Rien n’a été écrit.' : '%d dates reconstituées supprimées.', $supprimees ) );
			return;
		}
		$lignes = bcs_core_reconstituer_agenda( $essai );
		if ( $lignes && \WP_CLI\Utils\get_flag_value( $assoc_args, 'detail', false ) ) {
			\WP_CLI\Utils\format_items( 'table', $lignes, array( 'date', 'titre', 'genre', 'etat' ) );
		}
		$compte = array_count_values( array_column( $lignes, 'etat' ) );
		$bilan  = array();
		foreach ( $compte as $etat => $nombre ) {
			$bilan[] = $nombre . ' ' . $etat;
		}
		\WP_CLI::success( sprintf( '%d dates : %s.%s', count( $lignes ), $bilan ? implode( ', ', $bilan ) : 'aucune à reconstituer', $essai ? ' Rien n’a été écrit.' : '' ) );
	}
}

\WP_CLI::add_command( 'bcs agenda', 'BCS_Core_Commande_Agenda' );
