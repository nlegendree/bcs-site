# Maquettes du site BCS

Les fichiers de ce dossier **font foi** pour la refonte. Ils proviennent du projet Claude Design
« Billard Club Sottevillais : design system et maquettes », exporté le 9 décembre 2026.

## Contenu

| Dossier / fichier | Rôle |
|---|---|
| `maquettes/*.png` | Rendu de chaque planche, en pleine hauteur (desktop 1440 px, mobile 390 px). C'est la référence visuelle. |
| `source/*.dc.html` | Source HTML de chaque planche : textes exacts, structure, classes, et zones étiquetées par l'attribut `data-zone`. |
| `source/bcs.css` | Feuille de style commune aux maquettes (couleurs, typographie, espacements, composants). |
| `source/canvas.json` | Plan du canevas : titre, taille et ordre des planches, notes de lecture. |
| `logo-bcs.jpg` | Logo du club (463 × 431 px, fond noir), fourni à part. |

Les fichiers `source/*.dc.html` ne s'ouvrent pas seuls dans un navigateur, car ils dépendent du moteur de Claude Design.
Ils servent à lire le contenu et les zones ; pour voir le rendu, utiliser les PNG.

## Correspondance planches → pages

| N° | Page | Desktop | Mobile | Source |
|---|---|---|---|---|
| 00 | Design system (couleurs, typo, boutons, cartes, tableaux, pastilles, zones) | `00-design-system.png` | — | `Main.dc.html` |
| 00 | Zone fixe : en-tête | `00-zone-fixe-entete.png` | — | `Header.dc.html` |
| 00 | Zone fixe : pied de page | `00-zone-fixe-pied-de-page.png` | — | `Footer.dc.html` |
| 00 | Propositions de polices | `00-propositions-polices.png` | — | `Polices.dc.html` |
| 01 | Accueil | `01-accueil-desktop.png` | `01-accueil-mobile.png` | `Accueil.dc.html` |
| 02 | Jouer au BCS (loisir, tarifs, horaires) | `02-jouer-au-bcs-desktop.png` | `02-jouer-au-bcs-mobile.png` | `Jouer.dc.html` |
| 03 | Formation | `03-formation-desktop.png` | `03-formation-mobile.png` | `Formation.dc.html` |
| 04 | Compétitions et agenda des compétitions | `04-competitions-desktop.png` | `04-competitions-mobile.png` | `Competitions.dc.html` |
| 05 | Le club (histoire, bureau, partenaires) | `05-le-club-desktop.png` | `05-le-club-mobile.png` | `Club.dc.html` |
| 06 | Vie du club | `06-vie-du-club-desktop.png` | `06-vie-du-club-mobile.png` | `Vie.dc.html` |
| 07 | Contact et accès | `07-contact-desktop.png` | `07-contact-mobile.png` | `Contact.dc.html` |
| 08 | Archive des résultats | `08-resultats-archive-desktop.png` | `08-resultats-archive-mobile.png` | `Resultats.dc.html` |
| 09 | Article Résultat individuel | `09-resultat-individuel-desktop.png` | `09-resultat-individuel-mobile.png` | `ResultatIndiv.dc.html` |
| 10 | Article Résultat par équipes | `10-resultat-equipe-desktop.png` | `10-resultat-equipe-mobile.png` | `ResultatEquipe.dc.html` |
| 11 | Agenda complet | `11-agenda-desktop.png` | `11-agenda-mobile.png` | `Agenda.dc.html` |
| — | Compétitions, version AVANT modification (archive, ne fait plus foi) | `zz-competitions-AVANT-desktop.png` | `zz-competitions-AVANT-mobile.png` | `CompetitionsAvant.dc.html` |

## Lecture des zones

Chaque section porte une étiquette (visible sur les PNG, et dans l'attribut `data-zone` des sources) :

- **FIXE** (pointillés bleus) : composition du thème, jamais modifiée dans l'éditeur → template parts ou patterns verrouillés.
- **ÉDITABLE** (trait jaune) : blocs WordPress natifs ; le bloc à utiliser est nommé dans l'étiquette.
- **AUTO** (double trait magenta) : contenu alimenté automatiquement (Google Agenda via l'extension ICS Calendar,
  type de contenu Résultat, ou page Facebook).

Les mentions surlignées en jaune sont **à confirmer** avec le club.

## Points d'attention

- **Données d'exemple** : seuls « Libre R4, 2e tour », « Bruno P. : 1er de poule » et « BCS 6 : 2 La Saussaye A »
  viennent du brief. Les autres dates, classements, scores et statistiques sont fictifs.
- **Police** : les maquettes chargent Manrope depuis Google Fonts. Dans le thème, elle sera hébergée localement (RGPD).
- **Logo** : dans les maquettes, le logo était une image importée dans Claude Design, qui n'a pas pu être exportée
  (il apparaît cassé sur les PNG). Le logo de référence est `logo-bcs.jpg`.
