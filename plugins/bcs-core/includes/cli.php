<?php
/**
 * Commandes WP-CLI du club : « wp bcs joueurs importer », « wp bcs lieux importer ».
 *
 * Toute commande qui modifie le contenu a un mode --dry-run (rien n'est écrit) et une annulation (--annuler).
 * À lancer d'abord dans WordPress Playground, jamais directement sur le site de production.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

require_once BCS_CORE_DIR . 'includes/extraction-joueurs.php';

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
