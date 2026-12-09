# Site du Billard Club Sottevillais

Refonte du site https://www.billard-club-sottevillais.com/.

Le livrable est un **thème enfant de Twenty Twenty-Five** et une **petite extension**, à installer sur le
WordPress existant. Le contenu actuel du site reste en place. Les règles du projet sont dans [CLAUDE.md](CLAUDE.md).

## Structure du dépôt

```
docs/                Documentation : adresses des pages (anciennes et nouvelles)
design/              Maquettes qui font foi : PNG, sources HTML, logo (voir design/README.md)
themes/bcs/          Thème enfant de Twenty Twenty-Five (thème à blocs)
  style.css          En-tête du thème et CSS complémentaire (survols, focus, pastilles, mouvement réduit)
  theme.json         Réglages visuels : couleurs, polices, tailles, espacements, styles des blocs
  styles/            Styles de blocs (Carte, Surtitre, Étiquette, Grand chiffre, Lien de carte, Bandeau d'infos,
                     Blanc, Chiffres à droite) et de sections (fonds)
  templates/         Modèle de la page d'accueil (front-page.html)
  parts/             Parties de modèle : en-tête, pied de page, partenaires
  patterns/          Compositions de blocs : en-tête, pied de page, accueil, partenaires, page Design system
  assets/            Police Manrope (WOFF2, licence OFL) et logo du club
  functions.php      Chargement des styles, adresses des pages (par ID), menu, derniers résultats
plugins/bcs-core/    Extension : type de contenu Résultat et ses taxonomies
playground/          Aperçu WordPress Playground
  content.xml        Contenu importé dans l'aperçu (généré, ne pas modifier à la main)
  blueprint.json     Recette de l'aperçu (version de PHP et de WordPress, installations, réglages)
tools/playground/    set-branch.mjs : fait pointer le blueprint vers une branche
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
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/quirky-feynman-9lw45w/playground/blueprint.json
<!-- /apercu -->

Le blueprint installe Twenty Twenty-Five, le thème BCS et l'extension BCS Core depuis ce dépôt, ICS Calendar
depuis wordpress.org, importe `playground/content.xml`, passe le site en français, règle les permaliens sur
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
`NODE_USE_ENV_PROXY=1`. `content.xml` reprend les pages structurelles et les 30 pages de résultats les plus
récentes, avec leurs IDs d'origine, plus la page Design system (ID 90001, propre à l'aperçu).
Dans l'aperçu, la page d'accueil (ID 12321) reçoit la composition « Accueil : contenu de la page » à la place
de son ancien contenu (voir ci-dessous pour la production).
Les images restent sur le site actuel : aucune n'est téléchargée.

## Installation sur le site de production (plus tard)

1. Vérifier que le thème **Twenty Twenty-Five** est installé (il n'a pas besoin d'être activé).
2. Envoyer le dossier `themes/bcs` dans `wp-content/themes/` et le dossier `plugins/bcs-core` dans `wp-content/plugins/`.
3. Activer l'extension **BCS Core**, puis le thème **BCS**.
4. **Page d'accueil** : le modèle du thème affiche le bandeau, l'agenda, les résultats, les actualités et les
   partenaires. Le reste vient du contenu de la page « accueil » (ID 12321), à remplacer une fois :
   Pages > accueil > tout sélectionner et supprimer l'ancien contenu > ajouter la composition
   **« Accueil : contenu de la page »** (catégorie Billard Club Sottevillais). Jusque-là, l'ancien contenu
   s'affiche entre le bandeau et l'agenda.
5. **Partenaires** : Apparence > Éditeur > Compositions > Parties de modèle > Partenaires (logos à fournir).
6. **À renseigner** : l'adresse de la page Facebook (filtre `bcs_facebook_url`), les pages « Mentions légales »
   (`/mentions-legales/`) et « Politique de cookies » (`/politique-de-cookies/`) : le pied de page les relie
   automatiquement dès qu'elles existent.
