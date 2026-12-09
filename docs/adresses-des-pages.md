# Adresses des pages

Le site actuel utilise les permaliens « simples » (`?page_id=43`). La refonte passe aux permaliens
« Nom de l'article », avec des adresses lisibles. La liste qui fait foi est
[`tools/export/adresses.json`](../tools/export/adresses.json), déjà appliquée dans l'aperçu Playground.

## La règle

1. **Une entrée du menu = son libellé.** « Jouer au BCS » → `/jouer-au-bcs/`, « Le club » → `/le-club/`.
2. **Une page sans entrée de menu prend le libellé du bouton qui y mène.** « Tous les résultats » → `/resultats/`,
   « Voir tout le calendrier » → `/agenda/`.
3. **Une sous-page vit sous sa rubrique**, avec un nom court : `/le-club/bureau-directeur/`,
   `/competitions/2025-2026/`, `/vie-du-club/archives/`. Les mêmes mots pour les mêmes choses dans toutes
   les rubriques (`2025-2026`, `archives`).
4. **Un bouton qui mène à une partie de page est une ancre, pas une page.** « Voir les tarifs » →
   `/jouer-au-bcs/#tarifs`, « Voir les horaires » → `/jouer-au-bcs/#horaires`, « Itinéraire » → `/contact/#acces`.
   Les boutons « Venir essayer », « Réserver un essai », « Prévenir de ma venue », « Contacter le club »
   mènent tous à `/contact/`.
5. **Pas d'article (le, la, les), pas d'accent, pas de majuscule**, des tirets entre les mots.

## Ce qui continue de fonctionner

- **Toutes les anciennes adresses `?page_id=N`** (liens dans le contenu, favoris, moteurs de recherche) :
  WordPress les redirige automatiquement (301) vers la nouvelle adresse. C'est pourquoi les IDs des pages
  ne changent jamais.
- Le site actuel n'a jamais publié d'adresses « jolies » : renommer les pages ne casse aucun lien.

## Nouvelles adresses

### Menu principal

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 12321 | accueil | `/` (page d'accueil) |
| 3510 | Les tarifs | `/jouer-au-bcs/` |
| 5 | LA FORMATION AU BCS | `/formation/` |
| 43 | COMPETITIONS | `/competitions/` |
| 75 | LE BCS | `/le-club/` |
| 35 | VIE DU CLUB | `/vie-du-club/` |
| 520 | Contact | `/contact/` |

### Pages appelées par un bouton

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 14916 | Résultats sportifs | `/resultats/` |
| 140 | AGENDA | `/agenda/` |

### Sous-pages

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 39 | PAGES TECHNIQUES | `/formation/fiches-techniques/` |
| 213 | Les 5 Quilles | `/formation/fiches-techniques/5-quilles/` |
| 215 | Les 3 Bandes | `/formation/fiches-techniques/3-bandes/` |
| 219 | La page de Jean Noel | `/formation/fiches-techniques/jean-noel/` |
| 222 | La page de Jean Sancho | `/formation/fiches-techniques/jean-sancho/` |
| 16734 | Résultats sportifs saison 2025/ 2026 | `/competitions/2025-2026/` |
| 7193 | Archives compétition | `/competitions/archives/` |
| 14934 | Informations sportives | `/competitions/calendriers/` |
| 188 | L’histoire du Club | `/le-club/histoire-du-club/` |
| 195 | L’histoire du Billard | `/le-club/histoire-du-billard/` |
| 15811 | Année 2024  / 2025 | `/vie-du-club/2024-2025/` |
| 7188 | Archives Animation | `/vie-du-club/archives/` |

### Pied de page et divers

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 142 | Plan du Site | `/plan-du-site/` |

Les **pages de résultats** gardent leur nom actuel, déjà lisible (`/libre-r4-t2-6-decembre-2026/`).
Elles passeront dans le type de contenu Résultat de l'extension BCS Core, sous `/resultats/` :
l'archive des résultats remplacera alors la page `/resultats/` (14916), et les filtres seront des adresses
du type `/resultats/discipline/libre/` (à définir avec BCS Core).

## Cas particuliers

- **Jouer au BCS** n'existe pas encore sur le site : c'est la page des tarifs (3510) qui devient la page
  « Jouer au BCS » de la maquette (tarifs, adhésion, horaires). Son titre sera à changer.
- **Plan du site (142)**, vide aujourd'hui, reçoit la composition « Plan du site » (lien dans le pied de page).

## Pages retirées (doublons)

Une page qui fait double emploi avec une autre est **retirée** : elle passe en brouillon (ou à la corbeille),
et l'extension **BCS Core** redirige (301) son ancienne adresse `?page_id=` vers sa remplaçante,
à l'ancre de la partie qui reprend son contenu. Les liens du contenu qui pointaient vers elle continuent donc
de fonctionner. La liste fait foi dans `tools/export/adresses.json` (clé `retirer`) et dans
`bcs_core_redirections()` (`plugins/bcs-core/bcs-core.php`), à tenir identiques.

| ID | Page retirée | Remplacée par | Pourquoi |
|---|---|---|---|
| 3455 | La formation au BCS | `/formation/` (5) | Doublon exact de la page Formation. |
| 181 | Le Bureau Directeur | `/le-club/#bureau` (75) | La section « Le bureau directeur » de Le club reprend les membres, leurs rôles et leurs commissions. |
| 1681 | L’AGENDA | `/agenda/` (140) | Ancienne page d'agenda (calendrier 2019-2020). |
| 127 | Archives | `/competitions/archives/` (7193) | Page de 2011 qui renvoie vers l'ancien site bcs76.free.fr, fermé. |

Les **articles de blog** (20, de 2011 à 2015) ne sont reliés à aucune page. Seize sont d'anciennes diapositives
de l'ancien thème ou des mois d'agenda presque vides ; les quatre derniers (2014-2015) sont des textes
publicitaires pleins de liens vers des casinos en ligne. Leur suppression est proposée au club.

## À faire sur le site de production, le jour de la mise en ligne

1. Réglages > Permaliens : choisir « Nom de l'article ».
2. Pour chaque page du tableau : Pages > modifier > panneau Page > Lien (identifiant) et Page parente.
3. Passer les pages retirées (tableau ci-dessus) en brouillon, BCS Core étant activée.
4. Vérifier quelques anciennes adresses, par exemple `https://www.billard-club-sottevillais.com/?page_id=43`,
   qui doit rediriger vers `/competitions/`.
