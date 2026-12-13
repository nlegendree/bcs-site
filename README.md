# Site du Billard Club Sottevillais

Le nouveau site de [billard-club-sottevillais.com](https://www.billard-club-sottevillais.com/) : un thème WordPress
(**BCS**) et une petite extension (**BCS Core**), installés sur le site actuel.
Tout le contenu existant est gardé, et les anciennes adresses continuent de marcher.

## Voir l'aperçu

Les liens s'ouvrent dans le navigateur, sans rien installer. Les liens du club et du président s'ouvrent
en une vingtaine de secondes ; celui du webmestre reconstruit tout le site et prend plusieurs minutes.
Ils montrent toujours le dernier état du travail, et rien de ce qu'on y fait n'est enregistré.

**Pour le club** : le site comme un internaute le verra. C'est le lien à partager.

<!-- apercu-visiteur -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/apercu-visiteur.json&mode=seamless&storage=temp
<!-- /apercu-visiteur -->

**Pour le président** : l'administration simplifiée, avec le compte de test `president-test`
(mot de passe `president-test`).

<!-- apercu-president -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/apercu-president.json
<!-- /apercu-president -->

**Pour le webmestre** : l'administration complète.

<!-- apercu -->
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/claude/admin-contribution/playground/blueprint.json
<!-- /apercu -->

Le **design system** (couleurs, boutons, cartes, listes…) se voit à l'adresse `/design-system/` de l'aperçu.

### L'aperçu ne s'ouvre pas ?

- Essayez dans une **fenêtre de navigation privée**.
- Si ça marche là : désactivez les extensions du navigateur, ou effacez les données des sites
  `playground.wordpress.net` et `wpsandbox.wordpress.net`.
- Sinon : un antivirus, un VPN ou un réseau d'entreprise bloque peut-être `playground.wordpress.net`,
  `wpsandbox.wordpress.net` ou `wordpress-playground-cors-proxy.net`.
- Juste après une modification, l'ancienne version peut rester 5 minutes. Pour voir la dernière, ajoutez
  `?v=2` après `blueprint.json` dans le lien (puis `?v=3`, etc.).

## Ce que fait le site

- **Des pages que le bureau modifie lui-même** (textes, tarifs, photos), sans pouvoir casser la mise en page.
- **Les résultats** : les 520 anciennes pages deviennent des fiches (joueurs, poules, places, feuilles de match),
  lues une saison à la fois, avec des filtres.
- **L'agenda** : toute la saison, mois par mois, relié aux résultats et aux comptes rendus.
  Les membres peuvent **s'y abonner depuis leur téléphone**, en choisissant leurs dates (groupe de formation,
  équipes, catégories) : elles s'ajoutent toutes seules à leur agenda et suivent chaque changement.
- **Les comptes rendus** de la vie du club, avec leurs photos.
- **Le billard en vidéo** : une rangée de vidéos YouTube choisies par le club (cours, grands matchs, directs),
  à placer sur n'importe quelle page.
- **Les infos du club** (adresse, horaires, téléphone, e-mail, réseaux) : écrites une fois, affichées partout.
- **Une administration simplifiée** pour le président : un tableau de bord « Que voulez-vous faire ? ».
- **Respect de la vie privée** : Facebook, Google Maps et YouTube ne se chargent qu'avec l'accord de l'internaute,
  et les polices sont hébergées sur le site.
- **Accessible** : textes lisibles, contrastes, grands boutons, navigation au clavier.

## Les documents

| Document | Pour qui | Ce qu'on y trouve |
|---|---|---|
| [Guide de contribution](docs/guide-contribution.md) | Président, bureau | Publier un résultat, déposer une feuille, modifier un texte ou les infos du club |
| [Mise en production](docs/mise-en-production.md) | Webmestre | Reprendre les accès OVH, installer, convertir les anciennes pages, vérifier, revenir en arrière |
| [Adresses des pages](docs/adresses-des-pages.md) | Webmestre | Les nouvelles adresses, les pages retirées et leurs redirections |
| [Analyse des résultats](docs/analyse-resultats.md) | Développeur | Étude des anciennes pages, modèle de données, mesures |
| [Maquettes](design/README.md) | Développeur | Les planches qui font foi |
| [Règles du projet](CLAUDE.md) | Développeur | Contraintes techniques et choix du projet |

## Pour les développeurs

### Le dépôt

```
themes/bcs/          Thème enfant de Twenty Twenty-Five (thème à blocs)
plugins/bcs-core/    Extension : résultats, agenda, comptes rendus, flux /agenda.ics, infos du club,
                     administration simplifiée, migration des anciennes pages, redirections
playground/          Aperçu : blueprints, contenu importé (content.xml, généré), instantané des aperçus
                     rapides (instantane.zip, généré), photos fournies par le club
tools/playground/    set-branch.mjs : fait pointer l'aperçu sur une branche ; instantane.mjs : fabrique
                     l'instantané
tools/export/        Récupération du contenu du site actuel, adresses des pages (adresses.json)
tools/paquets.sh     Fabrique les deux ZIP à installer
docs/                Documentation (tableau ci-dessus)
design/              Maquettes
```

Pas d'étape de build : les fichiers du dépôt sont ceux qu'on installe.

### Commandes

Faire pointer l'aperçu sur la branche courante (à relancer après toute modification du blueprint) :

```bash
node tools/playground/set-branch.mjs
```

Refaire l'instantané des aperçus rapides (base de données et médias du site complet), avant chaque commit qui
change le contenu des pages ou des données (compositions, blueprint, migrations, content.xml, photos) (quelques minutes ; derrière un proxy, ajouter
`NODE_USE_ENV_PROXY=1`) :

```bash
node tools/playground/instantane.mjs
```

Récupérer le contenu du site actuel (Node 22 ou plus ; derrière un proxy, ajouter `NODE_USE_ENV_PROXY=1`) :

```bash
node tools/export/export.mjs
```

Reconstruire le contenu de l'aperçu à partir de cette copie :

```bash
node tools/export/to-wxr.mjs
```

Fabriquer `paquets/bcs.zip` et `paquets/bcs-core.zip` pour la production :

```bash
tools/paquets.sh
```

### Comment l'aperçu est construit

Le blueprint (`playground/blueprint.json`) :

1. installe Twenty Twenty-Five, le thème BCS et BCS Core depuis ce dépôt, et Contact Form 7 (formulaire 12353) ;
2. importe `playground/content.xml` : toutes les pages publiées du site, **avec leurs IDs d'origine**.
   Les pages retirées n'y sont pas, et les images restent sur le site actuel ;
3. passe le site en français, les permaliens sur « Nom de l'article » et l'accueil en page statique ;
4. lance la conversion des anciennes pages, comme en production (résultats, comptes rendus, agenda) ;
5. remplace le contenu des pages principales par les compositions du thème, comme on le fera en production.

L'aperçu ne contient **aucun contenu inventé** : seule la page Design system (ID 90001) montre des exemples.
