<?php
/**
 * Repérage des noms de joueurs dans les textes du site (résultats, comptes rendus, pages),
 * pour remplir la liste des joueurs : commande « wp bcs joueurs importer ».
 *
 * Un nom de joueur est un prénom connu suivi d'un nom de famille (« Bruno Pierrel », « Jean-Yves Roussel »).
 * Son club vient de la mention la plus récente : « Laurent Neveu de Maromme », « (Rouen) », ou le BCS quand
 * un résultat le cite sans club. Les variantes d'écriture (accents, petites fautes de frappe) sont fusionnées
 * sous la forme la plus fréquente. Rien n'est écrit ici : la commande décide.
 *
 * Fonctions sans dépendance à WordPress, pour pouvoir les vérifier hors du site.
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Texte sans accents ni majuscules.
 *
 * @param string $texte Texte.
 */
function bcs_core_replier( string $texte ): string {
	if ( function_exists( 'remove_accents' ) ) {
		$texte = remove_accents( $texte );
	} elseif ( class_exists( 'Normalizer' ) ) {
		$texte = (string) preg_replace( '/\p{Mn}/u', '', (string) Normalizer::normalize( $texte, Normalizer::FORM_D ) );
	}
	return mb_strtolower( str_replace( array( '’', 'œ', 'Œ' ), array( "'", 'oe', 'oe' ), $texte ) );
}

/**
 * Prénoms reconnus (sans accents). Un nom n'est retenu que s'il commence par l'un d'eux.
 *
 * @return array<string, true>
 */
function bcs_core_prenoms(): array {
	static $prenoms = null;
	if ( null === $prenoms ) {
		$liste   = 'adrien alain albert alexandre alexis alfred alice amandine andre andree anne annie anthony antoine arnaud arthur aurelie aurelien baptiste bastien benjamin benoit bernard bertrand brigitte bruno camille carole caroline catherine cedric celine chantal charles chloe christian christiane christine christophe claude claudine clement colette corinne cyril cyrille damien daniel daniele david denis denise didier dominique dylan eddy edouard elisabeth emile emilie emma emmanuel enzo eric ethan evelyne fabien fabrice fernand florence florian francine francis francois francoise franck franky freddy frederic gabriel gaetan gaston geoffrey georges gerald gerard gilbert gilles ginette gregory guillaume guy helene henri herve hubert hugo hugues isabelle jackie jacky jacqueline jacques jacquy james jean jeanne jeannine jeremie jeremy jerome jimmy joel johan johnny jonathan jordan jose joseph josiane jules julie julien justin karine kevin killian kylian laetitia laure laurent lea leo leon lionel loic loris louis louise luc lucas lucie lucien ludovic manuel marc marcel mario marie martine mathias mathieu mathis matthieu max maxime michael michel michele mickael mireille monique nadine nathalie nathan nicolas nicole noah noel nolan olivier pascal pascale patrice patrick paul philippe pierre pierrick quentin raymond regis remi rene richard robert roberto roger roland romain rose sandrine sarah sebastien serge simon sophie stephane steve sylvain sylviane sylvie theo thibault thierry thomas tom tony valentin valerie victor vincent virginie william xavier yann yannick yves yvon';
		$prenoms = array_fill_keys( explode( ' ', $liste ), true );
	}
	return $prenoms;
}

/**
 * Mots qui ressemblent à un nom de famille mais n'en sont pas (« Pierre Lescaut », « Louis XVI »).
 *
 * @return array<string, true>
 */
function bcs_core_faux_noms(): array {
	$liste = 'sotteville sottevillais normandie france ligue poule tour finale billard club equipe libre bande bandes cadre quilles billes classement galette assemblee janvier fevrier mars avril mai juin juillet aout septembre octobre novembre decembre lundi mardi mercredi jeudi vendredi samedi dimanche saint rouen lescaut lecaut saussaye coupe trophee le la les des et avec pour par chez dans qui que';
	return array_fill_keys( explode( ' ', $liste ), true );
}

/**
 * Villes et clubs reconnus après « de », « du », « d' » ou entre parenthèses : début du texte replié => club.
 *
 * @return array<string, string>
 */
function bcs_core_villes_clubs(): array {
	return array(
		'sotteville'                => 'Billard Club Sottevillais',
		'bcs'                       => 'Billard Club Sottevillais',
		'cany'                      => 'Cany-Barville',
		'evreux'                    => 'Évreux',
		'le havre'                  => 'Le Havre',
		'havre'                     => 'Le Havre',
		'fecamp'                    => 'Fécamp',
		'oissel'                    => 'Oissel',
		'rouen'                     => 'Rouen',
		'maromme'                   => 'Maromme',
		'lisieux'                   => 'Lisieux',
		'louviers'                  => 'Louviers',
		'bernay'                    => 'Bernay',
		'la saussaye'               => 'La Saussaye',
		'saussaye'                  => 'La Saussaye',
		'cormelles'                 => 'Cormelles-le-Royal',
		'argences'                  => 'Argences',
		'gaillon'                   => 'Gaillon',
		'pacy'                      => 'Pacy-sur-Eure',
		'les andelys'               => 'Les Andelys',
		'andelys'                   => 'Les Andelys',
		'saint-nicolas'             => 'Saint-Nicolas-d’Aliermont',
		'saint nicolas'             => 'Saint-Nicolas-d’Aliermont',
		'st nicolas'                => 'Saint-Nicolas-d’Aliermont',
		'st-nicolas'                => 'Saint-Nicolas-d’Aliermont',
		'saint-marcel'              => 'Saint-Marcel',
		'saint marcel'              => 'Saint-Marcel',
		'st marcel'                 => 'Saint-Marcel',
		'caen'                      => 'Caen',
		'dieppe'                    => 'Dieppe',
		'elbeuf'                    => 'Elbeuf',
		'vernon'                    => 'Vernon',
		'bolbec'                    => 'Bolbec',
		'yvetot'                    => 'Yvetot',
		'alencon'                   => 'Alençon',
		'cherbourg'                 => 'Cherbourg',
		'granville'                 => 'Granville',
		'flers'                     => 'Flers',
		'honfleur'                  => 'Honfleur',
		'barentin'                  => 'Barentin',
		'montivilliers'             => 'Montivilliers',
		'grand-quevilly'            => 'Grand-Quevilly',
		'petit-quevilly'            => 'Petit-Quevilly',
		'gisors'                    => 'Gisors',
		'lillebonne'                => 'Lillebonne',
	);
}

/**
 * Club d'une mention (« Maromme », « La Saussaye termine », « St Nicolas »), ou chaîne vide.
 *
 * @param string $mention Texte qui suit « de » ou entre parenthèses.
 */
function bcs_core_club_mentionne( string $mention ): string {
	$replie = trim( bcs_core_replier( $mention ), " .,;:'" );
	$villes = bcs_core_villes_clubs();
	uksort( $villes, static fn( $a, $b ) => strlen( $b ) <=> strlen( $a ) );
	foreach ( $villes as $debut => $club ) {
		if ( $replie === $debut || str_starts_with( $replie, $debut . ' ' ) || str_starts_with( $replie, $debut . '-' ) ) {
			return $club;
		}
	}
	// Ville inconnue : gardée telle quelle si c'est un vrai nom propre (« Pau »).
	$premier = strtok( trim( $mention ), ' ' );
	if ( $premier && preg_match( '/^\p{Lu}\p{Ll}{2,}$/u', $premier ) && ! isset( bcs_core_faux_noms()[ bcs_core_replier( $premier ) ] ) && ! isset( bcs_core_prenoms()[ bcs_core_replier( $premier ) ] ) ) {
		return $premier;
	}
	return '';
}

/**
 * Texte brut d'un contenu HTML (une ligne par paragraphe).
 *
 * @param string $html Contenu.
 */
function bcs_core_texte_brut( string $html ): string {
	$html = (string) preg_replace( '#<(script|style)[^>]*>.*?</\1>#is', ' ', $html );
	$html = (string) preg_replace( '#<br\s*/?>|</(p|li|h\d|td|figcaption)>#i', " \n", $html );
	$html = html_entity_decode( bcs_core_sans_balises( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return (string) preg_replace( '/[ \t\x{00A0}]+/u', ' ', $html );
}

/**
 * Retire les balises (sans dépendre de WordPress).
 *
 * @param string $html HTML.
 */
function bcs_core_sans_balises( string $html ): string {
	return (string) preg_replace( '/<[^>]+>/', ' ', $html );
}

/**
 * Écrit un mot de nom proprement (« SANCHO » => « Sancho », « jean-pierre » => « Jean-Pierre »).
 *
 * @param string $mot Mot.
 */
function bcs_core_mot_propre( string $mot ): string {
	return (string) preg_replace_callback(
		'/\p{L}+/u',
		static fn( $m ) => ( mb_strtoupper( $m[0] ) === $m[0] || mb_strtolower( $m[0] ) === $m[0] ) ? mb_strtoupper( mb_substr( $m[0], 0, 1 ) ) . mb_strtolower( mb_substr( $m[0], 1 ) ) : $m[0],
		$mot
	);
}

/**
 * Repère les joueurs cités dans une liste de contenus.
 *
 * @param array $contenus Liste de [ 'id' => int, 'date' => 'AAAA-MM-JJ…', 'titre' => string, 'html' => string, 'resultat' => bool ].
 *                        « resultat » : contenu de résultat, où un joueur cité sans club est un joueur du BCS.
 * @return array<string, array> Clé repliée => [ nom, club, documents, occurrences, variantes, contenus ].
 */
function bcs_core_extraire_joueurs( array $contenus ): array {
	$prenoms = bcs_core_prenoms();
	$faux    = bcs_core_faux_noms();
	$prenom  = '\p{Lu}\p{Ll}+(?:-\p{L}\p{Ll}+)?';
	$nom     = '(?:(?:Le|La|De|Du|Van|Von)\s)?\p{Lu}[\p{L}’\'-]*\p{L}';
	$ville   = '\p{Lu}[\p{L}’\'-]+(?:[\s-](?:le|la|les|sur|sous|en|de|du|\p{Lu}[\p{L}’\'-]+))*';
	$motif   = '/(?<![\p{L}-])(' . $prenom . ')\s+(' . $nom . ')(?![\p{L}])(?:\s*\(([^)]{2,30})\)|,?\s+(?:du club de |du club d’|du club d\'|du BC |de |d’|d\'|du )(' . $ville . '))?/u';
	$compose = '/(?<![\p{L}-])(\p{Lu}\p{Ll}+)\s+(\p{Lu}\p{Ll}+)\s+(' . $nom . ')(?![\p{L}])/u';

	$trouves = array();
	foreach ( $contenus as $contenu ) {
		$texte = bcs_core_texte_brut( (string) $contenu['html'] );
		$date  = substr( (string) $contenu['date'], 0, 10 );

		// « Jean Claude CARDON » : prénom composé écrit sans tiret.
		$texte = (string) preg_replace_callback(
			$compose,
			static function ( array $m ) use ( $prenoms ): string {
				$a = bcs_core_replier( $m[1] );
				$b = bcs_core_replier( $m[2] );
				$c = bcs_core_replier( $m[3] );
				return isset( $prenoms[ $a ], $prenoms[ $b ] ) && ! isset( $prenoms[ $c ] ) && in_array( $a, array( 'jean', 'marie', 'anne', 'pierre' ), true ) ? $m[1] . '-' . $m[2] . ' ' . $m[3] : $m[0];
			},
			$texte
		);

		if ( ! preg_match_all( $motif, $texte, $resultats, PREG_SET_ORDER ) ) {
			continue;
		}
		foreach ( $resultats as $m ) {
			$p = bcs_core_replier( $m[1] );
			$n = bcs_core_replier( $m[2] );
			if ( ! isset( $prenoms[ $p ] ) && ! isset( $prenoms[ strtok( $p, '-' ) ] ) ) {
				continue;
			}
			if ( isset( $faux[ $n ] ) || preg_match( '/^[ivxlc]+$/', $n ) || mb_strlen( $n ) < 2 ) {
				continue;
			}
			$forme = bcs_core_mot_propre( $m[1] ) . ' ' . implode( ' ', array_map( 'bcs_core_mot_propre', explode( ' ', $m[2] ) ) );
			$cle   = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', bcs_core_replier( $forme ) ), '-' );
			$club  = '';
			if ( ! empty( $m[3] ) ) {
				$club = bcs_core_club_mentionne( $m[3] );
			} elseif ( ! empty( $m[4] ) ) {
				$club = bcs_core_club_mentionne( $m[4] );
			}

			if ( ! isset( $trouves[ $cle ] ) ) {
				$trouves[ $cle ] = array(
					'formes'   => array(),
					'indices'  => array(),
					'contenus' => array(),
					'n'        => 0,
				);
			}
			$t                                     = &$trouves[ $cle ];
			$t['formes'][ $forme ]                 = ( $t['formes'][ $forme ] ?? 0 ) + 1;
			$t['contenus'][ (int) $contenu['id'] ] = true;
			++$t['n'];
			if ( '' !== $club ) {
				$t['indices'][] = array( $date, 1, $club );
			} elseif ( ! empty( $contenu['resultat'] ) ) {
				$t['indices'][] = array( $date, 0, 'Billard Club Sottevillais' );
			}
			unset( $t );
		}
	}

	// Noms de famille qui sont aussi des prénoms (« Jean Claude ») : gardés seulement avec plusieurs citations ou un club.
	foreach ( $trouves as $cle => $t ) {
		$n = substr( $cle, strrpos( $cle, '-' ) + 1 );
		if ( isset( $prenoms[ $n ] ) && count( $t['contenus'] ) < 2 && ! array_filter( $t['indices'], static fn( $i ) => 1 === $i[1] ) ) {
			unset( $trouves[ $cle ] );
		}
	}

	// Fusion des variantes proches (« Ippolito », « Ippolitto », « Ipolitto ») sous la plus citée.
	uasort( $trouves, static fn( $a, $b ) => count( $b['contenus'] ) <=> count( $a['contenus'] ) ?: $b['n'] <=> $a['n'] );
	$cles = array_keys( $trouves );
	foreach ( $cles as $i => $grande ) {
		if ( ! isset( $trouves[ $grande ] ) ) {
			continue;
		}
		foreach ( array_slice( $cles, $i + 1 ) as $petite ) {
			if ( ! isset( $trouves[ $petite ] ) || ! bcs_core_variantes( $grande, $petite ) ) {
				continue;
			}
			foreach ( $trouves[ $petite ]['formes'] as $forme => $nb ) {
				$trouves[ $grande ]['formes'][ $forme ] = ( $trouves[ $grande ]['formes'][ $forme ] ?? 0 ) + $nb;
			}
			$trouves[ $grande ]['indices']  = array_merge( $trouves[ $grande ]['indices'], $trouves[ $petite ]['indices'] );
			$trouves[ $grande ]['contenus'] += $trouves[ $petite ]['contenus'];
			$trouves[ $grande ]['n']       += $trouves[ $petite ]['n'];
			unset( $trouves[ $petite ] );
		}
	}

	$joueurs = array();
	foreach ( $trouves as $cle => $t ) {
		// Forme retenue : la plus fréquente, à égalité la plus accentuée.
		$formes = $t['formes'];
		uksort( $formes, static fn( $a, $b ) => $formes[ $b ] <=> $formes[ $a ] ?: strlen( $b ) <=> strlen( $a ) );
		$nom = (string) array_key_first( $formes );

		// Club : l'indice le plus récent ; à date égale, une mention explicite l'emporte.
		$club = 'Billard Club Sottevillais';
		if ( $t['indices'] ) {
			usort( $t['indices'], static fn( $a, $b ) => array( $a[0], $a[1] ) <=> array( $b[0], $b[1] ) );
			$club = end( $t['indices'] )[2];
		}

		$joueurs[ $cle ] = array(
			'nom'         => $nom,
			'club'        => $club,
			'documents'   => count( $t['contenus'] ),
			'occurrences' => $t['n'],
			'variantes'   => array_values( array_diff( array_keys( $formes ), array( $nom ) ) ),
			'contenus'    => array_keys( $t['contenus'] ),
		);
	}
	return $joueurs;
}

/**
 * Vrai si deux noms repliés (« pascal-ippolito », « pascal-ipolitto ») sont des variantes d'écriture :
 * même prénom (à une lettre près) et nom de famille à une ou deux lettres près selon sa longueur.
 *
 * @param string $a Clé repliée.
 * @param string $b Clé repliée.
 */
function bcs_core_variantes( string $a, string $b ): bool {
	$pa = strstr( $a, '-', true );
	$pb = strstr( $b, '-', true );
	$na = substr( $a, strlen( (string) $pa ) + 1 );
	$nb = substr( $b, strlen( (string) $pb ) + 1 );
	if ( ! $pa || ! $pb ) {
		return false;
	}
	// Prénom composé d'un côté seulement (« jean-pierre-guerout » et « pierre-guerout ») : personnes distinctes.
	if ( substr_count( $a, '-' ) !== substr_count( $b, '-' ) ) {
		return false;
	}
	$ecart_prenom = $pa === $pb ? 0 : ( strlen( $pa ) >= 5 ? levenshtein( $pa, $pb ) : 9 );
	if ( $ecart_prenom > 1 ) {
		return false;
	}
	$longueur = min( strlen( $na ), strlen( $nb ) );
	if ( $longueur < 5 ) {
		return $na === $nb && $ecart_prenom <= 1;
	}
	$permis = $longueur >= 8 ? 2 : 1;
	return levenshtein( $na, $nb ) + $ecart_prenom <= $permis;
}

/**
 * Forme comparable d'un lieu : sans accents, en minuscules, « St » écrit « saint », tirets comme espaces.
 *
 * @param string $lieu Lieu.
 */
function bcs_core_cle_lieu( string $lieu ): string {
	$cle = trim( (string) preg_replace( '/[\s\-]+/u', ' ', bcs_core_replier( $lieu ) ), " .,;:'" );
	return (string) preg_replace( '/^ste? /', 'saint ', $cle );
}

/**
 * Villes des clubs connus, de la plus longue à la plus courte : forme comparable (bcs_core_cle_lieu) => nom propre.
 *
 * @return array<string, string>
 */
function bcs_core_villes_connues(): array {
	static $villes = null;
	if ( null === $villes ) {
		$villes = array();
		foreach ( bcs_core_villes_clubs() as $debut => $club ) {
			$villes[ bcs_core_cle_lieu( $debut ) ] = 'Billard Club Sottevillais' === $club ? 'Sotteville-lès-Rouen' : $club;
		}
		uksort( $villes, static fn( $a, $b ) => strlen( $b ) <=> strlen( $a ) );
	}
	return $villes;
}

/**
 * Nom propre d'une ville de club connue citée au début d'un texte (« Havre » n'en est pas une, « Le Havre » oui),
 * ou chaîne vide.
 *
 * @param string $mention Texte.
 */
function bcs_core_ville_connue( string $mention ): string {
	$cle = bcs_core_cle_lieu( $mention );
	foreach ( bcs_core_villes_connues() as $debut => $lieu ) {
		if ( $cle === $debut || str_starts_with( $cle, $debut . ' ' ) ) {
			return $lieu;
		}
	}
	return '';
}

/**
 * Nom propre d'un lieu cité (« St Nicolas d’Alermont » => « Saint-Nicolas-d’Aliermont », « Sotteville » =>
 * « Sotteville-lès-Rouen »), ou chaîne vide si ce n'est pas un lieu (« à Sébastien »).
 *
 * @param string $mention Texte qui suit « à », « salle de »…
 */
function bcs_core_lieu_canonique( string $mention ): string {
	$cle   = bcs_core_cle_lieu( $mention );
	$connu = bcs_core_ville_connue( $mention );
	if ( '' !== $connu ) {
		return $connu;
	}
	$mots    = explode( ' ', $cle );
	$premier = 'saint' === $mots[0] ? (string) ( $mots[1] ?? '' ) : $mots[0];
	if ( '' === $premier || count( $mots ) > 4 || isset( bcs_core_prenoms()[ $premier ] ) || ( 'saint' !== $mots[0] && isset( bcs_core_faux_noms()[ $premier ] ) ) ) {
		return '';
	}
	// Ville inconnue (finale de France à Romans-sur-Isère…) : mots reliés par des tirets, à la française.
	$lieu = bcs_core_mot_propre( (string) preg_replace( '/\s+/u', '-', trim( $mention ) ) );
	$lieu = (string) preg_replace_callback( '/(?<=-)(Sur|Lès|Les|En|Le|La|De|Du|Sous)(?=-)/u', static fn( $m ) => mb_strtolower( $m[1] ), $lieu );
	return (string) preg_replace( '/^Ste?-/u', 'Saint-', $lieu );
}

/**
 * Lieux cités dans les résultats (« à Cany-Barville », « salle de Louviers », « au club de Rouen »).
 *
 * @param array $contenus Contenus : clés html et resultat (seuls les résultats sont lus).
 * @return array<string, int> Lieu => nombre de citations, du plus cité au moins cité.
 */
function bcs_core_extraire_lieux( array $contenus ): array {
	$mot    = '\p{Lu}[\p{L}’\'-]+';
	$motif  = '/(?<![\p{L}])(?:à|À|au club de|à la salle de|salle de|chez|club d[\'’]|club de)\s+((?:(?:Le|La|Les|Saint|St|Ste|Sainte)[ -])?' . $mot . '(?:[ -](?:sur|lès|les|en|le|la|de|d[\'’]|du|sous)[ -]?' . $mot . ')*)/u';
	$comptes = array();
	$formes  = array();
	foreach ( $contenus as $contenu ) {
		if ( empty( $contenu['resultat'] ) ) {
			continue;
		}
		preg_match_all( $motif, bcs_core_texte_brut( (string) ( $contenu['html'] ?? '' ) ), $trouves );
		foreach ( $trouves[1] as $mention ) {
			$lieu = bcs_core_lieu_canonique( $mention );
			if ( '' === $lieu ) {
				continue;
			}
			$cle                       = bcs_core_cle_lieu( $lieu );
			$comptes[ $cle ]           = ( $comptes[ $cle ] ?? 0 ) + 1;
			$formes[ $cle ][ $lieu ]   = ( $formes[ $cle ][ $lieu ] ?? 0 ) + 1;
		}
	}
	$lieux = array();
	foreach ( $comptes as $cle => $nombre ) {
		arsort( $formes[ $cle ] );
		$lieux[ (string) array_key_first( $formes[ $cle ] ) ] = $nombre;
	}
	arsort( $lieux );
	return $lieux;
}
