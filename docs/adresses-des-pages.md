# Adresses des pages

Le site actuel utilise les permaliens « simples » : ses adresses sont du type `?page_id=43`.
La refonte passe aux permaliens « Nom de l'article » (Réglages > Permaliens), avec des adresses claires
comme `/competitions/`.

## Ce qui continue de fonctionner

- **Toutes les anciennes adresses `?page_id=N`** (liens dans le contenu, favoris, moteurs de recherche) :
  WordPress les redirige automatiquement (redirection 301) vers la nouvelle adresse de la page.
  C'est pour cela que les IDs des pages ne doivent jamais changer.
- Les anciennes adresses « jolies » n'ont jamais été publiques, puisque le site est en permaliens simples :
  renommer les pages ne casse donc aucun lien existant.

## Nouvelles adresses des pages structurelles

Source : [`tools/export/adresses.json`](../tools/export/adresses.json), déjà appliquée dans l'aperçu Playground.
Les pages de résultats gardent leur adresse actuelle, déjà lisible (`/libre-r4-t2-6-decembre-2026/`).

| ID | Page | Chemin actuel (jamais utilisé en ligne) | Nouvelle adresse | Statut |
|---|---|---|---|---|
| 12321 | accueil | `/accueil/` | `/accueil/` | inchangée |
| 43 | COMPETITIONS | `/informations-sprotives/` | `/competitions/` | |
| 14916 | Résultats sportifs | `/resultats-sportifs/` | `/resultats-sportifs/` | inchangée |
| 16734 | Résultats sportifs saison 2025/ 2026 | `/resultats-sportifs-saison-2025-2026/` | `/resultats-saison-2025-2026/` | |
| 14934 | Informations sportives | `/informations-sportives/` | `/informations-sportives/` | inchangée |
| 7193 | Archives compétition | `/informations-sprotives/archives-competition/` | `/competitions/archives-competitions/` | |
| 35 | VIE DU CLUB | `/informations/` | `/vie-du-club/` | |
| 15811 | Année 2024  / 2025 | `/annee-2024-2025/` | `/vie-du-club-2024-2025/` | |
| 7188 | Archives Animation | `/informations/archives-animation/` | `/vie-du-club/archives-animations/` | |
| 5 | LA FORMATION AU BCS | `/quoi-de-neuf/` | `/formation/` | |
| 3455 | La formation au BCS | `/le-bcs/la-formation-au-bcs/` | `/le-club/formation-au-bcs/` | |
| 75 | LE BCS | `/le-bcs/` | `/le-club/` | |
| 181 | Le Bureau Directeur | `/le-bcs/le-bureau-du-directeur/` | `/le-club/bureau-directeur/` | |
| 188 | L’histoire du Club | `/le-bcs/lhistoire-du-club/` | `/le-club/histoire-du-club/` | |
| 195 | L’histoire du Billard | `/le-bcs/lhistoire-du-billard/` | `/le-club/histoire-du-billard/` | |
| 3510 | Les tarifs | `/le-bcs/les-tarifs/` | `/le-club/tarifs/` | |
| 140 | AGENDA | `/agenda/` | `/agenda/` | inchangée |
| 1681 | L’AGENDA | `/news-2/` | `/ancien-agenda/` | |
| 520 | Contact | `/contact/` | `/contact/` | inchangée |
| 39 | PAGES TECHNIQUES | `/formations/` | `/pages-techniques/` | |
| 213 | Les 5 Quilles | `/formations/les-5-quilles/` | `/pages-techniques/5-quilles/` | |
| 215 | Les 3 Bandes | `/formations/les-3-bandes/` | `/pages-techniques/3-bandes/` | |
| 219 | La page de Jean Noel | `/formations/la-page-de-jeau-noel/` | `/pages-techniques/page-de-jean-noel/` | |
| 222 | La page de Jean Sancho | `/formations/la-page-de-jean-sancho/` | `/pages-techniques/page-de-jean-sancho/` | |
| 142 | Plan du Site | `/plan-du-site/` | `/plan-du-site/` | inchangée |
| 127 | Archives | `/archives/` | `/archives/` | inchangée |

## À faire sur le site de production, le jour de la mise en ligne

1. Réglages > Permaliens : choisir « Nom de l'article ».
2. Pour chaque page du tableau : Pages > modifier > panneau Page > Lien > Identifiant (slug), mettre la nouvelle valeur.
3. Vérifier quelques anciennes adresses, par exemple `https://www.billard-club-sottevillais.com/?page_id=43`,
   qui doit rediriger vers `/competitions/`.

L'organisation des pages (pages parentes) sera revue avec la nouvelle navigation des maquettes ;
ce tableau sera alors mis à jour.
