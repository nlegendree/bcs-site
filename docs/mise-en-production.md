# Mise en production

Marche à suivre pour installer le thème **BCS** et l'extension **BCS Core** sur le site du club
(WordPress chez OVH), puis convertir les anciennes pages. **Rien ne se lance sur la production sans avoir été
validé dans l'aperçu Playground.** Chaque étape se défait (section 7), et une sauvegarde complète est faite avant
de toucher à quoi que ce soit.

Durée à prévoir : une demi-journée, un jour calme (pas un lendemain de compétition). Prévenir le bureau
qu'il ne faut rien publier pendant l'opération.

## 0. Avant de commencer

- [ ] L'aperçu de la branche à installer est validé par le club (liens dans le README).
- [ ] Accès : un compte **administrateur** WordPress, l'espace client **OVH**, l'accès **FTP/SFTP**, et un accès
      **SSH** avec **WP-CLI** pour la migration (section 4). Sur les hébergements mutualisés OVH, le SSH dépend
      de l'offre : à vérifier dans l'espace client (Hébergements > FTP-SSH). Si la commande `wp` n'existe pas,
      déposer `wp-cli.phar` (téléchargé depuis le site officiel de WP-CLI) à la racine du site et lancer
      `php wp-cli.phar …` à la place de `wp …`.
- [ ] Versions : WordPress **7.1** ou plus, PHP **8.1** ou plus (le 9 décembre 2026 : WordPress 7.1.5, PHP 8.4).
      Mettre WordPress à jour d'abord si une version de sécurité est sortie, puis vérifier que le site s'affiche.
- [ ] Récupérer les fichiers à installer : sur GitHub, branche validée, « Code > Download ZIP ».
      On n'envoie que deux dossiers : `themes/bcs` et `plugins/bcs-core`.

## 1. Sauvegarde complète

Les deux moitiés sont nécessaires : la base de données (pages, réglages, comptes) **et** les fichiers
(médias, extensions, thèmes).

1. **Base de données** : espace client OVH > Hébergements > le site > onglet **Bases de données** > « ⋯ » >
   **Créer une sauvegarde**, puis **Télécharger la sauvegarde** une fois prête. Garder le fichier hors d'OVH
   (ordinateur et clé USB, par exemple).
2. **Fichiers** : par FTP/SFTP, copier tout le dossier `wp-content` (médias compris) et le fichier
   `wp-config.php` sur l'ordinateur.
3. **En plus** (lisible sans OVH) : Outils > Exporter > Tout le contenu, dans WordPress.
4. **Vérifier** la sauvegarde : le fichier de la base n'est pas vide (plusieurs dizaines de Mo), le dossier
   `wp-content/uploads` copié a la taille annoncée par OVH.

Avec SSH, la base peut aussi se sauvegarder en une commande, depuis le dossier du site :

```bash
wp db export sauvegarde-avant-bcs.sql
```

## 2. Installation du thème et de l'extension

1. Vérifier que **Twenty Twenty-Five** est installé (Apparence > Thèmes ; l'installer sans l'activer s'il manque).
2. Par FTP/SFTP : envoyer `themes/bcs` dans `wp-content/themes/` et `plugins/bcs-core` dans `wp-content/plugins/`.
3. Extensions > activer **BCS Core**. Puis Apparence > Thèmes > activer **BCS**.
4. Ouvrir le site : l'en-tête, le pied de page et le style sont les nouveaux, l'ancien contenu s'affiche encore
   dans les pages (c'est normal). Les extensions Contact Form 7, FooGallery et Wordfence restent en place.

Le thème ne dépend d'aucune extension : si une étape échoue, le site s'affiche quand même.
Pour revenir en arrière à ce stade : réactiver Twenty Seventeen (section 7).

## 3. Réglages, adresses et pages

Toutes les opérations sont décrites pas à pas dans le README, section
« Installation sur le site de production », et dans `docs/adresses-des-pages.md`. Dans l'ordre :

1. Réglages > Permaliens : **Nom de l'article**.
2. Adresses claires et pages parentes des pages structurelles (tableau de `docs/adresses-des-pages.md`).
   Les anciennes adresses `?page_id=` continuent de marcher.
3. Contenu des pages : sur l'accueil et chaque page de rubrique, remplacer l'ancien contenu par sa composition,
   reprendre le titre et l'extrait (README, étapes 4 et 5). Téléverser avant les photos et logos fournis par le
   club (`playground/medias/`, sous leur nom).
4. Formulaire de contact, partenaires, pages retirées, pages légales (README, étapes 5 à 8).

## 4. Migration des anciennes pages

Cinq commandes WP-CLI, **dans cet ordre** (celui du blueprint de l'aperçu), lancées depuis le dossier du site.
Chacune s'essaie d'abord avec `--dry-run` : rien n'est écrit, la commande dit ce qu'elle ferait.

| Ordre | Commande | Ce qu'elle fait |
|---|---|---|
| 1 | `wp bcs joueurs importer` | Liste des joueurs, d'après les noms cités dans les résultats et les comptes rendus |
| 2 | `wp bcs lieux importer` | Liste des lieux, d'après les anciens résultats |
| 3 | `wp bcs resultats migrer` | Pages de résultats → fiches Résultat, sous le même ID |
| 4 | `wp bcs comptes-rendus migrer` | Pages de la vie du club → comptes rendus, sous le même ID |
| 5 | `wp bcs agenda importer` | Dates à venir de l'ancienne page Agenda (140) |

### 4.1 Essai à blanc et rapports

```bash
wp bcs joueurs importer --dry-run --rapport=joueurs.csv
```

```bash
wp bcs lieux importer --dry-run
```

```bash
wp bcs resultats migrer --dry-run --rapport=resultats.csv
```

```bash
wp bcs comptes-rendus migrer --dry-run --rapport=comptes-rendus.csv
```

```bash
wp bcs agenda importer --dry-run
```

> À l'essai, les résultats ne connaissent pas encore les joueurs et lieux que les commandes 1 et 2 ajouteraient :
> le rapport des résultats est donc un peu moins complet que la migration réelle. Pour un essai fidèle, lancer
> d'abord les commandes 1 et 2 pour de bon (elles ne touchent à aucune page et s'annulent), puis l'essai des
> résultats.

### 4.2 Lire les rapports

Les fichiers CSV s'ouvrent dans un tableur (séparateur point-virgule). Le rapport des résultats a une ligne par
page : `id`, ancien titre, nouveau `titre`, `date`, `type` (individuel ou équipe), `lieu`, `adversaire`, `scores`,
nombre de `feuilles`, `medias` (feuilles trouvées dans la médiathèque), `joueurs`, `places`, `notes`, `etat`.

À vérifier avant la migration réelle :

- [ ] **Les chiffres** sont proches de ceux de l'aperçu (export du 9 décembre 2026) : environ **518 pages de
      résultats** (+ celles publiées depuis), **288 fiches légères** (sommaires 2012-2016), **14 sommaires de
      saison retirés**, **114 comptes rendus**, une vingtaine de dates d'agenda à venir.
- [ ] **Aucune ligne `erreur`** dans la colonne `etat` (la commande ne s'arrête jamais : une page en erreur est
      laissée telle quelle, et signalée).
- [ ] **Colonne `notes`** : ce qui n'a pas été lu dans la page. Rien de bloquant, le texte complet reste dans
      « Le mot du club » de la fiche. Les notes utiles :
      `date de publication (pas de date dans le titre)`, `mode de jeu non reconnu`, `équipe non reconnue`,
      `adversaire non trouvé`, `score non trouvé`, `titre d'origine gardé`,
      `équipe « … » ajoutée à la liste`, `joueurs ajoutés à la liste : …`.
- [ ] Les **résultats de la saison en cours** ont leurs joueurs, leurs places et leurs feuilles (filtrer la
      colonne `date`). Ce qui manque se complète ensuite depuis l'administration, en quelques clics.

### 4.3 Migration réelle

Les mêmes commandes, sans `--dry-run` :

```bash
wp bcs joueurs importer
```

```bash
wp bcs lieux importer
```

```bash
wp bcs resultats migrer --rapport=resultats-fait.csv
```

```bash
wp bcs comptes-rendus migrer --rapport=comptes-rendus-fait.csv
```

```bash
wp bcs agenda importer
```

Chaque commande finit par un bilan (« 518 contenus : 518 migrée, … »). Garder les rapports : ils disent ce qui
a été fait, page par page.

Avant d'écrire, la migration copie l'état d'origine de chaque page dans sa méta `bcs_origine` (type, parent,
titre, adresse, contenu, extrait, ordre, dates, modèle, image). Les IDs ne changent pas.

## 5. Vérifications

Dans un navigateur en navigation privée (sans être connecté) :

- [ ] L'**accueil** s'affiche : bandeau, prochaines dates, derniers résultats, actualités, partenaires.
- [ ] **Anciennes adresses** (elles doivent rediriger) :
      `/?page_id=43` → `/competitions/`, `/?page_id=140` → `/agenda/`, `/?page_id=5` → `/formation/`,
      `/?page_id=16982` → `/resultats/libre-r4-tour-2-6-decembre-2026/`, une page retirée comme `/?page_id=181`
      → `/le-club/#bureau`, un sommaire de saison → `/resultats/?bcs_saison=…`.
- [ ] `/resultats/` montre la saison en cours, les filtres marchent, les liens « saison précédente » aussi.
- [ ] Trois fiches au hasard (un individuel récent avec plusieurs poules, une rencontre par équipes, une fiche
      légère de 2013) : titre, date, lieu, joueurs, feuilles qui s'ouvrent.
- [ ] `/agenda/` : les dates à venir, avec leurs horaires de formation.
- [ ] La page **Vie du club** et deux comptes rendus anciens (photos visibles).
- [ ] Le **formulaire de contact** envoie bien un message (en faire un essai).
- [ ] Sur **téléphone** : accueil, menu, une fiche résultat, l'agenda.
- [ ] Avec le compte du président (rôle Éditeur) : le tableau de bord « Que voulez-vous faire ? », puis publier
      un vrai résultat en suivant `docs/guide-contribution.md`.

## 6. Après la mise en ligne

- Transmettre `docs/guide-contribution.md` au président et au bureau.
- Le tableau de bord liste ce qui reste à compléter : feuilles de match à déposer, résultats à saisir.
- Quand l'accès au serveur OVH sera ouvert, remettre les médias retrouvés dans les comptes rendus
  (photos des anciennes galeries, couvertures) : voir `docs/analyse-resultats.md`, section 16.

## 7. Annuler

Du plus léger au plus radical. Chaque commande d'annulation accepte aussi `--dry-run`.

**Annuler la migration** (les pages redeviennent exactement ce qu'elles étaient, mêmes IDs), dans l'ordre
**inverse** :

```bash
wp bcs agenda importer --annuler
```

```bash
wp bcs comptes-rendus migrer --annuler
```

```bash
wp bcs resultats migrer --annuler
```

```bash
wp bcs lieux importer --annuler
```

```bash
wp bcs joueurs importer --annuler
```

`resultats migrer --annuler` supprime aussi les fiches légères, remet en ligne les sommaires de saison et retire
les équipes et joueurs ajoutés par la migration. Vérifié dans l'aperçu : après migration puis annulation, les
684 pages sont identiques à celles d'avant (contenu, champs, dates, adresses, statuts).
Un résultat **saisi après** la migration n'est pas touché par l'annulation.

**Revenir à l'ancien thème** : Apparence > Thèmes > activer **Twenty Seventeen**, puis désactiver BCS Core.
Le contenu des pages n'est pas supprimé ; les menus et widgets de Twenty Seventeen reviennent avec lui.
Les pages dont le contenu a été remplacé par une composition (section 3) gardent leurs anciennes versions dans
**Révisions** (panneau Page de l'éditeur) : rétablir celle d'avant la mise en ligne.

**Restaurer la sauvegarde** (dernier recours) : espace client OVH > Bases de données > « ⋯ » > **Restaurer une
sauvegarde** (celle de la section 1), et renvoyer par FTP le dossier `wp-content` sauvegardé. Ou, avec SSH :

```bash
wp db import sauvegarde-avant-bcs.sql
```
