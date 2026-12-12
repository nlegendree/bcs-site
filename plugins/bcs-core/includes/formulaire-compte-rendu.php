<?php
/**
 * Formulaire des comptes rendus (articles) : comme le Résultat et l'Agenda, un écran à remplir plutôt qu'une page à
 * mettre en forme. Titre, date de l'évènement, mise en page, photo de la carte, puis une case de texte et des photos
 * pour chaque partie de la mise en page choisie (compositions bcs/compte-rendu-… du thème, lues bloc par bloc),
 * et les parties ajoutées (intertitre, texte, photos), chacune après la partie de la mise en page qui la précède.
 * Le texte garde liens, gras et italique ; une photo est un média du site, ou l'adresse d'une image de l'ancien site.
 *
 * À l'enregistrement, le formulaire écrit le contenu en blocs (les mêmes sections que la composition) et retient
 * ce qu'il a écrit (`bcs_cr_formulaire`, `bcs_cr_empreinte`). Le bouton « Modifier la page dans l'éditeur » ouvre
 * le même contenu dans l'éditeur de blocs (vidéo, photo déplacée, mise en forme) ; un compte rendu changé dans
 * l'éditeur s'ouvre ensuite dans l'éditeur : le formulaire n'écrase jamais ce qu'il n'a pas écrit.
 * Les comptes rendus repris des anciennes pages passent au formulaire par « wp bcs comptes-rendus formulaire »
 * (includes/conversion-comptes-rendus.php).
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parties d'une mise en page : celles de la composition du thème (titre, aides, galerie), sinon une seule partie libre.
 *
 * @param string $modele jeu, festive, galette, assemblee ou autre.
 * @return array<int, array{titre:string, aide_titre:string, aides:string[], galerie:int, fixe:bool}>
 */
function bcs_core_parties_compte_rendu( string $modele ): array {
	$parties = array();
	foreach ( parse_blocks( bcs_core_contenu_modele( $modele ) ) as $bloc ) {
		if ( 'core/group' !== $bloc['blockName'] || ! str_contains( (string) ( $bloc['attrs']['className'] ?? '' ), 'bcs-cr-partie' ) ) {
			continue;
		}
		$partie = array(
			'titre'      => '',
			'aide_titre' => '',
			'aides'      => array(),
			'galerie'    => 0,
			'fixe'       => ! empty( $bloc['attrs']['lock']['move'] ),
		);
		foreach ( $bloc['innerBlocks'] as $interieur ) {
			switch ( $interieur['blockName'] ) {
				case 'core/heading':
					$partie['titre']      = trim( html_entity_decode( wp_strip_all_tags( (string) $interieur['innerHTML'] ), ENT_QUOTES, 'UTF-8' ) );
					$partie['aide_titre'] = (string) ( $interieur['attrs']['placeholder'] ?? '' );
					break;
				case 'core/paragraph':
					if ( ! empty( $interieur['attrs']['placeholder'] ) ) {
						$partie['aides'][] = (string) $interieur['attrs']['placeholder'];
					}
					break;
				case 'core/gallery':
					$partie['galerie'] = max( 1, (int) ( $interieur['attrs']['columns'] ?? 3 ) );
					break;
			}
		}
		$parties[] = $partie;
	}
	if ( ! $parties ) {
		$parties[] = array(
			'titre'      => '',
			'aide_titre' => '',
			'aides'      => array( __( 'Racontez : quoi, quand, avec qui…', 'bcs-core' ) ),
			'galerie'    => 3,
			'fixe'       => false,
		);
	}
	return $parties;
}

/**
 * Nom d'une partie dans le formulaire : son intertitre, sinon « En quelques mots », « Racontez », « Pour finir ».
 *
 * @param array $partie  Partie.
 * @param int   $i       Rang.
 * @param int   $nombre  Nombre de parties.
 */
function bcs_core_nom_partie_compte_rendu( array $partie, int $i, int $nombre ): string {
	if ( '' !== $partie['titre'] ) {
		return $partie['titre'];
	}
	if ( 0 === $i ) {
		return __( 'En quelques mots', 'bcs-core' );
	}
	return $i === $nombre - 1 ? __( 'Pour finir', 'bcs-core' ) : __( 'Racontez', 'bcs-core' );
}

/**
 * Empreinte d'un contenu, aux espaces près (l'éditeur de blocs peut les remettre autrement).
 *
 * @param string $contenu Contenu en blocs.
 */
function bcs_core_empreinte_compte_rendu( string $contenu ): string {
	return md5( (string) preg_replace( '/\s+/', '', $contenu ) );
}

/**
 * Le compte rendu s'ouvre-t-il dans le formulaire ? Oui pour un nouveau compte rendu, et pour un compte rendu
 * écrit par le formulaire et pas changé depuis dans l'éditeur. ?bcs_editeur=1 ouvre l'éditeur de blocs.
 *
 * @param WP_Post|null $post Article.
 */
function bcs_core_compte_rendu_en_formulaire( ?WP_Post $post ): bool {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- choix d'affichage, rien n'est enregistré.
	if ( ! $post || 'post' !== $post->post_type || ! empty( $_GET['bcs_editeur'] ) ) {
		return false;
	}
	if ( 'auto-draft' === $post->post_status ) {
		return true;
	}
	$empreinte = (string) get_post_meta( $post->ID, 'bcs_cr_empreinte', true );
	return '' !== $empreinte && bcs_core_empreinte_compte_rendu( $post->post_content ) === $empreinte;
}

/**
 * Formulaire, et non éditeur de blocs, pour les comptes rendus qui s'y prêtent.
 *
 * @param bool    $utiliser Décision de WordPress.
 * @param WP_Post $post     Contenu.
 */
function bcs_core_editeur_compte_rendu( bool $utiliser, $post ): bool {
	return $post instanceof WP_Post && bcs_core_compte_rendu_en_formulaire( $post ) ? false : $utiliser;
}
add_filter( 'use_block_editor_for_post', 'bcs_core_editeur_compte_rendu', 10, 2 );

/**
 * Article de l'écran d'édition courant (post.php?post=ID) ; null sur l'écran d'un nouvel article.
 */
function bcs_core_article_de_l_ecran(): ?WP_Post {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- lecture de l'écran courant.
	$id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	return $id ? get_post( $id ) : null;
}

/**
 * Écran du formulaire : le titre et le texte natifs laissent la place au formulaire, et les boîtes inutiles
 * (extrait, rétroliens, champs personnalisés, image mise en avant…) disparaissent.
 */
function bcs_core_ecran_compte_rendu(): void {
	$ecran = get_current_screen();
	if ( ! $ecran || 'post' !== $ecran->post_type || 'post' !== $ecran->base ) {
		return;
	}
	$post = bcs_core_article_de_l_ecran();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- choix d'affichage.
	$nouveau = ! $post && 'post-new.php' === ( $GLOBALS['pagenow'] ?? '' ) && empty( $_GET['bcs_editeur'] );
	if ( ! $nouveau && ! bcs_core_compte_rendu_en_formulaire( $post ) ) {
		return;
	}
	remove_post_type_support( 'post', 'title' );
	remove_post_type_support( 'post', 'editor' );
	add_action( 'edit_form_after_title', 'bcs_core_formulaire_compte_rendu' );
	add_action( 'post_edit_form_tag', 'bcs_core_formulaire_fichiers_compte_rendu' );
	add_action( 'add_meta_boxes_post', 'bcs_core_boites_compte_rendu', 99 );
}
add_action( 'load-post.php', 'bcs_core_ecran_compte_rendu' );
add_action( 'load-post-new.php', 'bcs_core_ecran_compte_rendu' );

/**
 * Le formulaire envoie des photos.
 */
function bcs_core_formulaire_fichiers_compte_rendu(): void {
	echo ' enctype="multipart/form-data"';
}

/**
 * Boîtes retirées de l'écran du formulaire (tout est dans le formulaire).
 */
function bcs_core_boites_compte_rendu(): void {
	foreach ( array( 'postexcerpt', 'trackbacksdiv', 'postcustom', 'commentstatusdiv', 'commentsdiv', 'slugdiv', 'formatdiv', 'postimagediv', 'tagsdiv-post_tag', 'revisionsdiv' ) as $boite ) {
		remove_meta_box( $boite, 'post', 'normal' );
		remove_meta_box( $boite, 'post', 'side' );
		remove_meta_box( $boite, 'post', 'advanced' );
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_meta_box( 'authordiv', 'post', 'normal' );
		remove_meta_box( 'categorydiv', 'post', 'side' );
		remove_meta_box( 'pageparentdiv', 'post', 'side' );
	}
}

/**
 * Valeurs du formulaire : celles retenues au dernier enregistrement, ou celles proposées par la date d'agenda.
 *
 * @param WP_Post $post Article.
 * @return array{titre:string, date:string, modele:string, photo:int, agenda_id:int, parties:array, libres:array}
 */
function bcs_core_valeurs_compte_rendu( WP_Post $post ): array {
	if ( 'auto-draft' === $post->post_status ) {
		$agenda = bcs_core_agenda_depuis();
		$modele = $agenda ? bcs_core_modele_cr( get_post_meta( $agenda, 'bcs_modele_cr', true ) ) : '';
		$date   = $agenda ? (string) get_post_meta( $agenda, 'bcs_date', true ) : '';
		return array(
			'titre'     => $agenda ? bcs_core_titre_propose_compte_rendu( $agenda ) : '',
			'date'      => bcs_core_date_valide( $date ) ? $date : current_time( 'Y-m-d' ),
			'modele'    => '' === $modele ? 'autre' : $modele,
			'photo'     => 0,
			'agenda_id' => $agenda,
			'parties'   => array(),
			'libres'    => array(),
		);
	}
	$retenu = (array) get_post_meta( $post->ID, 'bcs_cr_formulaire', true );
	$modele = bcs_core_modele_cr( get_post_meta( $post->ID, 'bcs_modele_cr', true ) );
	return array(
		'titre'     => $post->post_title,
		'date'      => substr( (string) ( $retenu['date'] ?? $post->post_date ), 0, 10 ),
		'modele'    => '' === $modele ? 'autre' : $modele,
		'photo'     => (int) get_post_thumbnail_id( $post ),
		'agenda_id' => (int) get_post_meta( $post->ID, 'bcs_agenda_id', true ),
		'parties'   => (array) ( $retenu['parties'] ?? array() ),
		'libres'    => (array) ( $retenu['libres'] ?? array() ),
	);
}

/**
 * Affiche le formulaire d'un compte rendu.
 *
 * @param WP_Post $post Article.
 */
function bcs_core_formulaire_compte_rendu( WP_Post $post ): void {
	$v = bcs_core_valeurs_compte_rendu( $post );

	echo '<div class="bcs-form bcs-form--compte-rendu" data-bcs-formulaire="compte-rendu" data-bcs-donnees="' . esc_attr( (string) wp_json_encode( array( 'mois' => array_values( bcs_core_mois() ) ) ) ) . '">';
	wp_nonce_field( 'bcs_core_enregistrer_' . $post->ID, 'bcs_core_jeton' );
	echo '<input type="hidden" name="bcs_cr[envoye]" value="1">';

	if ( $v['agenda_id'] ) {
		echo '<input type="hidden" name="bcs_cr[agenda_id]" value="' . esc_attr( (string) $v['agenda_id'] ) . '">';
		if ( 'auto-draft' === $post->post_status ) {
			echo '<p class="bcs-encart">' . esc_html(
				sprintf(
					/* translators: %s: titre de la date d'agenda. */
					__( 'Pré-rempli depuis l’agenda : « %s ». Remplissez ce que vous voulez : une partie laissée vide n’apparaît pas sur le site.', 'bcs-core' ),
					get_the_title( $v['agenda_id'] )
				)
			) . '</p>';
		}
	}

	// L'essentiel.
	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre">' . esc_html__( 'Le compte rendu', 'bcs-core' ) . '</h2>';
	bcs_core_champ(
		array(
			'id'        => 'bcs-cr-titre',
			'nom'       => 'post_title',
			'libelle'   => __( 'Titre', 'bcs-core' ),
			'valeur'    => $v['titre'],
			'classe'    => 'bcs-champ--large',
			'attributs' => array(
				'required'   => 'required',
				'spellcheck' => 'true',
			),
		)
	);
	echo '<div class="bcs-grille">';
	bcs_core_champ(
		array(
			'id'      => 'bcs-cr-date',
			'nom'     => 'bcs_cr[date]',
			'libelle' => __( 'Date de l’évènement', 'bcs-core' ),
			'type'    => 'date',
			'valeur'  => $v['date'],
		)
	);
	bcs_core_champ(
		array(
			'id'        => 'bcs-cr-modele',
			'nom'       => 'bcs_cr[modele]',
			'libelle'   => __( 'Mise en page', 'bcs-core' ),
			'type'      => 'select',
			'valeur'    => $v['modele'],
			'options'   => bcs_core_modeles_compte_rendu(),
			'aide'      => __( 'Les parties ci-dessous suivent la mise en page.', 'bcs-core' ),
			'attributs' => array( 'data-bcs-cr-modele' => '' ),
		)
	);
	echo '</div></div>';

	// Photo de la carte (image mise en avant).
	echo '<div class="bcs-bloc"><h2 class="bcs-bloc__titre">' . esc_html__( 'Photo de la carte', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'La photo qui annonce le compte rendu dans Vie du club et sur l’accueil.', 'bcs-core' ) . '</p>';
	echo '<div class="bcs-champ bcs-champ--large bcs-fichier" data-bcs-fichier>';
	if ( $v['photo'] ) {
		bcs_core_apercu_fichier( $v['photo'] );
	} else {
		echo '<span class="bcs-fichier__apercu" data-bcs-apercu></span>';
	}
	echo '<span class="bcs-fichier__actions"><label class="bcs-fichier__deposer"><span>' . esc_html( $v['photo'] ? __( 'Remplacer la photo', 'bcs-core' ) : __( 'Déposer une photo', 'bcs-core' ) ) . '</span>';
	echo '<input type="file" name="bcs_cr_photo_fichier" accept="image/*" data-bcs-depot></label>';
	if ( current_user_can( 'upload_files' ) ) {
		echo '<button type="button" class="button-link bcs-js bcs-fichier__mediatheque" data-bcs-media="photo">' . esc_html__( 'ou choisir dans la médiathèque', 'bcs-core' ) . '</button>';
	}
	echo '</span>';
	if ( $v['photo'] ) {
		echo '<label class="bcs-case"><input type="checkbox" name="bcs_cr[photo_retirer]" value="1"> ' . esc_html__( 'Retirer la photo', 'bcs-core' ) . '</label>';
	}
	echo '<input type="hidden" name="bcs_cr[photo]" value="' . esc_attr( (string) $v['photo'] ) . '" data-bcs-media-id>';
	echo '</div></div>';

	// Les parties, pour chaque mise en page : seule celle choisie se voit (le module les échange au changement).
	foreach ( array_keys( bcs_core_modeles_compte_rendu() ) as $modele ) {
		$parties = bcs_core_parties_compte_rendu( $modele );
		$choisi  = $modele === $v['modele'];
		echo '<div class="bcs-cr-format" data-bcs-cr-format="' . esc_attr( $modele ) . '"' . ( $choisi ? '' : ' hidden' ) . '>';
		$libres   = $choisi ? array_values( $v['libres'] ) : array();
		$derniere = count( $parties ) - 1;
		$n        = 0;
		foreach ( $parties as $i => $partie ) {
			bcs_core_partie_formulaire_compte_rendu( $modele, $i, $partie, count( $parties ), $choisi ? (array) ( $v['parties'][ $i ] ?? array() ) : array() );
			// Les parties ajoutées à cet endroit.
			foreach ( $libres as $libre ) {
				if ( min( $derniere, max( 0, (int) ( $libre['apres'] ?? $derniere ) ) ) === $i ) {
					bcs_core_partie_libre_formulaire_compte_rendu( $modele, $n++, (array) $libre, $i );
				}
			}
		}
		bcs_core_partie_libre_formulaire_compte_rendu( $modele, $n, array(), $derniere );
		echo '</div>';
	}

	// La page elle-même, pour aller plus loin.
	echo '<div class="bcs-bloc bcs-bloc--editeur"><h2 class="bcs-bloc__titre">' . esc_html__( 'Aller plus loin', 'bcs-core' ) . '</h2>';
	echo '<p class="bcs-aide">' . esc_html__( 'Pour ajouter une vidéo, déplacer une photo ou mettre un mot en gras, modifiez la page elle-même. Après un changement dans l’éditeur, ce compte rendu s’y ouvrira directement.', 'bcs-core' ) . '</p>';
	$editeur = 'auto-draft' === $post->post_status
		? add_query_arg( array_filter( array( 'bcs_depuis' => $v['agenda_id'], 'bcs_editeur' => 1 ) ), admin_url( 'post-new.php' ) )
		: add_query_arg(
			array(
				'post'        => $post->ID,
				'action'      => 'edit',
				'bcs_editeur' => 1,
			),
			admin_url( 'post.php' )
		);
	echo '<p><a class="button" href="' . esc_url( $editeur ) . '">' . esc_html__( 'Modifier la page dans l’éditeur', 'bcs-core' ) . '</a>';
	echo ' <span class="bcs-discret">' . esc_html__( 'Enregistrez d’abord ce que vous avez écrit ici.', 'bcs-core' ) . '</span></p></div>';

	echo '</div>';
}

/**
 * Une partie du formulaire : texte, intertitre pour les parties libres, photos pour les parties qui ont une galerie.
 * Après la partie, celles qu'on a ajoutées à cet endroit (parties ajoutées, `libres`).
 *
 * @param string $modele  Mise en page.
 * @param int    $i       Rang de la partie.
 * @param array  $partie  Partie de la mise en page.
 * @param int    $nombre  Nombre de parties.
 * @param array  $valeurs Valeurs retenues (texte, intertitre, photos).
 */
function bcs_core_partie_formulaire_compte_rendu( string $modele, int $i, array $partie, int $nombre, array $valeurs ): void {
	bcs_core_champs_partie_compte_rendu(
		'bcs-cr-' . $modele . '-' . $i,
		'bcs_cr[parties][' . $modele . '][' . $i . ']',
		'bcs_cr_photos_' . $modele . '_' . $i,
		$partie,
		$valeurs,
		bcs_core_nom_partie_compte_rendu( $partie, $i, $nombre )
	);
}

/**
 * Partie ajoutée (intertitre, texte, photos), placée après une partie de la mise en page ; « Retirer cette partie ».
 * La dernière, vide, sert à en ajouter une : rien n'est enregistré si elle reste vide.
 *
 * @param string $modele  Mise en page.
 * @param int    $n       Rang parmi les parties ajoutées.
 * @param array  $valeurs Valeurs retenues (apres, intertitre, texte, photos) ; vide pour la partie à ajouter.
 * @param int    $apres   Partie de la mise en page qui la précède.
 */
function bcs_core_partie_libre_formulaire_compte_rendu( string $modele, int $n, array $valeurs, int $apres ): void {
	$nouvelle = ! $valeurs;
	$intertitre = trim( (string) ( $valeurs['intertitre'] ?? '' ) );
	bcs_core_champs_partie_compte_rendu(
		'bcs-cr-' . $modele . '-l' . $n,
		'bcs_cr[libres][' . $modele . '][' . $n . ']',
		'bcs_cr_photos_' . $modele . '_l' . $n,
		array(
			'titre'      => '',
			'aide_titre' => __( 'Intertitre (facultatif)', 'bcs-core' ),
			'aides'      => array(),
			'galerie'    => 3,
			'fixe'       => false,
		),
		$valeurs,
		$nouvelle ? __( 'Ajouter une partie (facultatif)', 'bcs-core' ) : ( '' !== $intertitre ? $intertitre : __( 'Partie ajoutée', 'bcs-core' ) ),
		$apres,
		$nouvelle
	);
}

/**
 * Champs d'une partie du formulaire.
 *
 * @param string   $id       Préfixe des identifiants.
 * @param string   $nom      Préfixe des noms de champs.
 * @param string   $fichiers Nom du champ des photos déposées.
 * @param array    $partie   Partie de la mise en page (titre, aides, galerie).
 * @param array    $valeurs  Valeurs retenues.
 * @param string   $legende  Nom de la partie.
 * @param int|null $apres    Pour une partie ajoutée : partie de la mise en page qui la précède.
 * @param bool     $nouvelle Partie à ajouter (vide).
 */
function bcs_core_champs_partie_compte_rendu( string $id, string $nom, string $fichiers, array $partie, array $valeurs, string $legende, ?int $apres = null, bool $nouvelle = false ): void {
	$libre = null !== $apres;
	echo '<fieldset class="bcs-bloc bcs-cr-partie-form' . ( $libre ? ' bcs-cr-partie-form--ajoutee' : '' ) . ( $nouvelle ? ' bcs-cr-partie-form--nouvelle' : '' ) . '"><legend class="bcs-bloc__titre">' . esc_html( $legende ) . '</legend>';
	if ( $libre ) {
		echo '<input type="hidden" name="' . esc_attr( $nom . '[apres]' ) . '" value="' . esc_attr( (string) $apres ) . '">';
		if ( $nouvelle ) {
			echo '<p class="bcs-aide">' . esc_html__( 'Une partie de plus, avec son intertitre, son texte et ses photos. Elle s’ajoute à la fin ; enregistrez pour en ajouter une autre.', 'bcs-core' ) . '</p>';
		}
	}
	if ( '' !== $partie['aide_titre'] ) {
		bcs_core_champ(
			array(
				'id'      => $id . '-intertitre',
				'nom'     => $nom . '[intertitre]',
				'libelle' => $partie['aide_titre'],
				'valeur'  => (string) ( $valeurs['intertitre'] ?? '' ),
				'classe'  => 'bcs-champ--large',
			)
		);
	}
	$aide = implode( ' ', $partie['aides'] );
	echo '<p class="bcs-champ bcs-champ--large"><label for="' . esc_attr( $id ) . '">' . esc_html( $partie['galerie'] && ! $partie['aides'] ? __( 'Texte (facultatif)', 'bcs-core' ) : __( 'Texte', 'bcs-core' ) ) . '</label>';
	if ( '' !== $aide ) {
		echo '<span class="bcs-aide" id="' . esc_attr( $id ) . '-aide">' . esc_html( $aide ) . '</span>';
	}
	echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $nom . '[texte]' ) . '" rows="5" spellcheck="true"' . ( '' !== $aide ? ' aria-describedby="' . esc_attr( $id ) . '-aide"' : '' ) . '>' . esc_textarea( (string) ( $valeurs['texte'] ?? '' ) ) . '</textarea>';
	echo '<span class="bcs-aide">' . esc_html__( 'Une ligne vide entre deux paragraphes.', 'bcs-core' ) . '</span></p>';

	$photos = bcs_core_photos_compte_rendu( (array) ( $valeurs['photos'] ?? array() ) );
	// Photos : dans les parties qui ont une galerie, et partout où il y en a déjà (comptes rendus repris de l'ancien site).
	if ( $partie['galerie'] || $photos ) {
		echo '<div class="bcs-cr-photos">';
		if ( $photos ) {
			echo '<ul class="bcs-cr-photos__liste">';
			foreach ( $photos as $photo ) {
				$cle = bcs_core_cle_photo_compte_rendu( $photo );
				echo '<li>';
				if ( is_int( $photo ) ) {
					echo wp_get_attachment_image( $photo, 'thumbnail', false, array( 'class' => 'bcs-fichier__vignette' ) );
					$fichier = wp_basename( (string) get_attached_file( $photo ) );
				} else {
					echo '<img class="bcs-fichier__vignette" src="' . esc_url( $photo['url'] ) . '" alt="" loading="lazy" decoding="async">';
					$fichier = wp_basename( (string) wp_parse_url( $photo['url'], PHP_URL_PATH ) );
				}
				echo '<input type="hidden" name="' . esc_attr( $nom . '[photos][]' ) . '" value="' . esc_attr( $cle ) . '">';
				echo '<label class="bcs-case"><input type="checkbox" name="' . esc_attr( $nom . '[retirer][]' ) . '" value="' . esc_attr( $cle ) . '"> ' . esc_html__( 'Retirer', 'bcs-core' ) . '<span class="screen-reader-text"> ' . esc_html( $fichier ) . '</span></label></li>';
			}
			echo '</ul>';
		}
		echo '<p class="bcs-champ bcs-champ--large"><label for="' . esc_attr( $id ) . '-photos">' . esc_html( $photos ? __( 'Ajouter des photos', 'bcs-core' ) : __( 'Photos (facultatif)', 'bcs-core' ) ) . '</label>';
		echo '<span class="bcs-aide" id="' . esc_attr( $id ) . '-photos-aide">' . esc_html__( 'Plusieurs photos à la fois : maintenez Ctrl (ou appuyez longuement sur le téléphone) pour en choisir plusieurs.', 'bcs-core' ) . '</span>';
		echo '<input type="file" id="' . esc_attr( $id ) . '-photos" name="' . esc_attr( $fichiers ) . '[]" accept="image/*" multiple aria-describedby="' . esc_attr( $id ) . '-photos-aide"></p>';
		echo '</div>';
	}
	if ( $libre && ! $nouvelle ) {
		echo '<label class="bcs-case"><input type="checkbox" name="' . esc_attr( $nom . '[retirer_partie]' ) . '" value="1"> ' . esc_html__( 'Retirer cette partie', 'bcs-core' ) . '</label>';
	}
	echo '</fieldset>';
}

/**
 * Balises gardées dans le texte d'une partie : liens, gras, italique (les textes repris de l'ancien site en ont).
 *
 * @return array<string, array>
 */
function bcs_core_balises_texte_compte_rendu(): array {
	return array(
		'a'      => array( 'href' => true ),
		'strong' => array(),
		'em'     => array(),
		'b'      => array(),
		'i'      => array(),
	);
}

/**
 * Texte d'une partie, nettoyé : les balises de bcs_core_balises_texte_compte_rendu() restent, le reste disparaît.
 * Il est gardé tel qu'on l'écrit (« & » et non « &amp; ») : c'est lui qui revient dans la case.
 *
 * @param string $texte Texte saisi.
 */
function bcs_core_texte_compte_rendu( string $texte ): string {
	$texte = str_replace( array( "\r\n", "\r" ), "\n", $texte );
	return trim( str_replace( '&amp;', '&', wp_kses( $texte, bcs_core_balises_texte_compte_rendu() ) ) );
}

/**
 * Photo d'une partie : l'identifiant d'un média, ou l'adresse d'une image (photo reprise de l'ancien site
 * dont le média n'existe pas sur ce site) avec son texte alternatif.
 *
 * @param mixed                 $valeur Identifiant, adresse ou tableau {url, alt}.
 * @param array<string, string> $alts   Textes alternatifs connus, par adresse.
 * @return int|array{url:string, alt:string}|null
 */
function bcs_core_photo_compte_rendu( $valeur, array $alts = array() ) {
	if ( is_array( $valeur ) ) {
		$alts  = array( (string) ( $valeur['url'] ?? '' ) => (string) ( $valeur['alt'] ?? '' ) ) + $alts;
		$valeur = (string) ( $valeur['url'] ?? '' );
	}
	if ( is_int( $valeur ) || ctype_digit( (string) $valeur ) ) {
		$id = absint( $valeur );
		return $id && wp_attachment_is_image( $id ) ? $id : null;
	}
	$url = esc_url_raw( trim( (string) $valeur ), array( 'http', 'https' ) );
	if ( '' === $url ) {
		return null;
	}
	return array(
		'url' => $url,
		'alt' => sanitize_text_field( $alts[ $url ] ?? '' ),
	);
}

/**
 * Photos valides d'une partie, sans doublons.
 *
 * @param array                 $valeurs Photos (identifiants, adresses ou tableaux {url, alt}).
 * @param array<string, string> $alts    Textes alternatifs connus, par adresse.
 * @return array<int, int|array{url:string, alt:string}>
 */
function bcs_core_photos_compte_rendu( array $valeurs, array $alts = array() ): array {
	$photos = array();
	foreach ( $valeurs as $valeur ) {
		$photo = bcs_core_photo_compte_rendu( $valeur, $alts );
		if ( null !== $photo ) {
			$photos[ bcs_core_cle_photo_compte_rendu( $photo ) ] = $photo;
		}
	}
	return array_values( $photos );
}

/**
 * Valeur d'une photo dans le formulaire : son identifiant, ou son adresse.
 *
 * @param int|array $photo Photo.
 */
function bcs_core_cle_photo_compte_rendu( $photo ): string {
	return is_array( $photo ) ? $photo['url'] : (string) $photo;
}

/**
 * Données envoyées par le formulaire d'un compte rendu, si elles sont valides pour cet article.
 *
 * @param int $post_id Article.
 */
function bcs_core_compte_rendu_envoye( int $post_id ): array {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié par bcs_core_formulaire_valide().
	if ( empty( $_POST['bcs_cr']['envoye'] ) || ! is_array( $_POST['bcs_cr'] ) || ! bcs_core_formulaire_valide( $post_id ) ) {
		return array();
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- vérifié plus haut, chaque valeur est nettoyée à l'usage.
	return (array) wp_unslash( $_POST['bcs_cr'] );
}

/**
 * Photos déposées pour une partie (champ multiple) : chacune passe par bcs_core_deposer().
 *
 * @param string $champ   Nom du champ de fichiers.
 * @param int    $post_id Article.
 * @return int[] Médias créés.
 */
function bcs_core_deposer_photos( string $champ, int $post_id ): array {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié par bcs_core_compte_rendu_envoye().
	if ( empty( $_FILES[ $champ ]['name'] ) || ! is_array( $_FILES[ $champ ]['name'] ) ) {
		return array();
	}
	$fichiers = $_FILES[ $champ ]; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- passé à media_handle_upload().
	$medias   = array();
	foreach ( array_keys( (array) $fichiers['name'] ) as $n ) {
		$cle            = $champ . '_' . $n;
		$_FILES[ $cle ] = array(
			'name'     => $fichiers['name'][ $n ],
			'type'     => $fichiers['type'][ $n ],
			'tmp_name' => $fichiers['tmp_name'][ $n ],
			'error'    => $fichiers['error'][ $n ],
			'size'     => $fichiers['size'][ $n ],
		);
		$media = bcs_core_deposer( $cle, $post_id, '', true );
		unset( $_FILES[ $cle ] );
		if ( $media > 0 ) {
			$medias[] = $media;
		}
	}
	return $medias;
}

/**
 * Paragraphes en blocs : une ligne vide sépare deux paragraphes, un retour à la ligne reste un retour à la ligne.
 * Liens, gras et italique restent (bcs_core_balises_texte_compte_rendu()), le reste est échappé.
 *
 * @param string $texte Texte saisi.
 */
function bcs_core_paragraphes_compte_rendu( string $texte ): string {
	$html = '';
	foreach ( preg_split( '/\R\s*\R/u', trim( $texte ) ) as $paragraphe ) {
		$paragraphe = trim( $paragraphe );
		if ( '' !== $paragraphe ) {
			$lignes = array_map( static fn( $l ) => trim( wp_kses( $l, bcs_core_balises_texte_compte_rendu() ) ), preg_split( '/\R/u', $paragraphe ) );
			$html  .= "<!-- wp:paragraph -->\n<p>" . force_balance_tags( implode( '<br>', $lignes ) ) . "</p>\n<!-- /wp:paragraph -->\n";
		}
	}
	return $html;
}

/**
 * Une section du compte rendu en blocs : intertitre, paragraphes (ou aides si rien n'est écrit), galerie.
 *
 * @param array $partie  Partie (titre, aide_titre, aides, galerie, fixe).
 * @param array $valeurs Valeurs (intertitre, texte, photos).
 */
function bcs_core_section_compte_rendu( array $partie, array $valeurs ): string {
	$attributs = array(
		'tagName'   => 'section',
		'className' => 'bcs-cr-partie',
		'layout'    => array( 'type' => 'default' ),
	);
	if ( $partie['fixe'] ) {
		$attributs['lock'] = array( 'move' => true );
	}
	$html  = '<!-- wp:group ' . serialize_block_attributes( $attributs ) . " -->\n<section class=\"wp-block-group bcs-cr-partie\">";
	$titre = '' !== $partie['titre'] ? $partie['titre'] : trim( (string) ( $valeurs['intertitre'] ?? '' ) );
	if ( '' !== $titre ) {
		$html .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $titre ) . "</h2>\n<!-- /wp:heading -->\n";
	} elseif ( '' !== $partie['aide_titre'] ) {
		$html .= '<!-- wp:heading ' . serialize_block_attributes( array( 'placeholder' => $partie['aide_titre'] ) ) . " -->\n<h2 class=\"wp-block-heading\"></h2>\n<!-- /wp:heading -->\n";
	}
	$texte = bcs_core_paragraphes_compte_rendu( (string) ( $valeurs['texte'] ?? '' ) );
	if ( '' === $texte ) {
		foreach ( $partie['aides'] as $aide ) {
			$texte .= '<!-- wp:paragraph ' . serialize_block_attributes( array( 'placeholder' => $aide ) ) . " -->\n<p></p>\n<!-- /wp:paragraph -->\n";
		}
	}
	$html  .= $texte;
	$photos = bcs_core_photos_compte_rendu( (array) ( $valeurs['photos'] ?? array() ) );
	if ( $partie['galerie'] || $photos ) {
		$colonnes = $partie['galerie'] ? $partie['galerie'] : 3;
		$html    .= '<!-- wp:gallery ' . serialize_block_attributes(
			array(
				'columns'   => $colonnes,
				'linkTo'    => 'none',
				'className' => 'bcs-galerie',
			)
		) . " -->\n<figure class=\"wp-block-gallery has-nested-images columns-" . $colonnes . ' is-cropped bcs-galerie">';
		foreach ( $photos as $photo ) {
			if ( is_int( $photo ) ) {
				$url = wp_get_attachment_image_url( $photo, 'large' );
				if ( ! $url ) {
					continue;
				}
				$bloc  = array(
					'id'              => $photo,
					'sizeSlug'        => 'large',
					'linkDestination' => 'none',
				);
				$image = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) ) . '" class="wp-image-' . $photo . '"/>';
			} else {
				$bloc  = array(
					'sizeSlug'        => 'large',
					'linkDestination' => 'none',
				);
				$image = '<img src="' . esc_url( $photo['url'] ) . '" alt="' . esc_attr( $photo['alt'] ) . '"/>';
			}
			$html .= '<!-- wp:image ' . serialize_block_attributes( $bloc ) . " -->\n<figure class=\"wp-block-image size-large\">" . $image . "</figure>\n<!-- /wp:image -->\n";
		}
		$html .= "</figure>\n<!-- /wp:gallery -->\n";
	}
	return $html . "</section>\n<!-- /wp:group -->\n\n";
}

/**
 * Contenu en blocs écrit par le formulaire : les sections de la mise en page, remplies, et après chacune
 * les parties ajoutées à cet endroit. Une partie vide garde ses aides (l'éditeur les montre), et disparaît
 * sur le site (bcs_masquer_partie_vide()).
 *
 * @param string $modele  Mise en page.
 * @param array  $parties Valeurs des parties (texte, intertitre, photos).
 * @param array  $libres  Parties ajoutées (apres, intertitre, texte, photos).
 */
function bcs_core_contenu_formulaire_compte_rendu( string $modele, array $parties, array $libres = array() ): string {
	$html     = '';
	$modeles  = bcs_core_parties_compte_rendu( $modele );
	$derniere = count( $modeles ) - 1;
	$ajoutee  = array(
		'titre'      => '',
		'aide_titre' => '',
		'aides'      => array(),
		'galerie'    => 0,
		'fixe'       => false,
	);
	foreach ( $modeles as $i => $partie ) {
		$html .= bcs_core_section_compte_rendu( $partie, (array) ( $parties[ $i ] ?? array() ) );
		foreach ( $libres as $libre ) {
			if ( min( $derniere, max( 0, (int) ( $libre['apres'] ?? $derniere ) ) ) === $i ) {
				$html .= bcs_core_section_compte_rendu( $ajoutee, (array) $libre );
			}
		}
	}
	return trim( $html );
}

/**
 * Photos envoyées pour une partie : celles gardées (moins celles à retirer), puis celles déposées.
 *
 * @param array                 $envoi    Champs envoyés de la partie.
 * @param string                $fichiers Nom du champ des photos déposées.
 * @param int                   $post_id  Article.
 * @param array<string, string> $alts     Textes alternatifs connus, par adresse.
 * @return array<int, int|array{url:string, alt:string}>
 */
function bcs_core_photos_envoyees_compte_rendu( array $envoi, string $fichiers, int $post_id, array $alts ): array {
	$retirer = array_map( 'strval', (array) ( $envoi['retirer'] ?? array() ) );
	$gardees = array_filter( array_map( 'strval', (array) ( $envoi['photos'] ?? array() ) ), static fn( $p ) => ! in_array( $p, $retirer, true ) );
	return bcs_core_photos_compte_rendu( array_merge( $gardees, bcs_core_deposer_photos( $fichiers, $post_id ) ), $alts );
}

/**
 * Textes alternatifs des photos reprises de l'ancien site (par adresse), d'après ce que le formulaire a retenu.
 *
 * @param int $post_id Article.
 * @return array<string, string>
 */
function bcs_core_alts_compte_rendu( int $post_id ): array {
	$retenu = (array) get_post_meta( $post_id, 'bcs_cr_formulaire', true );
	$alts   = array();
	foreach ( array_merge( (array) ( $retenu['parties'] ?? array() ), (array) ( $retenu['libres'] ?? array() ) ) as $partie ) {
		foreach ( (array) ( $partie['photos'] ?? array() ) as $photo ) {
			if ( is_array( $photo ) && isset( $photo['url'] ) ) {
				$alts[ (string) $photo['url'] ] = (string) ( $photo['alt'] ?? '' );
			}
		}
	}
	return $alts;
}

/**
 * Lit le formulaire envoyé (une seule fois par requête) : photos déposées, parties, contenu en blocs.
 *
 * @param int $post_id Article.
 * @return array{titre:string, date:string, modele:string, parties:array, libres:array, contenu:string, photo:int, retirer_photo:bool, agenda_id:int}|array{}
 */
function bcs_core_lire_compte_rendu( int $post_id ): array {
	static $lus = array();
	if ( isset( $lus[ $post_id ] ) ) {
		return $lus[ $post_id ];
	}
	$brut = bcs_core_compte_rendu_envoye( $post_id );
	if ( ! $brut ) {
		return array();
	}
	$modele  = bcs_core_modele_cr( $brut['modele'] ?? '' );
	$modele  = '' === $modele ? 'autre' : $modele;
	$envoye  = (array) ( $brut['parties'][ $modele ] ?? array() );
	$alts    = bcs_core_alts_compte_rendu( $post_id );
	$modeles = bcs_core_parties_compte_rendu( $modele );
	$parties = array();
	foreach ( array_keys( $modeles ) as $i ) {
		$p             = (array) ( $envoye[ $i ] ?? array() );
		$parties[ $i ] = array_filter(
			array(
				'texte'      => bcs_core_texte_compte_rendu( (string) ( $p['texte'] ?? '' ) ),
				'intertitre' => sanitize_text_field( (string) ( $p['intertitre'] ?? '' ) ),
				'photos'     => bcs_core_photos_envoyees_compte_rendu( $p, 'bcs_cr_photos_' . $modele . '_' . $i, $post_id, $alts ),
			)
		);
	}

	// Parties ajoutées : gardées à leur place, sauf celles à retirer ; la partie à ajouter n'est retenue que remplie.
	$libres = array();
	foreach ( (array) ( $brut['libres'][ $modele ] ?? array() ) as $n => $p ) {
		$p = (array) $p;
		if ( ! empty( $p['retirer_partie'] ) ) {
			continue;
		}
		$libre = array_filter(
			array(
				'intertitre' => sanitize_text_field( (string) ( $p['intertitre'] ?? '' ) ),
				'texte'      => bcs_core_texte_compte_rendu( (string) ( $p['texte'] ?? '' ) ),
				'photos'     => bcs_core_photos_envoyees_compte_rendu( $p, 'bcs_cr_photos_' . $modele . '_l' . absint( $n ), $post_id, $alts ),
			)
		);
		if ( $libre ) {
			$libres[] = array( 'apres' => min( count( $modeles ) - 1, absint( $p['apres'] ?? 0 ) ) ) + $libre;
		}
	}

	$photo = bcs_core_deposer( 'bcs_cr_photo_fichier', $post_id, '', true );
	if ( $photo <= 0 ) {
		$photo = absint( $brut['photo'] ?? 0 );
		$photo = $photo && wp_attachment_is_image( $photo ) ? $photo : 0;
	}
	// Sans photo de carte, la première photo (média du site) du compte rendu en tient lieu.
	if ( ! $photo && empty( $brut['photo_retirer'] ) ) {
		foreach ( array_merge( $parties, $libres ) as $p ) {
			foreach ( (array) ( $p['photos'] ?? array() ) as $une ) {
				if ( is_int( $une ) ) {
					$photo = $une;
					break 2;
				}
			}
		}
	}

	$date = sanitize_text_field( (string) ( $brut['date'] ?? '' ) );
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- vérifié par bcs_core_compte_rendu_envoye().
	$titre  = isset( $_POST['post_title'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['post_title'] ) ) : '';
	$agenda = absint( $brut['agenda_id'] ?? 0 );
	$agenda = $agenda && 'bcs_agenda' === get_post_type( $agenda ) ? $agenda : 0;
	if ( '' === $titre && $agenda ) {
		$titre = bcs_core_titre_propose_compte_rendu( $agenda );
	}
	if ( '' === $titre ) {
		$titre = bcs_core_titre_evenement_annuel( $modele, bcs_core_date_valide( $date ) ? $date : '' );
	}

	$lus[ $post_id ] = array(
		'titre'         => $titre,
		'date'          => bcs_core_date_valide( $date ) ? $date : '',
		'modele'        => $modele,
		'parties'       => $parties,
		'libres'        => $libres,
		'contenu'       => bcs_core_contenu_formulaire_compte_rendu( $modele, $parties, $libres ),
		'photo'         => $photo,
		'retirer_photo' => ! empty( $brut['photo_retirer'] ) && ! $photo,
		'agenda_id'     => $agenda,
	);
	return $lus[ $post_id ];
}

/**
 * Résumé des cartes (Vie du club, archives) : le premier texte écrit, sans les intertitres ni les balises.
 *
 * @param array $parties Parties de la mise en page.
 * @param array $libres  Parties ajoutées.
 */
function bcs_core_resume_compte_rendu( array $parties, array $libres = array() ): string {
	foreach ( array_merge( $parties, $libres ) as $p ) {
		$texte = trim( wp_strip_all_tags( (string) ( $p['texte'] ?? '' ) ) );
		if ( '' !== $texte ) {
			return wp_trim_words( $texte, 40 );
		}
	}
	return '';
}

/**
 * Titre, date et contenu de l'article viennent du formulaire.
 *
 * @param array $donnees Données prêtes à être écrites.
 * @param array $postarr Données envoyées.
 * @return array
 */
function bcs_core_donnees_compte_rendu( array $donnees, array $postarr ): array {
	$id = (int) ( $postarr['ID'] ?? 0 );
	if ( ! $id || 'post' !== ( $donnees['post_type'] ?? '' ) || 'auto-draft' === ( $donnees['post_status'] ?? '' ) ) {
		return $donnees;
	}
	$cr = bcs_core_lire_compte_rendu( $id );
	if ( ! $cr ) {
		return $donnees;
	}
	if ( '' !== $cr['titre'] ) {
		$donnees['post_title'] = wp_slash( $cr['titre'] );
	}
	$donnees['post_content'] = wp_slash( $cr['contenu'] );
	// Résumé des cartes (Vie du club, archives) : le premier texte écrit, sans les intertitres.
	$donnees['post_excerpt'] = wp_slash( bcs_core_resume_compte_rendu( $cr['parties'], $cr['libres'] ?? array() ) );
	// La date de l'évènement devient celle de l'article, si elle est passée (une date à venir le programmerait).
	if ( '' !== $cr['date'] && $cr['date'] <= current_time( 'Y-m-d' ) ) {
		$donnees['post_date']     = $cr['date'] . ' 18:00:00';
		$donnees['post_date_gmt'] = get_gmt_from_date( $donnees['post_date'] );
	}
	return $donnees;
}
add_filter( 'wp_insert_post_data', 'bcs_core_donnees_compte_rendu', 10, 2 );

/**
 * Après l'enregistrement : photo de la carte, mise en page, date d'agenda, et ce que le formulaire a écrit.
 *
 * @param int $post_id Article.
 */
function bcs_core_enregistrer_compte_rendu( int $post_id ): void {
	$cr = bcs_core_lire_compte_rendu( $post_id );
	if ( ! $cr ) {
		return;
	}
	if ( $cr['photo'] ) {
		set_post_thumbnail( $post_id, $cr['photo'] );
	} elseif ( $cr['retirer_photo'] ) {
		delete_post_thumbnail( $post_id );
	}
	update_post_meta( $post_id, 'bcs_modele_cr', $cr['modele'] );
	if ( $cr['agenda_id'] && ! get_post_meta( $post_id, 'bcs_agenda_id', true ) ) {
		update_post_meta( $post_id, 'bcs_agenda_id', $cr['agenda_id'] );
		update_post_meta( $post_id, 'bcs_jeu', (string) get_post_meta( $cr['agenda_id'], 'bcs_jeu', true ) );
	}
	update_post_meta(
		$post_id,
		'bcs_cr_formulaire',
		array(
			'date'    => $cr['date'],
			'parties' => $cr['parties'],
			'libres'  => $cr['libres'] ?? array(),
		)
	);
	update_post_meta( $post_id, 'bcs_cr_empreinte', bcs_core_empreinte_compte_rendu( (string) get_post_field( 'post_content', $post_id, 'raw' ) ) );
}
add_action( 'save_post_post', 'bcs_core_enregistrer_compte_rendu' );

/**
 * Messages après enregistrement, au vocabulaire du club (« Compte rendu publié. Voir le compte rendu »).
 *
 * @param array $messages Messages par type de contenu.
 * @return array
 */
function bcs_core_messages_compte_rendu( array $messages ): array {
	$post = get_post();
	$voir = $post && 'publish' === $post->post_status ? ' <a href="' . esc_url( (string) get_permalink( $post ) ) . '">' . esc_html__( 'Voir le compte rendu', 'bcs-core' ) . '</a>' : '';
	$messages['post'] = array(
		1  => esc_html__( 'Compte rendu mis à jour.', 'bcs-core' ) . $voir,
		4  => esc_html__( 'Compte rendu mis à jour.', 'bcs-core' ),
		6  => esc_html__( 'Compte rendu publié.', 'bcs-core' ) . $voir,
		7  => esc_html__( 'Compte rendu enregistré.', 'bcs-core' ),
		8  => esc_html__( 'Compte rendu envoyé pour relecture.', 'bcs-core' ),
		9  => esc_html__( 'Compte rendu programmé.', 'bcs-core' ),
		10 => esc_html__( 'Brouillon du compte rendu enregistré.', 'bcs-core' ),
	) + (array) ( $messages['post'] ?? array() );
	return $messages;
}
add_filter( 'post_updated_messages', 'bcs_core_messages_compte_rendu', 20 );
