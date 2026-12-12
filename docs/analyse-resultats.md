# Résultats du club : analyse de l'existant et modèle de données

Phase 0 de l'admin simplifiée. Analyse faite sur l'export du 9 décembre 2026
(`tools/export/data/pages.json`, 684 pages publiées, contenu rendu). Les chiffres viennent d'un script
d'analyse ; la migration (phase 3) refera ce travail en PHP, page par page, avec un rapport CSV.

## 1. Pages reconnues comme résultats

**518 pages de résultats** : 322 individuelles, 196 par équipes.

Une page est reconnue si son titre contient une date (« … – 6 décembre 2026 ») ou si elle commence par la phrase
type « Résultats des Tournois, vous trouverez ici… » (498 pages sur 518). On écarte :

- 7 pages de la Vie du club (assemblées générales, randonnée, « Billard et pétanque ») ;
- 2 « Soirée 5 Quilles » (20 février 2026, 21 mars 2025) : soirées amicales du club, pas des compétitions.

Où elles sont rangées : 241 sous Compétitions (43), 276 à la racine (sans parent, surtout depuis 2022), 1 sous un sommaire de saison.
Publiées par le président (auteur 7) : 518 sur 518.

| Saison | Résultats | | Saison | Résultats |
|---|---|---|---|---|
| 2016/2017 | 60 | | 2021/2022 | 31 |
| 2017/2018 | 70 | | 2022/2023 | 51 |
| 2018/2019 | 64 | | 2023/2024 | 51 |
| 2019/2020 | 41 | | 2024/2025 | 64 |
| 2020/2021 | 4 | | 2025/2026 | 60 |
| | | | 2026/2027 | 17 |

(5 pages sans date dans le titre, voir les cas ambigus.)

### Pages « liste » tenues à la main

16 pages ne sont pas des résultats mais des **sommaires de saison**, que le président met à jour à chaque résultat :
« Résultats sportifs » (14916, saison en cours), « Résultats sportifs saison 2025/2026 » (16734), 2024/2025 (15797),
2023/2024 (14875), 2022/2023 (14237), 2021/2022 (13375), 2020/2021 (12726), 2019/2020 (12374), 2018/2019 (11450),
2017/2018 (9728), 2016/2017 (8296), 2015/2016 (7114), 2014/2015 (5937), 2013/2014 (4668), 2012/2013 (3331)
et « Archives compétition » (7193).

Les sommaires 2016 à 2027 pointent tous vers des pages qui existent (520 liens). Ceux de **2012 à 2016** (3331, 4668,
5937, 7114) pointent vers **289 pages qui n'existent plus** dans l'export : leur texte (titre et une ligne par
rencontre) est la seule trace de ces quatre saisons.

## 2. Formats de titres

102 variantes d'écriture, mais une seule structure : **« Discipline Niveau Tour – date »** pour l'individuel,
**« Équipe Division – date »** pour les équipes. Les plus fréquentes :

| Pages | Forme | Exemple |
|---|---|---|
| 155 | Equipe Dn – date | Equipe D4 – 08 Avril 2025 |
| 71 | Libre Rn Tn – date | Libre R4 T2 – 6 décembre 2026 |
| 28 | Bande Rn Tn – date | Bande R1 T1 – 29 Novembre 2026 |
| 27 | Libre N3 Tn – date | Libre N3 T1 – 13 octobre 2024 |
| 25 | 3 Bandes Rn Tn – date | 3 Bandes R2 T1 – 22 Novembre 2026 |
| 23 | PL Dn – date | PL D3 – 10 Février 2026 |
| 12 | Cadre N3 Tn – date | Cadre N3 T2 – … |
| 8 + 5 | Cadre 42/2 N3 / R Tn – date | Cadre 42/2 R T1 – … |
| 6 + 6 + 3 | 4 Billes (Rn) Tn – date | 4 Billes – T1 – 09 Octobre 2016 |
| 61 | Finales | Libre R1 Finale Départementale – …, Finale de Normandie Libre R2 – …, 4 Billes R2 FL – … |
| 13 | 5 Quilles | 5 Quilles J2 – …, 5 Quilles – Prologue – …, 5 Quilles – Finale de Ligue – … |

Ce qu'on en tire, sur les 518 pages :

- **Discipline** : Libre 130, Cadre 53, 3 Bandes 50, Bande 45, 4 Billes 27, 5 Quilles 22. Toujours trouvée pour l'individuel.
- **Niveau** : R1 74, R2 55, R3 29, R4 31, R (régional, au cadre) 20, N3 78, F4 4. Absent pour 5 Quilles et 4 Billes
  sans niveau (normal : ces compétitions n'en ont pas toujours).
- **Tour** : T1 88, T2 77, T3 70, T4 6, J1 à J3 (5 Quilles) 7, Prologue 5, Finale de ligue / de Normandie 37,
  Finale départementale / de district 24.
- **Équipes** : 196 pages, toutes avec leur division (D1 14, D2 45, D3 26, D4 24, D5 40, D6 34, D7 9).
  « Equipe Dn » et « PL Dn » désignent **la même compétition**, le championnat de Normandie Pierre Lescaut
  (190 pages). S'y ajoutent les Jeux de série (« Equipe JDS F4 », 6 pages) et le 3 Bandes par équipes D4 (3 pages).

### Cas ambigus (à traiter à la main ou à accepter tels quels)

- 5 titres sans date : « 5 Quilles – Prologue » (15045 et 14381), « Cadre N3 42/2 Finale de Normandie » (13121),
  « Cadre 42/2 N3 – Finale de Ligue » (9407), « Bande R1 T2 Cany » (9083). La migration prendra la date de
  publication de la page, et le signalera dans le rapport.
- 2 dates incohérentes avec la publication : « 3 Bandes N3 T1 – 23 Octobre 2023 » publiée le 24 octobre **2022**
  (13488, faute de frappe probable sur l'année), « 4 Billes R2 Finale de Ligue – 4 Mai 2024 » publiée en novembre 2024 (15063).
- Le **Cadre 42/2** (14 pages) est une variante du cadre, pas une discipline à part.
- « R » seul (Cadre R, Cadre Rég) = niveau régional sans numéro.
- 4 Billes « FL Féminines » et « U17 » (catégories) : seuls de leur espèce.
- Majuscules au hasard (« CADRE », « 5 QUILLES », « BANDE ») et tirets variés (–, -, sans tiret).

## 3. Feuilles de match

- **Images** : 742 scans de feuilles (JPG), presque tous avec leur ID de média WordPress (`wp-image-16983`) :
  1 par page pour 336 pages, 2 pour 151, 3 à 5 pour 32.
- **PDF** : 597 liens, tous dans la médiathèque (`/wp-content/uploads/`), précédés de « Le pdf ici : » (554 fois).
  1 par page pour 449 pages, 2 à 4 pour 67. La même feuille est donc **en double** : image pour l'aperçu, PDF pour télécharger.
- **Libellés** : « Poule B », « A Oissel : », « Aller / Retour »… dans 51 pages, en italique ou en texte libre.
- **« En attente »** : 8 pages, écrit de 4 façons : « Poule C, En attente », « Le pdf ici : En attente »,
  « A Fécamp, en attente… », « En attente des résultats… ». C'est exactement l'état à remplacer par le champ
  « en attente » de la fiche.
- Décor recopié à chaque fois : la phrase d'intro (498 pages) et l'image `sport.jpg` (472 pages). La migration les retire.

## 4. Extensions dont le contenu dépend

- **FooGallery** : installée en production mais **utilisée dans aucune page**. Inutile dans le blueprint.
- **Flash Gallery (« flgallery »)** : 253 pages (vie du club, soirées, assemblées) contiennent encore
  `[flgallery id=301 /]`. L'extension n'existe plus : ce texte brut **s'affiche tel quel** sur le site actuel
  et dans l'aperçu, à la place des galeries. Aucune page de résultat n'est concernée.
- Contact Form 7 : formulaire de contact uniquement (déjà dans le blueprint).
- Aucun autre code court ni bloc d'extension dans le contenu.

## 5. Autres contenus à contribution occasionnelle

| Contenu | Aujourd'hui | Proposition |
|---|---|---|
| Sommaires de saison (16 pages) | Mis à jour à la main à chaque résultat | **Remplacés** par l'archive des résultats filtrée par saison : les 16 sommaires redirigent (301) vers leur saison. Les ~290 lignes des sommaires 2012-2016 (dont les pages ont disparu) deviennent des **fiches résultat légères** (titre, date, discipline ou équipe, lieu), et les anciens liens `?page_id=` de ces années mènent à leur fiche. |
| Agenda (page 140, 484 modifications) | Page rédigée à la main, joueurs par poule réécrits | **Agenda dans l'admin** (type de contenu `bcs_agenda`), lié aux résultats : voir section 6. Les ~30 dates à venir de la page 140 sont importées (essai à blanc, rapport) ; la page 140 garde son ID et affiche la liste automatique de la maquette 11. Google Agenda et ICS Calendar ne sont plus nécessaires. |
| Fiches techniques (4 pages, 74 fiches) | Composant « liste de fiches » ; dernières fiches parues en 2002-2004 | Pas de type de contenu (ajouts très rares) : une composition **« Une fiche technique »** à insérer (image, titre, date, PDF), verrouillée en contentOnly comme les autres pages fixes. |
| Calendriers des compétitions (PDF par saison) | Bloc Fichier dans la page Calendriers | Remplacer le fichier et la date de version, page verrouillée en contentOnly (phase 4). |
| Comptes rendus de la vie du club (environ 5 par an : galette, Beaujolais, AG, soirées) | Pages créées à la main, mise en page variable | **Articles de WordPress renommés « Comptes rendus »**, mise en page prête à remplir ; la centaine de pages existantes y est convertie (même ID, réversible) ; les « temps forts » de Vie du club se remplissent seuls. |
| Tarifs, horaires, bureau, textes des pages | Blocs libres | Verrou contentOnly (phase 4). |
| Partenaires (logos du bandeau) | Partie de modèle, réservée à l'administrateur | Inchangé (changement rare, fait par l'administrateur). |
| Galeries `[flgallery]` mortes (253 pages) | Texte brut affiché | BCS Core masque ce code court (rien ne s'affiche à la place) ; le contenu n'est pas modifié. Les photos de ces galeries sont perdues. |

## 6. Modèle de données proposé

Tout vit dans `plugins/bcs-core` (le contenu survit à un changement de thème).

### Type de contenu `bcs_resultat`

- Archive `/resultats/`, fiche `/resultats/<titre>/`, icône « trophée » (dashicons-awards).
- Libellés : « Résultats », « Ajouter un résultat », « Modifier le résultat », « Tous les résultats ».
- Saisie dans un **formulaire** (pas l'éditeur de blocs). Le commentaire du club est le contenu de la fiche
  (`post_content`), saisi dans un éditeur de texte minimal (« Le mot du club », pour dire un petit mot en plus) : il reste cherchable par la recherche du site.

### Taxonomies (filtres de l'archive)

| Taxonomie | Adresse | Valeurs pré-remplies | Saisie |
|---|---|---|---|
| `bcs_type` | `/resultats/type/individuel/` | Individuel, Équipe | 2 gros boutons radio en tête du formulaire |
| `bcs_discipline` | `/resultats/discipline/libre/` | Libre, Bande, 3 Bandes, Cadre, 4 Billes, 5 Quilles | Liste (dernière utilisée par défaut) |
| `bcs_niveau` | `/resultats/niveau/r4/` | R1, R2, R3, R4, R (régional), N1, N2, N3, Promotion | Liste (individuel seulement) |
| `bcs_equipe` | `/resultats/equipe/d1/` | Deux familles (taxonomie hiérarchique) : **Championnat Pierre Lescaut** (Ligue de Normandie) → D1 à D7 ; **Championnats de France par équipes** (FFB, qualificatifs pour la finale de France) → JDS F3, JDS F4, 3 Bandes D4. Équipes 2026/2027 : D1, D4, D6, JDS F3. | Liste groupée par famille (équipes seulement). Les noms FFB changent : le président peut ajouter une équipe à la volée. |
| `bcs_saison` | `/resultats/saison/2026-2027/` | 2012/2013 à 2026/2027 | **Calculée** depuis la date (saison du 1er septembre au 31 août), jamais saisie |

**Filtres de l'archive (phase 2).** Les rangées de pastilles cliquables de la maquette 08 étaient trop longues
(15 saisons, 6 disciplines, 10 équipes) et peu pratiques sur téléphone. Elles sont remplacées par un formulaire sans
JavaScript : quatre listes déroulantes (Saison, Type, Discipline, Équipe), deux par ligne sur téléphone, et un bouton
« Afficher ». Il envoie les paramètres des taxonomies (`/resultats/?bcs_saison=2026-2027&bcs_type=equipe`) ; un filtre
laissé sur « Toutes » disparaît de l'adresse. Les filtres choisis sont surlignés en bleu, avec un lien « Effacer les filtres ».

Le type est une taxonomie, et non un simple champ, pour que le filtre « Type » de la maquette 08 soit lui aussi un
lien vers une archive, sans JavaScript.

### Champs (`register_post_meta`, `show_in_rest`, types stricts, nettoyés)

Communs :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_date` | chaîne `AAAA-MM-JJ` | Date de la compétition (date du jour par défaut) |
| `bcs_tour` | chaîne (liste) | 1er tour, 2e tour, 3e tour, 4e tour, Prologue, Journée 1 à 3, Finale départementale, Finale de ligue, Finale de France, Autre |
| `bcs_lieu` | chaîne | Ville ou salle (« Cany-Barville, Fécamp, Oissel et Rouen » permis) |
| `bcs_feuilles` | tableau d'objets | « Poules et feuilles de match » : une ligne par poule ou par match : `libelle` (« Poule B », « Match aller »), et pour une compétition individuelle `lieu` de la poule, `joueurs` (nombre de joueurs), `vainqueur` (ID du joueur) et `vainqueur_nom` quand la poule est gagnée par un joueur d'un autre club ; `fichier` (ID média : PDF ou image), `apercu` (ID média image, facultatif), `url` / `apercu_url` (anciennes adresses, pour les résultats migrés), `attente` (booléen). Une feuille sans fichier est « à déposer » : signalée dans l'administration ; sur le site, sa carte dit « La feuille de match n'a pas encore été déposée sur le site » et mène aux feuilles de la Ligue de Normandie. |
| Image mise en avant | ID média | Photo de la journée, facultative (image mise en avant de WordPress, reprise telle quelle par les listes du site) |
| `bcs_origine` | objet | Rempli par la migration : type et parent d'origine, contenu HTML d'origine. Sert à `--annuler`, jamais affiché. |

Individuel (maquette 09) :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_joueurs` | tableau d'objets | Une ligne par joueur du BCS : `joueur` (ID dans la liste des joueurs), `nom`, `poule` (« Poule B »), `place` (entier : 1 → « 1er »), `precision` (« de poule » par défaut, « du tour », « de la finale »), `victoires`, `nuls`, `defaites`, `distinction` (qualifié pour la finale départementale, de Normandie, de France ; champion départemental ; vice-champion ou champion de Normandie, de France), `forfait` (booléen), et dans « Plus de chiffres » `mg` (moyenne générale), `mp` (moyenne particulière), décimaux à **trois décimales** (« 1,843 »), `serie` (MS, meilleure série), `points` ; `note` (un petit mot facultatif). Seul le nom est obligatoire. Les joueurs s'affichent par place, les forfaits en dernier, sans commentaire. |

Équipes (maquette 10) :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_adversaire` | chaîne | « La Saussaye A » |
| `bcs_domicile` | booléen | Réception (vrai) ou déplacement |
| `bcs_matchs` | tableau d'objets | Une ligne par match : `adversaire` (club rencontré ; vide : l'adversaire de la rencontre), `libelle` (« Aller », « Retour », vide si match simple), `bcs` et `adverse` (entiers). Les matchs sont regroupés par club (`bcs_core_rencontres()`) : une journée à trois équipes donne deux rencontres. **Totaux et issues (Victoire / Nul / Défaite) calculés**, jamais saisis. |
| `bcs_joueurs_equipe` | tableau d'objets | Facultatif : `joueur` (ID), `nom`, `mode` (mode de jeu du joueur dans la rencontre : Libre, Bande, 3 Bandes…, chaque joueur pouvant jouer un mode différent), le bilan de la journée `victoires`, `nuls`, `defaites` (les anciennes saisies « un résultat par match » sont converties), `mg`, `mp`, `serie` (MS), `avant` (⭐ belle performance à mettre en avant, cochée à la main), `note`. |
| `bcs_classement` | entier | Classement final de l'équipe (facultatif, en fin de championnat) |
| `bcs_distinction` | chaîne (liste) | Championne de Normandie, vice-championne de Normandie, qualifiée pour la finale de France, championne de France |

| `bcs_agenda_id` | entier | Lien vers la date d'agenda dont le résultat est issu (vide pour les anciens résultats) |
| `bcs_leger` | booléen | Fiche légère issue d'un sommaire 2012-2016 (pas de joueurs ni de feuilles) |

### Liste des joueurs : taxonomie `bcs_joueur`

- Un terme par joueur, du club **ou d'un autre club** (vainqueurs de poule cités), sans page publique pour l'instant.
  Attachée aux résultats, aux dates d'agenda et aux comptes rendus (panneau « Joueurs » de l'éditeur).
- Fiche : `bcs_club` (« Billard Club Sottevillais » par défaut), `bcs_feminin` (accord « championne », « qualifiée »,
  deviné du prénom et modifiable), `bcs_variante` (autres écritures repérées, « Pascal Ipolitto »), `bcs_import`.
- Un nom saisi est retrouvé sans tenir compte des accents ni des majuscules (« cedric legendre » → « Cedric Legendre »),
  et réécrit comme dans la liste ; un nom inconnu rejoint la liste. Le club se remplit tout seul pour un joueur connu.
- Remplie au départ par **`wp bcs joueurs importer [--dry-run] [--annuler] [--rapport=joueurs.csv]`**, qui lit tous les
  résultats, comptes rendus et pages : environ 150 joueurs, avec leur club d'après la mention la plus récente
  (« Laurent Neveu de Maromme »), les variantes d'écriture fusionnées sous la forme la plus fréquente. Le rapport CSV
  permet de relire la liste ; `--annuler` retire les joueurs importés qui ne sont encore utilisés nulle part.
  Le blueprint de Playground lance l'import ; aucune liste de noms n'est committée.

### Effectif des équipes

- Sur la fiche d'une équipe (Résultats › Équipes › D1) : `bcs_effectif`, les joueurs de l'équipe cette saison,
  remplaçants compris, avec leur mode de jeu habituel.
- Dans le formulaire de résultat, « **Qui a joué ?** » : une case par joueur de l'effectif ; cocher ajoute sa ligne
  avec son mode de jeu, décocher la retire. Tout reste modifiable. Sans JavaScript, on saisit les lignes à la main.

### Titre

- **Titre standard**, le même partout (agenda, liste des résultats, cartes, fiche) : mode de jeu, catégorie, phase.
  « Libre R4 – Tour 2 », « PL D1 – Journée 3 », « JDS F3 – Finale de ligue ». Pour une équipe, le « mode » est
  l'équipe : « PL » (Pierre Lescaut) devant les divisions du championnat Pierre Lescaut, « JDS F3 » ou « 3 Bandes D4 »
  pour les équipes de la FFB (`bcs_core_libelle_equipe()`).
- Généré depuis les champs tant qu'on ne l'a pas changé à la main (`bcs_titre_auto` retient le dernier titre généré) :
  un titre réécrit à la main est gardé. L'adresse reprend le titre et la date (`/resultats/pl-d1-journee-3-29-novembre-2026/`).
- L'onglet du navigateur ajoute la date : « PL D1 – Journée 3 – 29 novembre 2026 ».

### Type de contenu `bcs_agenda` : l'Agenda

Une fiche par date du club, de tous types (maquette 11) : compétition individuelle, rencontre par équipes,
séance de formation, vie du club.

- Admin : menu **« Agenda »**, « Ajouter une date », et **« Ajouter plusieurs dates »** (un tableau, une ligne par date,
  pour recopier d'un coup le calendrier de la Ligue en début de saison). Bouton « Dupliquer » sur chaque date.
- Site : la page Agenda (140) et les zones « Agenda » de l'accueil, de Compétitions, de Formation et de Vie du club
  listent les dates à venir, filtrables par type (liens, sans JavaScript). Pas de page par date (l'agenda est une liste).
- Flux `/agenda.ics` (`includes/flux-agenda.php`) : les membres s'abonnent à l'agenda du club depuis l'application Agenda
  de leur téléphone (bloc « S'abonner » en bas de la page Agenda) ; `?genre=formation` ne garde qu'un type de dates.
- Taxonomies partagées avec les résultats : `bcs_discipline`, `bcs_niveau`, `bcs_equipe`, et `bcs_genre`
  (Individuel, Équipe, Formation, Vie du club : les pastilles de la maquette 11).

| Méta | Type | Contenu |
|---|---|---|
| `bcs_date` | chaîne `AAAA-MM-JJ` | Jour |
| `bcs_heure` | chaîne | Horaire libre et facultatif (« 14 h »), sauf séance de formation par groupes |
| `bcs_tour`, `bcs_lieu`, `bcs_adversaire`, `bcs_domicile` | comme les résultats | Pour les compétitions |
| `bcs_poules` | tableau d'objets | Compétition individuelle : `nom` (« Poule B »), `lieu`, `joueurs` (nombre) |
| `bcs_engages` | tableau d'objets | Joueurs du BCS engagés : `joueur` (ID), `nom`, `poule` |
| `bcs_groupes` | tableau d'objets | Formation : groupes de la séance (`debutants`, `inities`, `confirmes`…, clé tirée du nom) et leur `horaire` (pré-rempli : horaire habituel du groupe, écran Agenda › Listes) |
| `bcs_seance` | chaîne | Formation : vide pour une séance par groupes, `stage` pour un stage ou une journée ponctuelle (intitulé et horaire libres, pas de groupes) |
| `bcs_animateur` | chaîne | Formation : « Animée par » (Hervé par défaut, puis le dernier saisi) |
| `bcs_modele_cr` | chaîne (liste) | Vie du club : type d'évènement, qui donne la mise en page du futur compte rendu (`jeu`, `festive`, `galette`, `assemblee`, `autre`), deviné d'après le titre ; les anciennes valeurs `tournoi` et `evenement` sont reprises en `jeu` et `festive` |
| `bcs_jeu` | chaîne (liste) | Tournoi ou soirée de jeu : `5-quilles`, `tac-tac`, `petanque`, `casin`, `4-billes`, `3-bandes`, `autre` |
| `bcs_note` | chaîne | Une phrase facultative (« poules A et D sans sottevillais ») |
| `bcs_resultat_id` | entier | Lien vers le résultat saisi (rempli automatiquement) |
| `bcs_compte_rendu_id` | entier | Lien vers le compte rendu écrit depuis cette date (rempli automatiquement) |

Le titre est généré (« 2e tour de Libre R4 », « La D1 reçoit Lisieux », « Formation débutants et initiés ») ;
pour la vie du club et les stages, l'intitulé est écrit à la main (« Galette des rois », « Stage 3 bandes »).
Formation : **« Répéter chaque semaine jusqu'au… »** crée à la publication une séance identique chaque semaine,
chacune modifiable ensuite (vacances, horaire).

**Une compétition saisie une fois** : sur une date passée sans résultat, le bouton **« Saisir le résultat »** ouvre
le formulaire de résultat pré-rempli (type, discipline, niveau, tour, date, lieu, adversaire, joueurs engagés et
poules avec leur lieu et leur nombre de joueurs, une ligne de feuille à compléter par poule). L'agenda affiche alors « Voir le résultat », la fiche résultat affiche la
prochaine date de la même discipline ou équipe, et le tableau de bord compte les **résultats à saisir**.

Le type de résultat (`bcs_type`) et le genre de date (`bcs_genre`) sont deux taxonomies distinctes : un résultat
n'est jamais « Formation » ou « Vie du club ».

### Comptes rendus : les Articles

- Les Articles de WordPress, renommés « Comptes rendus » dans l'admin (« Ajouter un compte rendu »).
- **Cinq formats**, choisis d'après le déroulé de l'évènement et non son nom (114 comptes rendus de 2011 à 2026
  analysés : voir plus bas), compositions du thème proposées à la création d'un article :

  | Format | Parties | Évènements (comptes rendus depuis 2011) |
  |---|---|---|
  | **Tournoi ou soirée de jeu** | la soirée, les sets en images, le podium, pour finir | 5 quilles (17), Tac-Tac (11), casin (8), pétanque (4), 3 bandes, fléchettes, cartes : 43 |
  | **Soirée festive** | en attendant…, le mot du président, le repas, merci | Beaujolais (14), anniversaires du club, pot d'accueil : 18 |
  | **Galette des rois** | le tournoi en images, le podium, les vœux, la galette | 13 |
  | **Assemblée générale** | l'accueil, l'ouverture de la séance, les rapports et les votes, les élections, diplômes et récompenses, le pot de l'amitié, le repas | 15 |
  | **Autre** | libre, rien de verrouillé | Soirée des sportifs, Carrefour des associations, formation, portes ouvertes, visites, randonnées, AG extraordinaire : 25 |

  Chaque partie commence par une phrase d'aide, jamais de faux texte ; les parties ne se déplacent pas mais se
  suppriment ; **une partie laissée vide n'apparaît pas sur le site**.
- Le type d'évènement est choisi une fois, sur la date de l'agenda (deviné d'après le titre). Pour un tournoi ou
  une soirée de jeu, le **jeu** est aussi choisi : le titre du compte rendu porte alors la date complète
  (« Soirée 5 quilles – 20 février 2026 »), ces soirées revenant plusieurs fois par saison. Le format et le jeu
  sont recopiés sur l'article (`bcs_modele_cr`, `bcs_jeu`), pour regrouper les comptes rendus sur la page Vie du club.
- **« Écrire le compte rendu »** depuis une date de vie du club ou de formation : l'article s'ouvre avec le titre de la
  date (« Soirée Beaujolais 2026 ») et la mise en page choisie ; publié, il prend la date de l'évènement et l'agenda
  affiche « Modifier le compte rendu ».
- La centaine de pages de la vie du club (enfants de Vie du club, soirées, galettes, assemblées) est convertie
  avec la même commande que les résultats : même ID, type d'origine mémorisé, `--dry-run` et `--annuler`.
  La liste exacte sort dans le rapport de la commande, à valider avant la conversion réelle.
- Les « temps forts » de la page Vie du club deviennent une liste automatique des derniers comptes rendus.
- Les 20 anciens articles de 2011-2015, déjà retirés et redirigés, ne changent pas.

### Ce que la migration pourra remplir

| Donnée | Taux attendu |
|---|---|
| Type, discipline, date, équipe/division | Quasi toutes les pages (513 dates sur 518, toutes les disciplines et divisions) |
| Niveau et tour | Environ 85 % (le reste n'en a pas, comme 5 Quilles) |
| Feuilles de match (image + PDF + libellé, « en attente ») | Toutes : 742 images et 597 PDF, avec leur ID de média |
| Lieu | Partiel (souvent dans le texte : « à Cany-Barville ») |
| Score par équipes | Environ la moitié, d'après des phrases comme « s'incline 10 à 8 » ou « s'impose 10 à 8 » |
| Joueurs et classements | Lus dans le texte depuis le 10 décembre 2026 (section 16) : 321 compétitions individuelles sur 322 |

Aucune perte : le texte du compte rendu, débarrassé de l'intro et des feuilles reprises dans les champs,
devient le commentaire du club, et le HTML d'origine est conservé dans `bcs_origine`.

## 7. Pratiques à changer (et non à reproduire)

Les habitudes actuelles viennent souvent des limites de l'outil. Le nouveau formulaire ne les recopie pas :

| Aujourd'hui | Demain |
|---|---|
| Chaque feuille déposée deux fois (image pour la voir, PDF pour la télécharger) | **Un seul fichier par feuille** : la photo prise au téléphone ou le PDF reçu. Une image s'affiche directement ; un PDF s'affiche avec son aperçu si l'hébergeur sait le fabriquer, sinon sous forme de carte « Document PDF » avec Ouvrir / Télécharger. Les anciens résultats gardent leurs deux fichiers. |
| Fichiers nommés à la main (« FM_T3_LIBRE R4_19-01-2025_FECAMP_C3 ») | **Renommés automatiquement** au dépôt depuis les champs du résultat : `2025-01-19-libre-r4-t3-poule-c.pdf`. Médiathèque rangée sans effort. |
| Phrase d'intro et image `sport.jpg` recopiées à chaque fois | Supprimées : le modèle de page les remplace. |
| Joueurs et places écrits en phrases (« Frédéric Tedd s'impose… 1ʳᵉ place ») | Une ligne par joueur, avec **les noms déjà saisis proposés** pendant la frappe (aucune faute, aucun nom retapé). |
| Joueurs par poule écrits dans l'Agenda, puis réécrits dans le résultat | Les joueurs engagés sont saisis une fois dans la date d'agenda ; « Saisir le résultat » les reprend, et la date passée affiche « Voir le résultat ». |
| « En attente » écrit en texte, puis la page réécrite (jusqu'à 5 versions) | On publie tout de suite ; la feuille sans fichier n'apparaît pas sur le site, le tableau de bord la signale (« à déposer ») ; la compléter = déposer le fichier. |
| Sommaire de saison mis à jour à la main à chaque résultat | Archive automatique, filtrée par saison. |
| Résultats rangés tantôt sous Compétitions, tantôt à la racine | Plus de rangement à choisir : les filtres font le tri. |
| Saisie pensée pour l'ordinateur | Formulaire utilisable aussi **sur téléphone**, au bord du billard, avec l'appareil photo pour la feuille. |

## 8. Décisions (10 décembre 2026)

- Titres : format existant stocké, titre de la maquette affiché en haut de la fiche.
- Sommaires de saison : tous redirigés ; 2012-2016 transformés en fiches légères.
- Agenda : dans l'admin (`bcs_agenda`), lié aux résultats ; import des dates à venir de la page 140.
- Comptes rendus : Articles renommés, anciennes pages converties.
- Fiches techniques : une composition « Une fiche technique » à insérer.
- Galeries `[flgallery]` : masquées par BCS Core.
- Équipes : Pierre Lescaut (D1 à D7) et Championnats de France par équipes FFB (noms variables).
- Saisie sur ordinateur et sur téléphone : formulaires conçus pour le téléphone d'abord.

## 9. Décisions (10 décembre 2026, suite)

- « Par équipes » devient « Équipes ».
- Liste des joueurs avec leur club (BCS par défaut), remplie depuis tous les contenus du site ; pas de page par joueur.
- Effectif préconfiguré par équipe, « Qui a joué ? » à la saisie ; un mode de jeu par joueur.
- Résultats : MG, MP, MS ; moyennes à trois décimales ; poules (lieu, nombre de joueurs, vainqueur d'un autre club) ;
  V/N/D, bonus, distinction, forfait par joueur ; ⭐ belle performance cochée à la main ; classement final et
  distinction d'équipe.
- Agenda : groupes et horaires de la formation, « Animée par », répétition chaque semaine.
- Comptes rendus : Tournoi interne, Galette des rois, Évènement, Autre ; écrits depuis la date de l'agenda.

## 10. Décisions (10 décembre 2026, fin de la phase 1 bis)

- Comptes rendus : cinq formats, Tournoi ou soirée de jeu (avec le jeu), Soirée festive, Galette des rois,
  Assemblée générale, Autre.
- Formulaires : libellé, aide, puis champ ; les champs d'une même rangée s'alignent par le bas.
- Écran **Agenda › Listes** (éditeurs et administrateurs) : tours et journées (avec leur abréviation pour le titre),
  groupes de formation et leur horaire habituel, lieux. Un tour retiré reste affiché sur les résultats déjà saisis.
  Lien « Modifier la liste » à côté des champs concernés.
- Lieux remplis d'après les anciens résultats : `wp bcs lieux importer [--dry-run] [--annuler]` (une vingtaine de
  lieux, écritures unifiées : « St Nicolas » => Saint-Nicolas-d'Aliermont).
- Formation : « Stage ou journée ponctuelle » à côté de la séance par groupes ; intitulé et horaire libres, sans
  répétition obligatoire.

## 11. Décisions (10 décembre 2026, itération 1 de la phase 2)

- Titre standard des compétitions partout (voir « Titre ») ; plus de « La D4 reçoit… ».
- Points de bonus retirés (administration et site). Zéros jamais affichés ; aucun commentaire sur un forfait ;
  pas de mention « Meilleur résultat du club ».
- Équipes : un bilan par joueur (« 2 victoires, 1 défaite ») au lieu d'un résultat par match ; une journée peut
  opposer le BCS à plusieurs clubs (un score par club, l'un sous l'autre ; aller et retour dessous) ; une feuille
  par rencontre. Score écrit « 20 – 16 », sur fond clair.
- Feuilles de match : PDF, Excel ou photo ; aperçu agrandissable, « Ouvrir » (zoom du navigateur) et
  « Télécharger » ; le vainqueur n'est plus écrit (la feuille le montre). Un tableur a besoin d'un aperçu (image)
  pour s'afficher ; sans aperçu, une vignette « Excel » mène au fichier.
- Liste des résultats rangée comme l'agenda (une ligne par date, par mois) ; cartes « Derniers résultats » réduites à
  la date, aux étiquettes, au titre et au lieu.
- Filtres : listes déroulantes du thème (module `liste.js`, aussi utilisé par le formulaire de contact) ; sur mobile,
  bouton « Filtrer les résultats » qui ouvre le formulaire depuis le bas de l'écran (attribut `popover`, sans JavaScript)
  (remplacé à l'itération 2 par la barre « Filtrer »).
- Agenda : bandeau fixe comme celui des résultats (`bcs/agenda-bandeau`), horaires habituels des groupes de formation
  quand la séance n'en précise pas, adversaire des rencontres par équipes (« contre Club Exemple D »).
- Fil d'Ariane de la fiche résultat : Accueil › Compétitions › Résultats ; sur mobile, un seul lien « ‹ Résultats ».

## 12. Décisions (10 décembre 2026, itération 2 de la phase 2)

- Filtres sur mobile (résultats et agenda) : une barre « Filtrer » collée en bas de l'écran, placée à la fin de la
  liste (`position: sticky`) : elle n'apparaît que lorsque la liste est à l'écran et part avec elle. Elle ouvre le
  panneau des filtres depuis le bas de l'écran (attribut `popover`). Les filtres de l'agenda ne défilent plus sur
  une ligne : ils sont dans ce panneau, un lien par ligne. Sur ordinateur, rien ne change.
- Score d'une rencontre : bloc centré dans la page ; dans la carte, le tiret au centre exact, chaque club de part et
  d'autre avec ses points, l'issue (Victoire, Nul, Défaite) centrée dessous.
- Belle performance : une étoile jaune à côté du mode de jeu (en haut à droite de la carte du joueur sur mobile),
  au lieu d'une pastille « Belle performance » ; le texte reste lu par les lecteurs d'écran.
- Administration : une feuille Excel reçoit son image (photo ou capture de la feuille) dans le même formulaire
  (champ « Image de la feuille Excel », affiché seulement pour un fichier tableur) ; pour un joueur forfait, le
  petit mot et les chiffres se masquent.

## 13. Décisions (10 décembre 2026, itération 3 de la phase 2)

- **Ce qui n'est pas renseigné ne s'affiche pas** : pas d'état « en attente » ni de message de remplacement sur le
  site. Une feuille de match sans fichier n'apparaît pas (la section disparaît s'il n'en reste aucune) ; la
  « prochaine date » d'une fiche disparaît s'il n'y en a pas. Dans l'administration, la ligne reste et le tableau de
  bord compte les feuilles « à déposer ». Les messages de l'agenda (« Aucune date à venir ») restent : ils décrivent
  l'agenda, pas un élément oublié.
- Feuilles de match : plus de case « Retirer ce fichier » ni « Retirer l'image » ; déposer un autre fichier remplace
  le précédent, la croix de la ligne retire la feuille.
- Discipline **Casin** ajoutée aux disciplines par défaut.
- Filtres : après un filtre (ou « Effacer », ou un changement de page), la page s'ouvre sur les filtres et la liste
  (ancre `#resultats`), plus en haut de la page. Les listes s'ouvrent au-dessus du champ quand la place manque en
  dessous, et défilent sans faire défiler la page ; dans le panneau mobile, la liste ouverte est montrée en entier.
- Administration : toutes les listes ont le même aspect, celui des listes du site (module `assets/listes.js`), qu'il
  s'agisse d'une liste fermée (discipline, niveau…) ou d'un champ à suggestions où l'on peut écrire librement (lieu,
  poule, joueur, club). Sur téléphone et tablette, les sélecteurs natifs restent.

## 14. Phase 3 : migration (10 décembre 2026)

Quatre commandes WP-CLI de BCS Core, à lancer **d'abord dans Playground**, jamais directement sur la production.
Chacune a un mode `--dry-run` (rien n'est écrit) et `--annuler` (tout est remis comme avant). L'ordre est celui
du blueprint :

```
wp bcs joueurs importer
wp bcs lieux importer
wp bcs resultats migrer --dry-run --rapport=resultats.csv
wp bcs resultats migrer
wp bcs comptes-rendus migrer --dry-run --rapport=comptes-rendus.csv
wp bcs comptes-rendus migrer
wp bcs agenda importer --dry-run
wp bcs agenda importer
```

### Résultats (`wp bcs resultats migrer`)

- Les **518 pages de résultats** deviennent des fiches Résultat **sous le même ID** : type changé, parent retiré,
  titre standard (« Libre R4 – Tour 2 », « PL D6 » quand la journée n'est pas connue, la variante suit le mode de jeu :
  « Cadre 42/2 R – Tour 1 »), adresse tirée du titre et de la date (`/resultats/libre-r4-tour-2-6-decembre-2026/`),
  date de publication alignée sur la date de la compétition.
- Champs remplis (export du 9 décembre 2026) : date (513 depuis le titre, 5 depuis la date de publication, signalées
  dans le rapport), mode de jeu, catégorie, tour, équipe ; lieu (463 pages ; une compétition à Sotteville devient
  « Au club ») ; pour les **196 rencontres par équipes** : adversaire avec sa lettre quand le texte ou la feuille la
  donne (« Rouen C »), domicile ou déplacement (196), score (188, aller et retour séparés), les trois joueurs de
  l'équipe (196) ; **830 feuilles de match** (libellé, poule, lieu, nombre de joueurs ; PDF et image : le média de la
  médiathèque s'il existe sur le site, sinon l'adresse du fichier sur le site du club) ; joueurs du club cités dans
  les compétitions individuelles, rattachés à leur fiche (283 pages sur 322).
- Le texte reste, sans l'introduction commune, les images et les liens des feuilles (repris dans les champs) :
  c'est « Le mot du club ».
- L'équipe **JDS D4** (2 pages) est ajoutée aux équipes de la FFB, et deux joueurs absents de la liste
  (Jackie Legros, Jan Moree) y sont ajoutés : l'annulation les retire s'ils ne servent plus.
- **Fiches légères** : les **288 lignes** des sommaires 2012-2016, dont les pages ont disparu, deviennent des fiches
  (titre, date, mode de jeu ou équipe, tour, lieu, adversaire), à l'**ID de l'ancienne page** quand il est libre
  (sinon un nouvel ID, retenu dans `bcs_ancien_id`). Leur ancienne adresse `?page_id=` mène à la fiche.
- Les **14 sommaires de saison** (2012/2013 à 2025/2026) sont dépubliés : leur adresse mène à l'archive des
  résultats filtrée sur leur saison (`/resultats/?bcs_saison=2025-2026`). La page Résultats (14916) est l'archive
  elle-même ; la page Archives compétition (7193) reste, et ses liens mènent aux saisons.
- Tout ce que la migration modifie est d'abord copié dans la méta `bcs_origine` (type, parent, titre, adresse,
  contenu, extrait, ordre, dates, modèle, image mise en avant, anciennes adresses retenues par WordPress) :
  `--annuler` remet les pages à l'identique. Vérifié dans Playground : après migration puis annulation, les 684
  pages sont identiques à l'import (contenu, champs, termes, dates, adresses, statuts), deux fois de suite.

### Comptes rendus (`wp bcs comptes-rendus migrer`)

- **114 pages** deviennent des articles (« Comptes rendus ») sous le même ID, avec le même titre, la même adresse,
  le même texte et la même date : les pages rangées sous Vie du club (35), et celles de la racine qui racontent un
  évènement (soirée, galette, assemblée, anniversaire…). Les pages de structure (Vie du club, Archives Animation,
  pages « Archives » de chaque saison, sommaires) restent des pages.
- Mise en page devinée d'après le titre : 44 soirées de jeu (16 de 5 quilles, 10 de Tac-Tac, 8 de casin,
  4 de pétanque, 1 de 3 bandes, 5 autres), 18 soirées festives, 13 galettes, 16 assemblées générales, 23 autres.
- Les anciennes adresses `?page_id=` mènent à l'article (301).

### Agenda (`wp bcs agenda importer`)

- Les dates **à venir** de l'ancienne page Agenda (140) sont reprises dans l'agenda : séances de formation (groupes
  et animateur), rencontres par équipes (adversaire, domicile ou déplacement), compétitions individuelles (poules,
  lieux et joueurs engagés). 24 dates au 10 décembre 2026. Une date déjà présente (même jour, même titre) n'est pas
  reprise ; `--depuis=AAAA-MM-JJ` change la première date reprise.
- La page 140 n'est pas modifiée (son texte ne s'affiche que sans l'extension).

### Affichage

- Une rencontre à l'extérieur n'affiche plus deux fois la ville (« contre Rouen · Rouen ») : « Déplacement ».
- Une rencontre sans score (fiche légère) montre l'adversaire dans l'en-tête de la fiche.
- Une feuille gardée sur le site du club (sans média) s'affiche en image comme les autres.
- Les **temps forts** de la page Vie du club sont une zone automatique du modèle (`bcs/vie-temps-forts`) : les six
  derniers comptes rendus publiés, en cartes (photo, date, titre, début du texte, « Lire le compte rendu »).
  Un compte rendu écrit depuis une date de l'agenda y apparaît dès sa publication. Sans image mise en avant, la
  carte prend la première photo de l'article ; sans compte rendu, la section disparaît.

### Administration

- Dans la liste de l'agenda et sur l'écran d'une date, un résultat ou un compte rendu déjà écrit propose
  « Modifier », « Voir » (une fois publié, sinon son état : brouillon…) et « Mettre à la corbeille ».
  La corbeille libère la date : « Saisir le résultat » ou « Écrire le compte rendu » y revient. Rétabli depuis la
  corbeille, le contenu se relie de nouveau à sa date.

### Aperçu

- Le blueprint lance les commandes après l'import. Tout le contenu fictif des phases 1 et 2 (résultats, dates
  d'agenda, feuilles de match d'exemple) est retiré : l'aperçu ne montre que le contenu réel migré
  (validé le 10 décembre 2026).


## 15. Phase 4 : administration simplifiée (10 décembre 2026)

Pour tout compte connecté qui n'est pas administrateur (Éditeur et inférieurs ; fonction
`bcs_core_admin_simplifiee()`, filtre du même nom). Les administrateurs gardent l'administration complète.
Code : `plugins/bcs-core/includes/simplification.php` et `tableau-de-bord.php`. Rien n'est supprimé : les écrans
masqués restent en place pour les administrateurs.

### Tableau de bord « Que voulez-vous faire ? »

- Un seul panneau, pleine largeur, sans les autres boîtes ni le panneau de bienvenue de WordPress.
- Grosses tuiles, dans l'ordre des usages du club (retour du 10 décembre 2026) : Ajouter une date, Ajouter un
  résultat, Déposer une feuille de match (avec le nombre ; inactive s'il n'y en a aucune), Écrire un compte rendu
  (toujours depuis la date de l'évènement : la liste des évènements à raconter, sinon l'agenda), Modifier une page.
  « Voir le site » est un simple lien au-dessus des tuiles.
- Listes : feuilles de match à déposer (résultats des deux dernières saisons dont une feuille n'a pas de fichier),
  comptes rendus à écrire et résultats à saisir (dates passées de l'agenda, 60 derniers jours, sans contenu lié),
  pages principales en accès direct (Accueil, Jouer au BCS, Formation, Compétitions, Le club, Vie du club,
  Contact ; filtre `bcs_core_pages_principales`), cinq derniers résultats (Modifier · Voir).
- Une feuille en attente se dépose depuis le tableau de bord : choisir le fichier, « Déposer » (formulaire
  `admin-post.php?action=bcs_deposer_feuille`, jeton par résultat). Trois clics, sans ouvrir le résultat.

### Menu et barre d'administration

- Menu : Tableau de bord, Résultats, Agenda, Comptes rendus (les articles, renommés pour tout le monde), Pages du
  site, Médias, Contact (Contact Form 7), Profil. Articles (catégories, étiquettes), Liens, Commentaires, Outils
  et les listes techniques (disciplines, niveaux) sont masqués.
- Barre d'administration : « + Créer » mène à « Ajouter un résultat » ; le sous-menu propose Résultat, Date de
  l'agenda, Compte rendu.

### Pages du site

- La liste ne montre que les pages structurelles (`bcs_core_pages_du_site()`, filtre du même nom), dans l'ordre du
  menu du site, sous le nom du menu ; ni résultats, ni pages retirées, ni filtres ou colonnes inutiles.
- Ces pages, plus Résultats (14916) et Agenda (140), ne peuvent être ni mises à la corbeille, ni changées d'adresse,
  de page parente, d'état ou de modèle (`map_meta_cap`, `wp_insert_post_data`, métadonnée `_wp_page_template`).

### Éditeur

- Une page s'ouvre **en entier** (mode « Afficher le modèle » de WordPress, réglé par le thème :
  `add_post_type_support( 'page', 'editor', array( 'default-mode' => 'template-locked' ) )`) : en-tête, bandeau,
  zones automatiques et pied de page autour du contenu, seul modifiable. Le bandeau montre la vraie rubrique et
  l'extrait (liaisons `bcs/rubrique` et `bcs/chapeau` déclarées aussi dans l'éditeur, `assets/js/liaisons-editeur.js`).
- Pour les administrateurs, « Modifier le site » (barre d'administration, depuis une page) ouvre cette page dans
  l'éditeur du site, et non son modèle, où le contenu n'est qu'un emplacement (« Ceci est le bloc de contenu de
  publication… »). L'en-tête, le pied de page et les modèles restent dans Apparence > Éditeur.
- Un rappel en tête de l'éditeur, pour tous, dit ce qui se modifie ; pas de guide de bienvenue.

- Les sections des compositions ÉDITABLES des pages portent `"templateLock":"contentOnly"` : textes, images, liens
  et cases de tableaux se modifient, pas la structure. La racine des pages est verrouillée (`templateLock: all`)
  et le bouton « Modifier la composition », qui déverrouillerait une section, est masqué.
- Listes qui s'allongent (fiches techniques 213, 215, 219, 222) : la grille « Liste des fiches » est ouverte à
  l'ajout (`templateLock: false`, `allowedBlocks: core/group`), chaque « Fiche » est en `contentOnly`. Ajouter une
  fiche : la dupliquer, ou insérer la composition `bcs/fiche-technique` (« Une fiche technique »), seule
  composition proposée à ces comptes.
- Blocs proposés réduits (`bcs_core_blocs_simplifies`) ; pas d'éditeur de code, pas de verrouillage, pas de
  bibliothèques extérieures.
- Les anciennes pages au contenu « classique » restent modifiables (bloc Classique).

### Formulaires Résultat et Agenda

- Un texte d'aide court, en français simple, sous les champs qui en ont besoin (date, discipline, niveau, tour,
  distinction, nombre de joueurs, petit mot…). Les champs évidents (points, victoires) n'en ont pas, pour ne pas
  alourdir les lignes de joueurs.

### Aperçu

- Le blueprint remplace, dans les pages qui renvoient à une composition, le renvoi par ses blocs, comme en
  production après l'insertion de la composition : le verrouillage s'y voit tel quel.
- Il crée aussi le compte de test `president-test` (mot de passe `president-test`, rôle Éditeur) ;
  `playground/apercu-president.json` (généré par `set-branch.mjs`) ouvre l'aperçu connecté avec ce compte.

## 16. Retours du 10 décembre 2026 : champs lus dans le texte, galeries, en-tête

### Résultats individuels : le classement lu dans le texte

`bcs_core_analyser_classement()` (extension, `extraction-resultats.php`) lit le récit des anciennes pages,
phrase par phrase, et remplit les lignes « Joueurs » de la fiche :

- les joueurs **du club** (liste des joueurs, club BCS, variantes d'écriture comprises), cités en entier ou par
  leur prénom (s'il est porté par un seul joueur du club nommé sur la page, ou dans tout le club) ; un joueur
  suivi d'un autre club (« Cédric Legendre de Rouen », « joueur de La Saussaye ») n'est pas compté ;
- la **poule** : en-tête « – Poule B – Fécamp (5 joueurs) », « Dans la poule A, … », « A Cany, … » ;
- la **place** (« termine 4ème », « la 1ʳᵉ place », « remporte la poule », « termine dernier »),
  le **bilan** (« 3 victoires », « un match nul », « remporte ses 5 matchs », « perd ses 5 matchs »),
  la **distinction** (« champion départemental », « champion de Normandie », « qualifié pour la finale… »),
  le **forfait** ;
- « Il termine 2ème » parle du joueur de la phrase précédente ; « respectivement 2e et 3e » est réparti ;
- le **vainqueur** de la poule quand il vient d'un autre club (« Laurent Miga de Oissel remporte cette poule ») :
  gardé dans la fiche (champ `vainqueur`), mais pas affiché : la feuille de match le montre ; un joueur déjà connu
  garde le club de sa fiche.

Précision de la place : « de la finale » pour une finale, « de poule » s'il y a plusieurs poules, sinon « du tour ».
Les poules gagnent aussi leur lieu et leur taille décrits en phrase (« dans la poule C à Sotteville (6 joueurs) »,
« pour un tour à 4 joueurs », « finale à 6 joueurs »), et les feuilles d'anciennes pages leur lieu (« A Cany, »
au-dessus de l'image). La deuxième page d'une même feuille (« …-20221.jpg », « …-20222.jpg », « …-Oissel-2.jpg »,
ou « …-20221-1.jpg » quand WordPress a ajouté « -1 » à un fichier envoyé deux fois) ne fait plus une deuxième carte.
Un lien collé à un autre (« …2023</a><a href="autre.pdf">&nbsp;</a> », reste de copier-coller de l'ancien site,
qui menait souvent à la feuille d'une autre compétition) et un même PDF lié deux fois sont ignorés. Deux feuilles
d'une rencontre « aller/retour » prennent « Aller » et « Retour », et celles des finales de ligue jouées le même jour
leur catégorie (« Régionale », « Promotion »). Il ne reste qu'une page dont deux feuilles n'ont pas d'intitulé
(modules 5 Quilles de 2017), contre 24 avant.

Sur l'export : 321 compétitions individuelles sur 322 ont leurs joueurs, 540 places sur 594 lignes, et il ne
reste que 4 résultats sans lieu (53 avant). Les cas restants sont un prénom seul porté par plusieurs joueurs du
club (Dominique), et les modules 5 Quilles (liste de joueurs sans place). Pour les saisons 2025-2026 et 2026-2027,
il ne reste que deux feuilles à déposer (Libre R4 – Tour 2, poule C ; Libre R1 – Tour 3, poule B) et deux
rencontres JDS F4 sans score (le texte ne le donne pas).

Le **mot du club** ne garde que le récit : les listes « un joueur par ligne » et les en-têtes de poule, repris
dans les champs, sont retirés ; les photos prises pendant la compétition (« 20250427_175645.jpg », « IMG_… »)
restent dans le texte, au lieu d'être prises pour des feuilles. Le HTML d'origine reste dans `bcs_origine`.

### Feuille pas encore déposée

Exception à la règle « ce qui n'est pas renseigné ne s'affiche pas » : la carte d'une feuille sans fichier reste,
avec « La feuille de match n'a pas encore été déposée sur le site » et le lien vers le dossier des feuilles de la
Ligue de Normandie (filtre `bcs_core_lien_feuilles_ligue`).

### Galeries Flash Gallery

Le masquage annoncé plus haut est en place (`includes/anciens-contenus.php`) : le code court `[flgallery]` ne
s'affiche plus, et les cadres centrés restés vides (`<center>`, `<div align="center">`) disparaissent.
Les photos de ces 253 galeries ne sont pas dans la médiathèque : elles ne peuvent revenir que si leurs fichiers
existent encore sur l'hébergement OVH (dossier de l'ancienne extension).

**À faire quand l'accès au serveur OVH sera ouvert** (lecture seule, rien n'est exécuté sur la production) :
1. retrouver les fichiers des galeries (dossier de l'ancienne extension Flash Gallery, peut-être dans
   `wp-content/uploads/`) et la correspondance entre le numéro de galerie (`id=328`) et ses photos ;
2. ajouter ces photos à la médiathèque, puis mettre à jour les comptes rendus concernés : remplacer
   `[flgallery id=…]` par un bloc Galerie natif, dans une commande réversible (`--dry-run`, `--annuler`, état
   d'origine gardé dans `bcs_origine`), comme les autres migrations ;
3. donner une photo de couverture aux comptes rendus qui n'en ont pas (114 aujourd'hui).

### Retours du 10 décembre 2026 (suite)

- **Joueurs par poule** : quand les joueurs du club sont dans plusieurs poules, la fiche montre un tableau par
  poule (titre, lieu, nombre de joueurs), côte à côte sur un grand écran, l'un sous l'autre sur mobile.
- **Feuilles de match** : la section s'appelle « Feuille de match » ou « Feuilles de match » ; le vainqueur n'est
  plus écrit (il reste dans la fiche, la feuille le montre) ; le bouton s'appelle « Ouvrir ».
- **Une saison à la fois** : l'archive des résultats montre une saison entière, la saison en cours si aucune
  n'est demandée (`bcs_core_saison_affichee()`), avec son titre (« Saison 2026/2027 ») et, en bas, des liens vers
  la saison précédente et la suivante qui gardent les autres filtres. Plus de pagination ; la liste « Saison » des
  filtres n'a plus de choix « Toutes ». Les autres listes du site (recherche, archives) gardent une pagination,
  « Précédent » et « Suivant » au singulier, sans cadre autour des numéros.
- **Prénoms seuls** : « Bruno », c'est Bruno Pierrel (`bcs_core_prenoms_usuels()`, filtre du même nom, pour un
  prénom porté par plusieurs joueurs du club). « Il » ou « Elle » parle du premier joueur cité dans la phrase
  précédente, même d'un autre club, et un titre va avec sa place (champion 1er, vice-champion 2e) : onze titres
  de champion donnés à tort à un joueur du club classé 3e, 4e ou 5e ont disparu.
- **Lieux** : en plus de « à Cany-Barville », le lieu est lu dans « À Cany-Barville, la poule C… », « au Havre »,
  « ce module de Sotteville », « à domicile », « dans la poule A (5 joueurs) à St Nicolas », et dans le nom du
  fichier d'une feuille (« FM T1 LR1 Rouen Poule B.pdf ») quand il ne cite qu'une ville. Sauf après « à » ou un
  tiret, seules les villes des clubs connus comptent (« Poule A Resultats » n'est pas un lieu).

### Divers

- Rubrique des comptes rendus : le nom donné aux articles par le site (« Comptes rendus »), et non « Articles ».
- En-tête dans l'éditeur : le bouton du menu (écran de moins de 1 200 px) gardait les styles des boutons de
  l'administration et s'aplatissait ; son carré de 52 px est maintenant imposé.


### Scores précisés par le club

- **JDS F4** du 6 décembre 2025 (16082, à Bernay) et du 14 février 2026 (16407, contre Bernay) : aller 0-6,
  retour 0-6, d'après le club (les pages n'avaient pas de score). Ils sont donnés à la migration par
  `bcs_core_complements_migration()` (filtre du même nom) : seulement quand la page n'a pas de score, avec la note
  « score précisé par le club » dans le rapport, et défaits par `--annuler` comme le reste.
- Restent à compléter à la main, faute de feuille : Libre R4 – Tour 2 du 6 décembre 2026 (poule C) et
  Libre R1 – Tour 3 du 29 mars 2026 (poule B).

## 17. Phase 5 : test dans Playground (10 décembre 2026)

Scénarios des objectifs joués en tant que `president-test` (rôle Éditeur) dans l'aperçu, avec le CLI de
Playground et un navigateur piloté : chaque clic, chaque caractère tapé et chaque fichier choisi est compté.
Temps estimés avec un modèle prudent pour un public senior : 3 s par clic (viser, lire, cliquer), 0,6 s par
caractère, 15 s pour trouver un fichier, 3 s par écran. Les joueurs se choisissent en tapant 3 ou 4 lettres.

| Scénario | Écrans | Clics | Caractères | Fichiers | Temps estimé | Objectif |
|---|---|---|---|---|---|---|
| Résultat individuel depuis l'agenda (« Saisir le résultat ») : 5 joueurs, 2 poules, places et bilans, 2 feuilles | 3 | 19 | 13 | 2 | **1 min 44** | < 3 min |
| Résultat individuel sans date d'agenda : le même, tout saisi | 3 | 42 | 53 | 2 | **3 min 17** | < 3 min |
| Résultat par équipes : PL D1, aller et retour, 3 joueurs avec bilans, 2 feuilles | 3 | 30 | 34 | 2 | **2 min 29** | < 4 min |
| Feuille en attente complétée, depuis le tableau de bord | 1 | 3 | 0 | 1 | **≈ 25 s** | 3 clics |
| Tarif modifié (page Jouer au BCS) | 2 | 4 | 5 | 0 | **≈ 30 s** | < 1 min |
| Date d'agenda d'une compétition (avant le tour) : 2 poules, 5 joueurs engagés | 3 | 28 | 42 | 0 | 1 min 58 | — |

Le cas individuel retenu est lourd (cinq joueurs dans deux poules, victoires, nuls et défaites, lieux et nombre de
joueurs des poules) : un tour à un ou deux joueurs prend moins de 2 minutes. Saisi depuis l'agenda, comme le
président le fait déjà (les joueurs par poule sont écrits dans l'agenda avant le tour), il tient largement
l'objectif. Avec un modèle plus courant (2 s par clic, 0,3 s par caractère), le cas lourd saisi de zéro prend
2 min 20.

### Ce que les essais ont fait corriger

- **Première mesure : 4 min 08** pour le résultat individuel (55 clics). Corrigé :
  - une **ligne de joueur vide s'ajoute** dès que le dernier joueur est nommé (plus de clic sur « + Ajouter ») ;
  - la **poule passe au joueur suivant** quand il est nommé (on ne la tape qu'au premier joueur de chaque poule) ;
  - **la lettre suffit** : « B » devient « Poule B » (formulaire et enregistrement, `bcs_core_libelle_poule()`),
    pour que le tableau des joueurs retrouve sa feuille (avant : titre « B », lieu et nombre de joueurs perdus) ;
  - chaque poule d'un joueur **ajoute sa ligne** dans « Poules et feuilles de match », et chaque match d'une
    rencontre par équipes (« Aller », « Retour ») la sienne : il ne reste qu'à y déposer le fichier.
  Les mêmes aides valent pour les joueurs engagés et les poules d'une date d'agenda.
- **Adresse sans la date** : un résultat publié depuis le formulaire recevait l'adresse tirée du seul titre
  (`/resultats/libre-r4-tour-2/`), WordPress l'ayant calculée avant BCS Core. Il reçoit maintenant
  `/resultats/libre-r4-tour-2-6-decembre-2026/`, comme les résultats migrés (une adresse écrite à la main, ou
  celle d'un résultat déjà publié, est gardée).
- **Lieu laissé vide** : une compétition dont les poules ont chacune un lieu affiche ces lieux
  (« Fécamp et Rouen », `bcs_core_lieux_des_poules()`), toujours à jour quand une poule change.
- **Effectif d'une équipe** : sans effectif renseigné (cas de toutes les équipes après la migration), « Qui a
  joué ? » propose les joueurs des six derniers résultats de l'équipe, les plus présents d'abord
  (`bcs_core_effectif_recent()`). Avant, il fallait taper chaque nom.

### Documents

- `docs/guide-contribution.md` : une page pour le président (publier un résultat, compléter une feuille,
  modifier un tarif), avec captures (`docs/captures/`, prises dans l'aperçu avec le compte de test).
- `docs/mise-en-production.md` : sauvegarde OVH, installation, réglages, migration en `--dry-run`, lecture des
  rapports, migration réelle, vérifications, annulation.
