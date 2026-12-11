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
| 127 | Archives (liens vers l'ancien site bcs76.free.fr, 2010-2011) | `/competitions/archives/ancien-site/` |

### Pied de page et divers

| ID | Page actuelle | Nouvelle adresse |
|---|---|---|
| 142 | Plan du Site | `/plan-du-site/` |
| (à créer) | Mentions légales | `/mentions-legales/` |
| (à créer) | Politique de cookies | `/politique-de-cookies/` |

Les deux pages légales n'existent pas encore : elles seront créées à la mise en ligne, avec exactement
ces adresses (le pied de page les trouve par leur chemin, puisque leur ID n'est pas connu d'avance).

### Contenus convertis par BCS Core

- **Résultats** : les anciennes pages deviennent des fiches Résultat (`wp bcs resultats migrer`), sous `/resultats/`,
  avec une adresse tirée du titre et de la date (`/resultats/libre-r4-tour-2-6-decembre-2026/`). Même ID :
  l'ancienne adresse `?page_id=` mène à la fiche (301).
- **Archive des résultats** : elle remplace la page `/resultats/` (14916). Ses filtres donnent des adresses comme
  `/resultats/?bcs_saison=2026-2027&bcs_discipline=libre`. Les archives `/resultats/discipline/libre/` existent aussi.
- **Comptes rendus** : les pages de la vie du club deviennent des articles (`wp bcs comptes-rendus migrer`), même ID
  et même adresse (`/galette-des-rois-2026/`).
- **Sommaires de saison** (16734 et ceux de 2012/2013 à 2024/2025) : dépubliés par la migration, leur adresse mène
  aux résultats de leur saison (`/resultats/?bcs_saison=2025-2026`), liste dans `bcs_core_sommaires_saison()`.
  Les pages disparues qu'ils listaient (2012-2016) deviennent des fiches légères, à leur ancien ID.
- **Agenda** : `/agenda/?saison=2025-2026` pour une autre saison, `/agenda/?genre=formation` pour un seul genre de dates.

### Abonnement à l'agenda

| Adresse | Contenu |
|---|---|
| `/agenda.ics` | Toutes les dates de la saison (depuis le 1er septembre), au format des applications d'agenda |
| `/agenda.ics?formation=inities,stages` | Seulement ces groupes de formation (avec leur horaire) et les stages (`aucune` : pas de formation) |
| `/agenda.ics?equipes=d1,d4` | Seulement ces équipes ; `pierre-lescaut` : toutes celles de la famille (`aucune` : aucune) |
| `/agenda.ics?disciplines=libre-r4,5-quilles` | Seulement ces catégories (Libre R4) ou disciplines entières (`aucune` : aucune) |

La vie du club est toujours incluse.

Les paramètres se combinent. Personne n'a à les écrire : la fenêtre « S'abonner à l'agenda » les construit.

Cette adresse n'est pas une page : BCS Core la fabrique à chaque demande. Avec les permaliens « simples »,
elle devient `/?bcs_flux=agenda`.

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

Les **20 articles de blog** (2011 à 2015), reliés à aucune page, sont tous retirés de la même façon :

| Articles | Redirigés vers | Pourquoi |
|---|---|---|
| 78, 80, 82, 100, 110, 112, 114, 117, 119, 121, 123, 468, 472 | `/le-club/#salle` | Diapositives de l'ancien thème (2011) : leurs photos sans texte incrusté sont reprises dans « La salle en images ». |
| 1679, 1949, 1951 | `/agenda/` (140) | Mois d'agenda de 2020, vides ou dépassés. |
| 5942, 5967, 6361, 7099 | `/` (accueil) | Articles publicitaires (casinos en ligne, machines à sous). |

**Rien de ce qui compte n'est retiré** : calendriers, résultats (519 pages), comptes rendus de la vie du club,
fiches techniques, archives restent publiés, avec leur ID et leur contenu, et s'affichent dans le style du site.
La page **Archives (127)** est gardée (sous Compétitions › Archives) : elle seule mène aux résultats et
animations de 2010-2011 de l'ancien site bcs76.free.fr, à vérifier.

## À faire sur le site de production, le jour de la mise en ligne

1. Réglages > Permaliens : choisir « Nom de l'article ».
2. Pour chaque page du tableau : Pages > modifier > panneau Page > Lien (identifiant) et Page parente.
3. Passer les pages retirées (tableau ci-dessus) en brouillon, BCS Core étant activée.
4. Vérifier quelques anciennes adresses, par exemple `https://www.billard-club-sottevillais.com/?page_id=43`,
   qui doit rediriger vers `/competitions/`.
