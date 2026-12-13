# Mise en production

Marche à suivre pour reprendre la main sur le site du club (WordPress chez OVH), y installer le thème **BCS** et
l'extension **BCS Core**, puis convertir les anciennes pages. **Rien ne se lance sur la production sans avoir été
validé dans l'aperçu Playground.** Chaque étape se défait (section 10), et une sauvegarde complète est faite avant
de toucher à quoi que ce soit.

Trois temps, dans cet ordre :

| Temps | Sections | Qui |
|---|---|---|
| **Reprendre les accès** : OVH au nom du club, comptes WordPress | 1 et 2 | Le propriétaire actuel du compte OVH, le président, le webmestre |
| **Installer et migrer** | 3 à 10 | Le webmestre, une demi-journée |
| **Réduire le coût** de l'hébergement | 12 | Le bureau, une fois le site en ligne |

Les libellés des écrans OVH changent souvent : ceux donnés ici sont ceux de décembre 2026. En cas de doute, les
guides officiels cités font foi.

## 1. Reprendre les accès OVH

Aujourd'hui, le site est sur le compte OVH d'une connaissance d'un membre du bureau. Le but : que **tout ce qui
fait vivre le site** (hébergement, nom de domaine, adresses e-mail, factures) soit rattaché à un compte OVH
**du club**, avec l'adresse e-mail du club ou du président, sans coupure du site.

### 1.1 Faire l'inventaire, avec le propriétaire actuel

Lui demander de se connecter à son espace client OVH et de noter (une capture d'écran suffit) :

- [ ] **L'hébergement** : son nom (le site répond aussi à l'adresse technique `billardcf.cluster010.ovh.net`,
      qui donne une idée du nom), son **offre** (Perso, Pro, Performance…), sa **date d'expiration**, le
      renouvellement automatique, et l'onglet **Multisite** : l'hébergement ne doit porter **que** le site du club.
      S'il porte aussi d'autres sites du propriétaire, le dire tout de suite : il faudra alors déplacer le site du
      club sur un hébergement à lui plutôt que reprendre celui-ci.
- [ ] **Le nom de domaine** `billard-club-sottevillais.com` : chez qui il est enregistré (OVH ou ailleurs), sa
      date d'expiration, et surtout son **titulaire** (le propriétaire légal : une personne ou l'association).
- [ ] **Les adresses e-mail** en `@billard-club-sottevillais.com` (onglet E-mails du domaine), s'il y en a :
      lesquelles servent encore, et qui en a les mots de passe.
- [ ] **Les factures** des douze derniers mois (Facturation > Mes factures) : elles disent ce que couvrent les
      150 € par an environ (section 12).
- [ ] Les **contacts** de chaque service : administrateur, technique, facturation.

### 1.2 Créer le compte OVH du club

Sur ovhcloud.com, « Créer un compte » :

- type **Association** (raison sociale exacte, adresse du siège, numéro RNA ou SIRET) ;
- adresse e-mail **du club** de préférence (elle survit aux changements de président), sinon celle du président ;
- **double authentification** activée dès la création (espace client > mon compte > Sécurité) ;
- noter l'**identifiant client** (de la forme `xx12345-ovh`) : le propriétaire actuel en a besoin.

Le mot de passe va dans un endroit sûr connu de deux membres du bureau (gestionnaire de mots de passe, ou une
enveloppe au club), jamais dans un e-mail ou un message.

### 1.3 Le propriétaire actuel transfère les services

C'est lui qui lance les demandes, depuis son espace client : un contact ne peut pas être repris sans l'accord du
contact administrateur actuel. Chaque demande se valide **par e-mail des deux côtés** ; elle est refusée si l'un
des deux comptes a une facture impayée.

1. **Titulaire du nom de domaine**, si c'est une personne et pas le club : changement de titulaire vers
   l'association (guide OVH « [Nom de domaine – Comment changer le titulaire ?](https://docs.ovhcloud.com/fr/guides/web-cloud/domains/trade-domain) »).
   Les deux parties ont **14 jours** pour valider, sinon la demande est annulée. **À faire avant** le changement
   de contacts du domaine. Si le domaine n'est pas chez OVH, la démarche se fait chez son registrar actuel.
2. **Contacts administrateur, technique et facturation** vers l'identifiant client du club, pour **chacun** des
   services : hébergement, nom de domaine, zone DNS, e-mails, base de données s'il apparaît à part
   (guide OVH « [Gérer les contacts de ses services](https://docs.ovhcloud.com/fr/guides/account-and-service-management/account-information/managing-contacts) »).
   Le contact administrateur a la main sur tout ; le contact facturation reçoit et paie les factures.
3. Vérifier ensuite, **sur le compte du club**, que tous les services apparaissent, avec leurs dates
   d'expiration. Un changement de contacts ne coupe ni le site ni les e-mails.

Si le propriétaire actuel ne répond plus : passer par le support OVH, avec les statuts de l'association et
le procès-verbal qui désigne le président. C'est plus long : mieux vaut tout faire tant qu'il est disponible.

### 1.4 Changer les mots de passe et les adresses

Une fois les services sur le compte du club :

- [ ] **Paiement** : moyen de paiement du club, renouvellement automatique de l'hébergement **et** du domaine.
      Un domaine qui expire, c'est le site et les e-mails qui s'arrêtent.
- [ ] **FTP et SSH** (Hébergements > le site > FTP-SSH) : changer le mot de passe de l'utilisateur principal.
      Noter au même endroit le **serveur SSH** et l'offre (le SSH n'existe qu'à partir de l'offre Pro, voir
      section 3).
- [ ] **Base de données** (onglet Bases de données > « ⋯ » > Changer le mot de passe) : **attention**, WordPress
      s'arrête aussitôt (« Erreur lors de la connexion à la base de données ») tant que le nouveau mot de passe
      n'est pas recopié dans `wp-config.php` (ligne `DB_PASSWORD`, par FTP). Faire les deux à la suite, après une
      sauvegarde (section 4) ; ou ne pas le changer si personne d'autre n'a eu ce mot de passe.
- [ ] **E-mails du domaine** encore utilisés : changer leurs mots de passe.
- [ ] Le compte OVH du club a deux personnes qui en connaissent l'accès (président et webmestre, par exemple).

## 2. Comptes WordPress

### 2.1 Reprendre l'administration

Avec le compte administrateur actuel (le propriétaire actuel le transmet, ou fait ces étapes lui-même) :

1. **Comptes** (ou Utilisateurs) > **Ajouter** : un compte **Administrateur** « club » avec l'e-mail du club,
   et un pour le webmestre. Cocher l'envoi de la notification : chacun choisit son mot de passe.
2. Se reconnecter avec le nouveau compte, puis **Réglages > Général > Adresse e-mail d'administration** :
   l'adresse du club. WordPress envoie un lien de confirmation à la nouvelle adresse : le changement ne compte
   qu'une fois le lien ouvert. C'est elle qui reçoit les alertes de sécurité et de mises à jour.
3. **Contact > Formulaires** (Contact Form 7) > le formulaire > onglet **E-mail** : le destinataire est l'adresse
   du club. Faire un essai d'envoi.
4. **Wordfence** : adresse des alertes = celle du club (réglages des alertes de Wordfence), et
   **double authentification** pour chaque administrateur (menu « Login Security » de Wordfence).
5. **Comptes existants** : passer la liste en revue.
   - Les personnes qui ne participent plus : passer leur rôle à **Abonné** (le compte ne peut plus rien
     modifier, ses contenus restent signés de son nom). Ou le supprimer : WordPress demande alors à qui
     **attribuer** ses contenus, choisir le compte « club » (sinon ils sont supprimés avec lui).
   - L'ancien administrateur : même chose, une fois que tout marche avec le compte « club ».
   - Les autres comptes administrateurs : n'en garder que deux ou trois.

### 2.2 Le président et les contributeurs

Les comptes se créent dans **Comptes > Ajouter** (seul un administrateur peut le faire), un par personne, jamais
de compte partagé : chacun reçoit un e-mail pour choisir son mot de passe. Tout compte qui n'est pas
administrateur voit l'**administration simplifiée** (tableau de bord « Que voulez-vous faire ? », menu réduit) ;
le guide à leur transmettre est `docs/guide-contribution.md`.

| Rôle | Pour qui | Ce qu'il peut faire |
|---|---|---|
| **Administrateur** | Compte « club », webmestre (2 ou 3 au plus) | Tout : thème, extensions, réglages, comptes. Administration complète. |
| **Éditeur** | Le **président**, les membres du bureau de confiance | Publier et modifier tous les résultats, dates, comptes rendus ; modifier les pages du site (textes, tarifs, horaires, sans pouvoir casser la mise en page) ; tenir les listes des joueurs, équipes, disciplines et niveaux. Ni thème, ni extensions, ni réglages, ni comptes. |
| **Auteur** | Capitaines d'équipe, personnes qui saisissent des résultats | Publier **ses** résultats, **ses** dates d'agenda et **ses** comptes rendus, y déposer feuilles de match et photos. Ne modifie ni les pages du site, ni ce que les autres ont publié ; ne voit dans le tableau de bord que ses propres feuilles à déposer. Un joueur ou une équipe absents des listes : il écrit le nom, un Éditeur l'ajoutera à la liste. |
| **Contributeur** | Une personne à l'essai | Écrire, sans publier : un Éditeur relit et publie. Ne peut **pas** déposer de fichiers (ni feuilles, ni photos). Peu adapté aux résultats. |

Pour le président : rôle **Éditeur**. C'est le rôle du compte de test `president-test` de l'aperçu (lien
« Pour le président » du README) : ce qu'il voit là, il le verra en production.

## 3. Avant l'installation

- [ ] L'aperçu de la branche à installer est validé par le club (liens dans le README).
- [ ] Accès : un compte **administrateur** WordPress (section 2), l'espace client **OVH** et l'accès **FTP/SFTP**
      (section 1).
- [ ] **SSH** pour la migration (section 7) : OVH ne l'ouvre qu'**à partir de l'offre Pro**
      ([guide OVH sur le SSH](https://docs.ovhcloud.com/fr/guides/web-cloud/web-hosting/ssh-on-webhosting)).
      L'adresse du serveur et l'identifiant sont dans Hébergements > le site > FTP-SSH. Une fois connecté,
      `cd www` (dossier du site, en général), puis `wp --info`. Si la commande `wp` n'existe pas, déposer
      `wp-cli.phar` (téléchargé depuis le site officiel de WP-CLI) dans ce dossier et lancer `php wp-cli.phar …`
      à la place de `wp …`. Sans SSH : voir section 7.4.
- [ ] Versions : WordPress **7.1** ou plus, PHP **8.1** ou plus (le 9 décembre 2026 : WordPress 7.1.5, PHP 8.4).
      Mettre WordPress à jour d'abord si une version de sécurité est sortie, puis vérifier que le site s'affiche.
- [ ] Les deux fichiers ZIP à installer (section 5).

## 4. Sauvegarde complète

Les deux moitiés sont nécessaires : la base de données (pages, réglages, comptes) **et** les fichiers
(médias, extensions, thèmes).

1. **Base de données** : espace client OVH > Hébergements > le site > onglet **Bases de données** > « ⋯ » >
   **Créer une sauvegarde**, puis **Télécharger la sauvegarde** une fois prête. Garder le fichier hors d'OVH
   (ordinateur et clé USB, par exemple).
2. **Fichiers** : par FTP/SFTP (FileZilla, par exemple), copier tout le dossier `wp-content` (médias compris) et
   le fichier `wp-config.php` sur l'ordinateur.
3. **En plus** (lisible sans OVH) : Outils > Exporter > Tout le contenu, dans WordPress.
4. **Vérifier** la sauvegarde : le fichier de la base n'est pas vide (plusieurs dizaines de Mo), le dossier
   `wp-content/uploads` copié a la taille annoncée par OVH.

Avec SSH, la base peut aussi se sauvegarder en une commande, depuis le dossier du site :

```bash
wp db export sauvegarde-avant-bcs.sql
```

## 5. Installer le thème et l'extension

Le code s'installe **depuis l'administration de WordPress**, comme n'importe quel thème ou extension : deux
fichiers ZIP à téléverser, pas besoin de FTP.

### 5.1 Fabriquer les deux fichiers ZIP

Depuis le dépôt, sur la branche validée :

```bash
tools/paquets.sh
```

Le script crée `paquets/bcs.zip` (le thème) et `paquets/bcs-core.zip` (l'extension), à partir du dernier commit
(jamais des fichiers modifiés mais pas encore enregistrés), et affiche la version de l'extension. Le dossier
`paquets/` n'est pas versionné.

> Le bouton « Code > Download ZIP » de GitHub ne convient pas tel quel : il contient tout le dépôt, et WordPress
> attend un ZIP par thème ou par extension, avec un seul dossier (`bcs/`, `bcs-core/`) à l'intérieur.

### 5.2 Les téléverser

1. Vérifier que **Twenty Twenty-Five** est installé (Apparence > Thèmes ; l'installer sans l'activer s'il manque :
   BCS est son thème enfant).
2. **Extensions > Ajouter une extension > Téléverser une extension** > `bcs-core.zip` > Installer, puis
   **Activer**.
3. **Apparence > Thèmes > Ajouter un thème > Téléverser un thème** > `bcs.zip` > Installer. Ne pas l'activer
   tout de suite si l'on veut d'abord le regarder : **Aperçu en direct** le montre sans rien changer pour les
   visiteurs. Puis **Activer**.
4. Ouvrir le site : l'en-tête, le pied de page et le style sont les nouveaux, l'ancien contenu s'affiche encore
   dans les pages (c'est normal). Les extensions Contact Form 7, FooGallery et Wordfence restent en place.

Le thème ne dépend d'aucune extension : si une étape échoue, le site s'affiche quand même.
Pour revenir en arrière à ce stade : réactiver Twenty Seventeen (section 10).

Autre voie, équivalente : par FTP/SFTP, envoyer `themes/bcs` dans `wp-content/themes/` et `plugins/bcs-core`
dans `wp-content/plugins/`, puis activer.

### 5.3 Mettre à jour plus tard

Même geste, avec les nouveaux ZIP : WordPress voit que le thème ou l'extension existe déjà et propose de
**remplacer la version installée par la version téléversée** (il affiche les deux numéros de version). Les
contenus, réglages, résultats et comptes ne sont pas touchés. Toujours valider la nouvelle version dans l'aperçu
avant, et faire une sauvegarde de la base juste avant.

## 6. Réglages, adresses et pages

À faire **juste après l'activation du thème** : tant que les pages n'ont pas reçu leur composition, l'accueil
montre l'ancien contenu, sans bandeau ni agenda.

### 6.1 Permaliens et adresses

1. Réglages > Permaliens : **Nom de l'article**.
2. Donner aux pages structurelles leur adresse claire et leur page parente (tableau de
   `docs/adresses-des-pages.md`). Les anciennes adresses `?page_id=` continuent de marcher.

### 6.2 Photos et logos, d'abord

Téléverser dans la médiathèque, **sous leur nom**, les fichiers fournis par le club (dossier `playground/medias/`
et photos à venir). Les compositions les retrouvent toutes seules :

| Fichier | Où il s'affiche | Sans lui |
|---|---|---|
| `herve-famchon.jpg` | Formation | Un emplacement « Photo d'Hervé Famchon à fournir » |
| `equipe-d1.jpg`, `equipe-d4.jpg`, `equipe-d6.jpg` | Compétitions | Une photo provisoire, prise sur le site |
| `logo-ffb.png`, `logo-ligue-normandie.png`, `logo-kozoom.png` | Bandeau des partenaires, Le club | Le nom du partenaire, en texte |
| `label-club-ecole-2027.jpg` | Formation (label fédéral Club-école 2026-2027) | L'ancienne image du label |

Le bandeau des partenaires se modifie dans Apparence > Éditeur > Compositions > Parties de modèle > Partenaires.

### 6.3 Le contenu des pages

Pour chaque page du tableau : ouvrir la page, tout sélectionner, supprimer l'ancien contenu, puis ajouter la
composition indiquée (catégorie « Billard Club Sottevillais »). Changer aussi le titre de la page.

| Page (ID) | Composition à insérer | Titre de la page |
| --- | --- | --- |
| accueil (12321) | Accueil : contenu de la page | (inchangé) |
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
| Vie du club, archives (7188) | Vie du club : toutes les animations | Toutes les animations |
| Compétitions, archives (7193) | Compétitions : archives par saison | Archives des compétitions |

Bon à savoir :

- **Le bandeau** de chaque page se remplit seul : la rubrique, le titre de la page et son **extrait**
  (réglages de la page > Extrait ; sans extrait, pas de chapeau). Les extraits à reprendre sont dans
  `PREVIEW_CONTENT` de `tools/export/to-wxr.mjs`.
- **Les zones automatiques** (prochaines dates, derniers résultats, actualités) de l'accueil, de Formation, de
  Compétitions et de Vie du club font partie de ces compositions : sans elles, ces zones n'apparaissent pas.
- **Les sections sont verrouillées** une fois la composition insérée : textes, images et lignes de tableaux se
  modifient, la mise en page non.
- **Calendriers** (14934) : à chaque saison, remplacer le lien du calendrier de la Ligue, la date de sa version
  et les trois captures du championnat Pierre Lescaut.
- **Fiches techniques** (213, 215, 219, 222) : elles reprennent les PDF et schémas déjà en ligne. Deux liens faux
  de l'ancien site sont corrigés (5 quilles : fiches 3 et 13 inversées ; Jean-Noël Mary : fiche n° 3 jamais
  proposée, n° 4 en double). Pour en ajouter une : voir `docs/guide-contribution.md`.

### 6.4 Formulaire de contact

La page Contact affiche le formulaire Contact Form 7 existant (**ID 12353**). Dans Contact > Formulaires,
remplacer son contenu par celui de l'aperçu (étape « Formulaire de contact » de `playground/blueprint.json`) :

- champs Nom, E-mail, Objet, Message ;
- après chaque libellé obligatoire : `<span class="bcs-requis" aria-hidden="true">*</span>` ;
- avant le bouton : `<p class="bcs-obligatoire" aria-hidden="true">* obligatoire</p>` ;
- la liste « objet » porte l'option `default:get` et les choix Essai, Inscription, Formation,
  Proposer une fiche technique, Partenariat, Autre.

Ainsi chaque bouton du site ouvre le formulaire avec le bon objet (`/contact/?objet=Formation#formulaire`).
Les messages d'erreur et de confirmation viennent du thème, en français : ceux de l'onglet Messages de
l'extension ne s'affichent plus.

### 6.5 Pages retirées et pages légales

1. **Doublons et anciens articles** : passer en brouillon les pages 3455, 181, 1681 et 127 (Archives de l'ancien
   site), et les 20 anciens articles (liste dans `docs/adresses-des-pages.md`). BCS Core redirige leurs anciennes adresses.
2. **Pages légales** : créer « Mentions légales » (identifiant `mentions-legales`) et « Politique de cookies »
   (identifiant `politique-de-cookies`), y insérer la composition du même nom et reprendre leur extrait
   (`PREVIEW_PAGES` de `tools/export/to-wxr.mjs`). Le pied de page les relie dès qu'elles existent.

### 6.6 Ce qui marche tout seul

Rien à régler pour :

- **Les cookies** : une bannière propose « Tout refuser », « Personnaliser » ou « Tout accepter ». Facebook et
  Google Maps ne se chargent qu'après accord. Aucune extension de cookies à installer.
- **Les infos du club** : vérifier seulement l'écran « Infos du club » (adresse, horaires, téléphone, e-mail,
  réseaux). Elles s'affichent partout : pied de page, accueil, Jouer au BCS, Contact, mentions légales.
- **L'administration simplifiée** : tout compte qui n'est pas administrateur la reçoit (section 2.2).
- **L'abonnement à l'agenda** : l'adresse `/agenda.ics` existe dès l'activation de BCS Core. Le bouton
  « S'abonner à l'agenda » est dans le bandeau de la page Agenda et à côté de chaque « Voir tout le calendrier ».
- **Les vidéos** : la section « Le billard en vidéo » arrive avec la composition de Formation ; les vidéos ne se
  chargent qu'après accord des cookies de YouTube.

## 7. Migration des anciennes pages

Sept commandes WP-CLI, **dans cet ordre** (celui du blueprint de l'aperçu), lancées en SSH depuis le dossier du
site. Chacune s'essaie d'abord avec `--dry-run` : rien n'est écrit, la commande dit ce qu'elle ferait.

| Ordre | Commande | Ce qu'elle fait |
|---|---|---|
| 1 | `wp bcs joueurs importer` | Liste des joueurs, d'après les noms cités dans les résultats et les comptes rendus |
| 2 | `wp bcs lieux importer` | Liste des lieux, d'après les anciens résultats |
| 3 | `wp bcs resultats migrer` | Pages de résultats → fiches Résultat, sous le même ID |
| 4 | `wp bcs comptes-rendus migrer` | Pages de la vie du club → comptes rendus, sous le même ID |
| 5 | `wp bcs comptes-rendus formulaire` | Comptes rendus repris → formulaire des comptes rendus : le texte rangé dans les parties de la mise en page (ou des parties ajoutées, à leur place), les images en photos. Ceux qui ont un tableau ou une vidéo (3 sur 114) restent tels quels, dans l'éditeur |
| 6 | `wp bcs agenda importer` | Dates de la saison en cours (depuis le 1er septembre) de l'ancienne page Agenda (140), reliées aux résultats du même jour |
| 7 | `wp bcs agenda reconstituer` | Une date d'agenda pour chaque résultat et compte rendu qui n'en a pas (saisons passées, environ 900 dates) : l'agenda de l'administration montre toutes les saisons, l'agenda du site ne change pas |
| 8 | `wp bcs comptes-rendus titres` | Titre standard pour les galettes et assemblées générales reprises (« Galette 2013 » → « Galette des rois 2013 », « Assemblée Générale du 8 juin 2013 » → « Assemblée générale 2013 »), et pour leur date d'agenda ; les adresses ne changent pas |

### 7.1 Essai à blanc et rapports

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
wp bcs comptes-rendus formulaire --dry-run --rapport=comptes-rendus-formulaire.csv
```

```bash
wp bcs agenda importer --dry-run
```

```bash
wp bcs agenda reconstituer --dry-run
```

```bash
wp bcs comptes-rendus titres --dry-run
```

> À l'essai, les résultats ne connaissent pas encore les joueurs et lieux que les commandes 1 et 2 ajouteraient :
> le rapport des résultats est donc un peu moins complet que la migration réelle. Pour un essai fidèle, lancer
> d'abord les commandes 1 et 2 pour de bon (elles ne touchent à aucune page et s'annulent), puis l'essai des
> résultats.

Les rapports CSV s'écrivent dans le dossier du site : les récupérer par FTP (ou `scp`), puis les **supprimer du
serveur** une fois lus (ils seraient sinon lisibles par tout le monde à leur adresse).

### 7.2 Lire les rapports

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

### 7.3 Migration réelle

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
wp bcs comptes-rendus formulaire --rapport=comptes-rendus-formulaire-fait.csv
```

```bash
wp bcs agenda importer
```

```bash
wp bcs agenda reconstituer
```

```bash
wp bcs comptes-rendus titres
```

Chaque commande finit par un bilan (« 518 contenus : 518 migrée, … »). Garder les rapports : ils disent ce qui
a été fait, page par page.

Avant d'écrire, la migration copie l'état d'origine de chaque page dans sa méta `bcs_origine` (type, parent,
titre, adresse, contenu, extrait, ordre, dates, modèle, image). Les IDs ne changent pas.

### 7.4 Sans accès SSH

Si l'offre n'a pas de SSH (offre Perso), trois possibilités, de la plus simple à la moins recommandée :

1. **Passer à l'offre Pro** le temps de la migration (changement d'offre dans l'espace client OVH), puis revenir
   à la section 12 pour décider de l'offre à garder.
2. **Un écran de migration dans BCS Core** (Outils > Migration BCS) : mêmes étapes, essai à blanc, rapport à
   télécharger et annulation, lancés par lots depuis l'administration. **Il n'existe pas encore** : à demander
   s'il le faut, il se testerait dans l'aperçu comme le reste.
3. Migrer une copie du site sur un ordinateur, puis remplacer la base d'OVH par la copie migrée. Déconseillé :
   tout ce qui a été publié entre-temps sur le site serait perdu.

## 8. Vérifications

Dans un navigateur en navigation privée (sans être connecté) :

- [ ] L'**accueil** s'affiche : bandeau, prochaines dates, derniers résultats, actualités, partenaires.
- [ ] **Anciennes adresses** (elles doivent rediriger) :
      `/?page_id=43` → `/competitions/`, `/?page_id=140` → `/agenda/`, `/?page_id=5` → `/formation/`,
      `/?page_id=16982` → `/resultats/libre-r4-tour-2-6-decembre-2026/`, une page retirée comme `/?page_id=181`
      → `/le-club/#bureau`, un sommaire de saison → `/resultats/?bcs_saison=…`.
- [ ] `/resultats/` montre la saison en cours, les filtres marchent, les liens « saison précédente » aussi.
- [ ] Trois fiches au hasard (un individuel récent avec plusieurs poules, une rencontre par équipes, une fiche
      légère de 2013) : titre, date, lieu, joueurs, feuilles qui s'ouvrent.
- [ ] `/agenda/` : toute la saison (septembre à août), ouverte sur le mois en cours ; une date passée qui a un
      résultat ou un compte rendu y mène ; la liste « Saison » des filtres et le lien vers la saison précédente
      (faite des résultats et des comptes rendus).
- [ ] **Abonnement à l'agenda** : sur un téléphone, « S'abonner à l'agenda » sur `/agenda/` (la page derrière ne
      défile plus), dans « Compétitions par équipes » décocher une équipe, dans « Formation » ne garder qu'un groupe,
      puis « iPhone, iPad ou Mac » (ou « Google Agenda ») : l'agenda du club s'ajoute, sans les dates de cette équipe,
      et la formation à l'horaire de ce groupe seulement.
- [ ] **Vidéos** (bas de Formation) : refuser les cookies, la carte reste avec « Voir sur YouTube » ; les accepter,
      la vignette apparaît, et la vidéo se lit sur la page au toucher (sur un téléphone aussi).
- [ ] **Infos du club** (menu de l'administration) : adresse, horaires, téléphone, e-mail et réseaux sont les
      bons ; ils s'affichent dans le pied de page, l'accueil, Jouer au BCS, Contact et les mentions légales.
- [ ] La page **Vie du club** et deux comptes rendus anciens (photos visibles).
- [ ] Le **formulaire de contact** envoie bien un message, à l'adresse du club (en faire un essai).
- [ ] Sur **téléphone** : accueil, menu, une fiche résultat, l'agenda.
- [ ] Avec le compte du président (rôle Éditeur) : le tableau de bord « Que voulez-vous faire ? », puis publier
      un vrai résultat en suivant `docs/guide-contribution.md`.

## 9. Après la mise en ligne

- Transmettre `docs/guide-contribution.md` au président et aux contributeurs, et créer leurs comptes (section 2.2).
- Le tableau de bord liste ce qui reste à compléter : feuilles de match à déposer, résultats à saisir.
- Remettre les médias retrouvés dans les comptes rendus (photos des anciennes galeries, couvertures) : voir
  `docs/analyse-resultats.md`, section 16 ; l'accès FTP le permet désormais.
- Mises à jour : WordPress et les extensions se mettent à jour depuis l'administration (Tableau de bord >
  Mises à jour), après une sauvegarde ; le thème et BCS Core comme à la section 5.3.

## 10. Annuler

Du plus léger au plus radical. Chaque commande d'annulation accepte aussi `--dry-run`.

**Annuler la migration** (les pages redeviennent exactement ce qu'elles étaient, mêmes IDs), dans l'ordre
**inverse** :

```bash
wp bcs comptes-rendus titres --annuler
```

```bash
wp bcs agenda reconstituer --annuler
```

```bash
wp bcs agenda importer --annuler
```

```bash
wp bcs comptes-rendus formulaire --annuler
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
Les pages dont le contenu a été remplacé par une composition (section 6) gardent leurs anciennes versions dans
**Révisions** (panneau Page de l'éditeur) : rétablir celle d'avant la mise en ligne.

**Restaurer la sauvegarde** (dernier recours) : espace client OVH > Bases de données > « ⋯ » > **Restaurer une
sauvegarde** (celle de la section 4), et renvoyer par FTP le dossier `wp-content` sauvegardé. Ou, avec SSH :

```bash
wp db import sauvegarde-avant-bcs.sql
```

## 11. Et un serveur MCP WordPress ?

Un serveur MCP relie un assistant comme Claude à un site WordPress, au moyen d'une extension installée sur le
site et d'un compte avec un mot de passe d'application. Il ne simplifie pas cette mise en production :

- il passe par l'API de WordPress, qui **ne sait pas installer un thème ou une extension à partir d'un ZIP**
  (seulement depuis le répertoire officiel de wordpress.org) : il faut de toute façon la section 5 ;
- il ne lance pas WP-CLI, donc pas la migration (section 7) ;
- il agirait **directement sur la production**, alors que la règle du projet est que tout se prépare et se
  teste dans l'aperçu Playground, et que toute transformation a un essai à blanc et une annulation.

Il pourrait servir **plus tard**, une fois le site en ligne, pour des vérifications en lecture seule (repérer les
résultats sans feuille, les liens cassés…), avec un compte dédié aux droits limités et un mot de passe
d'application révocable à tout moment (Comptes > Profil). À décider ensemble à ce moment-là.

## 12. Réduire le coût de l'hébergement (dernière étape)

À faire **après** la mise en ligne : ne rien changer à l'hébergement pendant la migration.

### 12.1 Savoir ce que couvrent les 150 € par an

Sur les factures (section 1.1), trois lignes possibles : l'**hébergement**, le **nom de domaine**, et des
**e-mails** en option. Ordres de grandeur affichés par OVH en décembre 2026, **à revérifier** (la grille des
offres a changé en mai 2026, et les prix d'appel de première année ne valent pas pour un renouvellement) :

| Offre OVH | Renouvellement affiché, engagement 12 mois | Par an, TVA comprise (environ) | SSH |
|---|---|---|---|
| Perso | 5,99 € HT par mois | 86 € | Non |
| Pro | 9,99 € HT par mois | 144 € | Oui |

Un domaine en `.com` coûte en plus une quinzaine d'euros par an. 150 € par an correspond donc probablement à
l'offre Pro, ou à une ancienne offre au prix voisin. Sources : [offres d'hébergement OVHcloud](https://www.ovhcloud.com/fr/web-hosting/),
[annonce de la grille 2026](https://blog.ovhcloud.com/en-webhosting-2026/).

### 12.2 Les pistes, de la plus simple à la plus lourde

1. **S'engager plus longtemps** : OVH affiche un prix mensuel plus bas sur 24 ou 36 mois, payé d'avance.
2. **Passer à l'offre Perso** une fois la migration faite : le SSH ne sert plus (les mises à jour du thème et
   de l'extension se font par téléversement, section 5.3). À vérifier avant : l'espace disque utilisé par le
   site (médias compris) tient dans l'offre, et les adresses e-mail du club y sont incluses. Une économie de
   l'ordre de 60 € par an, aux prix ci-dessus.
3. **Supprimer les options inutiles** : adresses e-mail que personne ne lit, options ajoutées au fil des ans.
4. **Changer d'hébergeur** : possible (le nom de domaine peut rester chez OVH), mais c'est un déménagement complet
   du site (fichiers, base, e-mails), avec une coupure possible. À n'envisager que si l'écart de prix le justifie,
   et à préparer comme la mise en production : sauvegarde, essai, annulation possible.

Une association ne récupère en général pas la TVA : comparer les prix **TVA comprise**, et au prix de
renouvellement, pas au prix de la première année.
