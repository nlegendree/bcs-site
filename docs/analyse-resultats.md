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

### Taxonomies (filtres de l'archive = liens vers leurs archives)

| Taxonomie | Adresse | Valeurs pré-remplies | Saisie |
|---|---|---|---|
| `bcs_type` | `/resultats/type/individuel/` | Individuel, Équipe | 2 gros boutons radio en tête du formulaire |
| `bcs_discipline` | `/resultats/discipline/libre/` | Libre, Bande, 3 Bandes, Cadre, 4 Billes, 5 Quilles | Liste (dernière utilisée par défaut) |
| `bcs_niveau` | `/resultats/niveau/r4/` | R1, R2, R3, R4, R (régional), N1, N2, N3, Promotion | Liste (individuel seulement) |
| `bcs_equipe` | `/resultats/equipe/d1/` | Deux familles (taxonomie hiérarchique) : **Championnat Pierre Lescaut** (Ligue de Normandie) → D1 à D7 ; **Championnats de France par équipes** (FFB, qualificatifs pour la finale de France) → JDS F3, JDS F4, 3 Bandes D4. Équipes 2026/2027 : D1, D4, D6, JDS F3. | Liste groupée par famille (équipes seulement). Les noms FFB changent : le président peut ajouter une équipe à la volée. |
| `bcs_saison` | `/resultats/saison/2026-2027/` | 2012/2013 à 2026/2027 | **Calculée** depuis la date (saison du 1er septembre au 31 août), jamais saisie |

Le type est une taxonomie, et non un simple champ, pour que le filtre « Type » de la maquette 08 soit lui aussi un
lien vers une archive, sans JavaScript.

### Champs (`register_post_meta`, `show_in_rest`, types stricts, nettoyés)

Communs :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_date` | chaîne `AAAA-MM-JJ` | Date de la compétition (date du jour par défaut) |
| `bcs_tour` | chaîne (liste) | 1er tour, 2e tour, 3e tour, 4e tour, Prologue, Journée 1 à 3, Finale départementale, Finale de ligue, Finale de France, Autre |
| `bcs_lieu` | chaîne | Ville ou salle (« Cany-Barville, Fécamp, Oissel et Rouen » permis) |
| `bcs_feuilles` | tableau d'objets | Une ligne par poule ou par match : `libelle` (« Poule B », « Match aller »), `fichier` (ID média : PDF ou image), `apercu` (ID média image, facultatif), `url` / `apercu_url` (anciennes adresses, pour les résultats migrés), `attente` (booléen). Une feuille sans fichier est « en attente » et s'affiche comme telle. |
| Image mise en avant | ID média | Photo de la journée, facultative (image mise en avant de WordPress, reprise telle quelle par les listes du site) |
| `bcs_origine` | objet | Rempli par la migration : type et parent d'origine, contenu HTML d'origine. Sert à `--annuler`, jamais affiché. |

Individuel (maquette 09) :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_joueurs` | tableau d'objets | Une ligne par joueur du BCS : `nom`, `place` (entier : 1 → « 1er »), `precision` (« de poule » par défaut, « du tour », « de la finale »), `points` (entier), `moyenne` (décimal, affiché « 4,00 »), `serie` (entier, meilleure série), `note` (un petit mot facultatif sur le joueur). Seul le nom est obligatoire ; « Statistiques non renseignées » sinon. Le meilleur classement est mis en avant automatiquement. |

Équipes (maquette 10) :

| Méta | Type | Contenu |
|---|---|---|
| `bcs_adversaire` | chaîne | « La Saussaye A » |
| `bcs_domicile` | booléen | Réception (vrai) ou déplacement |
| `bcs_matchs` | tableau d'objets | Une ligne par match : `libelle` (« Aller », « Retour », vide si match simple), `bcs` et `adverse` (entiers). **Total et issue (Victoire / Nul / Défaite) calculés**, jamais saisis. |
| `bcs_joueurs_equipe` | tableau d'objets | Facultatif : `nom` et un résultat par match (`victoire` / `nul` / `defaite`). |

| `bcs_agenda_id` | entier | Lien vers la date d'agenda dont le résultat est issu (vide pour les anciens résultats) |
| `bcs_leger` | booléen | Fiche légère issue d'un sommaire 2012-2016 (pas de joueurs ni de feuilles) |

### Titre

- **Généré** depuis les champs, au format des 518 titres existants, et modifiable :
  « Libre R4 T2 – 6 décembre 2026 », « Équipe D1 – 1 décembre 2026 », « Équipe JDS F3 – 14 novembre 2026 ».
- Le haut de la fiche affiche le titre lisible de la maquette, lui aussi calculé :
  « Libre R4, 2e tour », « D1, réception de La Saussaye A ».

### Type de contenu `bcs_agenda` : l'Agenda

Une fiche par date du club, de tous types (maquette 11) : compétition individuelle, rencontre par équipes,
séance de formation, vie du club.

- Admin : menu **« Agenda »**, « Ajouter une date », et **« Ajouter plusieurs dates »** (un tableau, une ligne par date,
  pour recopier d'un coup le calendrier de la Ligue en début de saison). Bouton « Dupliquer » sur chaque date.
- Site : la page Agenda (140) et les zones « Agenda » de l'accueil, de Compétitions, de Formation et de Vie du club
  listent les dates à venir, filtrables par type (liens, sans JavaScript). Pas de page par date (l'agenda est une liste).
- Flux `/agenda.ics` : les membres peuvent s'abonner à l'agenda du club depuis l'application Agenda de leur téléphone.
- Taxonomies partagées avec les résultats : `bcs_discipline`, `bcs_niveau`, `bcs_equipe`, et `bcs_genre`
  (Individuel, Équipe, Formation, Vie du club : les pastilles de la maquette 11).

| Méta | Type | Contenu |
|---|---|---|
| `bcs_date` | chaîne `AAAA-MM-JJ` | Jour |
| `bcs_heure` | chaîne | Horaire libre et facultatif (« 18 h – 19 h débutants, 19 h – 20 h initiés ») |
| `bcs_tour`, `bcs_lieu`, `bcs_adversaire`, `bcs_domicile` | comme les résultats | Pour les compétitions |
| `bcs_engages` | tableau d'objets | Joueurs du BCS engagés : `nom`, `poule` (« Poule B »), `lieu` de la poule |
| `bcs_note` | chaîne | Une phrase facultative (« poules A et D sans sottevillais ») |
| `bcs_resultat_id` | entier | Lien vers le résultat saisi (rempli automatiquement) |

Le titre est généré (« 2e tour de Libre R4 », « D1 reçoit Lisieux », « Formation : débutants et initiés »).

**Une compétition saisie une fois** : sur une date passée sans résultat, le bouton **« Saisir le résultat »** ouvre
le formulaire de résultat pré-rempli (type, discipline, niveau, tour, date, lieu, adversaire, joueurs engagés et
une feuille « en attente » par poule). L'agenda affiche alors « Voir le résultat », la fiche résultat affiche la
prochaine date de la même discipline ou équipe, et le tableau de bord compte les **résultats à saisir**.

Le type de résultat (`bcs_type`) et le genre de date (`bcs_genre`) sont deux taxonomies distinctes : un résultat
n'est jamais « Formation » ou « Vie du club ».

### Comptes rendus : les Articles

- Les Articles de WordPress, renommés « Comptes rendus » dans l'admin (« Ajouter un compte rendu »), avec une
  mise en page prête à remplir (date et lieu, texte, galerie native), insérée à la création.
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
| Joueurs et classements | Non automatisé (phrases libres trop variées) : le texte reste dans le commentaire du club |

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
| « En attente » écrit en texte, puis la page réécrite (jusqu'à 5 versions) | On publie tout de suite avec la feuille « en attente » ; le tableau de bord la signale ; la compléter = déposer le fichier. |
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
