# Site du Billard Club Sottevillais

Refonte du site https://www.billard-club-sottevillais.com/.

Le livrable est un **thème enfant de Twenty Twenty-Five** et une **petite extension**, à installer sur le
WordPress existant. Le contenu actuel du site reste en place. Les règles du projet sont dans [CLAUDE.md](CLAUDE.md).

## Structure du dépôt

```
design/              Maquettes qui font foi : PNG, sources HTML, logo (voir design/README.md)
themes/bcs/          Thème enfant de Twenty Twenty-Five (thème à blocs)
  style.css          En-tête du thème et CSS complémentaire
  theme.json         Réglages visuels : couleurs, polices, tailles, espacements, styles de blocs
  functions.php      Chargement des styles et réglages du thème
plugins/bcs-core/    Extension : type de contenu Résultat et ses taxonomies
playground/          Aperçu WordPress Playground (blueprint et contenu importé)   [phase 3]
tools/export/        Scripts de récupération du contenu du site actuel            [phase 2]
```

Aucune étape de build : les fichiers du dépôt sont ceux qu'on installe.

## Ouvrir l'aperçu

L'aperçu s'ouvre dans le navigateur avec WordPress Playground, sans rien installer. Le lien charge
le blueprint `playground/blueprint.json` d'une branche du dépôt :

```
https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nlegendree/bcs-site/<branche>/playground/blueprint.json
```

Le blueprint sera disponible à la phase 3 ; le lien exact de la branche de travail sera ajouté ici à ce moment-là.

## Installation sur le site de production (plus tard)

1. Vérifier que le thème **Twenty Twenty-Five** est installé (il n'a pas besoin d'être activé).
2. Envoyer le dossier `themes/bcs` dans `wp-content/themes/` et le dossier `plugins/bcs-core` dans `wp-content/plugins/`.
3. Activer l'extension **BCS Core**, puis le thème **BCS**.
