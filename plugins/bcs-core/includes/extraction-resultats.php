<?php
/**
 * Lecture des anciennes pages de résultats (avant BCS Core), pour la commande « wp bcs resultats migrer ».
 *
 * Une page de résultat est une page titrée « Libre R4 T2 – 6 décembre 2026 » ou « Equipe D4 – 8 avril 2025 »,
 * ouverte par la phrase « Résultats des Tournois, vous trouverez ici… », avec les feuilles de match en image
 * et en PDF (« Le pdf ici : … »). On en tire les champs d'une fiche Résultat ; le reste du texte devient
 * « Le mot du club ». Rien n'est écrit ici : la commande décide.
 *
 * Fonctions sans dépendance à WordPress, pour pouvoir les vérifier hors du site sur l'export complet.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Phrase d'introduction recopiée en tête des anciennes pages de résultats.
 */
function bcs_core_intro_resultats(): string {
	return 'Résultats des Tournois, vous trouverez ici';
}

/**
 * Numéro d'un mois écrit en toutes lettres (« février », « FEVRIER », « Aout »), 0 si inconnu.
 *
 * @param string $mois Mois.
 */
function bcs_core_numero_mois( string $mois ): int {
	$mois = bcs_core_replier( $mois );
	$noms = array( 'janvier', 'fevrier', 'mars', 'avril', 'mai', 'juin', 'juillet', 'aout', 'septembre', 'octobre', 'novembre', 'decembre' );
	$i    = array_search( $mois, $noms, true );
	return false === $i ? 0 : $i + 1;
}

/**
 * Motif d'une date écrite en toutes lettres (« 6 décembre 2026 », « 1er Mars 2025 », « 02 FEVRIER 2025 »).
 */
function bcs_core_motif_date(): string {
	return '/\b(\d{1,2})(?:er|ᵉʳ)?\s+(janvier|f[ée]vrier|mars|avril|mai|juin|juillet|ao[uû]t|septembre|octobre|novembre|d[ée]cembre)\s+(\d{4})\b/iu';
}

/**
 * Titre lisible : entités décodées, tirets unifiés, espaces simples.
 *
 * @param string $titre Titre brut.
 */
function bcs_core_titre_propre( string $titre ): string {
	$titre = html_entity_decode( $titre, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$titre = (string) preg_replace( '/\s*[–—]\s*|\s+-\s+/u', ' – ', $titre );
	return trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', $titre ) );
}

/**
 * Analyse le titre d'une ancienne page de résultat.
 *
 * @param string $titre Titre (« Libre R4 T2 – 6 décembre 2026 », « Equipe JDS F3 – 24 mai 2026 »).
 * @return array{type: string, discipline: string, niveau: string, tour: string, famille: string, equipe: string,
 *               date: string, variante: string, reste: string}
 *         Slugs des termes (discipline, niveau, famille et équipe), libellé du tour, date AAAA-MM-JJ ou vide,
 *         variante à garder dans le titre (« 42/2 », « Féminines »), reste non reconnu (lieu, faute de frappe…).
 */
function bcs_core_analyser_titre_resultat( string $titre ): array {
	$t = array(
		'type'       => '',
		'discipline' => '',
		'niveau'     => '',
		'tour'       => '',
		'famille'    => '',
		'equipe'     => '',
		'date'       => '',
		'variante'   => '',
		'reste'      => '',
	);

	$texte = bcs_core_titre_propre( $titre );
	if ( preg_match( bcs_core_motif_date(), $texte, $m ) ) {
		$mois = bcs_core_numero_mois( $m[2] );
		if ( $mois && checkdate( $mois, (int) $m[1], (int) $m[3] ) ) {
			$t['date'] = sprintf( '%04d-%02d-%02d', (int) $m[3], $mois, (int) $m[1] );
		}
		$texte = str_replace( $m[0], ' ', $texte );
	}
	// Mots de liaison (« Finale Départementale du 3 mai ») restés après la date.
	$reste = ' ' . bcs_core_replier( $texte ) . ' ';
	$reste = (string) preg_replace( '/[–,:()]/u', ' ', $reste );
	$retirer = static function ( string $motif ) use ( &$reste ): array {
		if ( preg_match( $motif, $reste, $m ) ) {
			$reste = (string) preg_replace( $motif, ' ', $reste, 1 );
			return $m;
		}
		return array();
	};

	// Phase : finales, puis tours et journées.
	if ( $retirer( '/\b(?:finale\s+(?:de\s+)?(?:ligue|normandie)(?:\s+de\s+normandie)?|fl)\b/u' ) ) {
		$t['tour'] = 'Finale de ligue';
	} elseif ( $retirer( '/\bfinale\s+(?:departementale|de\s+district|district)\b|\bfd\b/u' ) ) {
		$t['tour'] = 'Finale départementale';
	} elseif ( $retirer( '/\bfinale\s+de\s+france\b/u' ) ) {
		$t['tour'] = 'Finale de France';
	} elseif ( $m = $retirer( '/\b(\d)\s*(?:er|e|eme|nd)\s+(tour|journee)\b/u' ) ) {
		$t['tour'] = ( 'tour' === $m[2] ? 'Tour ' : 'Journée ' ) . $m[1];
	} elseif ( $m = $retirer( '/\bt\s?(\d)\b/u' ) ) {
		$t['tour'] = 'Tour ' . $m[1];
	} elseif ( $m = $retirer( '/\bj\s?(\d)\b/u' ) ) {
		$t['tour'] = 'Journée ' . $m[1];
	} elseif ( $retirer( '/\bprologue\b/u' ) ) {
		$t['tour'] = 'Prologue';
	}
	$retirer( '/\b(?:du|de|le)\s*$/u' );

	// Équipes : championnat Pierre Lescaut (« Equipe D4 », « PL D1 », « Pierre Lescaut D3 »),
	// équipes de la FFB (« Equipe JDS F3 », « 3 Bandes par équipe D4 »).
	if ( $m = $retirer( '/\b(?:equipe\s+)?(?:jds|jeux?\s+de\s+series?)\s+([df])\s?(\d)\b/u' ) ) {
		$t['type']    = 'equipe';
		$t['famille'] = 'ffb';
		$t['equipe']  = 'jds-' . $m[1] . $m[2];
	} elseif ( $m = $retirer( '/\b3\s+bandes?\s+par\s+equipes?\s+d\s?(\d)\b/u' ) ) {
		$t['type']    = 'equipe';
		$t['famille'] = 'ffb';
		$t['equipe']  = '3-bandes-d' . $m[1];
	} elseif ( $m = $retirer( '/\b(?:equipe\s+)?(?:(?:pl|pierre\s+lescaut)\s+)?d\s?(\d)\b/u' ) ) {
		if ( preg_match( '/\b(?:equipe|pl|pierre\s+lescaut)\b/u', ' ' . bcs_core_replier( $titre ) . ' ' ) ) {
			$t['type']    = 'equipe';
			$t['famille'] = 'pierre-lescaut';
			$t['equipe']  = 'd' . $m[1];
		}
	}
	$retirer( '/\b(?:equipe|pl|pierre\s+lescaut)\b/u' );

	if ( 'equipe' !== $t['type'] ) {
		$disciplines = array(
			'3-bandes'  => '/\b3\s+bandes?\b/u',
			'5-quilles' => '/\b5\s+quilles?\b/u',
			'4-billes'  => '/\b4\s+billes?\b/u',
			'bande'     => '/\bbandes?\b/u',
			'libre'     => '/\blibre\b/u',
			'cadre'     => '/\bcadre\b/u',
		);
		foreach ( $disciplines as $slug => $motif ) {
			if ( $retirer( $motif ) ) {
				$t['type']       = 'individuel';
				$t['discipline'] = $slug;
				break;
			}
		}
		if ( $m = $retirer( '/\b42\s?\/\s?2\b/u' ) ) {
			$t['variante'] = '42/2';
		}
		if ( $m = $retirer( '/\bnationale\s?(\d)\b/u' ) ) {
			$t['niveau'] = 'n' . $m[1];
		} elseif ( $m = $retirer( '/\b([rn])\s?(\d)\b/u' ) ) {
			$t['niveau'] = $m[1] . $m[2];
		} elseif ( $retirer( '/\b(?:r|reg|regional|regionale)\b/u' ) ) {
			$t['niveau'] = 'r';
		} elseif ( $retirer( '/\bpromotion\b/u' ) ) {
			$t['niveau'] = 'promotion';
		}
		if ( $retirer( '/\bfeminines?\b/u' ) ) {
			$t['variante'] = trim( $t['variante'] . ' Féminines' );
		} elseif ( $m = $retirer( '/\bu\s?(\d{2})\b/u' ) ) {
			$t['variante'] = trim( $t['variante'] . ' U' . $m[1] );
		}
	}

	$t['reste'] = trim( (string) preg_replace( '/\s+/u', ' ', $reste ) );
	return $t;
}

/**
 * Est-ce une ancienne page de résultat ? Un titre de compétition reconnu (discipline ou équipe), avec une date
 * ou la phrase d'introduction des résultats.
 *
 * @param string $titre Titre.
 * @param string $html  Contenu.
 */
function bcs_core_est_page_resultat( string $titre, string $html ): bool {
	$replie = bcs_core_replier( bcs_core_titre_propre( $titre ) );
	// Sommaires de saison, soirées et sorties du club : pas des compétitions.
	if ( preg_match( '/resultats sportifs|archives|soiree|assemblee|randonnee|galette|beaujolais/u', $replie ) ) {
		return false;
	}
	$t = bcs_core_analyser_titre_resultat( $titre );
	if ( '' === $t['type'] ) {
		return false;
	}
	return '' !== $t['date'] || str_contains( mb_substr( bcs_core_texte_brut( $html ), 0, 300 ), bcs_core_intro_resultats() );
}

/**
 * Nom de fichier ramené à l'essentiel, pour rapprocher l'image d'une feuille de son PDF
 * (« FM-T2-Libre-R4-Poule-B-Fecamp-1024x724.jpg » et « FM-T2-Libre-R4-Poule-B-Fecamp.pdf »).
 *
 * @param string $url Adresse.
 */
function bcs_core_base_feuille( string $url ): string {
	$nom = strtolower( (string) pathinfo( (string) parse_url( $url, PHP_URL_PATH ), PATHINFO_FILENAME ) );
	$nom = (string) preg_replace( '/-(?:\d+x\d+|rotated|scaled|e\d{10,})$/', '', $nom );
	$nom = (string) preg_replace( '/-(?:\d+x\d+|rotated|scaled)$/', '', $nom );
	return (string) preg_replace( '/[^a-z0-9]+/', '', bcs_core_replier( rawurldecode( $nom ) ) );
}

/**
 * Libellé d'une feuille tiré d'un texte voisin ou d'un nom de fichier : « Poule B », « Aller », « Retour ».
 *
 * @param string $texte Texte.
 */
function bcs_core_libelle_feuille( string $texte ): string {
	$texte = bcs_core_replier( str_replace( array( '-', '_' ), ' ', $texte ) );
	if ( preg_match( '/\bpoule\s*([a-h])\b/u', $texte, $m ) ) {
		return 'Poule ' . strtoupper( $m[1] );
	}
	if ( preg_match( '/\baller\b/u', $texte ) ) {
		return 'Aller';
	}
	if ( preg_match( '/\bretour\b/u', $texte ) ) {
		return 'Retour';
	}
	return '';
}

/**
 * Image décorative recopiée sur toutes les pages (« sport.jpg », « Res-Sport.jpg »), pas une feuille.
 *
 * @param string $src Adresse de l'image.
 */
function bcs_core_image_decor( string $src ): bool {
	return (bool) preg_match( '#/2011/07/(?:sport|res-sport)[^/]*$#i', $src );
}

/**
 * Feuilles de match d'une ancienne page : images (avec leur ID de média) et PDF, rapprochés par leur nom
 * de fichier, libellés (« Poule B »), feuilles annoncées « en attente », et poules décrites dans le texte
 * (« Poule B – Fécamp (5 joueurs) »).
 *
 * @param string $html Contenu.
 * @return array<int, array{libelle: string, image_id: int, image: string, pdf: string, lieu: string, joueurs: int}>
 */
function bcs_core_analyser_feuilles( string $html ): array {
	$elements = array();
	// Images et liens vers un fichier, dans l'ordre du texte, avec le texte qui les précède.
	preg_match_all( '#<img\b[^>]*>|<a\b[^>]*href=["\']([^"\']+\.(?:pdf|xlsx?|ods))["\'][^>]*>(.*?)</a>#is', $html, $trouves, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$fin = 0;
	foreach ( $trouves as $t ) {
		$avant = bcs_core_texte_brut( substr( $html, $fin, $t[0][1] - $fin ) );
		$fin   = $t[0][1] + strlen( $t[0][0] );
		if ( str_starts_with( strtolower( $t[0][0] ), '<img' ) ) {
			if ( ! preg_match( '/\bsrc=["\']([^"\']+)["\']/i', $t[0][0], $src ) || bcs_core_image_decor( $src[1] ) ) {
				continue;
			}
			$id         = preg_match( '/\bwp-image-(\d+)\b/', $t[0][0], $m ) ? (int) $m[1] : 0;
			$elements[] = array(
				'genre' => 'image',
				'url'   => html_entity_decode( $src[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
				'id'    => $id,
				'avant' => $avant,
			);
		} else {
			$elements[] = array(
				'genre' => 'fichier',
				'url'   => html_entity_decode( $t[1][0], ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
				'id'    => 0,
				'avant' => $avant,
				'texte' => bcs_core_texte_brut( $t[2][0] ),
			);
		}
	}

	$images   = array_values( array_filter( $elements, static fn( $e ) => 'image' === $e['genre'] ) );
	$fichiers = array_values( array_filter( $elements, static fn( $e ) => 'fichier' === $e['genre'] ) );
	$feuilles = array();
	$pris     = array();

	// Une image et son PDF : même nom de fichier.
	foreach ( $images as $image ) {
		$feuille = array(
			'libelle'  => '',
			'image_id' => $image['id'],
			'image'    => $image['url'],
			'pdf'      => '',
			'lieu'     => '',
			'joueurs'  => 0,
		);
		$base    = bcs_core_base_feuille( $image['url'] );
		foreach ( $fichiers as $k => $fichier ) {
			if ( ! isset( $pris[ $k ] ) && '' !== $base && bcs_core_base_feuille( $fichier['url'] ) === $base ) {
				$feuille['pdf'] = $fichier['url'];
				$pris[ $k ]     = true;
				break;
			}
		}
		$feuille['libelle'] = bcs_core_libelle_feuille( bcs_core_derniere_ligne( $image['avant'] ) );
		if ( '' === $feuille['libelle'] ) {
			$feuille['libelle'] = bcs_core_libelle_feuille( rawurldecode( (string) pathinfo( $feuille['pdf'] ? $feuille['pdf'] : $image['url'], PATHINFO_FILENAME ) ) );
		}
		$feuilles[] = $feuille;
	}
	$seuls = array_values( array_diff_key( $fichiers, $pris ) );
	$sans  = array_keys( array_filter( $feuilles, static fn( $f ) => '' === $f['pdf'] ) );
	// Noms différents mais autant d'images sans PDF que de PDF sans image : ils vont ensemble, dans l'ordre.
	if ( $seuls && count( $seuls ) === count( $sans ) ) {
		foreach ( $sans as $i => $k ) {
			$feuilles[ $k ]['pdf'] = $seuls[ $i ]['url'];
		}
		$seuls = array();
	}
	foreach ( $seuls as $fichier ) {
		$feuilles[] = array(
			'libelle'  => bcs_core_libelle_feuille( $fichier['texte'] . ' ' . rawurldecode( (string) pathinfo( $fichier['url'], PATHINFO_FILENAME ) ) ),
			'image_id' => 0,
			'image'    => '',
			'pdf'      => $fichier['url'],
			'lieu'     => '',
			'joueurs'  => 0,
		);
	}

	// Poules décrites (« Poule B – Fécamp (5 joueurs) ») et feuilles annoncées « en attente » (« Poule C, En attente ») :
	// une ligne sans fichier, que le président complétera ; elle n'apparaît sur le site que pour le lieu de la poule.
	$texte = bcs_core_texte_brut( $html );
	$index = array();
	foreach ( $feuilles as $k => $f ) {
		if ( '' !== $f['libelle'] ) {
			$index[ $f['libelle'] ] = $k;
		}
	}
	preg_match_all( '/\bpoule\s+([A-H])\s*[–:-]\s*(?:à\s+)?([\p{L}’\' -]{2,40}?)\s*\(\s*(\d{1,2})\s+joueurs?\s*\)/iu', $texte, $poules, PREG_SET_ORDER );
	foreach ( $poules as $p ) {
		$libelle = 'Poule ' . strtoupper( $p[1] );
		$lieu    = bcs_core_lieu_canonique( trim( $p[2] ) );
		if ( ! isset( $index[ $libelle ] ) ) {
			$feuilles[]         = array(
				'libelle'  => $libelle,
				'image_id' => 0,
				'image'    => '',
				'pdf'      => '',
				'lieu'     => '',
				'joueurs'  => 0,
			);
			$index[ $libelle ] = array_key_last( $feuilles );
		}
		$feuilles[ $index[ $libelle ] ]['lieu']    = '' !== $lieu ? $lieu : trim( $p[2] );
		$feuilles[ $index[ $libelle ] ]['joueurs'] = (int) $p[3];
	}
	preg_match_all( '/\bpoule\s+([A-H])\b[^\n]{0,30}?en attente/iu', $texte, $attentes, PREG_SET_ORDER );
	foreach ( $attentes as $a ) {
		$libelle = 'Poule ' . strtoupper( $a[1] );
		if ( ! isset( $index[ $libelle ] ) ) {
			$feuilles[]         = array(
				'libelle'  => $libelle,
				'image_id' => 0,
				'image'    => '',
				'pdf'      => '',
				'lieu'     => '',
				'joueurs'  => 0,
			);
			$index[ $libelle ] = array_key_last( $feuilles );
		}
	}

	return $feuilles;
}

/**
 * Dernière ligne non vide d'un texte (le libellé écrit juste avant une image).
 *
 * @param string $texte Texte.
 */
function bcs_core_derniere_ligne( string $texte ): string {
	$lignes = array_values( array_filter( array_map( 'trim', explode( "\n", $texte ) ), static fn( $l ) => '' !== $l ) );
	return $lignes ? (string) end( $lignes ) : '';
}

/**
 * Lieu d'une compétition cité dans le texte (« disputé à Cany-Barville », « recevait Cormelles »).
 *
 * @param string $html     Contenu.
 * @param array  $feuilles Feuilles (bcs_core_analyser_feuilles) : les lieux des poules, s'il y en a plusieurs.
 */
function bcs_core_analyser_lieu( string $html, array $feuilles = array() ): string {
	$poules = array_values( array_unique( array_filter( array_column( $feuilles, 'lieu' ) ) ) );
	if ( count( $poules ) > 1 ) {
		$dernier = array_pop( $poules );
		return implode( ', ', $poules ) . ' et ' . $dernier;
	}
	$lieux = bcs_core_extraire_lieux(
		array(
			array(
				'html'     => $html,
				'resultat' => true,
			),
		)
	);
	return $poules ? $poules[0] : (string) array_key_first( $lieux );
}

/**
 * Rencontre par équipes décrite dans le texte : adversaire (« recevait Pacy », « se rendait à La Saussaye »),
 * réception ou déplacement, et scores (« s'incline sur le score de 10 à 8 », « gagne son match aller 6 à 0 »).
 *
 * @param string $html Contenu.
 * @return array{adversaire: string, domicile: bool|null, matchs: array<int, array{libelle: string, bcs: int, adverse: int}>}
 */
function bcs_core_analyser_rencontre( string $html ): array {
	$texte      = bcs_core_texte_brut( $html );
	$rencontre  = array(
		'adversaire' => '',
		'domicile'   => null,
		'matchs'     => array(),
	);
	$ville = '(\p{Lu}[\p{L}’\'-]+(?:[ -](?:sur|lès|les|en|le|la|de|d’|d\'|du|sous|\p{Lu}[\p{L}’\'-]+)){0,3})(?:\s+([A-E])\b)?';
	if ( preg_match( '/\b(?:recevait|reçoit|recevaient|a\s+reçu|ont\s+reçu|accueillait|accueille|a\s+accueilli)\s+(?:(?:l[ae]s?\s+|l[’\']\s*)(?:équipes?|club)\s+(?:de\s+|d’|d\'|du\s+)?)?' . $ville . '/u', $texte, $m ) ) {
		$rencontre['domicile'] = true;
	} elseif ( preg_match( '/\b(?:se\s+rend(?:ai(?:en)?t)?|se\s+dépla[cç](?:ai(?:en)?t|e)|s[’\']est\s+(?:déplacée?s?|rendue?s?)|s[’\']étai(?:en)?t\s+(?:déplacée?s?|rendue?s?)|allait|jouait)\s+(?:à|aux?|chez|en)\s+(?:l[ae]\s+|l[’\'])?' . $ville . '/u', $texte, $m ) ) {
		$rencontre['domicile'] = false;
	}
	if ( ! empty( $m[1] ) ) {
		// « au Havre » : la ville garde son article.
		$nom = $m[1];
		if ( preg_match( '/\b(aux?)\s+' . preg_quote( $m[1], '/' ) . '/u', $m[0], $article ) ) {
			$nom = ( 'aux' === $article[1] ? 'Les ' : 'Le ' ) . $m[1];
		}
		// La lettre de l'équipe adverse, sinon celle du nom de la feuille (« Louviers A – Sotteville B »).
		$lettre = $m[2] ?? '';
		if ( '' === $lettre && preg_match( '/' . preg_quote( $m[1], '/' ) . '\s+([A-E])\b/u', $texte, $l ) ) {
			$lettre = $l[1];
		}
		$club                    = bcs_core_lieu_canonique( $nom );
		$rencontre['adversaire'] = trim( ( '' !== $club ? $club : $nom ) . ' ' . $lettre );
	}

	// Une phrase par score : le verbe dit qui gagne ; le BCS prend le plus petit score s'il perd.
	foreach ( preg_split( '/(?<=[.!?])\s+|\n+/u', $texte ) as $phrase ) {
		$replie = bcs_core_replier( $phrase );
		$perd   = (bool) preg_match( '/s.i+nclin|perd|battue?s? |defaite|dominee?s? par/u', $replie );
		$gagne  = (bool) preg_match( '/remport|gagn|s.impos|victoire|\bbat |l.emport|domine(?:e|s)?\b(?! par)/u', $replie ) && ! preg_match( '/dominee?s? par/u', $replie );
		$nul    = (bool) preg_match( '/\bnul\b|egalite/u', $replie );
		// « … à l'avantage de Rouen, qui remporte la rencontre » : c'est l'adversaire qui gagne.
		if ( $gagne && ( str_contains( $replie, 'avantage de' ) || preg_match( '/\b(?:adversaires?|visiteurs|locaux|hotes)\b[^.]{0,30}(?:remporte|gagne|s.impose|l.emporte)/u', $replie ) ) ) {
			list( $perd, $gagne ) = array( true, false );
		}
		if ( ! $perd && ! $gagne && ! $nul && ! str_contains( $replie, 'score' ) ) {
			continue;
		}
		preg_match_all( '/(?<![\d\/.,])(\d{1,2})\s*(?:à|-|–)\s*(\d{1,2})(?![\d\/]|[.,]\d|\s*h\b)/u', $phrase, $scores, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
		foreach ( $scores as $s ) {
			$a = (int) $s[1][0];
			$b = (int) $s[2][0];
			if ( $a > 40 || $b > 40 ) {
				continue;
			}
			// Le libellé (aller, retour) est le mot le plus proche avant le score.
			$devant  = bcs_core_replier( mb_substr( substr( $phrase, 0, $s[0][1] ), -70 ) );
			$libelle = preg_match( '/.*\b(aller|retour)\b/u', $devant, $l ) ? ucfirst( $l[1] ) : '';
			if ( $perd && ! $gagne ) {
				list( $bcs, $adverse ) = array( min( $a, $b ), max( $a, $b ) );
			} elseif ( $gagne && ! $perd ) {
				list( $bcs, $adverse ) = array( max( $a, $b ), min( $a, $b ) );
			} else {
				list( $bcs, $adverse ) = array( $a, $b );
			}
			$rencontre['matchs'][] = array(
				'libelle' => $libelle,
				'bcs'     => $bcs,
				'adverse' => $adverse,
			);
		}
		// « gagne son match aller et son match retour sur le score de 4-2 » : un score pour les deux matchs.
		if ( 1 === count( $scores ) && preg_match( '/\baller\b.*\bretour\b/u', $replie ) && $rencontre['matchs'] && '' !== end( $rencontre['matchs'] )['libelle'] ) {
			$dernier                  = array_pop( $rencontre['matchs'] );
			$rencontre['matchs'][]    = array( 'libelle' => 'Aller' ) + $dernier;
			$rencontre['matchs'][]    = array( 'libelle' => 'Retour' ) + $dernier;
		}
		if ( count( $rencontre['matchs'] ) >= 2 ) {
			break;
		}
	}
	return $rencontre;
}

/**
 * Lignes d'un sommaire de saison (2012 à 2016) dont la page a disparu : un titre lié à l'ancienne page
 * (« <h4><a href="…?page_id=3163">Finale de Ligue Libre R2 – 12 mai 2013</a></h4> ») et la ligne qui suit
 * (« Libre R2 Finale de Ligue à Sotteville-les-Rouen – 12 mai 2013 », « l'équipe D4 Cany-Barville – Sotteville »).
 *
 * @param string $html Contenu du sommaire.
 * @return array<int, array{ancien_id: int, titre: string, ligne: string}>
 */
function bcs_core_analyser_sommaire( string $html ): array {
	$lignes = array();
	if ( ! preg_match_all( '#<h\d[^>]*>\s*<a\b[^>]*href=["\'][^"\']*[?&](?:amp;)?(?:page_id|p)=(\d+)[^"\']*["\'][^>]*>(.*?)</a>.*?</h\d>(?:\s*<p\b[^>]*>(.*?)</p>)?#isu', $html, $m, PREG_SET_ORDER ) ) {
		return $lignes;
	}
	foreach ( $m as $entree ) {
		$texte    = static fn( $h ) => trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( bcs_core_sans_balises( (string) $h ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), " \u{00A0}" );
		$lignes[] = array(
			'ancien_id' => (int) $entree[1],
			'titre'     => $texte( $entree[2] ),
			'ligne'     => $texte( $entree[3] ?? '' ),
		);
	}
	return $lignes;
}

/**
 * Lieu, adversaire et domicile d'une ligne de sommaire.
 * « … à Cormelles-le-Royal – 05 mai 2013 » ; « l'équipe D4 Cany-Barville – Sotteville » (l'équipe qui reçoit d'abord).
 *
 * @param string $ligne  Ligne du sommaire.
 * @param bool   $equipe Rencontre par équipes.
 * @return array{lieu: string, adversaire: string, domicile: bool|null, tour: string}
 */
function bcs_core_analyser_ligne_sommaire( string $ligne, bool $equipe ): array {
	$info  = array(
		'lieu'       => '',
		'adversaire' => '',
		'domicile'   => null,
		'tour'       => '',
	);
	$ligne = trim( (string) preg_replace( '/\s*[–-]\s*\d{1,2}(?:er)?\s+\p{L}+\s+\d{4}\s*$/u', '', $ligne ) );
	if ( $equipe ) {
		$ligne  = (string) preg_replace( '/^.*?\b(?:équipe|equipe)\s+[A-Z0-9]+\s+/iu', '', $ligne );
		$clubs  = array_map( 'trim', preg_split( '/\s+[–-]\s+/u', $ligne ) );
		if ( 2 !== count( $clubs ) ) {
			return $info;
		}
		$bcs = static fn( $c ) => (bool) preg_match( '/^sotteville\b/iu', bcs_core_replier( $c ) );
		if ( $bcs( $clubs[0] ) === $bcs( $clubs[1] ) ) {
			return $info;
		}
		$info['domicile'] = $bcs( $clubs[0] );
		$autre            = $info['domicile'] ? $clubs[1] : $clubs[0];
		$lettre           = preg_match( '/\s+([A-E])$/u', $autre, $l ) ? $l[1] : '';
		$ville            = trim( (string) preg_replace( '/\s+[A-E]$/u', '', $autre ) );
		$club             = bcs_core_lieu_canonique( $ville );
		$ville            = '' !== $club ? $club : $ville;
		$info['adversaire'] = trim( $ville . ' ' . $lettre );
		$info['lieu']       = $info['domicile'] ? 'Au club' : $ville;
		return $info;
	}
	if ( preg_match( '/\b(?:à|au|aux)\s+(\p{Lu}.*)$/u', $ligne, $m ) ) {
		$lieux = array();
		foreach ( preg_split( '/\s+et\s+(?:à\s+|au\s+)?/u', trim( $m[1], ' .' ) ) as $ville ) {
			$club    = bcs_core_lieu_canonique( $ville );
			$lieux[] = '' !== $club ? $club : $ville;
		}
		$info['lieu'] = implode( ' et ', array_unique( $lieux ) );
	}
	// « Le 2ème tour de Libre R4 », « 2nd tour de Cadre » : le tour, quand le titre ne le dit pas.
	if ( preg_match( '/\b(\d)\s*(?:er|e|eme|ème|nd)\s+tour\b/iu', $ligne, $m ) ) {
		$info['tour'] = 'Tour ' . $m[1];
	} elseif ( preg_match( '/\bfinale\s+de\s+(district|ligue|normandie|france)\b/iu', $ligne, $m ) ) {
		$info['tour'] = 'france' === mb_strtolower( $m[1] ) ? 'Finale de France' : ( 'district' === mb_strtolower( $m[1] ) ? 'Finale départementale' : 'Finale de ligue' );
	}
	return $info;
}

/**
 * Joueurs d'une rencontre par équipes : « notre équipe D2 composée d'Alain Rachet, Pascal Ippolito
 * et Jean-Pierre Guerout », « notre équipe de Fédérale 4 (Sébastien Hidée, Frédéric Tedd et Serge Petit) ».
 *
 * @param string $html Contenu.
 * @return string[] Noms, dans l'ordre du texte.
 */
function bcs_core_analyser_composition( string $html ): array {
	$texte = bcs_core_texte_brut( $html );
	if ( ! preg_match( '/compos[ée]e?s?\s+(?:de\s+|d[’\']\s*)(.{5,160}?)(?=\s+(?:recev|reçu|accueill|se\s|s[’\']|a\s|ont\s|jouait|allait|pour\s)|[.;:(]|$)/u', $texte, $m )
		&& ! preg_match( '/notre\s+équipe[^(.]{0,40}\(([^)]{5,160})\)/u', $texte, $m ) ) {
		return array();
	}
	$noms = array();
	foreach ( preg_split( '/\s*,\s*|\s+et\s+/u', trim( $m[1], " ,\u{00A0}" ) ) as $nom ) {
		$nom = trim( (string) preg_replace( '/^(?:de|d[’\'])\s*/u', '', trim( $nom ) ) );
		// Prénom et nom : deux à quatre mots qui commencent par une majuscule.
		if ( preg_match( '/^\p{Lu}[\p{L}’\'-]+(?:\s+(?:(?:Le|La|De|Du|Van)\s+)?\p{Lu}[\p{L}’\'-]+){1,3}$/u', $nom ) ) {
			$noms[] = $nom;
		}
	}
	return $noms;
}

/**
 * Texte d'une ancienne page de résultat sans ce que la fiche reprend ailleurs : phrase d'introduction,
 * image décorative, feuilles de match (images, « Le pdf ici : … », libellés, « en attente »), paragraphes vides.
 * Le reste (comptes rendus, joueurs et places) devient « Le mot du club ». Fonctionne sur le HTML de l'éditeur
 * classique comme sur les blocs.
 *
 * @param string $html Contenu d'origine.
 */
function bcs_core_nettoyer_contenu_resultat( string $html ): string {
	$propre = str_replace( '<!--more-->', '', $html );
	$bloc   = '(?:p|h[1-6]|div|figure)';

	// Introduction recopiée sur chaque page.
	$propre = (string) preg_replace( '#<p\b[^>]*>(?:(?!</p>).)*' . preg_quote( bcs_core_intro_resultats(), '#' ) . '.*?</p>#isu', '', $propre );

	// Images (décor et feuilles, reprises dans les champs), avec leur lien éventuel.
	$propre = (string) preg_replace( '#(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*</a>)?#is', '', $propre );

	// « Le pdf ici : … » et liens vers les feuilles, libellés seuls (« Poule B, », « Poule C, En attente »).
	$propre = (string) preg_replace_callback(
		'#<(' . $bloc . ')\b[^>]*>(.*?)</\1>#isu',
		static function ( $m ) {
			$texte = trim( html_entity_decode( (string) preg_replace( '/<[^>]+>/', ' ', $m[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ), " \t\n\r\0\x0B\u{00A0},:;.–-" );
			$texte = (string) preg_replace( '/\s+/u', ' ', $texte );
			if ( '' === $texte && ! preg_match( '/<(?:iframe|video|audio|table)\b/i', $m[2] ) ) {
				return '';
			}
			if ( preg_match( '/^le pdf ici\b/iu', $texte ) || preg_match( '#\.(?:pdf|xlsx?|ods)["\']#i', $m[2] ) && mb_strlen( $texte ) < 120 ) {
				return '';
			}
			if ( mb_strlen( $texte ) <= 40 && ( '' !== bcs_core_libelle_feuille( $texte ) || preg_match( '/en attente/iu', $texte ) ) && ! preg_match( '/joueurs?\)/iu', $texte ) ) {
				return '';
			}
			return $m[0];
		},
		$propre
	);

	// Blocs devenus vides (image retirée, paragraphe vide).
	do {
		$avant  = $propre;
		$propre = (string) preg_replace( '#<!--\s*wp:([a-z0-9/-]+)\b[^>]*?-->\s*<!--\s*/wp:\1\s*-->#is', '', $propre );
		$propre = (string) preg_replace( '#<(' . $bloc . ')\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>#is', '', $propre );
	} while ( $avant !== $propre );

	return trim( (string) preg_replace( "/\n{3,}/", "\n\n", $propre ) );
}
