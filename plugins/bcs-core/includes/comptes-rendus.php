<?php
/**
 * Comptes rendus (articles) écrits depuis une date de l'agenda : « Écrire le compte rendu ».
 * Ils se remplissent dans un formulaire (includes/formulaire-compte-rendu.php) ; l'éditeur de blocs reste possible.
 *
 * Le nouvel article reçoit le titre de la date et la mise en page choisie (composition bcs/compte-rendu-…
 * du thème : Tournoi ou soirée de jeu, Soirée festive, Galette des rois, Assemblée générale, Autre). À la première publication, il prend la date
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
 * @param string $modele jeu, festive, galette, assemblee ou autre.
 */
function bcs_core_contenu_modele( string $modele ): string {
	$registre = WP_Block_Patterns_Registry::get_instance();
	$modele   = bcs_core_modele_cr( $modele );
	$nom      = 'bcs/compte-rendu-' . ( '' === $modele ? 'autre' : $modele );
	if ( $registre->is_registered( $nom ) ) {
		$composition = $registre->get_registered( $nom );
		return (string) ( $composition['content'] ?? '' );
	}
	return "<!-- wp:paragraph -->\n<p></p>\n<!-- /wp:paragraph -->";
}

/**
 * Titre proposé pour un compte rendu écrit depuis une date d'agenda : celui de la date (« Galette des rois »),
 * suivi de l'année pour les évènements annuels, ou de la date complète pour les soirées de jeu
 * (« Soirée 5 quilles – 20 février 2026 »).
 *
 * @param int $agenda Date d'agenda.
 */
function bcs_core_titre_propose_compte_rendu( int $agenda ): string {
	$intitule = get_post_field( 'post_title', $agenda, 'raw' );
	$date     = (string) get_post_meta( $agenda, 'bcs_date', true );
	$annee    = substr( $date, 0, 4 );
	if ( 'formation' === bcs_core_terme( $agenda, 'bcs_genre', 'slug' ) ) {
		return $intitule;
	}
	$annuel = bcs_core_titre_evenement_annuel( bcs_core_modele_cr( get_post_meta( $agenda, 'bcs_modele_cr', true ) ), $date );
	if ( '' !== $annuel ) {
		return $annuel;
	}
	if ( 'jeu' === bcs_core_modele_cr( get_post_meta( $agenda, 'bcs_modele_cr', true ) ) && bcs_core_date_valide( $date ) ) {
		/* translators: 1: intitulé de la date d'agenda, 2: date de l'évènement. */
		return sprintf( __( '%1$s – %2$s', 'bcs-core' ), $intitule, wp_date( 'j F Y', (int) strtotime( $date . ' 12:00:00 UTC' ), new DateTimeZone( 'UTC' ) ) );
	}
	return str_contains( $intitule, $annee ) ? $intitule : trim( $intitule . ' ' . $annee );
}

/**
 * Titre du nouvel article (éditeur de blocs) : celui proposé par la date d'agenda.
 *
 * @param string  $titre Titre proposé.
 * @param WP_Post $post  Nouvel article.
 */
function bcs_core_titre_compte_rendu( string $titre, WP_Post $post ): string {
	$agenda = 'post' === $post->post_type ? bcs_core_agenda_depuis() : 0;
	return $agenda ? bcs_core_titre_propose_compte_rendu( $agenda ) : $titre;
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
	$modele = bcs_core_modele_cr( get_post_meta( $agenda, 'bcs_modele_cr', true ) );
	$modele = '' === $modele ? 'autre' : $modele;
	if ( $post->ID ) {
		// Le format et le jeu suivent l'article : la page Vie du club pourra les regrouper.
		update_post_meta( $post->ID, 'bcs_agenda_id', $agenda );
		update_post_meta( $post->ID, 'bcs_modele_cr', $modele );
		update_post_meta( $post->ID, 'bcs_jeu', (string) get_post_meta( $agenda, 'bcs_jeu', true ) );
	}
	return bcs_core_contenu_modele( $modele );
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
