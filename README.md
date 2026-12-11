# Site du Billard Club Sottevillais

Refonte du site https://www.billard-club-sottevillais.com/.

Le livrable est un **thème enfant de Twenty Twenty-Five** et une **petite extension**, à installer sur le
WordPress existant. Le contenu actuel du site reste en place. Les règles du projet sont dans [CLAUDE.md](CLAUDE.md).

## Structure du dépôt

```
docs/                Documentation : adresses des pages, analyse des résultats, guide de contribution (président),
                     mise en production (reprise des accès OVH et WordPress, installation, migration, coût)
design/              Maquettes qui font foi : PNG, sources HTML, logo (voir design/README.md)
themes/bcs/          Thème enfant de Twenty Twenty-Five (thème à blocs)
  style.css          En-tête du thème et CSS complémentaire (survols, focus, pastilles, mouvement réduit)
  theme.json         Réglages visuels : couleurs, polices, tailles, espacements, styles des blocs
  styles/            Styles de blocs (Carte, Surtitre, Étiquette, Grand chiffre, Lien de carte, Bandeau d'infos,
                     Blanc, Chiffres à droite) et de sections (fonds)
  templates/         Modèles : accueil (front-page.html), pages (page.html), Formation (page-5.html),
                     Compétitions (page-43.html), Vie du club (page-35.html) : IDs des pages, qui ne changent jamais
  parts/             Parties de modèle : en-tête, pied de page, partenaires
  patterns/          Compositions de blocs : en-tête, pied de page, bandeau de page, accueil, contenus des pages
                     (jouer, formation, compétitions, club, vie, contact, plan du site), agendas, partenaires,
                     page 404, articles, archives et recherche, Design system
  assets/            Police Manrope (WOFF2, licence OFL) et logo du club
  functions.php      Chargement des styles, adresses des pages (par ID), menu, derniers résultats,
                     rubrique et chapeau du bandeau de page, formulaire de repli
plugins/bcs-core/    Extension : redirection des pages retirées (doublons) ; type de contenu Résultat (à venir)
playground/          Aperçu WordPress Playground
  content.xml        Contenu importé dans l'aperçu (généré, ne pas modifier à la main)
  blueprint.json     Recette de l'aperçu (version de PHP et de WordPress, installations, réglages)
  medias/            Photos et logos fournis par le club pour l'aperçu (ajoutés à la médiathèque de l'aperçu)
tools/playground/    set-branch.mjs : fait pointer le blueprint vers une branche
tools/paquets.sh     Fabrique bcs.zip et bcs-core.zip, à téléverser dans WordPress (mise en production)
tools/export/        Récupération du contenu du site actuel
  export.mjs         Lit l'API REST publique du site, écrit le JSON brut dans data/ (non committé)
  to-wxr.mjs         Construit playground/content.xml à partir de data/
  adresses.json      Nouvelles adresses (slugs) des pages structurelles
```

Aucune étape de build : les fichiers du dépôt sont ceux qu'on installe.

## Ouvrir l'aperçu

L'aperçu s'ouvre dans le navigateur avec WordPress Playground, sans rien installer. Le lien charge
le blueprint `playground/blueprint.json` d'une branche du dépôt :

```
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/<branche>/playground/blueprint.json
```

**Aperçu de la branche de travail actuelle** (connexion automatique à l'administration) :

<!-- apercu -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/blueprint.json
<!-- /apercu -->

**Lien à partager** (président, bureau, membres du club) : le même site vu comme un internaute, sans connexion,
sans barre d'administration ni bouton « Modifier », en plein écran sans l'interface de Playground.
Rien ne peut être modifié : chaque personne reçoit sa propre copie temporaire, effacée à la fermeture de l'onglet.

<!-- apercu-visiteur -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/apercu-visiteur.json&mode=seamless&storage=temp
<!-- /apercu-visiteur -->

**Administration du président** : le même site, connecté avec le compte de test `president-test`
(mot de passe `president-test`, rôle Éditeur), pour voir l'administration simplifiée que le bureau utilisera
(tableau de bord « Que voulez-vous faire ? », menu réduit, pages verrouillées).

<!-- apercu-president -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/apercu-president.json
<!-- /apercu-president -->

Le blueprint installe Twenty Twenty-Five, le thème BCS et l'extension BCS Core depuis ce dépôt, ICS Calendar
et Contact Form 7 depuis wordpress.org (avec un formulaire de contact sous le même ID que sur le site, 12353), importe `playground/content.xml`, passe le site en français, règle les permaliens sur
« Nom de l'article » et la page d'accueil statique. L'aperçu repart de zéro à chaque ouverture du lien :
rien n'est enregistré. Il faut 1 à 2 minutes pour le premier chargement.

Le **design system** (couleurs, polices, boutons, cartes, tableaux, pastilles) se voit sur la page
`/design-system/` de l'aperçu : dans Playground, taper `/design-system/` dans la barre d'adresse de WordPress.
Cette page n'existe que dans l'aperçu.

**Si l'aperçu plante** (« WordPress bridge did not start » ou « Could not download required files ») :
le navigateur n'arrive pas à installer ou à joindre Playground. Essayer d'abord dans une fenêtre de
navigation privée. Si ça marche, une extension du navigateur ou d'anciennes données de Playground bloquent :
désactiver les extensions une à une, ou supprimer les données des sites `playground.wordpress.net` et
`wpsandbox.wordpress.net` (Paramètres > Confidentialité > Données des sites). Sinon, vérifier qu'un
antivirus ou un réseau filtrant (entreprise, VPN) ne bloque pas `playground.wordpress.net`,
`wpsandbox.wordpress.net` et `wordpress-playground-cors-proxy.net`.
**Le lien d'aperçu ne change jamais** : il suit toujours le dernier état de la branche. Mais GitHub et le
navigateur gardent le blueprint en mémoire 5 minutes : juste après un push, un simple rafraîchissement peut
remontrer l'ancienne version. Pour forcer la dernière version, ajouter n'importe quel numéro après
`blueprint.json`, en le changeant à chaque fois : `.../playground/blueprint.json?v=2`, puis `?v=3`, etc.

Le blueprint pointe vers une branche précise du dépôt. Sur une nouvelle branche, le mettre à jour avec :

```bash
node tools/playground/set-branch.mjs
```

## Mettre à jour le contenu de l'aperçu

Avec Node 22 ou plus, sans dépendance :

```bash
node tools/export/export.mjs
```

```bash
node tools/export/to-wxr.mjs
```

Derrière un proxy (par exemple dans une session Claude Code dans le cloud), lancer l'export avec
`NODE_USE_ENV_PROXY=1`. `content.xml` reprend **toutes les pages publiées du site** (résultats, comptes rendus,
archives, fiches techniques...), avec leurs IDs d'origine, plus la page Design system (ID 90001, propre à l'aperçu).
Dans l'aperçu, la page d'accueil et les pages des rubriques (Jouer au BCS, Formation, Compétitions, Le club,
Vie du club, Contact) reçoivent la composition de contenu du thème à la place de leur ancien contenu, ainsi que
le titre et l'extrait des maquettes (liste `PREVIEW_CONTENT` de `to-wxr.mjs` ; voir ci-dessous pour la production).
Les pages et articles retirés (doublons, anciens articles : voir `docs/adresses-des-pages.md`) ne sont pas
importés : leurs liens mènent à la page qui les remplace.
Les images restent sur le site actuel : aucune n'est téléchargée.
Le blueprint lance ensuite la migration de la phase 3 (`wp bcs resultats migrer`, `wp bcs comptes-rendus migrer`,
`wp bcs agenda importer`) : l'aperçu montre donc les anciennes pages de résultats devenues des fiches Résultat,
les comptes rendus devenus des articles et les dates de la saison de l'agenda (page 140) importées, avec les
mêmes IDs. L'agenda montre toute la saison, de septembre à août, et s'ouvre sur le mois en cours ; une date qui a
un résultat ou un compte rendu y mène d'un clic. L'agenda d'une saison passée (`/agenda/?saison=2025-2026`, liste
« Saison » des filtres) se lit directement dans les résultats et les comptes rendus publiés : aucune date n'est
recopiée.
L'aperçu ne contient aucun résultat, aucune date ni aucun compte rendu fictif : tout vient des anciennes pages.
Comme en production, où la composition s'insère sous forme de blocs, le blueprint remplace ensuite, dans ces
pages, le renvoi à la composition (`<!-- wp:pattern … /-->`) par ses blocs : l'éditeur montre alors la page
telle que le club la modifiera, avec ses sections verrouillées.

## Créer le Google Agenda du club

Les zones « Agenda » de l'accueil et des rubriques attendent un Google Agenda public, lu par l'extension
ICS Calendar. Pour le créer (une fois, avec le compte Google du club) :

1. Sur [calendar.google.com](https://calendar.google.com), menu « Autres agendas » > « + » > **Créer un agenda** :
   nom « Billard Club Sottevillais », fuseau horaire « Heure d'Europe centrale - Paris ».
2. Dans les paramètres de cet agenda, « Autorisations d'accès aux événements » : cocher
   **Rendre disponible publiquement** et choisir « Afficher tous les détails des événements ».
3. Toujours dans les paramètres, rubrique « Intégrer l'agenda » : copier l'**adresse publique au format iCal**
   (elle se termine par `basic.ics`) et la transmettre pour le branchement sur le site.
4. Saisir les rendez-vous comme des événements : un titre court (« Formation débutants », « D1 à La Saussaye »),
   le lieu, et les détails dans la description (joueurs convoqués, horaires). Les séances qui reviennent chaque
   semaine se créent une fois, avec « Se répète ».

Plusieurs membres du bureau peuvent le tenir à jour : « Partager avec des personnes spécifiques » >
« Apporter des modifications aux événements ». Une fois l'agenda branché, la page Agenda (140), tenue à la main
aujourd'hui, pourra afficher l'agenda complet.

## Installation sur le site de production (plus tard)

Avant tout : reprise des accès OVH et WordPress, comptes du président et des contributeurs, sauvegarde
(`docs/mise-en-production.md`, sections 1 à 4).

1. Vérifier que le thème **Twenty Twenty-Five** est installé (il n'a pas besoin d'être activé).
2. Fabriquer les deux ZIP (`tools/paquets.sh`), puis les téléverser : Extensions > Ajouter une extension >
   Téléverser (`bcs-core.zip`), Apparence > Thèmes > Ajouter un thème > Téléverser (`bcs.zip`).
   Ou, par FTP : `themes/bcs` dans `wp-content/themes/`, `plugins/bcs-core` dans `wp-content/plugins/`.
3. Activer l'extension **BCS Core**, puis le thème **BCS**.
4. **Page d'accueil** : le modèle du thème n'affiche que l'en-tête, les partenaires et le pied de page. Le reste
   (bandeau, infos pratiques, prochaines dates, derniers résultats, actualités) vient du contenu de la page
   « accueil » (ID 12321), à remplacer une fois : Pages > accueil > tout sélectionner et supprimer l'ancien
   contenu > ajouter la composition **« Accueil : contenu de la page »** (catégorie Billard Club Sottevillais).
   Ainsi le club modifie lui-même le bandeau (photo, titre, texte, boutons) et les titres des zones automatiques ;
   les listes (agenda, résultats) restent automatiques et verrouillées. **À faire juste après l'activation du
   thème** : jusque-là, l'accueil montre l'ancien contenu, sans bandeau ni agenda.
5. **Pages des rubriques** : même opération pour chaque page, avec sa composition :

   Les pages Formation, Compétitions et Vie du club ont, comme l'accueil, leurs zones automatiques (prochaines
   dates, derniers résultats, temps forts, actualités) dans leur composition : sans elle, ces zones n'apparaissent
   pas. Les insérer juste après l'activation du thème.

   | Page (ID) | Composition à insérer | Titre (grand titre du bandeau) |
   | --- | --- | --- |
   | Les tarifs (3510) | Jouer au BCS : contenu de la page | Tarifs, adhésion et horaires |
   | La formation au BCS (5) | Formation : contenu de la page | Apprendre et progresser, à tout âge |
   | Compétitions (43) | Compétitions : contenu de la page | Toute la saison, date par date |
   | Le BCS (75) | Le club : contenu de la page | Une association, des bénévoles, une passion |
   | Vie du club (35) | Vie du club : contenu de la page | Au-delà du tapis, la convivialité |
   | Contact (520) | Contact : contenu de la page | Passez nous voir |
   | Plan du Site (142) | Plan du site : contenu de la page | Plan du site |
   | Pages techniques (39) | Formation : fiches techniques | Fiches techniques |
   | Les 5 Quilles (213) | Fiches techniques : les 5 quilles | Les 5 quilles |
   | Les 3 Bandes (215) | Fiches techniques : les 3 bandes | Les 3 bandes |
   | La page de Jean Noel (219) | Fiches techniques : La page de Jean-Noël Mary | La page de Jean-Noël Mary |
   | La page de Jean Sancho (222) | Fiches techniques : La page de Jean Sancho | La page de Jean Sancho |
   | Informations sportives (14934) | Compétitions : calendriers | Calendriers et classements |
   | L'histoire du club (188) | Le club : histoire du club | L'histoire du club |
   | L'histoire du billard (195) | Le club : histoire du billard | L'histoire du billard |

   Le **bandeau** de chaque page se remplit seul : le surtitre est la rubrique de la page (ou de sa page
   parente), le grand titre est le titre de la page, le chapeau est son **extrait** (réglages de la page >
   Extrait ; sans extrait, pas de chapeau). Textes des extraits : `PREVIEW_CONTENT` dans `tools/export/to-wxr.mjs`.
   **Formation** : avant d'insérer la composition, téléverser la photo d'Hervé Famchon dans la médiathèque
   sous le nom `herve-famchon.jpg` (fichier dans `playground/medias/`) : la composition la reprend toute seule.
   Sans elle, un emplacement « Photo à fournir » s'affiche, à remplacer dans l'éditeur.
   **Compétitions** : de même, les photos d'équipe se téléversent sous les noms `equipe-d1.jpg`, `equipe-d4.jpg`
   et `equipe-d6.jpg` avant d'insérer la composition. Les joueurs de chaque équipe sont à revoir chaque saison.
   **Calendriers** (14934) : à chaque saison, remplacer dans l'éditeur le lien du calendrier de la Ligue, la date
   de sa version et les trois captures du championnat Pierre Lescaut.
   **Fiches techniques** (213, 215, 219, 222) : les fiches reprennent les PDF et les schémas déjà en ligne. Pour en
   ajouter une, cliquer sur une fiche, puis sur « Fiche » en bas de l'éditeur, « ⋮ » et « Dupliquer », et changer
   le schéma, le titre et le lien de la copie (ou insérer la composition « Une fiche technique » dans la liste).
   Deux liens faux de l'ancien site sont corrigés (5 quilles : fiches 3 et 13 inversées ; Jean-Noël Mary :
   fiche n° 3 jamais proposée, n° 4 en double).
   La page Contact affiche le formulaire Contact Form 7 existant (ID 12353). Dans Contact > Formulaires,
   remplacer son contenu par celui de l'aperçu (étape « Formulaire de contact » de `playground/blueprint.json`) :
   Nom, E-mail, Objet, Message, astérisque `<span class="bcs-requis" aria-hidden="true">*</span>` après chaque
   libellé obligatoire et légende `<p class="bcs-obligatoire" aria-hidden="true">* obligatoire</p>` avant le bouton.
   La liste « objet » porte l'option `default:get` et les choix Essai, Inscription, Formation,
   Proposer une fiche technique, Partenariat, Autre : chaque bouton du site ouvre le formulaire avec le bon objet
   (`bcs_url_contact()`, par exemple `/contact/?objet=Formation#formulaire`).
   Les messages d'erreur et de confirmation sont fournis par le thème, en français (`bcs_messages_formulaire()`) :
   ceux réglés dans l'onglet Messages de l'extension ne s'affichent plus. Tous les boutons qui mènent au contact
   ouvrent directement le formulaire (ancre `#formulaire`). Sans l'extension, un message invite à appeler le club.
6. **Partenaires** : téléverser dans la médiathèque les logos de `playground/medias/`, sous leur nom
   (`logo-ffb.png`, `logo-ligue-normandie.png`, `logo-kozoom.png`) : le bandeau des partenaires et la page
   Le club les reprennent tout seuls, reliés aux sites officiels. Le bandeau se modifie dans Apparence > Éditeur >
   Compositions > Parties de modèle > Partenaires.
7. **Doublons et anciens articles** : passer en brouillon les pages retirées (3455, 181, 1681) et les
   20 anciens articles de blog (liste dans `docs/adresses-des-pages.md`) ; BCS Core redirige leurs anciennes
   adresses. Ranger la page Archives (127) sous Compétitions › Archives, avec l'identifiant `ancien-site`.
8. **Pages légales** : créer les pages « Mentions légales » (identifiant `mentions-legales`) et « Politique de
   cookies » (identifiant `politique-de-cookies`), y insérer les compositions du même nom, et reprendre leur
   extrait (liste `PREVIEW_PAGES` de `tools/export/to-wxr.mjs`).
   Le pied de page les relie automatiquement dès qu'elles existent. Numéros RNA (W763003962) et SIRET
   (400 379 525 00019) confirmés par le club.
9. **Cookies, Facebook et Google Maps** : à la première visite, une bannière propose « Tout refuser »,
   « Personnaliser » et « Tout accepter » (module `assets/js/consentement.js`). Le fil Facebook (page du club)
   et le plan Google Maps ne se chargent qu'après accord ; le choix est gardé six mois,
   et le lien « Gérer les cookies » du pied de page rouvre la bannière. Rien à régler, aucune extension de cookies
   à installer.
   **Infos du club** (menu « Infos du club », pour les éditeurs et les administrateurs) : adresse, horaires
   (jours, ouverture, fermeture et autres moments), téléphone, e-mail, pages Facebook et Instagram. Écrites une seule fois, elles s'affichent partout : pied de
   page, accueil, Jouer au BCS, Contact (et ses boutons d'itinéraire et d'appel), mentions légales, fil Facebook,
   plan Google Maps (option `bcs_infos`, liaison de blocs `bcs/infos` du thème). Sans l'extension, le thème
   affiche les infos actuelles du club. Un champ vidé ne s'affiche plus.
10. **Administration simplifiée** (rien à régler) : les comptes Éditeur, Auteur ou Contributeur (tout compte qui
    n'est pas administrateur) voient le tableau de bord « Que voulez-vous faire ? », un menu réduit (Tableau de
    bord, Résultats, Agenda, Comptes rendus, Pages du site, Infos du club, Médias, Contact, Profil) et la liste « Pages du site »
    (les pages du menu, dans son ordre). Les sections des pages insérées à l'étape 5 sont verrouillées : textes,
    images et lignes de tableaux se modifient, la mise en page non. Ces comptes ne peuvent ni mettre ces pages à
    la corbeille, ni changer leur adresse, leur page parente, leur état ou leur modèle. Les administrateurs gardent
    l'administration complète. Une page dont l'ancien contenu n'a pas été remplacé par sa composition reste
    modifiable sans verrou : il suffit d'insérer la composition pour le poser.
    Dans l'éditeur, chaque page s'ouvre en entier, comme sur le site (en-tête, bandeau, agenda, pied de page),
    et seul son contenu se modifie. Le texte sous le grand titre est l'« Extrait » de la page. Les titres et
    textes des zones automatiques se modifient comme le reste ; l'adresse, les horaires, le téléphone et l'e-mail
    s'affichent tels qu'écrits dans « Infos du club ».
11. **Migration des anciennes pages** (après une sauvegarde complète, et seulement une fois l'aperçu validé) :
    cinq commandes WP-CLI, dans l'ordre `wp bcs joueurs importer`, `wp bcs lieux importer`,
    `wp bcs resultats migrer`, `wp bcs comptes-rendus migrer`, `wp bcs agenda importer`. Chacune s'essaie d'abord
    avec `--dry-run` (rien n'est écrit ; `--rapport=fichier.csv` liste ce qui serait fait) et s'annule avec
    `--annuler` (mêmes IDs, état d'origine gardé dans `bcs_origine`).
    Marche à suivre complète (sauvegarde OVH, essai, lecture des rapports, vérifications, annulation) :
    **[`docs/mise-en-production.md`](docs/mise-en-production.md)**. Détail et chiffres : `docs/analyse-resultats.md`,
    section 14. Guide du président : [`docs/guide-contribution.md`](docs/guide-contribution.md).
