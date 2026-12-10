<?php
/**
 * Lecture de l'ancienne page Agenda (140), rédigée à la main mois par mois, pour en reprendre les dates
 * dans l'agenda de BCS Core (« wp bcs agenda importer »). Fonctions sans WordPress, testables seules.
 *
 * Formes reconnues :
 * - « Décembre 2026 » : mois et année des lignes qui suivent ;
 * - « Vos rendez-vous formation avec Hervé » puis « jeudi 03 décembre – Débutants – 18h/19 et initiés 19/20h » ;
 * - « Le 01 décembre, la D1 se déplace à La Saussaye », « Le 05 janvier, la D4 reçoit Argences » ;
 * - « Dimanche 6 décembre – 2nd tour de Libre R4 », suivi des poules et des joueurs engagés
 *   (« Sébastien Hidée et Serge Petit joueront dans la poule C à Rouen (5 joueurs) »).
 *
 * @package BCS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lignes de texte d'une page, un jour de la semaine resté seul (« Samedi », retour à la ligne) rattaché à la suite.
 *
 * @param string $html Contenu.
 * @return string[]
 */
function bcs_core_lignes_agenda( string $html ): array {
	$texte  = bcs_core_texte_brut( $html );
	$lignes = array();
	$jour   = '';
	foreach ( preg_split( '/\n+/u', $texte ) as $ligne ) {
		$ligne = trim( (string) preg_replace( '/\s+/u', ' ', $ligne ), " \u{00A0}" );
		if ( '' === $ligne ) {
			continue;
		}
		if ( preg_match( '/^(?:lundi|mardi|mercredi|jeudi|vendredi|samedi|dimanche)$/iu', $ligne ) ) {
			$jour = $ligne . ' ';
			continue;
		}
		$ligne = $jour . $ligne;
		$jour  = '';
		// « … aura lieu le Samedi 19 décembre » coupé en trois : la phrase reprend la ligne précédente.
		if ( $lignes && preg_match( '/\b(?:le|la|les|du|de)$/iu', end( $lignes ) ) && ! preg_match( '/^(?:le|la)\s+\d/iu', $ligne ) ) {
			$lignes[ count( $lignes ) - 1 ] .= ' ' . $ligne;
			continue;
		}
		$lignes[] = $ligne;
	}
	return $lignes;
}

/**
 * Date AAAA-MM-JJ d'un jour et d'un mois écrits en toutes lettres, l'année donnée par le titre du mois en cours.
 * Un mois plus petit que celui du titre passe à l'année suivante (« Décembre 2026 » puis « jeudi 7 janvier »).
 *
 * @param string $jour   Jour (« 03 », « 1er »).
 * @param string $mois   Mois en lettres.
 * @param int    $annee  Année du titre en cours.
 * @param int    $mois_titre Mois du titre en cours.
 */
function bcs_core_date_agenda_texte( string $jour, string $mois, int $annee, int $mois_titre ): string {
	$numero = bcs_core_numero_mois( $mois );
	$jour   = (int) $jour;
	if ( ! $numero || ! $annee || $jour < 1 || $jour > 31 ) {
		return '';
	}
	if ( $mois_titre && $numero < $mois_titre - 6 ) {
		++$annee;
	}
	return checkdate( $numero, $jour, $annee ) ? sprintf( '%04d-%02d-%02d', $annee, $numero, $jour ) : '';
}

/**
 * Noms de joueurs d'un morceau de phrase : « Francine Burgot, Romain Lefevre et Frédéric Tedd ».
 *
 * @param string $texte Texte.
 * @return string[]
 */
function bcs_core_noms_dans_phrase( string $texte ): array {
	$noms = array();
	foreach ( preg_split( '/\s*,\s*|\s+et\s+/u', trim( $texte, " –-\u{00A0}" ) ) as $nom ) {
		$nom = trim( $nom );
		if ( preg_match( '/^\p{Lu}[\p{L}’\'-]+(?:\s+(?:(?:Le|La|De|Du|Van)\s+)?\p{Lu}[\p{L}’\'-]+){1,3}$/u', $nom ) ) {
			$noms[] = $nom;
		}
	}
	return $noms;
}

/**
 * Dates de l'ancienne page Agenda.
 *
 * @param string $html Contenu de la page.
 * @return array<int, array> Liste de dates au format du formulaire Agenda (clés type, date, discipline (slug),
 *                           niveau (slug), equipe (slug), tour, lieu, adversaire, domicile, poules, engages, groupes,
 *                           animateur), plus « texte » (la ligne d'origine).
 */
function bcs_core_analyser_page_agenda( string $html ): array {
	$mois_motif = '(janvier|f[ée]vrier|mars|avril|mai|juin|juillet|ao[uû]t|septembre|octobre|novembre|d[ée]cembre)';
	$jours      = '(?:(?:lundi|mardi|mercredi|jeudi|vendredi|samedi|dimanche)\s+)?';
	$dates      = array();
	$annee      = 0;
	$mois_titre = 0;
	$animateur  = '';
	$courante   = -1;

	foreach ( bcs_core_lignes_agenda( $html ) as $ligne ) {
		// Titre du mois.
		if ( preg_match( '/^' . $mois_motif . '\s+(\d{4})$/iu', $ligne, $m ) ) {
			$annee      = (int) $m[2];
			$mois_titre = bcs_core_numero_mois( $m[1] );
			$courante   = -1;
			continue;
		}
		if ( preg_match( '/rendez-vous\s+formation\s+avec\s+(\p{Lu}[\p{L}-]+(?:\s+\p{Lu}[\p{L}-]+)?)/u', $ligne, $m ) ) {
			$animateur = $m[1];
			$courante  = -1;
			continue;
		}

		// Séance de formation : « jeudi 03 décembre – Débutants – 18h/19 et initiés 19/20h ».
		if ( preg_match( '/^' . $jours . '(\d{1,2})(?:er)?\s+' . $mois_motif . '\s*[–-]\s*(.*\b(?:d[ée]butants?|initi[ée]s?|confirm[ée]s?)\b.*)$/iu', $ligne, $m ) ) {
			$groupes = array();
			foreach ( array(
				'debutants' => 'debutant',
				'inities'   => 'initie',
				'confirmes' => 'confirme',
			) as $groupe => $motif ) {
				if ( str_contains( bcs_core_replier( $m[3] ), $motif ) ) {
					$groupes[] = array(
						'groupe'  => $groupe,
						'horaire' => '',
					);
				}
			}
			$dates[]  = array(
				'type'      => 'formation',
				'date'      => bcs_core_date_agenda_texte( $m[1], $m[2], $annee, $mois_titre ),
				'lieu'      => 'Au club',
				'groupes'   => $groupes,
				'animateur' => $animateur,
				'texte'     => $ligne,
			);
			$courante = -1;
			continue;
		}

		// Rencontre par équipes : « Le 01 décembre, la D1 se déplace à La Saussaye », « la D4 reçoit Argences ».
		if ( preg_match( '/^le\s+(\d{1,2})(?:er)?\s+' . $mois_motif . ',?\s+(?:l[ae]s?\s+|l[’\'])?(?:équipe\s+)?(.+?)\s+(se\s+déplace(?:nt)?\s+(?:à|au|aux|chez)|re[çc]oi(?:ven)?t)\s+(.+?)\.?$/iu', $ligne, $m ) ) {
			$t        = bcs_core_analyser_titre_resultat( 'Equipe ' . $m[3] );
			$domicile = (bool) preg_match( '/^re/iu', $m[4] );
			$autre    = trim( $m[5] );
			$lettre   = preg_match( '/\s+([A-E])$/u', $autre, $l ) ? $l[1] : '';
			$ville    = trim( (string) preg_replace( '/\s+[A-E]$/u', '', $autre ) );
			if ( preg_match( '/^se\s+déplace/iu', $m[4] ) && preg_match( '/\bau$/iu', $m[4] ) ) {
				$ville = 'Le ' . $ville;
			}
			$club     = bcs_core_lieu_canonique( $ville );
			$ville    = '' !== $club ? $club : bcs_core_mot_propre( $ville );
			$dates[]  = array(
				'type'       => 'equipe',
				'date'       => bcs_core_date_agenda_texte( $m[1], $m[2], $annee, $mois_titre ),
				'equipe'     => $t['equipe'],
				'famille'    => $t['famille'],
				'adversaire' => trim( $ville . ' ' . $lettre ),
				'domicile'   => $domicile,
				'lieu'       => $domicile ? 'Au club' : $ville,
				'texte'      => $ligne,
			);
			$courante = -1;
			continue;
		}

		// Compétition individuelle : « Dimanche 6 décembre – 2nd tour de Libre R4 ».
		if ( preg_match( '/^' . $jours . '(\d{1,2})(?:er)?\s+' . $mois_motif . '\s*[–-]\s*(.+)$/iu', $ligne, $m ) ) {
			$t = bcs_core_analyser_titre_resultat( $m[3] );
			if ( 'individuel' !== $t['type'] ) {
				$courante = -1;
				continue;
			}
			$dates[]  = array(
				'type'       => 'individuel',
				'date'       => bcs_core_date_agenda_texte( $m[1], $m[2], $annee, $mois_titre ),
				'discipline' => $t['discipline'],
				'niveau'     => $t['niveau'],
				'variante'   => $t['variante'],
				'tour'       => $t['tour'],
				'lieu'       => '',
				'poules'     => array(),
				'engages'    => array(),
				'texte'      => $ligne,
			);
			$courante = count( $dates ) - 1;
			continue;
		}

		// Précisions d'une compétition individuelle : poules, lieux et joueurs engagés.
		if ( $courante < 0 ) {
			continue;
		}
		$d = &$dates[ $courante ];
		foreach ( preg_split( '/(?<=[.!?])\s+/u', $ligne ) as $phrase ) {
			if ( preg_match( '/^(.*?)\s+(?:jouera|joueront|participera|participeront)\b(.*)$/iu', $phrase, $m ) ) {
				$noms = bcs_core_noms_dans_phrase( (string) preg_replace( '/^[–-]\s*/u', '', $m[1] ) );
				foreach ( $noms as $nom ) {
					$d['engages'][] = array( 'nom' => $nom );
				}
				$reste   = $m[2];
				$joueurs = preg_match( '/\((\d+)\s+joueurs?\)|à\s+(\d+)\s+joueurs/u', $reste, $j ) ? (int) ( $j[1] ?: $j[2] ) : 0;
				$lieu    = '';
				if ( preg_match( '/\b(?:à|au)\s+(\p{Lu}[\p{L}’\'-]+(?:[ -](?:sur|lès|les|le|la|de|du|\p{Lu}[\p{L}’\'-]+))*)/u', $reste, $l ) ) {
					$club = bcs_core_lieu_canonique( $l[1] );
					$lieu = '' !== $club ? $club : $l[1];
				}
				if ( preg_match( '/\bpoule\s+([A-H])\b/iu', $reste, $p ) ) {
					$d['poules'][] = array(
						'nom'     => 'Poule ' . strtoupper( $p[1] ),
						'lieu'    => $lieu,
						'joueurs' => $joueurs,
					);
				} elseif ( '' !== $lieu && '' === $d['lieu'] ) {
					$d['lieu'] = $lieu;
				}
			} elseif ( '' === $d['lieu'] && ! $d['poules'] && preg_match( '/(?:aura\s+lieu|se\s+(?:jouera|déroulera))\b.*?\bà\s+(\p{Lu}[\p{L}’\'-]+(?:[ -](?:sur|lès|les|le|la|de|du|\p{Lu}[\p{L}’\'-]+))*)/u', $phrase, $l ) ) {
				$club      = bcs_core_lieu_canonique( $l[1] );
				$d['lieu'] = '' !== $club ? $club : $l[1];
			}
		}
		unset( $d );
	}

	// Une seule poule : son lieu est celui de la compétition.
	foreach ( $dates as $k => $d ) {
		if ( 'individuel' === $d['type'] && '' === $d['lieu'] && 1 === count( $d['poules'] ) ) {
			$dates[ $k ]['lieu'] = $d['poules'][0]['lieu'];
		}
	}
	return array_values( array_filter( $dates, static fn( $d ) => '' !== $d['date'] ) );
}
