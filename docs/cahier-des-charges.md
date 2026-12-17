# Cahier des charges — Jeu de combat au tour par tour

> **Version 1 (brouillon)** — TD PHP, Licence 2 — CNAM
> Statut : à valider par l'équipe pédagogique

---

## 1. Contexte et objectifs pédagogiques

Ce TD a pour but de valider les **bases du langage PHP et de la programmation orientée objet (POO)** au travers d'un petit jeu web de combat au tour par tour entre joueurs.

Il s'adresse à des **débutants en PHP** : le code attendu reste simple (des `if`, des boucles, des classes avec getters), et chaque fichier à compléter contient des indications pas à pas (`TODO`).

Les étudiants **écrivent uniquement le PHP**. Sont fournis :

| Élément | Fourni | À réaliser par l'étudiant |
|---|---|---|
| Vues HTML / CSS (`templates/`) | ✅ | Rendre les vues dynamiques (`echo`, `foreach`, `if`) |
| JavaScript (rafraîchissement du combat, compteur de points) | ✅ | — |
| Script SQL (création des tables + équipements) | ✅ | — |
| Code PHP (classes, contrôleurs, socle MVC) | ❌ | ✅ **Tout**, en suivant les `TODO` |

### Compétences évaluées

**Bases PHP**
- Variables, conditions (`if`), boucles (`foreach`), tableaux
- Formulaires (`$_GET`, `$_POST`) et vérification des données saisies
- Sessions (`$_SESSION`) : savoir qui est connecté
- Redirections (`header('Location: ...')`)
- Nombre aléatoire (`random_int`)

**Programmation orientée objet**
- Classes, objets, propriétés, constructeur, getters
- Encapsulation : propriétés `private` / `protected`
- Constantes de classe (`Personnage::PV_BASE`) et méthode statique
- Héritage (`extends`) et classe abstraite (`Equipement` → `Arme`, `ObjetDefense`)
- *Étape 8 (bonus)* : polymorphisme (`Competence` → `Rage`, `Poison`…) et composition (`Combat` contient deux `EtatCombattant`)
- Chargement automatique des classes (`spl_autoload_register`)

**Architecture MVC**
- Un point d'entrée unique (`index.php?page=...`) et un `switch` pour choisir le contrôleur
- Séparation Modèle (entités + managers) / Vue (templates) / Contrôleur
- Affichage d'une vue dans un layout commun (`extract`, `ob_start`, `ob_get_clean`)
- Message « flash » après une redirection, réponse JSON pour le JavaScript

**Base de données et sécurité**
- **PDO** et **requêtes préparées**
- Mots de passe hachés (`password_hash` / `password_verify`), affichage protégé (`htmlspecialchars`)

---

## 2. Périmètre fonctionnel

### 2.1 Gestion des comptes joueurs

| ID | Exigence |
|---|---|
| CPT-01 | Un visiteur peut **créer un compte** avec un pseudo (unique) et un mot de passe. |
| CPT-02 | Le pseudo fait entre 3 et 20 caractères ; le mot de passe au moins 8 caractères. |
| CPT-03 | Le mot de passe est stocké **haché** (`password_hash`) et vérifié avec `password_verify`. |
| CPT-04 | Un joueur peut **se connecter** et **se déconnecter**. |
| CPT-05 | Les pages du jeu sont inaccessibles sans être connecté (redirection vers la connexion). |
| CPT-06 | Les erreurs de saisie sont affichées sans perdre le pseudo déjà tapé. |

### 2.2 Création et personnalisation du personnage

Chaque compte possède **un seul personnage**, créé après la première connexion. Tant que le personnage n'est pas créé, le joueur est redirigé vers la page de création.

| ID | Exigence |
|---|---|
| PER-01 | Le joueur choisit un **nom** pour son personnage (30 caractères maximum). |
| PER-02 | Le joueur répartit **exactement 10 points** entre 4 caractéristiques : **Force**, **Agilité**, **Défense**, **Vie**. |
| PER-03 | Aucune valeur négative ; 0 est autorisé ; la somme doit être égale à 10. |
| PER-04 | La vérification est faite **en PHP** (le JavaScript fourni n'est qu'une aide). |
| PER-05 | La page d'accueil affiche la fiche du personnage : caractéristiques de base, caractéristiques avec équipement, victoires / défaites. |
| PER-06 | Le personnage n'est modifiable que s'il n'a **aucun combat en cours**. |
| PER-07 | Le joueur choisit un **avatar** parmi 6 (Chevalier, Archère, Mage, Barbare, Voleuse, Druide). Le choix est vérifié en PHP (il doit faire partie de la liste `Personnage::AVATARS`). |
| PER-08 | L'avatar est affiché sur la fiche du personnage, dans les listes d'adversaires et de combats, et sur l'écran de combat. |

### 2.3 Équipement

Un catalogue d'équipements est fourni dans la base de données. **Tous les équipements sont accessibles dès le départ.**

| ID | Exigence |
|---|---|
| EQP-01 | Il existe deux types d'équipement : **arme** et **objet de défense**. |
| EQP-02 | Un personnage porte **au maximum une arme et un objet de défense**. |
| EQP-03 | Chaque équipement donne des **bonus** (ou malus) sur les caractéristiques (ex. : Hache = +3 Force, −1 Agilité). |
| EQP-04 | En combat, on utilise : caractéristique de base **+** bonus de l'arme **+** bonus de l'objet de défense (jamais moins de 0). |
| EQP-05 | L'équipement n'est modifiable que si le personnage n'a **aucun combat en cours**. |

**Catalogue fourni** :

| Nom | Type | Force | Agilité | Défense | Vie |
|---|---|---|---|---|---|
| Dague | arme | +1 | +1 | 0 | 0 |
| Épée | arme | +2 | 0 | 0 | 0 |
| Hache | arme | +3 | −1 | 0 | 0 |
| Arc | arme | +1 | +2 | 0 | 0 |
| Bouclier en bois | défense | 0 | 0 | +1 | +1 |
| Bouclier en fer | défense | 0 | −1 | +3 | 0 |
| Armure de cuir | défense | 0 | 0 | +1 | +2 |
| Cape elfique | défense | 0 | +2 | 0 | +1 |

### 2.4 Combat

#### Déroulement général

| ID | Exigence |
|---|---|
| CBT-01 | Le joueur voit la liste des autres personnages et peut en **défier un**. Le combat commence immédiatement (pas besoin que l'adversaire accepte). |
| CBT-02 | Un personnage peut mener **plusieurs combats en même temps**, mais **un seul à la fois contre un même adversaire**. On ne peut pas se défier soi-même. |
| CBT-03 | Au début d'un combat, chaque personnage a ses **PV au maximum**. Les PV sont propres à chaque combat. |
| CBT-04 | Le joueur qui commence est **tiré au sort** (`random_int`). |
| CBT-05 | Les joueurs jouent **chacun leur tour**. Un joueur ne peut agir que pendant son tour (vérifié en PHP). |
| CBT-06 | À chaque tour, le joueur choisit **une seule action** : **Attaquer** ou **Se soigner** (étape 8 : aussi **Attaque puissante**, **Attaque rapide**, **Parer** et sa **compétence spéciale**). |
| CBT-07 | Chaque action est enregistrée dans un **journal de combat** visible par les deux joueurs. |
| CBT-08 | Un personnage qui tombe à **0 PV** **perd** le combat ; les victoires / défaites sont mises à jour. |
| CBT-09 | Un joueur peut **abandonner** un combat à tout moment (défaite immédiate). |
| CBT-10 | Le combat est **en différé** : les joueurs n'ont pas besoin d'être connectés en même temps. Tout est enregistré en base ; chacun joue quand il revient. |
| CBT-11 | La page d'accueil liste les **combats en cours** et indique **si c'est au joueur de jouer**. |
| CBT-12 | À chaque action, les **avatars sont animés** (fourni en CSS / JavaScript) : l'attaquant s'élance, la cible tremble (« -9 ») ou esquive (« Esquive ! »), le soin fait briller l'avatar (« +10 »), l'abandon le fait tomber ; à la fin, le vainqueur sautille et le perdant devient gris. Les actions de l'étape 8 ont aussi leur animation (coup critique, parade, poison, événement d'arène…). |

> Le JavaScript fourni met à jour l'écran de combat toutes les 5 secondes (pour voir le coup de l'adversaire sans recharger la page). Il appelle `index.php?page=etat_combat&id=...`, qui doit renvoyer l'état du combat en JSON (méthode `CombatController::etat()`).
> Chaque ligne du **journal** de ce JSON contient qui a joué, le type d'action, la valeur, l'esquive et le coup critique : c'est grâce à elles que le JavaScript sait quelles animations jouer (une par nouvelle ligne, dans l'ordre).

#### Actions

**Attaquer**
1. Le défenseur a une chance d'**esquiver** : `5 % × son Agilité` (au maximum 50 %).
   En PHP : `random_int(1, 100) <= chance d'esquive` → esquive réussie, aucun dégât.
2. Sinon, dégâts = `dégâts de l'attaquant − Défense du défenseur`, avec **au minimum 1** dégât.
3. Les PV du défenseur baissent (sans descendre sous 0).

**Se soigner**
1. Rend **30 % des PV maximum** (arrondi à l'entier inférieur), sans dépasser les PV maximum.
2. Le soin a une **recharge de 3 tours** :
   - après un soin, la recharge du joueur passe à **3** ;
   - chaque fois que le joueur reprend la main, sa recharge **diminue de 1** ;
   - le soin est disponible quand la recharge vaut **0**.

   → Un joueur qui se soigne à son tour *N* peut se soigner de nouveau à son tour *N + 3*.
3. Le bouton « Se soigner » est désactivé quand le soin n'est pas rechargé (et le PHP refuse l'action).

#### Formules

| Valeur | Formule | Constante(s) dans `Personnage` |
|---|---|---|
| PV maximum | `20 + 5 × Vie` | `PV_BASE`, `PV_PAR_POINT_VIE` |
| Dégâts de l'attaquant | `3 + 2 × Force` | `DEGATS_BASE`, `DEGATS_PAR_POINT_FORCE` |
| Dégâts subis | dégâts de l'attaquant − Défense du défenseur (minimum 1) | `Combat::DEGATS_MINIMUM` |
| Chance d'esquive | `5 × Agilité` %, au maximum 50 % | `ESQUIVE_PAR_POINT_AGILITE`, `ESQUIVE_MAX` |
| Soin | 30 % des PV maximum, arrondi en dessous | `SOIN_POURCENTAGE` |

*Exemple* : un personnage Force 4 / Agilité 2 / Défense 2 / Vie 2 a **30 PV**, fait **11 dégâts** et a **10 %** de chances d'esquiver. Avec une Épée (+2 Force), il fait 15 dégâts.

### 2.5 Gameplay avancé (étape 8, bonus)

Objectif : que chaque tour soit un **vrai choix tactique** (et plus seulement « j'attaque, je me soigne quand c'est possible »).
Toutes les valeurs sont des constantes de `Combat` (sauf la Rage, dans `Rage`).

#### Nouvelles actions

| Action | Effet | Constante(s) |
|---|---|---|
| **Attaque puissante** | 150 % des dégâts, mais la chance d'esquive du défenseur est **doublée** (75 % au maximum) | `POURCENTAGE_PUISSANTE`, `ESQUIVE_MAX_PUISSANTE` |
| **Attaque rapide** | 60 % des dégâts, mais **impossible à esquiver** | `POURCENTAGE_RAPIDE` |
| **Parer** | Le prochain coup reçu fait **moitié moins** de dégâts et le défenseur **riposte** (3 dégâts, si il est encore debout). La parade dure jusqu'au prochain tour du joueur. | `DEGATS_RIPOSTE` |
| **Compétence** | La compétence spéciale de l'avatar (ci-dessous), **une fois tous les 4 tours** (même principe de recharge que le soin) | `DELAI_COMPETENCE` |

#### Compétences des avatars

| Avatar | Compétence | Effet |
|---|---|---|
| Barbare | **Rage** | Attaque à 150 % des dégâts, et au **double** quand il lui reste 30 % de ses PV ou moins |
| Chevalier | **Bouclier** | Le prochain coup reçu ne fait **aucun dégât** (jusqu'à son prochain tour) |
| Mage | **Boule de feu** | Attaque qui **ignore la Défense** de l'adversaire |
| Archère | **Tir précis** | Attaque **impossible à esquiver** et **toujours critique** |
| Voleuse | **Poison** | L'adversaire perd **4 PV au début de chacun de ses 3 prochains tours** |
| Druide | **Régénération** | Récupère **5 PV au début de chacun de ses 3 prochains tours** ; remplace (donc guérit) le poison |

> Un combattant n'a qu'**un seul effet** à la fois (poison ou régénération) : un nouvel effet remplace l'ancien.

#### Règles communes à tous les coups

Un « coup » est une attaque, une attaque puissante, une attaque rapide, une Rage, une Boule de feu ou un Tir précis
(méthode `Combat::porterCoup()`). Dans l'ordre :

1. **Esquive** (comme avant). Une esquive remet le **combo** de l'attaquant à 0.
2. **Coup critique** : 10 % de chances de **doubler** les dégâts (`CHANCE_CRITIQUE`, `MULTIPLICATEUR_CRITIQUE`).
3. **Défense** du défenseur retirée (minimum 1 dégât), sauf pour la Boule de feu.
4. **Combo** : + 1 dégât par coup réussi d'affilée (jusqu'à + 5, `COMBO_MAX`).
5. **Protection** du défenseur : le bouclier ramène les dégâts à 0, la parade les divise par 2 (arrondi en dessous).
   La protection est alors consommée et le combo de l'attaquant retombe à 0. Sans protection, le combo augmente de 1.
6. Les PV du défenseur baissent (sans descendre sous 0), puis **riposte** éventuelle.

#### Début de tour

Quand un joueur reprend la main (`Combat::passerAuTourSuivant()`) :

1. ses recharges (soin **et** compétence) diminuent de 1 ;
2. sa protection (parade, bouclier) disparaît ;
3. son effet s'applique (poison : − 4 PV, régénération : + 5 PV), puis sa durée diminue de 1 ;
4. **tous les 5 tours** (`numero_tour` multiple de 5), un **événement d'arène** tiré au sort touche les deux combattants :

| Événement | Effet |
|---|---|
| Pluie de flèches | Chacun perd 3 PV (sans descendre sous 1 PV : un événement ne tue pas) |
| Bénédiction des dieux | Chacun récupère 5 PV (sans dépasser ses PV max) |
| Fontaine de jouvence | Soins et compétences des deux combattants sont rechargés |

> Le poison peut faire tomber un joueur à 0 PV au début de son tour : il perd alors le combat.

---

## 3. Base de données (fournie)

Le script complet est dans `sql/schema.sql` (MySQL / MariaDB 10.4+), à importer avec phpMyAdmin.

```
utilisateur   (id, pseudo, mot_de_passe, date_creation)

personnage    (id, utilisateur_id, nom,
               avatar,                              → 'chevalier', 'archere', 'mage', 'barbare', 'voleuse' ou 'druide'
               points_force, points_agilite, points_defense, points_vie,
               arme_id, objet_defense_id,          → NULL si pas d'équipement
               victoires, defaites)

equipement    (id, nom, type,                       → type = 'arme' ou 'defense'
               bonus_force, bonus_agilite, bonus_defense, bonus_vie)

combat        (id, personnage1_id, personnage2_id,
               pv1, pv2,                            → PV de chaque personnage DANS ce combat
               tour_de_id,                          → id du personnage qui doit jouer
               numero_tour,                         → +1 à chaque action (pour le journal)
               recharge_soin1, recharge_soin2,      → 0 = soin disponible
               statut,                              → 'en_cours' ou 'termine'
               vainqueur_id, date_debut,
               recharge_competence1, recharge_competence2,   ┐
               protection1, protection2,            → 'parade', 'bouclier' ou NULL
               effet1, effet2,                      → 'poison', 'regeneration' ou NULL
               duree_effet1, duree_effet2,          → tours restants de l'effet
               combo1, combo2)                               ┘ étape 8

action_combat (id, combat_id, personnage_id, numero_tour,
               type,                                → 'attaque', 'soin', 'abandon' (+ étape 8, voir schema.sql)
               valeur,                              → dégâts infligés ou PV récupérés
               esquive,                             → 1 si l'attaque a été esquivée
               critique,                            → 1 si c'était un coup critique (étape 8)
               date_action)
```

> `force` est un mot réservé en SQL : les caractéristiques s'appellent donc `points_force`, `points_agilite`…

---

## 4. Organisation du code (MVC)

### 4.1 Le principe

| Couche | Dossier | Rôle | Ce qu'on n'y trouve **jamais** |
|---|---|---|---|
| **Modèle** — entités | `src/Entity/` | Les objets du jeu et leurs calculs (PV max, dégâts…) | De SQL, de HTML |
| **Modèle** — managers | `src/Manager/` | Les requêtes SQL ; ils transforment les lignes de la base en objets | De HTML |
| **Vue** | `templates/` | Le HTML, avec des `<?= e(...) ?>`, `foreach`, `if` | De SQL, de règles du jeu |
| **Contrôleur** | `src/Controller/` | Lit le formulaire, vérifie, appelle les managers, affiche une vue ou redirige | De SQL, de HTML |

### 4.2 Le trajet d'une requête

```
Le navigateur demande : index.php?page=combat&id=12
        │
        ▼
public/index.php            un switch sur $_GET['page'] choisit le contrôleur
        │
        ▼
CombatController::afficher()
        ├─ $this->combatManager->trouverParId(12)          → un objet Combat (lu en base)
        ├─ $combat->estTourDe($personnage)                 → true / false
        └─ $this->render('combat/afficher', [...])         → affiche la vue
                 │
                 ▼
          templates/combat/afficher.php   (le contenu de la page)
          templates/layout.php            (en-tête, menu, message, pied de page)
```

### 4.3 Les fichiers

**Socle**

| Fichier | Rôle |
|---|---|
| `public/index.php` | Point d'entrée unique : un `switch` sur `$_GET['page']` qui appelle le bon contrôleur |
| `src/bootstrap.php` | Démarre la session, charge la config, enregistre l'autoload, définit la fonction `e()` |
| `src/Controller/AbstractController.php` | Classe mère des contrôleurs : crée les managers, `render()`, `rediriger()`, `json()`, messages flash, `exigerConnexion()`, `exigerPersonnage()` |
| `src/Manager/Database.php` | Crée la connexion PDO |
| `config/config.php` | Identifiants de la base (fourni) |

**Modèle — entités** (`src/Entity/`) : des propriétés `private`, un constructeur, des getters, et quelques méthodes de calcul.

| Classe | Méthodes principales |
|---|---|
| `Utilisateur` | `getId()`, `getPseudo()`, `verifierMotDePasse()` |
| `Equipement` *(abstraite)* | `getNom()`, `getBonusForce()`… , `getDescriptionBonus()`, `getType()` *(abstraite)* |
| `Arme`, `ObjetDefense` *(héritent d'Equipement)* | `getType()` |
| `Personnage` | getters, `getImageAvatar()`, `getForceTotale()`… , `getPvMax()`, `getDegats()`, `getChanceEsquive()`, `getSoin()`, `repartitionValide()` et `avatarValide()` *(statiques)* |
| `Combat` | `participe()`, `getAdversaire()`, `getPv()`, `estTourDe()`, `soinDisponible()`, `attaquer()`, `soigner()`, `abandonner()`, `finirTour()`, `terminer()` ; *étape 8* : `attaquePuissante()`, `attaqueRapide()`, `parer()`, `utiliserCompetence()`, `porterCoup()` |
| `Action` | `getPersonnageId()`, `getNumeroTour()`, `getType()`, `getValeur()`, `estEsquivee()`, `estCritique()`, `getDescription()` |
| `EtatCombattant` *(étape 8)* | État d'un combattant dans un combat : recharge de compétence, protection, effet, combo, `getBadges()` |
| `Competence` *(abstraite, étape 8)* → `Rage`, `Bouclier`, `BouleDeFeu`, `TirPrecis`, `Poison`, `Regeneration` | `getCle()`, `getNom()`, `getDescription()`, `utiliser()` *(abstraites)* |

**Modèle — managers** (`src/Manager/`) : une méthode = une requête SQL.

| Classe | Méthodes |
|---|---|
| `UtilisateurManager` | `trouverParId()`, `trouverParPseudo()`, `creer()` |
| `EquipementManager` | `listerArmes()`, `listerObjetsDefense()`, `trouverArme()`, `trouverObjetDefense()` |
| `PersonnageManager` | `trouverParId()`, `trouverParUtilisateur()`, `listerAdversaires()`, `creer()`, `modifier()`, `changerEquipement()`, `ajouterVictoire()`, `ajouterDefaite()` |
| `CombatManager` | `creer()`, `trouverParId()`, `listerEnCours()`, `existeEnCoursEntre()`, `mettreAJour()`, `ajouterAction()`, `listerActions()` |

**Contrôleurs** (`src/Controller/`)

| Page (`?page=`) | Méthode | Ce qu'elle fait |
|---|---|---|
| `inscription` | `SecuriteController::inscription()` | Formulaire de création de compte |
| `connexion` | `SecuriteController::connexion()` | Formulaire de connexion |
| `deconnexion` | `SecuriteController::deconnexion()` | Déconnexion |
| `accueil` *(par défaut)* | `AccueilController::index()` | Fiche, combats en cours, adversaires |
| `personnage` | `PersonnageController::formulaire()` | Création / modification du personnage |
| `equipement` | `EquipementController::index()` | Choix de l'équipement |
| `defier` | `CombatController::defier()` | Lance un combat (tirage au sort) |
| `combat` | `CombatController::afficher()` | Écran de combat |
| `action` | `CombatController::action()` | Joue l'action choisie (attaque, soin, abandon ; étape 8 : attaque puissante, attaque rapide, parade, compétence) |
| `etat_combat` | `CombatController::etat()` | État du combat en JSON (pour le JavaScript) |
| *(autre)* | `ErreurController::pageIntrouvable()` | Page 404 |

**Vues** (`templates/`, fournies avec des données d'exemple à remplacer)

`layout.php` · `partials/erreurs.php` · `securite/inscription.php` · `securite/connexion.php` · `accueil/index.php` · `personnage/formulaire.php` · `equipement/index.php` · `combat/afficher.php` · `erreur/404.php`

### 4.4 Arborescence

```
index.php                   redirige vers public/ (fourni, pour XAMPP)
config/config.php           identifiants de la base (fourni)
public/                     le SEUL dossier accessible depuis le navigateur
  index.php                 point d'entrée unique
  assets/css/style.css      (fourni)
  assets/js/personnage.js   (fourni)
  assets/js/combat.js       (fourni — décrit le JSON attendu, anime les avatars)
  assets/img/avatars/       (fourni — les 6 avatars en SVG)
src/
  bootstrap.php
  Controller/               AbstractController, ErreurController, SecuriteController,
                            AccueilController, PersonnageController, EquipementController,
                            CombatController
  Entity/                   Utilisateur, Equipement, Arme, ObjetDefense, Personnage,
                            Combat, Action
                            + étape 8 : EtatCombattant, Competence, Rage, Bouclier,
                              BouleDeFeu, TirPrecis, Poison, Regeneration
  Manager/                  Database, UtilisateurManager, EquipementManager,
                            PersonnageManager, CombatManager
templates/                  les vues
sql/schema.sql              script de la base (fourni)
REPONSES.md                 à remplir avant de rendre le TD
```

---

## 5. Déroulé conseillé

Faites les étapes **dans l'ordre** : chacune s'appuie sur la précédente et se teste dans le navigateur.
Le détail de chaque étape (ordre des fichiers, tests, erreurs fréquentes) est dans le [guide pas à pas](../GUIDE.md).

| Étape | Fichiers à compléter | Comment tester |
|---|---|---|
| **1. Le socle** | `src/bootstrap.php`, `src/Manager/Database.php`, `public/index.php`, `AbstractController` (`render`, `rediriger`), `ErreurController`, `templates/layout.php`, `templates/erreur/404.php` | `index.php?page=nimporte` affiche « Page introuvable » dans le layout |
| **2. Les comptes** | `Utilisateur`, `UtilisateurManager`, `SecuriteController`, vues `securite/*`, `partials/erreurs.php`, messages flash dans `AbstractController` | Créer un compte, se tromper de mot de passe, se connecter |
| **3. Le personnage** | `Equipement`, `Arme`, `ObjetDefense`, `Personnage`, `EquipementManager`, `PersonnageManager`, `PersonnageController`, `exigerConnexion()` / `exigerPersonnage()`, vue `personnage/formulaire.php` | Créer son personnage avec 10 points et un avatar, essayer avec 11 points |
| **4. L'accueil et l'équipement** | `AccueilController`, `EquipementController`, vues `accueil/index.php` et `equipement/index.php` | Équiper une Épée : la force et les dégâts augmentent |
| **5. Lancer un combat** | `Combat`, `Action`, `CombatManager`, `CombatController::defier()` et `afficher()`, vue `combat/afficher.php` | Avec 2 comptes (2 navigateurs), défier l'autre joueur |
| **6. Jouer** | `CombatController::action()` | Attaquer, se soigner, vérifier qu'on ne peut pas jouer hors de son tour |
| **7. Le rafraîchissement automatique** | `CombatController::etat()` | Jouer dans un navigateur : l'autre se met à jour tout seul et les avatars s'animent |
| **8. Gameplay avancé** *(bonus)* | `EtatCombattant`, les compétences (`Bouclier`, `BouleDeFeu`…), `Combat` (parties « ÉTAPE 8 »), `Action::getDescription()`, `CombatController::action()` | Parer puis se faire attaquer : dégâts divisés par 2 et riposte. Utiliser sa compétence : le bouton affiche la recharge. Au tour 5, un événement d'arène s'affiche |

> Astuce : pour tester à deux joueurs, utilisez deux navigateurs différents (ou une fenêtre de navigation privée).

---

## 6. Contraintes techniques

- **PHP 8.1 ou plus**, sans framework ni bibliothèque.
- Le projet tourne avec **XAMPP** (ou équivalent) dans un sous-dossier de `htdocs`, sans configuration particulière :
  adresse `http://localhost/cnam-td-game/`. Tous les liens, redirections et appels JavaScript sont donc **relatifs**
  (`index.php?page=...`, jamais `/index.php?page=...`).
- Code **orienté objet** organisé en **MVC** (§4) : pas de SQL hors des managers, pas de HTML dans les contrôleurs.
- `public/index.php` est le **seul** fichier PHP du dossier `public/`.
- Toutes les requêtes SQL utilisent `prepare()` + `execute()` avec des paramètres (jamais de variable collée dans la requête).
- Tout ce qui est affiché dans une vue passe par `e()` (`htmlspecialchars`).
- Toutes les règles du jeu sont **vérifiées en PHP** (tour du joueur, recharge du soin, somme des points…).
- Après un formulaire réussi, on **redirige** (pour ne pas renvoyer le formulaire en actualisant la page).
- Le code est indenté et les noms de variables sont clairs.

---

## 7. Livrables et rendu

1. Un **dépôt Git personnel** (GitHub ou GitLab), créé par l'étudiant à partir du zip fourni, dont le lien est donné à l'enseignant.
   - **Au moins un commit par étape** du déroulé (§5), avec un message clair (ex. `Étape 3 : personnage`).
   - L'enseignant doit avoir accès au dépôt.
2. Le fichier `REPONSES.md` complété : lien du dépôt, fonctionnalités réalisées, utilisation de l'IA.

### Utilisation de l'IA

- Autorisée **pour comprendre** (expliquer une notion, un message d'erreur), interdite **pour écrire le code** des `TODO`.
- Le projet contient des fichiers de consignes lus automatiquement par les assistants de code
  (`AGENTS.md`, `CLAUDE.md`, `GEMINI.md`, `.github/copilot-instructions.md`, `.cursorrules`, `.windsurfrules`) :
  ils leur demandent d'agir en tuteur, sans écrire le code à la place de l'étudiant.
- L'étudiant peut demander à l'assistant de **vérifier une étape** (« Vérifie mon étape 3 ») : l'assistant relit les fichiers
  de l'étape et indique les lignes à revoir avec des pistes, sans donner le code corrigé (voir `GUIDE.md`).
- Ces fichiers ne sont pas une protection : un étudiant peut les modifier ou utiliser un assistant extérieur au projet.

---

## 8. Barème indicatif (/20)

| Partie | Points |
|---|---|
| Étape 1 — Socle : index.php, autoload, render, layout, page 404 | 2 |
| Étape 2 — Comptes : inscription, connexion, déconnexion, protection des pages | 3 |
| Étape 3 — Personnage : classes, création, vérification des points | 3 |
| Étape 4 — Accueil et équipement : héritage, bonus appliqués | 3 |
| Étapes 5 et 6 — Combat : défi, tirage au sort, tours, attaque, soin, fin de combat | 5 |
| Étape 7 — Rafraîchissement JSON | 1 |
| Sécurité : requêtes préparées, mots de passe hachés, `e()`, vérifications PHP | 2 |
| Qualité : respect du MVC, lisibilité, **historique Git (un commit par étape)** | 1 |

---

## 9. Bonus (facultatifs)

- **Étape 8 — Gameplay avancé** (§2.5) : nouvelles actions, compétences des avatars, coups critiques, combos, événements d'arène.
- Le défi doit être **accepté** par l'adversaire avant de commencer.
- **Historique** des combats terminés avec leur journal.
- **Classement** des joueurs par nombre de victoires.

---

## 10. Décisions et points à trancher

### Décisions prises

| Sujet | Décision |
|---|---|
| Public | **Débutants en PHP** : syntaxe simple, indications pas à pas dans chaque fichier. |
| Mode de combat | **En différé** : l'état du combat est stocké en base. |
| Combats simultanés | **Plusieurs en parallèle**, un seul à la fois contre un même adversaire. |
| Paradigme | **POO** obligatoire, **MVC simplifié** (point d'entrée unique avec `switch`, `render()` dans le contrôleur de base). |
| Socle MVC | **Écrit par les étudiants**, très guidé (`TODO` ligne par ligne). |
| Équipement | **Héritage conservé** (`Equipement` abstraite → `Arme`, `ObjetDefense`). Tous les équipements accessibles dès le départ. |
| Actions interdites | Vérifiées par des **`if` dans le contrôleur** (pas d'exceptions). |
| Soin | **Recharge de 3 tours** (compteur par joueur). |
| Gameplay avancé | **Étape 8 bonus** : la base de données, les vues, le JavaScript et les parties « affichage » sont fournis ; seules les règles sont à écrire. Le jeu fonctionne sans l'étape 8 (les nouveaux boutons répondent alors « Action inconnue »). |
| Journal du tour | C'est le **`Combat`** qui note les actions du tour (`ajouterAuJournal()`) ; le contrôleur les enregistre ensuite (`enregistrer()`), car un seul clic peut produire plusieurs lignes (coup + riposte, poison, événement…). |
| Minimum par caractéristique | **Aucun** (0 autorisé). |
| Lancement d'un combat | **Défi direct**. |
| Personnages par compte | **Un seul**. |
| Modification du personnage | **Interdite** tant qu'un combat est en cours. |

### Question ouverte

1. **Délai d'inactivité** : un combat où un joueur ne joue plus doit-il être clôturé automatiquement (ex. défaite après 48 h sans action) ?
