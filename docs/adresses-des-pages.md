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
| 181 | Le Bureau Directeur | `/le-club/bureau-directeur/` |
| 188 | L’histoire du Club | `/le-club/histoire-du-club/` |
| 195 | L’histoire du Billard | `/le-club/histoire-du-billard/` |
| 15811 | Année 2024  / 2025 | `/vie-du-club/2024-2025/` |
| 7188 | Archives Animation | `/vie-du-club/archives/` |
| 1681 | L’AGENDA | `/agenda/archives/` |

### Pied de page et divers

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 127 | Archives | `/archives/` |
| 142 | Plan du Site | `/plan-du-site/` |

Les **pages de résultats** gardent leur nom actuel, déjà lisible (`/libre-r4-t2-6-decembre-2026/`).
Elles passeront dans le type de contenu Résultat de l'extension BCS Core, sous `/resultats/` :
l'archive des résultats remplacera alors la page `/resultats/` (14916), et les filtres seront des adresses
du type `/resultats/discipline/libre/` (à définir avec BCS Core).

## Cas particuliers

- **Jouer au BCS** n'existe pas encore sur le site : c'est la page des tarifs (3510) qui devient la page
  « Jouer au BCS » de la maquette (tarifs, adhésion, horaires). Son titre sera à changer.
- **La formation au BCS (3455)** est un doublon exact de la page Formation (5) : elle sera dépubliée, et son
  ancienne adresse redirigée vers `/formation/` (redirection prévue dans BCS Core).
- **Archives (127)**, page de 2011 qui renvoie vers les archives : à garder ou retirer selon le futur pied de page.

## À faire sur le site de production, le jour de la mise en ligne

1. Réglages > Permaliens : choisir « Nom de l'article ».
2. Pour chaque page du tableau : Pages > modifier > panneau Page > Lien (identifiant) et Page parente.
3. Vérifier quelques anciennes adresses, par exemple `https://www.billard-club-sottevillais.com/?page_id=43`,
   qui doit rediriger vers `/competitions/`.
