# CLAUDE.md : règles permanentes du projet BCS

Refonte du site du Billard Club Sottevillais (https://www.billard-club-sottevillais.com/).
Le site de production est un WordPress hébergé chez OVH, auquel nous n'avons pas accès.
Le livrable est **uniquement** un thème enfant (`themes/bcs`) et une petite extension (`plugins/bcs-core`),
installés sur le site existant. Le contenu actuel du site reste en place et doit continuer à s'afficher.

## Avant chaque tâche

1. Relire ce fichier.
2. Relire la maquette concernée dans `design/` : le PNG (`design/maquettes/`) pour le rendu,
   la source (`design/source/*.dc.html`) pour les textes exacts, les classes et les zones.
   L'index des planches est dans `design/README.md`.

## Thème

- Thème enfant de **Twenty Twenty-Five** dans `themes/bcs`, **thème à blocs uniquement**.
- Pas de page builder, pas de jQuery, pas de framework CSS, **pas d'étape de build obligatoire** :
  les fichiers du dépôt sont ceux qui seront installés.
- Ne jamais modifier le thème parent : on le surcharge par des fichiers de même nom dans le thème enfant
  (`templates/`, `parts/`, `patterns/`, `styles/`).
- Réglages visuels **d'abord dans `theme.json`** (palette, typographies, tailles, espacements, styles de blocs),
  CSS ensuite seulement, pour ce que `theme.json` ne sait pas exprimer.
- Styles de blocs dans `themes/bcs/styles/blocks/*.json` (styles `bcs-...`) et styles de sections dans
  `themes/bcs/styles/sections/section-1.json` à `section-5.json` (mêmes noms que le parent, qu'ils remplacent).
  Les interactions (survol, transitions, focus, mouvement réduit) sont dans `style.css`.
- Sur mobile, une rangée de cartes côte à côte (étapes 1-2-3, offres, fiches et « Pour aller plus loin », équipes,
  partenaires, accès) ne s'empile pas : elle défile en **carrousel**, avec un point par carte dessous (classe
  `bcs-carrousel-mobile` sur les colonnes ou la grille, module `assets/js/carrousel.js`). Toute nouvelle rangée de
  cartes de ce genre prend la même classe.
- La page **Design system** (`/design-system/`, aperçu uniquement) affiche la composition `bcs/design-system` :
  tout nouvel élément du design system y est ajouté, pour pouvoir le montrer au club.

## Maquettes et zones

Les maquettes dans `design/` font foi. Chaque zone y est étiquetée **FIXE**, **AUTO** ou **ÉDITABLE**
(attribut `data-zone` dans les sources, étiquette colorée sur les PNG) :

- **FIXE** : template parts ou patterns verrouillés (`templateLock`, `lock`). Effets travaillés autorisés.
- **ÉDITABLE** : blocs natifs modifiables dans l'éditeur. Les effets se font uniquement en CSS, sur des classes
  ou des styles de blocs (`register_block_style`, variations de styles dans `theme.json`), **jamais de HTML figé**.
- **AUTO** : Query Loop, blocs de l'extension BCS Core (agenda, résultats), bloc Facebook.

Dans une page, les zones FIXE vivent dans le modèle (`templates/`, compositions appelées par `wp:pattern`),
les zones ÉDITABLES dans le contenu de la page, fourni sous forme de composition à insérer
(par exemple `bcs/accueil-contenu` pour la page d'accueil, ID 12321). En-tête et pied de page : `parts/`.
Pour que le club modifie lui-même tous les textes, les **zones AUTO des pages** (prochaines dates, derniers
résultats, temps forts, actualités) et leurs titres sont **dans la composition de contenu** de la page, incluses
par `bcs_composition()` (section `templateLock: contentOnly` + `lock`) : titres, textes et boutons se modifient,
la liste reste automatique. Le bandeau de l'accueil est lui aussi dans `bcs/accueil-contenu`.
Un modèle propre à une page porte son **ID** (`page-5.html`, pas `page-formation.html`) : les slugs changent
à la mise en ligne, les IDs jamais. L'éditeur, qui cherche le modèle par l'identifiant de la page, le retrouve par son ID
(`bcs_modele_page_par_id()`). Le bandeau des pages intérieures (`bcs/page-bandeau`) ne contient aucun
texte figé : rubrique, titre et extrait de la page, par liaisons de blocs (`bcs/rubrique`, `bcs/chapeau`).
Exceptions : les pages faites de zones automatiques (résultats, agenda) ont un bandeau fixe à elles
(`bcs/resultats-archive`, `bcs/agenda-bandeau`).

Les informations inconnues restent marquées **[À CONFIRMER]** dans le contenu.
Les données des maquettes sont en partie fictives : le contenu réel vient de l'export du site (`tools/export`).

## Polices

- Polices **hébergées localement** dans `themes/bcs/assets/fonts` (RGPD : **aucun appel à Google Fonts**,
  ni à aucun autre CDN).
- Déclarées dans `theme.json` (`settings.typography.fontFamilies[].fontFace`, `src` en `file:./assets/fonts/...`),
  au format WOFF2, avec `font-display: swap`. Ainsi WordPress les précharge dans l'éditeur et le site,
  et elles restent compatibles avec la bibliothèque de polices de WordPress.

## Facebook

- Le bloc Facebook (Page Plugin) n'est chargé **qu'après consentement** de l'internaute.
- Il est **toujours** accompagné d'un bouton « Suivre le club sur Facebook », qui reste seul si les cookies
  sont refusés ou si le fil ne se charge pas.
- Même règle pour la carte **Google Maps** (page Contact), avec le lien « Ouvrir le plan dans Google Maps »,
  et pour les **vidéos YouTube** (lecteur youtube-nocookie.com), avec le lien « Voir sur YouTube » : après accord,
  la vignette de la vidéo, et le lecteur ne se charge qu'au clic.
  L'accord est demandé au clic, service par service, par le module `assets/js/consentement.js`
  (blocs de classe `bcs-facebook` ou `bcs-carte-google`, cartes `bcs-video`), et se modifie dans la page Politique de cookies.
- Le club ajoute une vidéo avec le bloc natif **YouTube** (Intégration) : le thème remplace son rendu par une carte
  (`bcs_carte_youtube()`), et le serveur ne demande jamais rien à YouTube (`bcs_inscrire_youtube()`). La section
  « Le billard en vidéo » (`bcs/videos`, `assets/js/carrousel.js`) s'insère sur n'importe quelle page ; par défaut
  en bas de Formation. Le composant carrousel est le même partout : **sur ordinateur, flèches et points** (flèches de
  part et d'autre des cartes, désactivées au bout de la rangée) ; **sur mobile, points seulement**. Une vidéo : composition `bcs/video`.

## Extension bcs-core

- Le type de contenu Résultat (`bcs_resultat`) et ses taxonomies (discipline, niveau, équipe, saison) vivent
  dans `plugins/bcs-core`, **jamais dans le thème** : le contenu doit survivre à un changement de thème.
- Les filtres de l'archive des résultats forment un **petit formulaire sans JavaScript** (quatre listes déroulantes :
  saison, type, discipline, équipe, et un bouton « Afficher »), qui envoie les paramètres des taxonomies
  (`/resultats/?bcs_saison=2026-2027&bcs_discipline=libre`). Le thème remplace les listes par les siennes
  (module `assets/js/liste.js`, listes `select[data-bcs-liste]`) ; sur mobile, une barre « Filtrer » collée en bas
  de l'écran (`position: sticky` à la fin de la liste : visible seulement tant que la liste est à l'écran) ouvre le
  formulaire depuis le bas de l'écran (attribut `popover`, sans JavaScript), qu'on referme aussi en le tirant vers
  le bas (module `assets/js/feuille.js`, comme la fenêtre d'abonnement). Les filtres de l'agenda font de même.
  Tout autre filtre ou panneau mobile du site suit ce modèle (`bcs_core_barre_filtre()`, classe `bcs-panneau`).
- L'archive des résultats montre **une saison à la fois** (la saison en cours par défaut, `bcs_core_saison_affichee()`),
  avec des liens vers la saison précédente et la suivante : pas de pagination. Ailleurs, la pagination dit
  « Précédent » et « Suivant ».
- L'agenda se lit **par saison entière**, comme les résultats : du 1er septembre au 31 août, rangé par mois, l'intertitre
  du mois en cours en ancre `#mois-en-cours` (la page s'y ouvre). Autre saison : `/agenda/?saison=2025-2026`, par la
  liste « Saison » des filtres ou les liens du bas (`bcs_core_nav_saisons()`) ; en haut, seulement « Revenir à la
  saison en cours ». Pas de liens croisés agenda / résultats : une ligne qui a un résultat ou un compte rendu y mène
  en entier, avec son étiquette de genre (jamais de lien « Voir le résultat »). Les saisons passées ont des dates
  **reconstituées** (`wp bcs agenda reconstituer`, meta `bcs_reconstituee`) : une par résultat ou compte rendu, pour
  que l'administration de l'agenda les montre ; sur le site, elles s'affichent comme leur résultat ou compte rendu
  (`bcs_core_entrees_agenda()`), qui reste la source. L'import de la page 140 part du début de la saison (1er septembre).
- Les filtres (agenda, résultats) ne s'appliquent qu'au bouton « Afficher » : cases à choix (radios en
  pastilles `bcs-filtre`), jamais de rechargement au clic. Les archives des comptes rendus sont une **galerie de cartes
  paginée** (`bcs/animations-contenu`, page 7188) ; celles des résultats, c'est la page Résultats elle-même, saison par
  saison (la page Archives des compétitions, 7193, qui faisait doublon, est retirée). Les anciennes pages de saison
  sont retirées et redirigées vers elles.
- Les membres s'abonnent à l'agenda par un **flux iCalendar** servi par BCS Core (`includes/flux-agenda.php`) :
  `/agenda.ics` (`/?bcs_flux=agenda` en permaliens simples), dates depuis le 1er septembre de la saison en cours,
  heures du club en UTC, sinon journée entière. Chacun choisit ses dates (`bcs_core_choix_flux()`) : la vie du club
  toujours ; `formation=inities,stages` (groupes de `bcs_core_groupes_formation()` et stages : l'évènement ne garde que
  l'horaire de ses groupes), `equipes=d1,pierre-lescaut` (équipe ou famille), `disciplines=libre-r4,5-quilles`
  (catégorie discipline-niveau ou discipline entière) ; « aucune » : rien ; absent : tout, à venir compris.
  Les équipes et catégories proposées sont celles que le club joue : agenda de la saison et résultats de cette saison
  et de la précédente (`bcs_core_competitions_connues()`).
  On pousse l'abonnement : bouton « S'abonner à l'agenda » (bloc `bcs/agenda-abonnement`) **partout où l'agenda
  s'affiche** (bandeau de la page Agenda, à côté de « Voir tout le calendrier » dans les zones agenda), qui ouvre une
  fenêtre `popover` (sans JavaScript : l'agenda complet ; avec `assets/abonnement.js` : les choix, en **listes à cocher**,
  composant `bcs-choix-multiple` du design system, module `assets/js/choix-multiple.js`). Une fenêtre ouverte bloque
  le défilement de la page. Aucun service tiers.
- Ce qui n'est pas renseigné ne s'affiche pas : un bloc sans contenu (prochaine date inconnue, petit mot vide…)
  disparaît, sans état « en attente » ni message de remplacement sur le site. L'administration, elle, signale ce qui
  manque (tableau de bord). Seule exception : une **feuille de match pas encore déposée** garde sa carte, avec
  « La feuille de match n'a pas encore été déposée sur le site » et le lien vers les feuilles de la Ligue de
  Normandie (`bcs_core_lien_feuilles_ligue()`).
- Les anciennes pages de résultats sont lues en entier : joueurs du club, poule, place, bilan, titre ou qualification,
  vainqueur de la poule (`bcs_core_analyser_classement()`) ; seul le récit reste dans « Le mot du club ».
  Un prénom seul désigne le joueur du club nommé en entier sur la page, sinon le seul joueur du club qui le porte ;
  « Bruno », c'est Bruno Pierrel (`bcs_core_prenoms_usuels()`). Plusieurs poules : un tableau de joueurs par poule.
  Sur la fiche, le vainqueur d'une poule n'est pas écrit (la feuille le montre).
- Titre standard d'une compétition, le même partout : mode de jeu, catégorie, phase (« Libre R4 – Tour 2 »,
  « PL D1 – Journée 3 », PL pour Pierre Lescaut). Il est proposé, et reste modifiable à la main. Les archives de taxonomies
  (`/resultats/discipline/libre/`) restent disponibles et utilisent le même modèle.
- Migration des anciennes pages (phase 3) : `wp bcs resultats migrer`, `wp bcs comptes-rendus migrer`,
  `wp bcs agenda importer`, `wp bcs comptes-rendus titres` (galettes et AG au titre standard), toujours avec `--dry-run` d'abord et `--annuler` possible ; mêmes IDs, état d'origine
  gardé dans `bcs_origine` (détail dans `docs/analyse-resultats.md`, section 14). Le blueprint les lance.
- Une page qui fait doublon n'est jamais gardée : elle est **retirée** (dépubliée) et BCS Core redirige (301) ses
  anciennes adresses vers sa remplaçante (`bcs_core_redirections()`, même liste que la clé `retirer` de
  `tools/export/adresses.json`). Toute page, même non maquettée, s'affiche dans le style du site
  (modèles `page`, `single`, `archive`, `search`, `404` du thème enfant).

## Administration simplifiée

- Tout compte connecté qui n'est pas administrateur (`manage_options`) a l'administration simplifiée de BCS Core
  (`plugins/bcs-core/includes/simplification.php`, tableau de bord dans `tableau-de-bord.php`) ; les administrateurs
  gardent tout. On masque, on ne supprime pas.
- Toute composition ÉDITABLE de page pose `"templateLock":"contentOnly"` sur ses sections de premier niveau.
  Une liste qui doit s'allonger (fiches techniques) : conteneur `templateLock: false` avec `allowedBlocks`, chaque
  élément en `contentOnly` et nommé (`metadata.name`), plus une composition insérable pour un élément.
- **Infos du club** (adresse, horaires, téléphone, e-mail, Facebook, Instagram) : écrites une seule fois dans
  l'écran « Infos du club » de BCS Core (`includes/infos.php`, option `bcs_infos`), lues par le thème
  (`bcs_infos()`, `bcs_info()`, valeurs par défaut sans l'extension) et affichées par la liaison de blocs
  `bcs/infos` (`{"cle":"telephone_lien"}`…). Jamais une de ces infos écrite en dur dans une composition.
  Horaires : jours, ouverture, fermeture et autres moments (`creneaux`) ; les textes affichés en découlent
  (`horaires`, `horaires_jours`, `horaires_courts`, `horaires_autres`), rien n'est saisi deux fois.
- Une nouvelle page structurelle s'ajoute à `bcs_core_noms_pages_du_site()` (liste « Pages du site », protégée
  contre la corbeille et les changements d'adresse).
- Les pages s'ouvrent en entier dans l'éditeur (mode `template-locked`, réglé par le thème) : tout ce qui s'affiche
  dans le bandeau ou un modèle doit donc aussi s'afficher juste dans l'éditeur (liaisons de blocs déclarées des deux
  côtés, `assets/js/liaisons-editeur.js`).
- Les **comptes rendus** se remplissent dans un formulaire (`includes/formulaire-compte-rendu.php`) : titre, date,
  mise en page, photo de la carte, puis texte et photos de chaque partie de la composition `bcs/compte-rendu-…`,
  et des **parties ajoutées** (intertitre, texte, photos), placées après une partie de la mise en page. Le texte garde
  liens, gras, italique ; une photo est un média ou l'adresse d'une image de l'ancien site. Titre automatique des
  évènements annuels : « Galette des rois 2027 » (`bcs_core_evenements_annuels()`). Le contenu en blocs
  est écrit par le formulaire ; « Modifier la page dans l'éditeur » reste possible, et un compte rendu changé dans
  l'éditeur s'ouvre ensuite dans l'éditeur (`bcs_cr_empreinte`). Les comptes rendus migrés passent au formulaire par
  `wp bcs comptes-rendus formulaire` (réversible) ; ceux qui n'y entrent pas (tableau, vidéo) restent dans l'éditeur.
- Liste de l'agenda (administration, la plus utilisée) : boutons « Modifier le … », « Voir », « Supprimer le … » ;
  l'état (Publié, Brouillon…, À faire) dans sa colonne « État ». Filtres Genre, Lieu, État, Mois et Année
  (`includes/liste-agenda.php`, à la place de la liste des mois de WordPress), tri sur toutes les colonnes, listes
  au style du site (`assets/listes.js`). Une date d'équipe « Réception au club » a pour lieu « Au club ».
- Saisie rapide (formulaires Résultat et Agenda) : une ligne de joueur vide s'ajoute dès qu'un joueur est nommé,
  la poule passe au joueur suivant, « B » s'écrit « Poule B » (`bcs_core_libelle_poule()`), chaque poule ou match
  crée sa ligne de feuille. Objectifs mesurés en phase 5 (`docs/analyse-resultats.md`, section 17) : à garder.
- Guide du président : `docs/guide-contribution.md` ; reprise des accès, installation et migration :
  `docs/mise-en-production.md`. Le code s'installe par deux ZIP téléversés dans WordPress (`tools/paquets.sh`).
- L'aperçu « président » (`playground/apercu-president.json`, généré par `set-branch.mjs`, jamais modifié à la main, rapide)
  ouvre l'administration simplifiée avec le compte de test `president-test` (rôle Éditeur).

## Compatibilité WordPress

- Compatibilité **WordPress 7.1** et **PHP 8.1** minimum (en-têtes `Requires at least: 7.1` et `Requires PHP: 8.1`),
  mais le code vise **la dernière version** de WordPress et de PHP : le club prévoit de mettre à jour la production
  (failles de sécurité corrigées). L'aperçu tourne donc sur la dernière version de WordPress, et on n'utilise
  aucune fonction dépréciée.
- Les anciennes URLs `?page_id=` doivent continuer à fonctionner : les IDs des pages existantes sont conservés,
  aucune page n'est recréée. Les pages structurelles reçoivent des adresses claires (permaliens « Nom de l'article »),
  selon une règle unique : libellé du menu, sinon libellé du bouton qui y mène, sous-pages sous leur rubrique,
  ancres pour les parties de page. La liste fait foi dans `tools/export/adresses.json`,
  la règle est détaillée dans `docs/adresses-des-pages.md`. Tout lien du thème suit ces adresses,
  en partant de l'ID de la page (`bcs_url( 'contact' )`, liste dans `bcs_pages()` de `functions.php`).
- Préfixes obligatoires, pour ne jamais entrer en collision avec WordPress, le parent ou une extension :
  fonctions et hooks PHP `bcs_`, patterns `bcs/`, styles de blocs `bcs-` (le nom devient la classe
  `is-style-bcs-...`), classes CSS `bcs-`,
  domaines de traduction `bcs` (thème) et `bcs-core` (extension).
- PHP propre : `defined( 'ABSPATH' ) || exit;` en tête des fichiers, sorties échappées (`esc_html`, `esc_attr`,
  `esc_url`, `wp_kses_post`), textes traduisibles (`__()`, `esc_html__()`), aucune requête SQL directe.
- Le thème ne dépend d'aucune extension : si Contact Form 7 ou une autre extension est absente,
  la page s'affiche quand même (zone vide ou message de repli, jamais d'erreur).
- **Couleurs :** le contenu existant utilise déjà des classes de couleurs, de dégradés et de tailles de WordPress
  (`has-vivid-red-color`, `has-very-dark-gray-color`, `has-large-font-size`...). Elles doivent continuer à
  s'afficher : on ne supprime pas les préréglages par défaut de WordPress tant que le contenu s'en sert.
  La palette du thème reprend aussi les identifiants de Twenty Twenty-Five (`base`, `contrast`, `accent-1`...),
  pour que les patterns et styles hérités du parent restent cohérents.
- **Animations :** CSS d'abord (transitions, `@keyframes`, animations au défilement derrière `@supports`).
  JavaScript seulement si indispensable : petit module natif chargé avec `wp_enqueue_script_module`
  ou l'API Interactivity de WordPress, jamais de bibliothèque. Amélioration progressive : tout le contenu
  est visible et utilisable sans JavaScript.
- **Mouvement réduit :** toutes les animations sont coupées avec `@media (prefers-reduced-motion: reduce)`.

## Accessibilité et langue

- Accessibilité **WCAG AA** : contrastes, tailles de texte généreuses, cibles tactiles d'au moins 44 px,
  focus visible, navigation au clavier, textes alternatifs. Le public est souvent senior.
- Tous les textes du site sont **en français**.

## Site de production (constaté le 9 décembre 2026)

- WordPress 7.1.5, PHP 8.4, Apache chez OVH.
- Thème actuel : **Twenty Seventeen** (thème classique). Le passage à un thème à blocs fait perdre les menus
  classiques (à importer dans le bloc Navigation), les widgets et les réglages de l'outil de personnalisation.
- Contenu déjà rédigé avec l'éditeur de blocs (colonnes, groupes, boutons, images, fichiers...).
- Extensions repérées : Contact Form 7, FooGallery, Wordfence.
- Permaliens en mode « simple » : le contenu contient près de 1 000 liens internes en `?page_id=N`,
  certains sur l'ancienne adresse technique `billardcf.cluster010.ovh.net`. D'où l'importance de garder les IDs.
- Contenu (export du 9 décembre 2026) : 684 pages, dont environ 520 pages de résultats et 90 pages de vie du club,
  20 anciens articles (2011-2015), 2 189 médias. L'agenda (page 140) est une page rédigée à la main :
  il est remplacé par les dates de l'agenda de BCS Core (`bcs_agenda`, bloc `bcs/agenda`), et le texte de la page
  ne s'affiche plus que si l'extension est absente (classe `bcs-repli-agenda`).

## Aperçu

- L'aperçu se fait **uniquement** dans WordPress Playground, à partir de `playground/blueprint.json`,
  qui doit **toujours rester fonctionnel** sur la branche de travail.
- Lien d'aperçu :
  `https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/<branche>/playground/blueprint.json`
- Le blueprint référence la branche de travail en trois endroits (thème, extension, `content.xml`) :
  sur une nouvelle branche, lancer `node tools/playground/set-branch.mjs`, qui met aussi à jour le lien du README.
- Le même script génère `playground/apercu-visiteur.json` (sans connexion, jamais modifié à la main) :
  c'est le **lien à partager** au club, avec `&mode=seamless&storage=temp` (liens dans le README).
  Le relancer après toute modification de `playground/blueprint.json`.
- Les aperçus à partager (visiteur, président) sont **rapides** (une vingtaine de secondes) : ils installent le code
  de la branche, puis restaurent `playground/instantane.zip` (base de données et médias du site complet, déjà migré)
  au lieu de refaire l'import et les migrations. L'instantané se fabrique depuis le dépôt local avec
  `node tools/playground/instantane.mjs` (le blueprint complet, quelques minutes) : **le relancer avant chaque commit**
  qui change le contenu des pages ou des données (compositions `patterns/`, blueprint, migrations ou réglages de BCS Core,
  `content.xml`, photos), sinon les aperçus partagés montrent l'ancien contenu. Le CSS, le JavaScript, les modèles
  et le PHP d'affichage viennent de la branche : pas besoin de refaire l'instantané pour eux.
  `playground/blueprint.json` reste l'aperçu complet (administrateur) et la référence.
- Avant chaque push qui touche au blueprint, au thème ou à l'extension, valider `playground/blueprint.json`
  contre le schéma officiel (`https://playground.wordpress.net/blueprint-schema.json`), puis le faire tourner
  après le push avec le CLI de Playground, hors du dépôt :
  `NODE_USE_ENV_PROXY=1 npx @wp-playground/cli server --php=8.4 --blueprint=<blueprint téléchargé> --login`,
  et vérifier l'accueil, les IDs des pages et les redirections `?page_id=`.
  (Dans le cloud, l'environnement doit autoriser `downloads.w.org`.)
- Les images du contenu restent sur leurs URLs d'origine (`www.billard-club-sottevillais.com/wp-content/uploads/...`) :
  on ne télécharge ni ne committe aucune image du site.
  Exception : les photos **fournies par le club** pour l'aperçu vont dans `playground/medias/` (jamais dans le thème) ;
  le blueprint les ajoute à la médiathèque, et les compositions les retrouvent par leur nom (`bcs_photo_url()`).
  L'aperçu ne contient **aucun contenu fictif** : résultats, dates d'agenda et comptes rendus viennent tous de la
  migration des anciennes pages (seule la page Design system montre des données d'exemple).
- Les données brutes de l'export (`tools/export/data/`) ne sont jamais committées.

## Méthode

Travail par phases. À la fin de chaque phase : commit, push, résumé, lien d'aperçu à jour, puis attendre
la validation avant de continuer.
