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
	// Numéro de page ou « -1 » ajouté par WordPress à un fichier envoyé deux fois (« …-Oissel-2.jpg », « …-20221-1.jpg »).
	$nom = (string) preg_replace( '/(?<=[a-z0-9])-[1-9]\d?$/', '', $nom );
	$nom = (string) preg_replace( '/(?<=[a-z0-9])-[1-9]$/', '', $nom );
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
	// Finales de ligue jouées le même jour dans deux catégories (5 Quilles « Régionale » et « Promotion »).
	foreach ( array( 'regionale' => 'Régionale', 'promotion' => 'Promotion', 'honneur' => 'Honneur', 'excellence' => 'Excellence' ) as $mot => $libelle ) {
		if ( preg_match( '/\b' . $mot . '\b/u', $texte ) ) {
			return $libelle;
		}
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
 * Photo prise pendant la compétition (« 20250427_175645.jpg », « IMG_6057.jpg », « Les-finalistes-et-arbitres.jpg »),
 * pas une feuille de match : elle reste dans « Le mot du club ».
 *
 * @param string $src Adresse de l'image.
 */
function bcs_core_image_photo( string $src ): bool {
	$nom = (string) pathinfo( (string) parse_url( $src, PHP_URL_PATH ), PATHINFO_FILENAME );
	return (bool) preg_match( '/^(?:(?:IMG|DSC|DSCN|PXL|SAM|WP|P)_?\d|\d{8}_\d{6}|\d{4}-\d{2}-\d{2}-\d{2}\.\d{2})|finalistes|podium|remise|arbitres|photo/i', $nom );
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
		$colle = $t[0][1] === $fin && $elements && 'fichier' === end( $elements )['genre'];
		$avant = bcs_core_texte_brut( substr( $html, $fin, $t[0][1] - $fin ) );
		$fin   = $t[0][1] + strlen( $t[0][0] );
		// Lien collé au précédent (« …2023</a><a href="autre.pdf">&nbsp;</a> ») : reste d'un copier-coller
		// dans l'ancien site, qui mène souvent à la feuille d'une autre compétition.
		// Des deux, on garde celui qui porte le texte du lien.
		if ( $colle && ! str_starts_with( strtolower( $t[0][0] ), '<img' ) ) {
			if ( mb_strlen( bcs_core_texte_brut( $t[2][0] ) ) <= mb_strlen( end( $elements )['texte'] ) ) {
				continue;
			}
			$avant = end( $elements )['avant'];
			array_pop( $elements );
		}
		if ( str_starts_with( strtolower( $t[0][0] ), '<img' ) ) {
			if ( ! preg_match( '/\bsrc=["\']([^"\']+)["\']/i', $t[0][0], $src ) || bcs_core_image_decor( $src[1] ) || bcs_core_image_photo( $src[1] ) ) {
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
			$url = html_entity_decode( $t[1][0], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( in_array( $url, array_column( $elements, 'url' ), true ) ) {
				continue;
			}
			$elements[] = array(
				'genre' => 'fichier',
				'url'   => $url,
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

	// Une image et son PDF : même nom de fichier, au chiffre final près (l'image d'une feuille de plusieurs pages
	// finit par son numéro : « …-20231.jpg », « …-20232.jpg » pour « …-2023.pdf »).
	$court   = static fn( string $nom ): string => ctype_digit( substr( $nom, -1 ) ) ? substr( $nom, 0, -1 ) : $nom;
	$proches = static fn( string $a, string $b ): bool => '' !== $a && '' !== $b && ( $court( $a ) === $court( $b ) || $court( $a ) === $b || $a === $court( $b ) );
	$bases   = array_map( static fn( $f ) => bcs_core_base_feuille( $f['url'] ), $fichiers );
	$suite   = '';
	foreach ( $images as $image ) {
		$base = bcs_core_base_feuille( $image['url'] );
		// Deuxième page d'une même feuille, collée à la première, sans PDF à elle.
		if ( '' !== $suite && '' === trim( $image['avant'] ) && $proches( $base, $suite ) && ! in_array( $base, array_diff_key( $bases, $pris ), true ) ) {
			continue;
		}
		$suite   = $base;
		$feuille = array(
			'libelle'  => '',
			'image_id' => $image['id'],
			'image'    => $image['url'],
			'pdf'      => '',
			'lieu'     => '',
			'joueurs'  => 0,
		);
		foreach ( array( true, false ) as $exact ) {
			foreach ( $bases as $k => $autre ) {
				if ( ! isset( $pris[ $k ] ) && ( $exact ? $base === $autre : $proches( $base, $autre ) ) ) {
					$feuille['pdf'] = $fichiers[ $k ]['url'];
					$pris[ $k ]     = true;
					break 2;
				}
			}
		}
		$feuille['libelle'] = bcs_core_libelle_feuille( bcs_core_derniere_ligne( $image['avant'] ) );
		// « A Cany, » écrit au-dessus de la feuille : la poule jouée dans ce lieu.
		if ( '' === $feuille['libelle'] && preg_match( '/^(?:A|À|Au)\s+([^,:]{2,40}?)\s*[,:]?$/u', bcs_core_derniere_ligne( $image['avant'] ), $m ) ) {
			$feuille['lieu']    = bcs_core_lieu_canonique( $m[1] );
			$feuille['libelle'] = $feuille['lieu'];
		}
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
	// Lieu et taille d'une poule décrits dans une phrase : « dans la poule C à Sotteville (6 joueurs) »,
	// « Dans la poule A, composée de cinq joueurs », « Poule B – Sotteville-lès-Rouen ».
	foreach ( preg_split( '/(?<=[.!?;])\s+|\n/u', $texte ) as $phrase ) {
		if ( ! preg_match_all( '/\bpoule\s+([A-H])\b(?!\s+et\b)/iu', $phrase, $citees, PREG_OFFSET_CAPTURE ) ) {
			continue;
		}
		foreach ( $citees[1] as $i => $c ) {
			$libelle = 'Poule ' . strtoupper( $c[0] );
			if ( ! isset( $index[ $libelle ] ) ) {
				continue;
			}
			$debut = $c[1] + 1;
			$bout  = substr( $phrase, $debut, isset( $citees[1][ $i + 1 ] ) ? $citees[1][ $i + 1 ][1] - $debut : strlen( $phrase ) );
			$k     = $index[ $libelle ];
			// « Poule A – Fécamp », « poule C à Sotteville », « poule A (5 joueurs) à St Nicolas » ; sans tiret ni « à »
			// (« Poule A Resultats », nom d'un fichier), seule une ville de club connue compte.
			if ( '' === $feuilles[ $k ]['lieu'] && preg_match( '/^\s*(?:\([^)]{0,30}\)\s*)?([–:-]\s*|à\s+|\s*)(\p{Lu}[\p{L}’\' -]{1,40}?)\s*(?:\(|,|\.|$)/u', $bout, $m ) ) {
				$feuilles[ $k ]['lieu'] = '' !== trim( $m[1] ) ? bcs_core_lieu_canonique( $m[2] ) : bcs_core_ville_connue( $m[2] );
			}
			if ( ! $feuilles[ $k ]['joueurs'] && preg_match( '/\b(\d{1,2}|deux|trois|quatre|cinq|six|sept|huit|neuf|dix)\s+(?:joueurs|compétiteurs|participants)\b/iu', $bout, $m ) ) {
				$feuilles[ $k ]['joueurs'] = bcs_core_nombre_ecrit( bcs_core_replier( $m[1] ) );
			}
		}
	}

	// Lieu d'une poule écrit dans le nom de sa feuille (« FM T1 LR1 Rouen Poule B.pdf »), s'il n'y a qu'une ville.
	if ( count( $feuilles ) > 1 ) {
		foreach ( $feuilles as $k => $f ) {
			if ( '' === $f['lieu'] ) {
				$villes                 = bcs_core_villes_du_nom( (string) ( '' !== $f['pdf'] ? $f['pdf'] : $f['image'] ) );
				$feuilles[ $k ]['lieu'] = 1 === count( $villes ) ? $villes[0] : '';
			}
		}
	}

	// Taille d'une poule décrite autrement : « à Fécamp pour un tour à 4 joueurs », « finale à 6 joueurs ».
	$taille = '(?:à|de|réunissant|regroupant|rassemblant)\s+(\d{1,2})\s+joueurs';
	if ( preg_match_all( '/\bà\s+([\p{Lu}][\p{L}’\' -]{1,40}?)\s+(?:pour|dans)\s+(?:un|une)\s+(?:tour|poule|finale)\s+' . $taille . '/u', $texte, $tailles, PREG_SET_ORDER ) ) {
		foreach ( $tailles as $t ) {
			$cle = bcs_core_cle_lieu( bcs_core_lieu_canonique( $t[1] ) );
			foreach ( $feuilles as $k => $f ) {
				if ( '' !== $cle && ! $f['joueurs'] && bcs_core_cle_lieu( $f['lieu'] ) === $cle ) {
					$feuilles[ $k ]['joueurs'] = (int) $t[2];
				}
			}
		}
	}
	if ( 1 === count( $feuilles ) && ! $feuilles[0]['joueurs'] && preg_match( '/\b(?:finale|tour|poule|compétition|tournoi)\s+(?:de\s+\S+\s+)?' . $taille . '|\b(?:réunissant|regroupant|rassemblant)\s+(\d{1,2})\s+joueurs/iu', $texte, $t ) ) {
		$feuilles[0]['joueurs'] = (int) ( '' !== ( $t[1] ?? '' ) ? $t[1] : $t[2] );
	}

	// Deux feuilles sans intitulé d'une rencontre « aller-retour » : l'aller, puis le retour.
	// Seule l'une des deux a reçu « Aller » (ou « Retour ») : l'autre est son pendant.
	if ( 2 === count( $feuilles ) && preg_match( '/\baller\s*(?:[\/-]|et)\s*retour\b/iu', $texte ) && ( array( 'Aller', '' ) === array_column( $feuilles, 'libelle' ) || array( '', 'Retour' ) === array_column( $feuilles, 'libelle' ) || array( '', '' ) === array_column( $feuilles, 'libelle' ) ) ) {
		$feuilles[0]['libelle'] = 'Aller';
		$feuilles[1]['libelle'] = 'Retour';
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
	if ( $poules ) {
		return $poules[0];
	}
	if ( $lieux ) {
		return (string) array_key_first( $lieux );
	}

	// Formes que la liste générale des lieux ne lit pas, réservées aux villes des clubs connus pour ne rien inventer :
	// « au Havre », « aux Andelys », « ce module de Sotteville », « à domicile ».
	$texte = bcs_core_texte_brut( $html );
	if ( preg_match_all( '/(?<![\p{L}])(au|aux|module de|modules de|poule de)\s+(\p{Lu}[\p{L}’\'-]+(?:[ -]\p{Lu}[\p{L}’\'-]+)?)/u', $texte, $trouves, PREG_SET_ORDER ) ) {
		foreach ( $trouves as $m ) {
			$article = array(
				'au'  => 'Le ',
				'aux' => 'Les ',
			);
			$lieu    = bcs_core_ville_connue( ( $article[ $m[1] ] ?? '' ) . $m[2] );
			if ( '' !== $lieu ) {
				return $lieu;
			}
		}
	}
	if ( preg_match( '/\bà\s+domicile\b/u', $texte ) ) {
		return 'Sotteville-lès-Rouen';
	}
	// Le nom de fichier des feuilles (« FM Sotteville T1-1 Bande R2 Poule A.pdf »), s'il ne cite qu'une ville.
	$trouvees = array();
	foreach ( $feuilles as $f ) {
		foreach ( bcs_core_villes_du_nom( (string) ( '' !== $f['pdf'] ? $f['pdf'] : $f['image'] ) ) as $lieu ) {
			$trouvees[ $lieu ] = true;
		}
	}
	return 1 === count( $trouvees ) ? (string) array_key_first( $trouvees ) : '';
}

/**
 * Villes de clubs connues citées dans un nom de fichier (« FM-T1-LR1-Rouen-Poule-B-30-11-2025.pdf » : Rouen).
 *
 * @param string $url Adresse ou nom du fichier.
 * @return string[]
 */
function bcs_core_villes_du_nom( string $url ): array {
	$nom    = ' ' . bcs_core_cle_lieu( str_replace( array( '_', '.' ), ' ', rawurldecode( (string) pathinfo( (string) parse_url( $url, PHP_URL_PATH ), PATHINFO_FILENAME ) ) ) ) . ' ';
	$villes = array();
	foreach ( bcs_core_villes_connues() as $cle => $lieu ) {
		if ( str_contains( $nom, ' ' . $cle . ' ' ) ) {
			$villes[ $lieu ] = true;
			$nom             = str_replace( ' ' . $cle . ' ', ' ', $nom );
		}
	}
	return array_keys( $villes );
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
 * @param string   $html Contenu d'origine.
 * @param string[] $noms Joueurs du club dont le classement a été lu dans le texte.
 */
function bcs_core_nettoyer_contenu_resultat( string $html, array $noms = array() ): string {
	$propre = str_replace( '<!--more-->', '', $html );
	$propre = (string) preg_replace( '/\s+data-(?:start|end)="\d*"/', '', $propre );
	$bloc   = '(?:p|h[1-6]|div|figure)';

	// Classement lu dans le texte (bcs_core_analyser_classement) : les listes « un joueur par ligne » et les en-têtes
	// de poule (« – Poule B – Fécamp (5 joueurs) ») sont repris dans les champs ; le récit reste.
	if ( $noms ) {
		$cles   = array_map( static fn( $n ) => bcs_core_cle_nom( $n ), $noms );
		$propre = (string) preg_replace_callback(
			'#<(ul|ol)\b[^>]*>(.*?)</\1>#is',
			static function ( $m ) use ( $cles ) {
				preg_match_all( '#<li\b[^>]*>(.*?)</li>#is', $m[2], $items );
				foreach ( $items[1] as $item ) {
					$debut = bcs_core_cle_nom( mb_substr( trim( html_entity_decode( bcs_core_sans_balises( $item ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), 0, 40 ) );
					if ( ! str_starts_with( $debut, 'aucun-sottevillais' ) && ! array_filter( $cles, static fn( $c ) => str_starts_with( $debut, $c ) ) ) {
						return $m[0];
					}
				}
				return $items[1] ? '<!--bcs-retire-->' : $m[0];
			},
			$propre
		);
		$propre = (string) preg_replace_callback(
			'#<(p|h[1-6])\b[^>]*>(.*?)</\1>#isu',
			static function ( $m ) {
				$texte = trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( bcs_core_sans_balises( $m[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), " \t\n\r\0\x0B\u{00A0}" );
				if ( preg_match( '/^[–-]?\s*poule\s+[A-H]\b.{0,50}\(\s*\d{1,2}\s+joueurs?\s*\)\s*:?$/iu', $texte ) || preg_match( '/^aucun\s+(?:joueur\s+)?sottevillais\b.{0,30}$/iu', $texte ) ) {
					return '<!--bcs-retire-->';
				}
				return $m[0];
			},
			$propre
		);
		// Phrase d'annonce restée seule devant une liste retirée (« Nos trois représentants ont bien bataillé : »).
		$propre = (string) preg_replace( '#<p\b[^>]*>[^<]{0,120}:\s*</p>\s*(?=<!--bcs-retire-->)#iu', '', $propre );
		$propre = str_replace( '<!--bcs-retire-->', '', $propre );
	}

	// Introduction recopiée sur chaque page.
	$propre = (string) preg_replace( '#<p\b[^>]*>(?:(?!</p>).)*' . preg_quote( bcs_core_intro_resultats(), '#' ) . '.*?</p>#isu', '', $propre );

	// Images (décor et feuilles, reprises dans les champs), avec leur lien éventuel ; les photos restent.
	$propre = (string) preg_replace_callback(
		'#(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*</a>)?#is',
		static fn( $m ) => preg_match( '/\bsrc=["\']([^"\']+)["\']/i', $m[0], $src ) && bcs_core_image_photo( $src[1] ) ? $m[0] : '',
		$propre
	);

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

	// « Le pdf ici : … » dans un titre mal refermé (« <h4>Le pdf ici : <a …>…</a></p> »).
	$propre = (string) preg_replace( '#<(p|h[1-6])\b[^>]*>\s*le pdf ici\b.*?</(?:p|h[1-6])>#isu', '', $propre );

	// Blocs devenus vides (image retirée, paragraphe vide).
	do {
		$avant  = $propre;
		$propre = (string) preg_replace( '#<!--\s*wp:([a-z0-9/-]+)\b[^>]*?-->\s*<!--\s*/wp:\1\s*-->#is', '', $propre );
		$propre = (string) preg_replace( '#<(' . $bloc . ')\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>#is', '', $propre );
	} while ( $avant !== $propre );

	return trim( (string) preg_replace( "/\n{3,}/", "\n\n", $propre ) );
}

/**
 * Nombre écrit en chiffres ou en lettres (« 3 », « trois », « une »), 0 si inconnu.
 *
 * @param string $mot Mot replié.
 */
function bcs_core_nombre_ecrit( string $mot ): int {
	$mots = array( 'un', 'une', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix' );
	$rang = array_search( $mot, $mots, true );
	if ( false !== $rang ) {
		return max( 1, (int) $rang );
	}
	return ctype_digit( $mot ) ? (int) $mot : 0;
}

/**
 * Ce qu'un bout de phrase dit d'un joueur (« termine 4ᵉ avec 1 victoire », « remporte ses 5 matchs »,
 * « décroche le titre de champion départemental ») : place, bilan, distinction, forfait.
 *
 * @param string $texte Bout de phrase replié (bcs_core_replier), ordinaux déjà ramenés à « 4e », « 1er », « 1re ».
 * @param int    $taille Nombre de joueurs de la poule, s'il est connu (« termine dernier »).
 * @return array{place: int, places: int[], victoires: int, nuls: int, defaites: int, distinction: string, forfait: bool}
 */
function bcs_core_analyser_performance( string $texte, int $taille = 0 ): array {
	$n       = '(\d{1,2}|une?|deux|trois|quatre|cinq|six|sept|huit|neuf|dix)';
	$matchs  = '(?:matche?s?|rencontres?|parties?)';
	$infos   = array(
		'place'       => 0,
		'places'      => array(),
		'victoires'   => 0,
		'nuls'        => 0,
		'defaites'    => 0,
		'distinction' => '',
		'forfait'     => (bool) preg_match( '/\bforfait\b/u', $texte ),
	);
	$apres   = '(?!\s*(?:tour|journee|edition|division|serie|annee|saison|janvier|fevrier|mars|avril|mai|juin|juillet|aout|septembre|octobre|novembre|decembre|manche|reprise|match|rencontre|joueur|poule|bande|categorie|ligue)\b)';
	$ordres  = array(
		'premier'   => 1,
		'premiere'  => 1,
		'deuxieme'  => 2,
		'second'    => 2,
		'seconde'   => 2,
		'troisieme' => 3,
		'quatrieme' => 4,
		'cinquieme' => 5,
		'sixieme'   => 6,
		'septieme'  => 7,
		'huitieme'  => 8,
		'neuvieme'  => 9,
		'dixieme'   => 10,
	);

	// Places : « 4e », « 1er », « 1re place », « premier », « termine dernier », « remporte la poule ».
	preg_match_all( '/\b(?:(\d{1,2})(?:er|re|e)|(' . implode( '|', array_keys( $ordres ) ) . '))\b' . $apres . '/u', $texte, $trouves, PREG_SET_ORDER );
	foreach ( $trouves as $t ) {
		$infos['places'][] = '' !== $t[1] ? (int) $t[1] : $ordres[ $t[2] ];
	}
	if ( ! $infos['places'] && $taille > 1 && preg_match( '/\b(?:termine|finit|fini|prend|est|se classe)\w*\s+(?:a\s+la\s+)?(?:la\s+)?derniere?\b/u', $texte ) ) {
		$infos['places'][] = $taille;
	}
	if ( ! $infos['places'] && preg_match( '/\b(?:remporte|gagne|remportant|gagnant)\s+(?:\w+ment\s+)?(?:la|le|ce|cette|sa)\s+(?:\d+(?:er|re|e)\s+)?(?:poule|tour|tournoi|finale|competition|journee)\b/u', $texte ) ) {
		$infos['places'][] = 1;
	}
	$infos['place'] = $infos['places'][0] ?? 0;

	// Bilan.
	if ( preg_match( '/\b(?:remporte|gagne|remportant|gagnant|s.impos\w*\s+(?:lors\s+de|dans|a))\s+(?:tous\s+)?(?:ses|les|ces)\s+' . $n . '\s+' . $matchs . '\b/u', $texte, $m ) ) {
		$infos['victoires'] = bcs_core_nombre_ecrit( $m[1] );
	} elseif ( preg_match( '/\b' . $n . '\s+victoires?\b/u', $texte, $m ) ) {
		$infos['victoires'] = bcs_core_nombre_ecrit( $m[1] );
	} elseif ( preg_match( '/\b(?:remporte|gagne|remportant|gagnant)\s+' . $n . '\s+' . $matchs . '(?!\s+nuls?)\b/u', $texte, $m ) ) {
		$infos['victoires'] = bcs_core_nombre_ecrit( $m[1] );
	}
	if ( preg_match( '/\b' . $n . '\s+(?:matchs?\s+|parties?\s+)?nuls?\b/u', $texte, $m ) ) {
		$infos['nuls'] = bcs_core_nombre_ecrit( $m[1] );
	}
	if ( preg_match( '/\bperd\w*\s+(?:tous\s+)?(?:ses|les|ces)?\s*' . $n . '\s+' . $matchs . '\b/u', $texte, $m ) || preg_match( '/\b' . $n . '\s+defaites?\b/u', $texte, $m ) ) {
		$infos['defaites'] = bcs_core_nombre_ecrit( $m[1] );
	}

	// Titres et qualifications.
	$niveau = static function ( string $suite ): string {
		if ( preg_match( '/^\s*(?:de\s+|du\s+)?(?:la\s+)?france\b/u', $suite ) ) {
			return 'france';
		}
		if ( preg_match( '/^\s*(?:de\s+|du\s+)?(?:la\s+)?(?:ligue|normandie|region)/u', $suite ) || preg_match( '/^\s*regional/u', $suite ) ) {
			return 'normandie';
		}
		if ( preg_match( '/^\s*(?:departement|du\s+district|de\s+district|de\s+l.eure|de\s+seine)/u', $suite ) ) {
			return 'departemental';
		}
		return '';
	};
	if ( preg_match( '/\bvice[- ]?champion(?:ne)?\b(.{0,30})/u', $texte, $m ) ) {
		$cle = $niveau( $m[1] );
		if ( in_array( $cle, array( 'normandie', 'france' ), true ) ) {
			$infos['distinction'] = 'vice-champion-' . $cle;
		}
		$infos['place'] = $infos['place'] ? $infos['place'] : 2;
	} elseif ( preg_match( '/(?<!vice-)(?<!vice )\bchampion(?:ne)?\b(.{0,30})/u', $texte, $m ) && ! preg_match( '/\bchampionnat\b/u', $m[0] ) ) {
		$cle = $niveau( $m[1] );
		if ( '' !== $cle ) {
			$infos['distinction'] = 'champion-' . $cle;
			$infos['place']       = $infos['place'] ? $infos['place'] : 1;
		}
	}
	if ( '' === $infos['distinction'] && preg_match( '/\b(?:qualifi\w*|represent\w*|participera|disputera|ira|jouera)\b.{0,60}?\bfinale\s+(.{0,30})/u', $texte, $m ) ) {
		$cle = $niveau( $m[1] );
		if ( '' !== $cle ) {
			$infos['distinction'] = 'qualifie-' . ( 'departemental' === $cle ? 'departementale' : $cle );
		}
	}
	return $infos;
}

/**
 * Prénoms portés par plusieurs joueurs du club, qui désignent l'un d'eux quand ils sont cités seuls :
 * « Bruno », c'est Bruno Pierrel (précisé par le club). Filtre « bcs_core_prenoms_usuels ».
 *
 * @return array<string, string> Prénom => nom complet du joueur.
 */
function bcs_core_prenoms_usuels(): array {
	$usuels = array( 'Bruno' => 'Bruno Pierrel' );
	return function_exists( 'apply_filters' ) ? (array) apply_filters( 'bcs_core_prenoms_usuels', $usuels ) : $usuels;
}

/**
 * Classement d'une compétition individuelle décrit dans le texte d'une ancienne page : pour chaque joueur du club
 * cité, sa poule, sa place, son bilan et sa distinction (« Serge Petit remporte la poule avec 3 victoires »,
 * « A Fécamp, Sébastien termine 4ème, Serge 2ème et Michel 1er ») ; et le vainqueur de chaque poule venu
 * d'un autre club (« Sébastien Cadinot de Oissel finit 1er »).
 *
 * Un joueur peut être cité par son prénom seul s'il a été nommé en entier ailleurs sur la page, ou si ce prénom
 * désigne un seul joueur du club (bcs_core_prenoms_usuels() pour un prénom porté par plusieurs).
 * Une phrase qui commence par « Il » ou « Elle » parle du premier joueur cité dans la phrase précédente.
 *
 * @param string                $html     Contenu.
 * @param array<string, string> $club     Joueurs du club : clé (bcs_core_cle_nom) => nom tel qu'affiché.
 * @param array                 $feuilles Feuilles (bcs_core_analyser_feuilles) : libellés, lieux et tailles des poules.
 * @return array{joueurs: array<int, array>, vainqueurs: array<string, array{nom: string, club: string}>}
 */
function bcs_core_analyser_classement( string $html, array $club, array $feuilles ): array {
	$prenoms = bcs_core_prenoms();
	$faux    = bcs_core_faux_noms();
	$bcs     = 'Billard Club Sottevillais';

	// Texte d'une ligne par paragraphe, sans les balises de mise en forme (« 2<strong>ᵉ</strong> »).
	$html  = (string) preg_replace( '#</?(?:strong|b|em|i|span|a|sup|u|font)\b[^>]*>#i', '', $html );
	$texte = str_replace( bcs_core_intro_resultats(), '', bcs_core_texte_brut( $html ) );
	$texte = (string) preg_replace(
		array( '/(\d)\s?(?:ʳᵉ|ère|ere)(?![\p{L}])/u', '/(\d)\s?ᵉʳ/u', '/(\d)\s?(?:ᵉ|ème|eme|éme|ième|ieme|è|em|nde?)(?![\p{L}])/u' ),
		array( '$1re', '$1er', '$1e' ),
		$texte
	);

	// Poules connues : libellé => lieu replié, nombre de joueurs.
	$poules = array();
	foreach ( $feuilles as $f ) {
		if ( '' !== (string) $f['libelle'] ) {
			$poules[ (string) $f['libelle'] ] = array(
				'lieu'    => bcs_core_cle_lieu( (string) $f['lieu'] ),
				'joueurs' => (int) $f['joueurs'],
			);
		}
	}
	$poule_du_lieu = static function ( string $mention ) use ( $poules ): string {
		$cle = bcs_core_cle_lieu( bcs_core_lieu_canonique( $mention ) );
		if ( '' === $cle ) {
			return '';
		}
		$trouvees = array();
		foreach ( $poules as $libelle => $p ) {
			if ( '' !== $p['lieu'] && ( $p['lieu'] === $cle || str_starts_with( $p['lieu'], $cle ) || str_starts_with( $cle, $p['lieu'] ) ) ) {
				$trouvees[] = $libelle;
			}
		}
		return 1 === count( $trouvees ) ? $trouvees[0] : '';
	};
	$poule_citee = static fn( string $replie ): string => 1 === preg_match_all( '/\bpoules?\s+([a-h])\b(?!\s+et\b)/u', $replie, $m ) ? 'Poule ' . strtoupper( $m[1][0] ) : '';

	// Noms complets : « Prénom Nom », suivi éventuellement de son club (« de Oissel », « (Rouen) », « joueur de La Saussaye »).
	$prenom = '\p{Lu}\p{Ll}+(?:-\p{L}\p{Ll}+)?';
	$nom    = '(?:(?:Le|La|De|Du|Van|Von)\s)?\p{Lu}[\p{L}’\'-]*\p{L}';
	$ville  = '\p{Lu}[\p{L}’\'-]+(?:[\s-](?:le|la|les|sur|sous|en|de|du|d[’\']\p{Lu}[\p{L}’\'-]+|\p{Lu}[\p{L}’\'-]+))*';
	$motif  = '/(?<![\p{L}-])(' . $prenom . ')\s+(' . $nom . ')(?![\p{L}])(?:\s*\(([^)]{2,30})\)|,?\s+(?:(?:joueur|joueuse)\s+(?:du\s+club\s+)?(?:de|d’|d\'|du)\s*|du club de |du club d’|du club d\'|du BC |de |d’|d\'|du )(' . $ville . '))?/u';

	// Prénoms seuls : ceux des joueurs du club nommés en entier sur la page, sinon un prénom porté par un seul joueur du club.
	$par_prenom = array();
	foreach ( array_unique( $club ) as $nom_club ) {
		$par_prenom[ bcs_core_replier( (string) strtok( $nom_club, ' ' ) ) ][ $nom_club ] = true;
	}
	// Prénom porté par plusieurs joueurs du club, mais qui désigne l'un d'eux quand il est cité seul (« Bruno »).
	foreach ( bcs_core_prenoms_usuels() as $seul => $nom_club ) {
		if ( in_array( $nom_club, $club, true ) ) {
			$par_prenom[ bcs_core_replier( $seul ) ] = array( $nom_club => true );
		}
	}
	$sur_la_page = array();
	if ( preg_match_all( $motif, $texte, $tous, PREG_SET_ORDER ) ) {
		foreach ( $tous as $m ) {
			$cle = bcs_core_cle_nom( $m[1] . ' ' . $m[2] );
			if ( isset( $club[ $cle ] ) ) {
				$sur_la_page[ bcs_core_replier( $m[1] ) ][ $club[ $cle ] ] = true;
			}
		}
	}
	$prenom_seul = static function ( string $mot ) use ( $sur_la_page, $par_prenom ): string {
		$cle = bcs_core_replier( $mot );
		$qui = array_keys( $sur_la_page[ $cle ] ?? $par_prenom[ $cle ] ?? array() );
		return 1 === count( $qui ) ? (string) $qui[0] : '';
	};

	$lignes     = array();
	$vainqueurs = array();
	$contexte   = '';
	$sujet      = null;
	foreach ( explode( "\n", $texte ) as $ligne ) {
		$ligne = trim( $ligne );
		if ( '' === $ligne ) {
			continue;
		}
		// En-tête de poule : « – Poule B – Fécamp (5 joueurs) ».
		if ( preg_match( '/^\W*poule\s+([a-h])\b/iu', $ligne, $m ) ) {
			$contexte = 'Poule ' . strtoupper( $m[1] );
			if ( mb_strlen( $ligne ) < 60 ) {
				continue;
			}
		}
		foreach ( preg_split( '/(?<=[.!?;])\s+/u', $ligne ) as $phrase ) {
			// « A Cany, … » : la poule jouée dans ce lieu.
			if ( preg_match( '/^(?:A|À|Au)\s+(' . $ville . ')\s*[,:]/u', $phrase, $m ) ) {
				$p        = $poule_du_lieu( $m[1] );
				$contexte = '' !== $p ? $p : $contexte;
			}

			// Citations de la phrase, dans l'ordre.
			$citations = array();
			$pris      = array();
			if ( preg_match_all( $motif, $phrase, $trouves, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
				foreach ( $trouves as $m ) {
					$cle     = bcs_core_cle_nom( $m[1][0] . ' ' . $m[2][0] );
					$mention = (string) ( '' !== ( $m[3][0] ?? '' ) ? $m[3][0] : ( $m[4][0] ?? '' ) );
					$autre   = '' !== $mention ? bcs_core_club_mentionne( $mention ) : '';
					$debut   = $m[0][1];
					$fin     = $m[0][1] + strlen( $m[0][0] );
					if ( isset( $club[ $cle ] ) && ( '' === $autre || $bcs === $autre ) ) {
						$citations[] = array( $debut, $fin, $club[ $cle ], true, '' );
					} elseif ( isset( $prenoms[ bcs_core_replier( $m[1][0] ) ] ) && ! isset( $faux[ bcs_core_replier( $m[2][0] ) ] ) ) {
						$citations[] = array( $debut, $fin, isset( $club[ $cle ] ) ? $club[ $cle ] : bcs_core_mot_propre( $m[1][0] . ' ' . $m[2][0] ), false, $autre );
					} else {
						continue;
					}
					$pris[] = array( $debut, $fin );
				}
			}
			if ( preg_match_all( '/(?<![\p{L}-])(' . $prenom . ')(?![\p{L}-])(?!\s+\p{Lu})/u', $phrase, $seuls, PREG_OFFSET_CAPTURE ) ) {
				foreach ( $seuls[1] as $s ) {
					$qui = $prenom_seul( $s[0] );
					if ( '' === $qui ) {
						continue;
					}
					foreach ( $pris as $p ) {
						if ( $s[1] >= $p[0] && $s[1] < $p[1] ) {
							continue 2;
						}
					}
					$citations[] = array( $s[1], $s[1] + strlen( $s[0] ), $qui, true, '' );
				}
			}
			usort( $citations, static fn( $a, $b ) => $a[0] <=> $b[0] );

			// « Il termine 4e derrière Jérôme » : le début de la phrase parle du joueur de la phrase précédente.
			$debut_phrase = bcs_core_replier( substr( $phrase, 0, $citations ? $citations[0][0] : strlen( $phrase ) ) );
			if ( null !== $sujet && preg_match( '/(?:^|[\s,])(?:il|elle)\s/u', $debut_phrase . ' ' ) ) {
				array_unshift( $citations, array( 0, 0, $sujet[2], $sujet[3], $sujet[4] ) );
			}
			if ( ! $citations ) {
				$p        = $poule_citee( $debut_phrase );
				$contexte = '' !== $p ? $p : $contexte;
				continue;
			}
			// « Dans la poule A, Bruno gagne… » : la poule citée avant le premier joueur.
			$p        = $poule_citee( bcs_core_replier( substr( $phrase, 0, $citations[0][1] > 0 ? $citations[0][0] : 0 ) ) );
			$contexte = '' !== $p ? $p : $contexte;

			// Chaque citation reçoit le bout de phrase qui la suit, jusqu'à la citation suivante.
			$bouts = array();
			foreach ( $citations as $i => $c ) {
				$fin    = isset( $citations[ $i + 1 ] ) ? $citations[ $i + 1 ][0] : strlen( $phrase );
				$brut   = substr( $phrase, $c[1], max( 0, $fin - $c[1] ) );
				$bout   = bcs_core_replier( $brut );
				$poule  = $poule_citee( $bout );
				$poule  = '' !== $poule ? $poule : $contexte;
				if ( preg_match( '/\b(?:à|au)\s+(' . $ville . ')/u', $brut, $m ) ) {
					$p     = $poule_du_lieu( $m[1] );
					$poule = '' !== $p ? $p : $poule;
				}
				$bouts[] = array(
					'qui'   => $c,
					'poule' => $poule,
					'infos' => bcs_core_analyser_performance( $bout, (int) ( $poules[ $poule ]['joueurs'] ?? 0 ) ),
				);
			}

			// « Serge et Sébastien terminent respectivement 2e et 3e ».
			foreach ( $bouts as $i => $b ) {
				if ( count( $b['infos']['places'] ) < 2 || ! str_contains( bcs_core_replier( $phrase ), 'respectivement' ) ) {
					continue;
				}
				$groupe = array( $i );
				for ( $j = $i - 1; $j >= 0 && ! $bouts[ $j ]['infos']['places']; $j-- ) {
					array_unshift( $groupe, $j );
				}
				if ( count( $groupe ) === count( $b['infos']['places'] ) ) {
					foreach ( $groupe as $k => $j ) {
						$bouts[ $j ]['infos']['place'] = $b['infos']['places'][ $k ];
					}
				}
			}

			// Le sujet de la phrase : le premier joueur cité, du club ou non (« Laurent Lefebvre finit 1er.
			// Il est donc champion de Normandie » ne parle pas du joueur du club cité avant).
			$sujet_phrase = $bouts[0]['qui'];
			foreach ( $bouts as $b ) {
				list( , , $qui, $du_club, $club_adverse ) = $b['qui'];
				$infos = $b['infos'];
				if ( ! $du_club ) {
					if ( 1 === $infos['place'] && ! isset( $vainqueurs[ $b['poule'] ] ) ) {
						$vainqueurs[ $b['poule'] ] = array(
							'nom'  => $qui,
							'club' => $club_adverse,
						);
					}
					continue;
				}
				if ( ! isset( $lignes[ $qui ] ) ) {
					$lignes[ $qui ] = array(
						'nom'         => $qui,
						'poule'       => '',
						'place'       => 0,
						'victoires'   => 0,
						'nuls'        => 0,
						'defaites'    => 0,
						'distinction' => '',
						'forfait'     => false,
					);
				}
				$l      = &$lignes[ $qui ];
				$a_dire = $infos['place'] || $infos['victoires'] || $infos['nuls'] || $infos['defaites'] || $infos['forfait'];
				if ( '' === $l['poule'] && '' !== $b['poule'] && $a_dire ) {
					$l['poule'] = $b['poule'];
				}
				foreach ( array( 'place', 'victoires', 'nuls', 'defaites' ) as $champ ) {
					if ( ! $l[ $champ ] && $infos[ $champ ] ) {
						$l[ $champ ] = $infos[ $champ ];
					}
				}
				$l['forfait'] = $l['forfait'] || $infos['forfait'];
				// La distinction la plus haute : un titre l'emporte sur une qualification.
				if ( '' !== $infos['distinction'] && ( '' === $l['distinction'] || str_starts_with( $l['distinction'], 'qualifie' ) ) ) {
					$l['distinction'] = $infos['distinction'];
				}
				unset( $l );
			}
			$sujet = $sujet_phrase;
		}
	}

	// Un titre va avec sa place : champion 1er, vice-champion 2e. Sinon la phrase parlait d'un autre joueur
	// (« Alban Varache finit 1er. Il est donc champion de Normandie », vainqueur dont le prénom n'est pas reconnu).
	foreach ( $lignes as &$l ) {
		$attendue = str_starts_with( $l['distinction'], 'vice-champion' ) ? 2 : ( str_starts_with( $l['distinction'], 'champion' ) ? 1 : 0 );
		if ( $attendue && $l['place'] && $attendue !== (int) $l['place'] ) {
			$l['distinction'] = '';
		}
	}
	unset( $l );

	// Un joueur cité sans rien sur sa compétition, alors que d'autres ont leur place : cité pour une autre raison.
	$renseigne = static fn( $l ) => $l['place'] || $l['victoires'] || $l['nuls'] || $l['defaites'] || $l['forfait'];
	if ( array_filter( $lignes, $renseigne ) ) {
		$lignes = array_filter( $lignes, $renseigne );
	}

	return array(
		'joueurs'    => array_values( $lignes ),
		'vainqueurs' => $vainqueurs,
	);
}

/**
 * Clé d'un nom de personne, sans accents ni majuscules (« Frédéric Tedd » => « frederic-tedd »).
 *
 * @param string $nom Nom.
 */
function bcs_core_cle_nom( string $nom ): string {
	return trim( (string) preg_replace( '/[^a-z0-9]+/', '-', bcs_core_replier( $nom ) ), '-' );
}
