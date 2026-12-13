<?php
/**
 * Passage des comptes rendus repris de l'ancien site au formulaire des comptes rendus (« wp bcs comptes-rendus
 * formulaire »). Le texte de l'ancienne page est découpé en parties à chaque intertitre ; une partie dont
 * l'intertitre est celui d'une partie de la mise en page (« Le repas », « Le podium »…) la remplit, les autres
 * deviennent des parties ajoutées, à leur place. Les paragraphes deviennent le texte (liens, gras et italique
 * gardés), les images les photos de la partie.
 *
 * Ce qui n'entre pas dans le formulaire (tableau, vidéo, code court d'une extension…) laisse le compte rendu tel
 * quel : il reste une page à part, modifiable dans l'éditeur. Le contenu d'avant est gardé (`bcs_cr_avant_formulaire`)
 * et --annuler le remet, si le compte rendu n'a pas été modifié depuis.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Comptes rendus de la vie du club (articles avec une mise en page).
 *
 * @return int[]
 */
function bcs_core_comptes_rendus_a_convertir(): array {
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_key'       => 'bcs_modele_cr', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- commande ponctuelle.
			)
		)
	);
}

/**
 * Intertitre ramené à l'essentiel, pour le comparer à ceux de la mise en page.
 *
 * @param string $texte Intertitre.
 */
function bcs_core_cle_intertitre( string $texte ): string {
	$texte = strtolower( remove_accents( html_entity_decode( $texte, ENT_QUOTES, 'UTF-8' ) ) );
	return trim( (string) preg_replace( '/[^a-z0-9]+/', ' ', $texte ) );
}

/**
 * Un intertitre de l'ancienne page est-il celui d'une partie de la mise en page ?
 *
 * @param string $ancien Intertitre de l'ancienne page.
 * @param string $partie Intertitre de la partie.
 */
function bcs_core_intertitres_egaux( string $ancien, string $partie ): bool {
	$a = bcs_core_cle_intertitre( $ancien );
	$b = bcs_core_cle_intertitre( $partie );
	if ( '' === $a || '' === $b ) {
		return false;
	}
	return $a === $b || ( min( strlen( $a ), strlen( $b ) ) >= 6 && ( str_contains( $a, $b ) || str_contains( $b, $a ) ) );
}

/**
 * Lit le HTML d'une ancienne page : suite d'intertitres, de paragraphes et d'images, ou la raison pour laquelle
 * il n'entre pas dans le formulaire.
 *
 * @param string $html Contenu de l'ancienne page.
 * @return array{elements: array<int, array{0:string, 1:mixed}>, refus: string}
 */
function bcs_core_lire_ancien_compte_rendu( string $html ): array {
	if ( has_blocks( $html ) ) {
		return array(
			'elements' => array(),
			'refus'    => 'déjà en blocs',
		);
	}
	// Galeries de l'ancienne extension Flash Gallery : disparues, rien ne s'affiche (bcs_core_masquer_anciennes_galeries()).
	$html = (string) preg_replace( '#\[flgallery[^\]]*\]#i', '', $html );
	if ( preg_match( '#\[([a-z_][a-z0-9_-]*)[\s\]/]#i', $html, $code ) && shortcode_exists( strtolower( $code[1] ) ) ) {
		return array(
			'elements' => array(),
			'refus'    => 'code court [' . $code[1] . ']',
		);
	}

	$document = new DOMDocument();
	$avant    = libxml_use_internal_errors( true );
	$document->loadHTML( '<?xml encoding="UTF-8"><div id="bcs-racine">' . $html . '</div>', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $avant );
	$racine = $document->getElementById( 'bcs-racine' );
	if ( ! $racine ) {
		return array(
			'elements' => array(),
			'refus'    => 'HTML illisible',
		);
	}

	$elements = array();
	$refus    = '';
	$texte    = '';
	$fermer   = static function () use ( &$texte, &$elements ): void {
		$propre = trim( (string) preg_replace( "/[ \t]*\n[ \t]*/", "\n", (string) preg_replace( '/[ \t]+/', ' ', $texte ) ) );
		if ( '' !== $propre ) {
			$elements[] = array( 'texte', $propre );
		}
		$texte = '';
	};

	$lire = static function ( DOMNode $noeud ) use ( &$lire, &$texte, &$elements, &$refus, $fermer ): void {
		foreach ( iterator_to_array( $noeud->childNodes ) as $enfant ) {
			if ( $enfant instanceof DOMText ) {
				$texte .= (string) preg_replace( '/\s+/u', ' ', $enfant->textContent );
				continue;
			}
			if ( ! $enfant instanceof DOMElement ) {
				continue;
			}
			$balise = strtolower( $enfant->tagName );
			switch ( $balise ) {
				case 'h1':
				case 'h2':
				case 'h3':
				case 'h4':
				case 'h5':
				case 'h6':
					$fermer();
					$titre = trim( (string) preg_replace( '/\s+/u', ' ', $enfant->textContent ) );
					if ( '' !== $titre ) {
						$elements[] = array( 'intertitre', $titre );
					}
					break;
				case 'p':
				case 'div':
				case 'center':
				case 'figure':
				case 'blockquote':
				case 'section':
				case 'article':
					$fermer();
					// Paragraphe tout en gras, court et sans point final : c'est un intertitre.
					$gras = $enfant->getElementsByTagName( 'strong' )->item( 0 ) ?? $enfant->getElementsByTagName( 'b' )->item( 0 );
					$seul = trim( (string) preg_replace( '/\s+/u', ' ', $enfant->textContent ) );
					if ( 'p' === $balise && $gras && '' !== $seul && trim( (string) preg_replace( '/\s+/u', ' ', $gras->textContent ) ) === $seul && mb_strlen( $seul ) <= 80 && ! preg_match( '/[.!?]$/u', $seul ) && ! $enfant->getElementsByTagName( 'img' )->length ) {
						$elements[] = array( 'intertitre', rtrim( $seul, ' :' ) );
						break;
					}
					$lire( $enfant );
					$fermer();
					break;
				case 'br':
					$texte .= "\n";
					break;
				case 'ul':
				case 'ol':
					$fermer();
					foreach ( iterator_to_array( $enfant->childNodes ) as $item ) {
						if ( $item instanceof DOMElement && 'li' === strtolower( $item->tagName ) ) {
							$texte .= '– ';
							$lire( $item );
							$texte .= "\n";
						}
					}
					$fermer();
					break;
				case 'img':
					$fermer();
					$elements[] = array( 'image', bcs_core_image_ancien_compte_rendu( $enfant ) );
					break;
				case 'a':
					if ( $enfant->getElementsByTagName( 'img' )->length ) {
						$lire( $enfant ); // Image cliquable : l'image seule.
						break;
					}
					$adresse = esc_url_raw( (string) $enfant->getAttribute( 'href' ) );
					$libelle = trim( (string) preg_replace( '/\s+/u', ' ', $enfant->textContent ) );
					$texte  .= '' !== $adresse && '' !== $libelle ? '<a href="' . $adresse . '">' . $libelle . '</a>' : $libelle;
					break;
				case 'strong':
				case 'b':
				case 'em':
				case 'i':
					$interieur = trim( (string) preg_replace( '/\s+/u', ' ', $enfant->textContent ) );
					$balise    = 'b' === $balise ? 'strong' : ( 'i' === $balise ? 'em' : $balise );
					if ( '' !== $interieur && ! $enfant->getElementsByTagName( 'img' )->length ) {
						$texte .= ( preg_match( '/^\s/u', $enfant->textContent ) ? ' ' : '' ) . '<' . $balise . '>' . $interieur . '</' . $balise . '>' . ( preg_match( '/\s$/u', $enfant->textContent ) ? ' ' : '' );
					} else {
						$lire( $enfant );
					}
					break;
				case 'span':
				case 'font':
				case 'u':
				case 'small':
				case 'big':
				case 'sup':
				case 'sub':
				case 'figcaption':
				case 'li':
					$lire( $enfant );
					break;
				case 'hr':
				case 'script':
				case 'style':
				case 'noscript':
					break;
				default:
					// Tableau, vidéo, cadre intégré, formulaire… : pas de place dans le formulaire.
					$refus = '' === $refus ? 'élément <' . $balise . '>' : $refus;
			}
		}
	};
	$lire( $racine );
	$fermer();

	return array(
		'elements' => $refus ? array() : $elements,
		'refus'    => $refus,
	);
}

/**
 * Photo d'une image de l'ancienne page : le média du site s'il existe (classe wp-image-…), sinon son adresse.
 *
 * @param DOMElement $image Image.
 * @return int|array{url:string, alt:string}|null
 */
function bcs_core_image_ancien_compte_rendu( DOMElement $image ) {
	$id = 0;
	if ( preg_match( '/\bwp-image-(\d+)\b/', (string) $image->getAttribute( 'class' ), $m ) ) {
		$id = (int) $m[1];
	} elseif ( ctype_digit( (string) $image->getAttribute( 'data-id' ) ) ) {
		$id = (int) $image->getAttribute( 'data-id' );
	}
	if ( $id && wp_attachment_is_image( $id ) ) {
		return $id;
	}
	return bcs_core_photo_compte_rendu(
		array(
			'url' => (string) $image->getAttribute( 'src' ),
			'alt' => (string) $image->getAttribute( 'alt' ),
		)
	);
}

/**
 * Range les éléments de l'ancienne page dans les parties du formulaire.
 *
 * Le texte d'avant le premier intertitre remplit la première partie. Ensuite, chaque intertitre ouvre une partie :
 * celle de la mise en page qui porte cet intertitre (ou dont l'intertitre est à écrire), si elle vient plus loin
 * dans la mise en page, sinon une partie ajoutée, placée après la dernière partie remplie. L'ordre de l'ancienne
 * page est ainsi gardé.
 *
 * @param string $modele   Mise en page.
 * @param array  $elements Éléments lus par bcs_core_lire_ancien_compte_rendu().
 * @return array{parties: array, libres: array}
 */
function bcs_core_ranger_ancien_compte_rendu( string $modele, array $elements ): array {
	$modeles = bcs_core_parties_compte_rendu( $modele );
	$parties = array();
	$libres  = array();
	$suivant = 1;     // Première partie de la mise en page encore libre (la 0 reçoit l'introduction).
	$courant = array( 'fixe', 0 );

	$ajouter = static function ( array $cible, string $type, $valeur ) use ( &$parties, &$libres ): void {
		if ( 'fixe' === $cible[0] ) {
			$partie = &$parties[ $cible[1] ];
		} else {
			$partie = &$libres[ $cible[1] ];
		}
		$partie = (array) ( $partie ?? array() );
		if ( 'texte' === $type ) {
			$partie['texte'] = trim( ( $partie['texte'] ?? '' ) . "\n\n" . $valeur );
		} elseif ( 'image' === $type && null !== $valeur ) {
			$partie['photos'][] = $valeur;
		}
	};

	foreach ( $elements as $element ) {
		list( $type, $valeur ) = $element;
		if ( 'intertitre' !== $type ) {
			$ajouter( $courant, $type, $valeur );
			continue;
		}
		$trouve = null;
		for ( $j = $suivant; $j < count( $modeles ); $j++ ) {
			$titre = $modeles[ $j ]['titre'];
			if ( ( '' !== $titre && bcs_core_intertitres_egaux( $valeur, $titre ) ) || ( '' === $titre && '' !== $modeles[ $j ]['aide_titre'] ) ) {
				$trouve = $j;
				break;
			}
		}
		if ( null !== $trouve ) {
			$suivant           = $trouve + 1;
			$courant           = array( 'fixe', $trouve );
			$parties[ $trouve ] = '' === $modeles[ $trouve ]['titre'] ? array( 'intertitre' => $valeur ) : array();
			continue;
		}
		$libres[] = array(
			'apres'      => $suivant - 1,
			'intertitre' => $valeur,
		);
		$courant  = array( 'libre', count( $libres ) - 1 );
	}

	foreach ( $parties as $i => $p ) {
		$parties[ $i ] = array_filter( $p );
		if ( isset( $parties[ $i ]['photos'] ) ) {
			$parties[ $i ]['photos'] = bcs_core_photos_compte_rendu( $parties[ $i ]['photos'] );
		}
	}
	foreach ( $libres as $n => $l ) {
		if ( isset( $l['photos'] ) ) {
			$libres[ $n ]['photos'] = bcs_core_photos_compte_rendu( $l['photos'] );
		}
	}
	ksort( $parties );
	return array(
		'parties' => $parties,
		'libres'  => array_values( array_filter( $libres, static fn( $l ) => count( $l ) > 1 ) ),
	);
}

/**
 * Passe un compte rendu au formulaire.
 *
 * @param int  $id    Article.
 * @param bool $essai Ne rien écrire.
 * @return array{id:int, titre:string, mise_en_page:string, parties:int, ajoutees:int, photos:int, etat:string}
 */
function bcs_core_convertir_compte_rendu( int $id, bool $essai ): array {
	$post   = get_post( $id );
	$modele = bcs_core_modele_cr( get_post_meta( $id, 'bcs_modele_cr', true ) );
	$modele = '' === $modele ? 'autre' : $modele;
	$ligne  = array(
		'id'           => $id,
		'titre'        => $post ? html_entity_decode( $post->post_title, ENT_QUOTES, 'UTF-8' ) : '',
		'mise_en_page' => $modele,
		'parties'      => 0,
		'ajoutees'     => 0,
		'photos'       => 0,
		'etat'         => '',
	);
	if ( ! $post ) {
		$ligne['etat'] = 'erreur : introuvable';
		return $ligne;
	}
	if ( bcs_core_compte_rendu_en_formulaire( $post ) ) {
		$ligne['etat'] = 'déjà au formulaire';
		return $ligne;
	}
	$lu = bcs_core_lire_ancien_compte_rendu( (string) $post->post_content );
	if ( $lu['refus'] ) {
		$ligne['etat'] = 'gardé dans l’éditeur (' . $lu['refus'] . ')';
		return $ligne;
	}

	$range   = bcs_core_ranger_ancien_compte_rendu( $modele, $lu['elements'] );
	$contenu = bcs_core_contenu_formulaire_compte_rendu( $modele, $range['parties'], $range['libres'] );
	$photos  = 0;
	foreach ( array_merge( $range['parties'], $range['libres'] ) as $p ) {
		$photos += count( (array) ( $p['photos'] ?? array() ) );
	}
	$ligne['parties']  = count( array_filter( $range['parties'] ) );
	$ligne['ajoutees'] = count( $range['libres'] );
	$ligne['photos']   = $photos;
	$ligne['etat']     = $essai ? 'à convertir' : 'converti';
	if ( $essai ) {
		return $ligne;
	}

	$avant    = array(
		'post_content' => $post->post_content,
		'post_excerpt' => $post->post_excerpt,
	);
	update_post_meta( $id, 'bcs_cr_avant_formulaire', $avant );
	bcs_core_filtrage_html( true );
	$resultat = wp_update_post(
		array(
			'ID'           => $id,
			'post_content' => wp_slash( $contenu ),
			'post_excerpt' => wp_slash( '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : bcs_core_resume_compte_rendu( $range['parties'], $range['libres'] ) ),
		),
		true
	);
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		delete_post_meta( $id, 'bcs_cr_avant_formulaire' );
		$ligne['etat'] = 'erreur : ' . $resultat->get_error_message();
		return $ligne;
	}
	update_post_meta(
		$id,
		'bcs_cr_formulaire',
		array(
			'date'    => substr( (string) $post->post_date, 0, 10 ),
			'parties' => $range['parties'],
			'libres'  => $range['libres'],
		)
	);
	// Empreinte du contenu tel qu'enregistré (WordPress peut récrire le HTML) : le formulaire s'ouvre, et
	// --annuler sait si le compte rendu a été modifié depuis.
	$empreinte = bcs_core_empreinte_compte_rendu( (string) get_post_field( 'post_content', $id, 'raw' ) );
	update_post_meta( $id, 'bcs_cr_empreinte', $empreinte );
	update_post_meta( $id, 'bcs_cr_avant_formulaire', $avant + array( 'empreinte' => $empreinte ) );
	return $ligne;
}

/**
 * Remet un compte rendu converti comme avant, s'il n'a pas été modifié depuis.
 *
 * @param int  $id    Article.
 * @param bool $essai Ne rien écrire.
 */
function bcs_core_annuler_conversion_compte_rendu( int $id, bool $essai ): string {
	$avant = get_post_meta( $id, 'bcs_cr_avant_formulaire', true );
	if ( ! is_array( $avant ) || ! isset( $avant['post_content'] ) ) {
		return 'pas converti';
	}
	if ( bcs_core_empreinte_compte_rendu( (string) get_post_field( 'post_content', $id, 'raw' ) ) !== ( $avant['empreinte'] ?? '' ) ) {
		return 'modifié depuis : laissé tel quel';
	}
	if ( $essai ) {
		return 'à remettre';
	}
	// Le contenu d'avant est remis tel quel (sans le filtrage du HTML, qui le récrirait).
	bcs_core_filtrage_html( true );
	$resultat = wp_update_post(
		array(
			'ID'           => $id,
			'post_content' => wp_slash( (string) $avant['post_content'] ),
			'post_excerpt' => wp_slash( (string) ( $avant['post_excerpt'] ?? '' ) ),
		),
		true
	);
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		return 'erreur : ' . $resultat->get_error_message();
	}
	delete_post_meta( $id, 'bcs_cr_avant_formulaire' );
	delete_post_meta( $id, 'bcs_cr_formulaire' );
	delete_post_meta( $id, 'bcs_cr_empreinte' );
	return 'remis';
}

/**
 * Titre standard d'un compte rendu d'évènement annuel, d'après sa mise en page et sa date : « Galette des rois 2013 »,
 * « Assemblée générale 2013 » (« Assemblée générale extraordinaire 2018 » pour une assemblée extraordinaire).
 * Vide pour les autres comptes rendus, qui gardent leur titre.
 *
 * @param int $id Compte rendu.
 */
function bcs_core_titre_standard_compte_rendu( int $id ): string {
	$modele     = bcs_core_modele_cr( get_post_meta( $id, 'bcs_modele_cr', true ) );
	$formulaire = get_post_meta( $id, 'bcs_cr_formulaire', true );
	$date       = is_array( $formulaire ) ? (string) ( $formulaire['date'] ?? '' ) : '';
	if ( ! bcs_core_date_valide( $date ) ) {
		$date = substr( (string) get_post_field( 'post_date', $id, 'raw' ), 0, 10 );
	}
	$titre = bcs_core_titre_evenement_annuel( $modele, $date );
	if ( '' !== $titre && 'assemblee' === $modele && false !== stripos( remove_accents( (string) get_post_field( 'post_title', $id, 'raw' ) ), 'extraordinaire' ) ) {
		/* translators: %s: année. */
		$titre = sprintf( __( 'Assemblée générale extraordinaire %s', 'bcs-core' ), substr( $date, 0, 4 ) );
	}
	return $titre;
}

/**
 * Change le titre d'un article (sans toucher à son contenu ni à son adresse) et garde l'ancien pour l'annulation.
 *
 * @param int    $id    Article ou date d'agenda.
 * @param string $avant Titre actuel.
 * @param string $apres Nouveau titre.
 * @return string Vide si tout va bien, sinon le message d'erreur.
 */
function bcs_core_changer_titre( int $id, string $avant, string $apres ): string {
	bcs_core_filtrage_html( true );
	$resultat = wp_update_post(
		array(
			'ID'         => $id,
			'post_title' => wp_slash( $apres ),
		),
		true
	);
	bcs_core_filtrage_html( false );
	if ( is_wp_error( $resultat ) ) {
		return $resultat->get_error_message();
	}
	if ( ! metadata_exists( 'post', $id, 'bcs_titre_avant' ) ) {
		update_post_meta( $id, 'bcs_titre_avant', wp_slash( array( 'avant' => $avant, 'apres' => $apres ) ) );
	} else {
		$garde = get_post_meta( $id, 'bcs_titre_avant', true );
		update_post_meta( $id, 'bcs_titre_avant', wp_slash( array( 'avant' => (string) ( $garde['avant'] ?? $avant ), 'apres' => $apres ) ) );
	}
	return '';
}

/**
 * Donne son titre standard à un compte rendu d'évènement annuel (« Galette 2013 » → « Galette des rois 2013 »),
 * et à sa date d'agenda si elle porte le même titre. L'adresse de la page ne change pas.
 *
 * @param int  $id    Compte rendu.
 * @param bool $essai Ne rien écrire.
 * @return array Ligne du rapport.
 */
function bcs_core_standardiser_titre_compte_rendu( int $id, bool $essai ): array {
	$avant = html_entity_decode( (string) get_post_field( 'post_title', $id, 'raw' ), ENT_QUOTES, 'UTF-8' );
	$apres = bcs_core_titre_standard_compte_rendu( $id );
	$ligne = array(
		'id'    => $id,
		'avant' => $avant,
		'apres' => $apres,
		'etat'  => '',
	);
	if ( '' === $apres ) {
		$ligne['etat'] = 'pas un évènement annuel';
		return $ligne;
	}
	if ( $apres === $avant ) {
		$ligne['etat'] = 'déjà au format';
		return $ligne;
	}
	if ( $essai ) {
		$ligne['etat'] = 'à renommer';
		return $ligne;
	}
	$erreur = bcs_core_changer_titre( $id, $avant, $apres );
	if ( '' !== $erreur ) {
		$ligne['etat'] = 'erreur : ' . $erreur;
		return $ligne;
	}
	$agenda = (int) get_post_meta( $id, 'bcs_agenda_id', true );
	if ( $agenda && 'bcs_agenda' === get_post_type( $agenda ) && html_entity_decode( (string) get_post_field( 'post_title', $agenda, 'raw' ), ENT_QUOTES, 'UTF-8' ) === $avant ) {
		bcs_core_changer_titre( $agenda, $avant, $apres );
	}
	$ligne['etat'] = 'renommé';
	return $ligne;
}

/**
 * Articles (comptes rendus, dates d'agenda) renommés par « wp bcs comptes-rendus titres ».
 *
 * @return int[]
 */
function bcs_core_titres_renommes(): array {
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'      => array( 'post', 'bcs_agenda' ),
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => 'bcs_titre_avant', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- commande ponctuelle.
			)
		)
	);
}

/**
 * Remet l'ancien titre d'un article renommé, s'il n'a pas été changé depuis.
 *
 * @param int  $id    Article ou date d'agenda.
 * @param bool $essai Ne rien écrire.
 */
function bcs_core_remettre_titre( int $id, bool $essai ): string {
	$garde = get_post_meta( $id, 'bcs_titre_avant', true );
	if ( ! is_array( $garde ) || ! isset( $garde['avant'], $garde['apres'] ) ) {
		return 'pas renommé';
	}
	if ( html_entity_decode( (string) get_post_field( 'post_title', $id, 'raw' ), ENT_QUOTES, 'UTF-8' ) !== $garde['apres'] ) {
		return 'titre changé depuis : laissé tel quel';
	}
	if ( $essai ) {
		return 'à remettre';
	}
	$erreur = bcs_core_changer_titre( $id, (string) $garde['apres'], (string) $garde['avant'] );
	if ( '' !== $erreur ) {
		return 'erreur : ' . $erreur;
	}
	delete_post_meta( $id, 'bcs_titre_avant' );
	return 'remis';
}
