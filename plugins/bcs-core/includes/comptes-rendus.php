<?php
/**
 * Comptes rendus (articles) écrits depuis une date de l'agenda : « Écrire le compte rendu ».
 *
 * Le nouvel article reçoit le titre de la date et la mise en page choisie (composition bcs/compte-rendu-…
 * du thème : Tournoi interne, Galette des rois, Évènement, Autre). À la première publication, il prend la date
 * de l'évènement et la date d'agenda pointe vers lui. Mettre l'article à la corbeille libère la date.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Date d'agenda d'origine d'un nouvel article (?bcs_depuis=ID), si l'utilisateur peut la lire.
 */
function bcs_core_agenda_depuis(): int {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple pré-remplissage, rien n'est enregistré.
	$agenda = isset( $_GET['bcs_depuis'] ) ? absint( wp_unslash( $_GET['bcs_depuis'] ) ) : 0;
	if ( ! $agenda || 'bcs_agenda' !== get_post_type( $agenda ) || ! current_user_can( 'read_post', $agenda ) ) {
		return 0;
	}
	return in_array( (string) bcs_core_terme( $agenda, 'bcs_genre', 'slug' ), array( 'formation', 'vie-du-club' ), true ) ? $agenda : 0;
}

/**
 * Lien « Écrire le compte rendu » d'une date d'agenda.
 *
 * @param int $agenda Date d'agenda.
 */
function bcs_core_lien_ecrire_compte_rendu( int $agenda ): string {
	return add_query_arg( 'bcs_depuis', $agenda, admin_url( 'post-new.php' ) );
}

/**
 * Contenu d'une mise en page de compte rendu : la composition du thème, sinon un paragraphe vide.
 *
 * @param string $modele tournoi, galette, evenement ou autre.
 */
function bcs_core_contenu_modele( string $modele ): string {
	$registre = WP_Block_Patterns_Registry::get_instance();
	$nom      = 'bcs/compte-rendu-' . ( isset( bcs_core_modeles_compte_rendu()[ $modele ] ) ? $modele : 'autre' );
	if ( $registre->is_registered( $nom ) ) {
		$composition = $registre->get_registered( $nom );
		return (string) ( $composition['content'] ?? '' );
	}
	return "<!-- wp:paragraph -->\n<p></p>\n<!-- /wp:paragraph -->";
}

/**
 * Titre du nouvel article : celui de la date (« Galette des rois »), suivi de l'année pour les évènements annuels.
 *
 * @param string  $titre Titre proposé.
 * @param WP_Post $post  Nouvel article.
 */
function bcs_core_titre_compte_rendu( string $titre, WP_Post $post ): string {
	$agenda = 'post' === $post->post_type ? bcs_core_agenda_depuis() : 0;
	if ( ! $agenda ) {
		return $titre;
	}
	$intitule = get_post_field( 'post_title', $agenda, 'raw' );
	$annee    = substr( (string) get_post_meta( $agenda, 'bcs_date', true ), 0, 4 );
	return 'formation' === bcs_core_terme( $agenda, 'bcs_genre', 'slug' ) || str_contains( $intitule, $annee ) ? $intitule : trim( $intitule . ' ' . $annee );
}
add_filter( 'default_title', 'bcs_core_titre_compte_rendu', 10, 2 );

/**
 * Contenu du nouvel article : la mise en page choisie pour la date ; mémorise la date d'origine.
 *
 * @param string  $contenu Contenu proposé.
 * @param WP_Post $post    Nouvel article (brouillon automatique).
 */
function bcs_core_contenu_compte_rendu( string $contenu, WP_Post $post ): string {
	$agenda = 'post' === $post->post_type ? bcs_core_agenda_depuis() : 0;
	if ( ! $agenda ) {
		return $contenu;
	}
	if ( $post->ID ) {
		update_post_meta( $post->ID, 'bcs_agenda_id', $agenda );
	}
	$modele = (string) get_post_meta( $agenda, 'bcs_modele_cr', true );
	return bcs_core_contenu_modele( '' === $modele ? 'autre' : $modele );
}
add_filter( 'default_content', 'bcs_core_contenu_compte_rendu', 10, 2 );

/**
 * À la première publication d'un compte rendu issu de l'agenda : date de l'évènement (si elle est passée).
 *
 * @param array $donnees Données prêtes à être écrites.
 * @param array $postarr Données envoyées.
 * @return array
 */
function bcs_core_date_compte_rendu( array $donnees, array $postarr ): array {
	$id = (int) ( $postarr['ID'] ?? 0 );
	if ( ! $id || 'post' !== ( $donnees['post_type'] ?? '' ) || 'publish' !== ( $donnees['post_status'] ?? '' ) || 'publish' === get_post_status( $id ) ) {
		return $donnees;
	}
	$agenda = (int) get_post_meta( $id, 'bcs_agenda_id', true );
	$date   = $agenda ? (string) get_post_meta( $agenda, 'bcs_date', true ) : '';
	if ( bcs_core_date_valide( $date ) && $date <= current_time( 'Y-m-d' ) && substr( (string) $donnees['post_date'], 0, 10 ) >= $date ) {
		$donnees['post_date']     = $date . ' 18:00:00';
		$donnees['post_date_gmt'] = get_gmt_from_date( $donnees['post_date'] );
	}
	return $donnees;
}
add_filter( 'wp_insert_post_data', 'bcs_core_date_compte_rendu', 20, 2 );

/**
 * Relie la date d'agenda à son compte rendu publié (« Voir le compte rendu » dans l'agenda).
 *
 * @param string  $nouveau Nouveau statut.
 * @param string  $ancien  Ancien statut.
 * @param WP_Post $post    Article.
 */
function bcs_core_relier_compte_rendu( string $nouveau, string $ancien, WP_Post $post ): void {
	if ( 'post' !== $post->post_type ) {
		return;
	}
	$agenda = (int) get_post_meta( $post->ID, 'bcs_agenda_id', true );
	if ( ! $agenda || 'bcs_agenda' !== get_post_type( $agenda ) ) {
		return;
	}
	$lie = (int) get_post_meta( $agenda, 'bcs_compte_rendu_id', true );
	if ( 'trash' === $nouveau ) {
		if ( $lie === (int) $post->ID ) {
			delete_post_meta( $agenda, 'bcs_compte_rendu_id' );
		}
		return;
	}
	if ( 'auto-draft' !== $nouveau && ( ! $lie || ! get_post( $lie ) || 'trash' === get_post_status( $lie ) ) ) {
		update_post_meta( $agenda, 'bcs_compte_rendu_id', (int) $post->ID );
	}
}
add_action( 'transition_post_status', 'bcs_core_relier_compte_rendu', 10, 3 );

/**
 * Supprimer définitivement un compte rendu libère aussi sa date d'agenda.
 *
 * @param int $post_id Contenu supprimé.
 */
function bcs_core_liberer_compte_rendu( int $post_id ): void {
	if ( 'post' !== get_post_type( $post_id ) ) {
		return;
	}
	$agenda = (int) get_post_meta( $post_id, 'bcs_agenda_id', true );
	if ( $agenda && (int) get_post_meta( $agenda, 'bcs_compte_rendu_id', true ) === $post_id ) {
		delete_post_meta( $agenda, 'bcs_compte_rendu_id' );
	}
}
add_action( 'before_delete_post', 'bcs_core_liberer_compte_rendu' );
