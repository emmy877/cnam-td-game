# Guide pas à pas

Ce guide vous accompagne du début à la fin du TD, **même quand l'enseignant n'est pas là**.
Suivez-le dans l'ordre : chaque étape s'appuie sur la précédente et se termine par un **test dans le navigateur**.

- Les règles du jeu (formules, dégâts, soin…) sont dans le [cahier des charges](docs/cahier-des-charges.md).
- L'installation est expliquée dans le [README](README.md).
- Ce guide dit **dans quel ordre** travailler, **comment tester** et **quoi faire si ça ne marche pas**.
  Il ne donne pas le code : les indications ligne par ligne sont dans les commentaires `TODO` de chaque fichier.

Cochez les cases au fur et à mesure (`[ ]` → `[x]`) : vous saurez toujours où vous en êtes en reprenant le travail.

---

## Sommaire

0. [Avant de commencer](#0-avant-de-commencer)
1. [Le socle](#étape-1--le-socle)
2. [Les comptes](#étape-2--les-comptes)
3. [Le personnage](#étape-3--le-personnage)
4. [L'accueil et l'équipement](#étape-4--laccueil-et-léquipement)
5. [Lancer un combat](#étape-5--lancer-un-combat)
6. [Jouer](#étape-6--jouer)
7. [Le rafraîchissement automatique](#étape-7--le-rafraîchissement-automatique)
8. [Gameplay avancé (bonus)](#étape-8--gameplay-avancé-bonus)
- [Comprendre les messages d'erreur](#comprendre-les-messages-derreur)
- [Vous êtes bloqué ?](#vous-êtes-bloqué-)
- [Avant de rendre](#avant-de-rendre)

---

## 0. Avant de commencer

### Installation

- [x] XAMPP (ou WAMP, MAMP) est installé, **Apache** et **MySQL** sont démarrés.
- [x] Le projet est dans `htdocs` (voir le [README](README.md)).
- [x] La base est créée : `sql/schema.sql` importé dans phpMyAdmin. Vous voyez les 5 tables
      (`utilisateur`, `equipement`, `personnage`, `combat`, `action_combat`) et 8 lignes dans `equipement`.
- [x] `config/config.php` correspond à votre installation (avec XAMPP, rien à changer).
- [x] <http://localhost/cnam-td-game/> s'ouvre. Une erreur PHP à ce moment-là est **normale** : rien n'est encore écrit.

### Git

- [x] Dépôt créé, premier commit « Sujet de départ » fait, dépôt poussé sur GitHub ou GitLab.
- [x] Le lien du dépôt est noté dans `REPONSES.md`.

> À la fin de **chaque** étape : `git add .` puis `git commit -m "Étape N : ..."` puis `git push`.
> L'historique fait partie de la note, et c'est votre sauvegarde si votre ordinateur vous lâche.

### Comment travailler sur un fichier

Pour chaque fichier de la liste d'une étape :

1. **Lisez le fichier en entier** avant d'écrire quoi que ce soit, y compris les commentaires en haut.
2. **Cherchez l'exemple** : presque chaque fichier contient une méthode déjà écrite (`getId()`, `trouverParId()`,
   `getForceTotale()`, `inscription()`…). Les `TODO` disent souvent « sur le modèle de… » : relisez l'exemple.
3. **Écrivez le code sous le `TODO`.** Vous pouvez laisser le commentaire, il vous servira pour réviser.
4. **Testez dès que possible**, sans attendre la fin de l'étape. Une erreur trouvée tout de suite se corrige en 2 minutes ;
   dix erreurs accumulées prennent une heure.

> Une méthode pas encore écrite provoque souvent l'erreur
> `Return value must be of type ..., none returned`. **Ce n'est pas grave** : le message vous indique
> la méthode à écrire ensuite. Voir [Comprendre les messages d'erreur](#comprendre-les-messages-derreur).

### Faire vérifier une étape par l'IA

Une fois les tests d'une étape faits, vous pouvez demander à un assistant IA de **relire votre travail**.
Dans un assistant de code ouvert sur le projet (Copilot, Cursor, Claude Code, Gemini…), écrivez simplement :

> Vérifie mon étape 3. Les tests « 11 points » et « nom vide » passent, mais la modification n'est pas enregistrée.

Les consignes du projet (`AGENTS.md`…) lui demandent alors de relire les fichiers de l'étape et de vous donner un bilan :
ce qui est correct, ce qui est à revoir (fichier, ligne) et une **piste pour corriger**, sans écrire le code à votre place.
Dites-lui quels tests passent et lesquels échouent : il ne peut pas les faire à votre place.

Avec un assistant **en ligne** (ChatGPT, Gemini, Claude sur le web…), il ne connaît pas ces consignes :
copiez votre code et commencez par :

> Je suis débutant en PHP et ce TD est noté. Relis mon code pour l'étape N du guide ci-dessous.
> Indique-moi les lignes à revoir et donne-moi des pistes, mais ne m'écris pas le code corrigé.

L'IA peut se tromper : ce sont **les tests dans le navigateur** qui disent si une étape est réussie.

---

## Étape 1 — Le socle

**Objectif** : une adresse inconnue (`index.php?page=nimporte`) affiche « Page introuvable » dans la mise en page du site.

**Notions** : `require`, `foreach`, `isset`, `switch`, classes et méthodes statiques, `extract`, `ob_start`.

### À faire, dans cet ordre

- [x] `src/bootstrap.php` : session, config, puis la fonction `chargerClasse()` (l'**autoload**).
- [x] `src/Manager/Database.php` : la connexion PDO.
- [x] `src/Controller/AbstractController.php` :
  - [x] `__construct()` : les 3 managers manquants ;
  - [x] `render()` ;
  - [x] `rediriger()`.
- [x] `src/Controller/ErreurController.php`.
- [x] `public/index.php` : lire `$_GET['page']`, et le `default` du `switch`.
      Ajoutez aussi **tous les `case`** de la liste : les contrôleurs existent déjà, ce sont leurs méthodes qui sont vides.
- [x] `templates/layout.php` : le titre (`$titre`) et le contenu (`echo $contenu`). Les autres `TODO` du layout sont pour plus tard.
- [ ] `templates/erreur/404.php` : vérifiez qu'il n'y a rien à compléter.

### Tester

- [x] <http://localhost/cnam-td-game/public/index.php?page=nimporte> affiche « Page introuvable » avec l'en-tête et le pied de page.
- [x] L'onglet du navigateur affiche « Page introuvable — Arène CNAM ».

> **Normal à ce stade** : la page d'accueil (`index.php` sans paramètre) est blanche, et le menu
> ainsi que le message vert « Exemple : … » s'affichent partout. Vous les traiterez aux étapes 2 et 4.

### Pièges fréquents

- `Class "ErreurController" not found` : l'autoload ne trouve pas le fichier. Vérifiez le chemin construit dans
  `chargerClasse()` (un `var_dump($chemin);` dans la boucle vous le montre).
- `SQLSTATE[HY000] [1049] Unknown database` : la base n'est pas importée. `[2002]` : MySQL n'est pas démarré.
- `Undefined variable $contenu` dans le layout : `render()` n'est pas fini.

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 1 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 1 : socle`

---

## Étape 2 — Les comptes

**Objectif** : créer un compte, se connecter, se déconnecter, avec des messages d'erreur clairs.

**Notions** : formulaires (`$_POST`), sessions (`$_SESSION`), requêtes préparées, `password_hash` / `password_verify`.

### À faire, dans cet ordre

- [ ] `src/Entity/Utilisateur.php` : `getPseudo()` et `verifierMotDePasse()`.
- [ ] `src/Manager/UtilisateurManager.php` : `trouverParPseudo()`, puis `creer()`.
      Relisez `trouverParId()` : c'est le modèle de toutes les requêtes du projet.
- [ ] `src/Controller/AbstractController.php` : `ajouterMessage()`, `recupererMessage()` (pensez à supprimer le `return null;`),
      `getUtilisateurConnecte()`.
- [ ] `templates/partials/erreurs.php` : la liste des erreurs.
- [ ] `src/Controller/SecuriteController.php` :
  - [ ] `inscription()` : c'est l'**exemple** de traitement de formulaire, lisez-le attentivement avant de compléter ;
  - [ ] `connexion()` ;
  - [ ] `deconnexion()`.
- [ ] `templates/securite/inscription.php` et `connexion.php` : pré-remplir le pseudo.
- [ ] `templates/layout.php` : le menu seulement si `$connecte`, et le vrai message flash.

### Tester

- [ ] `index.php?page=inscription` : un pseudo de 2 lettres → message d'erreur, et le pseudo reste dans le champ.
- [ ] Mot de passe de moins de 8 caractères → erreur. Confirmation différente → erreur.
- [ ] Inscription correcte → redirection vers la connexion, avec le message vert « Compte créé ! ».
- [ ] Dans phpMyAdmin, table `utilisateur` : le mot de passe commence par `$2y$` (il est **haché**).
- [ ] Même pseudo une deuxième fois → « Ce pseudo est déjà utilisé. »
- [ ] Connexion avec un mauvais mot de passe → « Pseudo ou mot de passe incorrect. »
- [ ] Après l'inscription, rechargez la page de connexion : le message vert a disparu (il ne s'affiche qu'**une fois**).
- [ ] Connexion correcte → redirection vers l'accueil (page encore **blanche**, c'est normal jusqu'à l'étape 4).
- [ ] Une fois connecté, `index.php?page=nimporte` affiche le **menu** ; déconnecté, il n'apparaît pas.
- [ ] `index.php?page=deconnexion` → retour à la connexion, le menu a disparu.

> Créez dès maintenant **deux comptes** (par exemple `alice` et `bruno`) : il en faudra deux pour combattre.

### Pièges fréquents

- `Undefined array key "pseudo"` : le nom dans `$_POST['...']` doit être exactement le `name="..."` du formulaire.
- `SQLSTATE[HY093] Invalid parameter number` : les noms du tableau donné à `execute()` ne correspondent pas aux `:parametres` de la requête.
- `Cannot modify header information - headers already sent` : quelque chose a été affiché avant la redirection
  (un `var_dump` oublié, un espace avant `<?php`).
- Le message flash ne s'affiche jamais : vérifiez que le `return null;` de `recupererMessage()` a bien été supprimé.

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 2 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 2 : comptes`

---

## Étape 3 — Le personnage

**Objectif** : après connexion, créer son personnage (nom, avatar, 10 points) et pouvoir le modifier.

**Notions** : classes, constructeur, getters, `private`, constantes de classe, méthodes statiques, **héritage** et classe abstraite.

### À faire, dans cet ordre

- [ ] `src/Entity/Equipement.php` (classe abstraite) : constructeur, getters, `getDescriptionBonus()`.
- [ ] `src/Entity/Arme.php` puis `src/Entity/ObjetDefense.php` : `getType()`.
- [ ] `src/Manager/EquipementManager.php`.
- [ ] `src/Entity/Personnage.php` : constructeur, getters, `getImageAvatar()`, les caractéristiques totales,
      les valeurs de combat, `repartitionValide()` et `avatarValide()`.
- [ ] `src/Manager/PersonnageManager.php` : toutes les méthodes **et** `creerObjet()` en bas du fichier.
- [ ] `src/Controller/AbstractController.php` : `exigerConnexion()` et `exigerPersonnage()`.
- [ ] `src/Controller/PersonnageController.php` : **TODO 1, 3 et 4 seulement.**
      Laissez le TODO 2 (`$modifiable = true;`) tel quel : il a besoin des combats, vous y reviendrez à l'étape 5.
- [ ] `templates/personnage/formulaire.php`.
- [ ] `templates/layout.php` : la boucle sur `$scripts` (pour le compteur de points en JavaScript).

### Tester

- [ ] Déconnecté, `index.php?page=personnage` → redirection vers la connexion avec un message d'erreur.
- [ ] Connecté, `index.php?page=personnage` → le formulaire « Créer mon personnage », avec les **6 avatars**.
- [ ] Le compteur « points restants » bouge quand vous changez une valeur (le JavaScript est bien chargé).
- [ ] 11 points → erreur, et les valeurs tapées restent dans le formulaire.
- [ ] Nom vide → erreur.
- [ ] 10 points et un nom → redirection vers l'accueil (encore blanche : le message « Bienvenue » s'affichera à partir de l'étape 4).
- [ ] Dans phpMyAdmin, table `personnage` : la ligne existe, avec le bon avatar et les bons points.
- [ ] `index.php?page=personnage` à nouveau → « Modifier mon personnage », formulaire pré-rempli. Une modification est bien enregistrée.
- [ ] Créez aussi le personnage du **deuxième compte**.

> Pour tester les calculs sans attendre l'accueil : l'exemple du cahier des charges (§2.4)
> donne Force 4 / Agilité 2 / Défense 2 / Vie 2 → **30 PV**, **11 dégâts**, **10 %** d'esquive.
> Vous le vérifierez à l'étape 4.

### Pièges fréquents

- `Cannot instantiate abstract class Equipement` : on ne fait jamais `new Equipement(...)`, seulement `new Arme(...)` ou `new ObjetDefense(...)`.
- `Typed property Personnage::$nom must not be accessed before initialization` : le constructeur ne remplit pas toutes les propriétés.
- Les arguments de `new Personnage(...)` doivent être **dans l'ordre** du constructeur.
- `Unknown column 'force'` : dans la base, les colonnes s'appellent `points_force`, `points_agilite`…

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 3 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 3 : personnage`

---

## Étape 4 — L'accueil et l'équipement

**Objectif** : la page d'accueil affiche la fiche du personnage et la liste des adversaires ; la page Équipement permet de choisir une arme et un objet de défense.

**Notions** : boucles `foreach` dans les vues, `if` / `else`, affichage protégé avec `e()`.

### À faire, dans cet ordre

- [ ] `src/Controller/AccueilController.php` : comme indiqué dans le TODO 2, mettez **`$combats = [];`** pour l'instant.
- [ ] `templates/accueil/index.php` : la fiche, les caractéristiques, l'équipement et la liste des adversaires.
      Laissez le bloc « Mes combats en cours » pour l'étape 5 : il affiche encore les exemples (Legolas, Gimli), c'est normal.
- [ ] `src/Controller/EquipementController.php` : pour le TODO 1, écrivez **`$modifiable = true;`** pour l'instant
      (même raison qu'à l'étape 3).
- [ ] `templates/equipement/index.php`.

### Tester

- [ ] Après connexion, l'accueil affiche **votre** personnage, avec son avatar et ses caractéristiques.
- [ ] Avec Force 4 / Agilité 2 / Défense 2 / Vie 2 sans équipement : 30 PV, 11 dégâts, 10 % d'esquive, soin de 9 PV.
- [ ] La liste des adversaires contient l'autre personnage, **pas** le vôtre.
- [ ] Page Équipement : choisir une **Épée** → message de succès ; à l'accueil, la force totale augmente de 2 et les dégâts de 4.
- [ ] Choisir une **Hache** : l'agilité totale baisse de 1 (mais jamais en dessous de 0).
- [ ] Choisir « aucune arme » → l'accueil affiche « aucune ».
- [ ] Un nom de personnage comme `<b>Test</b>` s'affiche **tel quel**, pas en gras (c'est `e()` qui vous protège).

### Pièges fréquents

- `Undefined variable $adversaires` dans la vue : la variable n'est pas dans le tableau donné à `render()`.
- `Call to a member function getNom() on null` : vous appelez `getArme()->getNom()` alors que le personnage n'a pas d'arme.
  Testez d'abord si `getArme()` vaut `null`.

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 4 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 4 : accueil et équipement`

---

## Étape 5 — Lancer un combat

**Objectif** : défier un adversaire depuis l'accueil et voir l'écran de combat.

**Notions** : objets qui contiennent d'autres objets, `random_int`, requêtes avec plusieurs paramètres.

> À partir d'ici, il faut **deux navigateurs** (ou une fenêtre de navigation privée) : un par joueur.

### À faire, dans cet ordre

- [ ] `src/Entity/Action.php` : constructeur, getters, et `getDescription()` (**partie étape 5 seulement**).
- [ ] `src/Entity/Combat.php`, **seulement** ces méthodes pour l'instant :
      constructeur, getters, `participe()`, `getAdversaire()`, `getPv()`, `estTourDe()`, `soinDisponible()`,
      `estTermine()`, `getVainqueur()`.
      Les méthodes d'action (`attaquer()`, `soigner()`…) sont pour l'étape 6. Ignorez tout ce qui est marqué « ÉTAPE 8 ».
- [ ] `src/Manager/CombatManager.php` : toutes les méthodes et `creerObjet()`.
- [ ] `src/Controller/CombatController.php` : `defier()` puis `afficher()`.
- [ ] `templates/combat/afficher.php` (sauf les parties marquées étape 8, déjà fournies).
- [ ] **Retour en arrière**, maintenant que les combats existent :
  - [ ] `AccueilController` : remplacez `$combats = [];` par la vraie liste, et faites le TODO 3 ;
  - [ ] `templates/accueil/index.php` : le bloc des combats en cours ;
  - [ ] `PersonnageController` : le TODO 2 (`$modifiable`) ;
  - [ ] `EquipementController` : le vrai `$modifiable`.

### Tester

- [ ] Navigateur 1 (alice) : bouton « Défier » à côté de bruno → message « Le combat commence ! Tirage au sort : … » et l'écran de combat.
- [ ] Les deux combattants ont leurs **PV au maximum**, avec leur avatar.
- [ ] L'écran indique « À vous de jouer ! » ou « En attente de … » selon le tirage au sort.
- [ ] Retour à l'accueil : le combat apparaît dans « combats en cours » ; le bouton « Défier » de bruno n'est plus proposé.
- [ ] Navigateur 2 (bruno) : le même combat apparaît dans son accueil.
- [ ] Le tirage au sort varie : pour relancer un combat contre le même adversaire, supprimez le combat dans phpMyAdmin (table `combat`) puis défiez à nouveau.
- [ ] Pendant un combat en cours, les pages Personnage et Équipement sont **grisées** et refusent l'enregistrement.
- [ ] `index.php?page=combat&id=9999` → retour à l'accueil avec « Combat introuvable ».

### Pièges fréquents

- `SQLSTATE[HY093]` dans `listerEnCours()` : le même id doit être donné **deux fois**, sous deux noms différents (lisez le TODO).
- Le joueur dont c'est le tour ne voit pas « À vous de jouer » : comparez des **id** (`getId()`), pas des objets.

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 5 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 5 : lancer un combat`

---

## Étape 6 — Jouer

**Objectif** : attaquer, se soigner et abandonner, chacun son tour, jusqu'à la victoire.

**Notions** : règles du jeu vérifiées en PHP, `random_int`, `min` / `max`.

### À faire, dans cet ordre

- [ ] `src/Entity/Combat.php`, les méthodes d'action (**sans** les parties « ÉTAPE 8 ») :
  - [ ] `porterCoup()` : TODO 1, 3, 6 et 7 seulement ;
  - [ ] `attaquer()`, `soigner()`, `abandonner()` ;
  - [ ] `terminer()` ;
  - [ ] `passerAuTourSuivant()` : TODO 1 et 2 seulement.
- [ ] `src/Controller/CombatController.php` : `action()` (TODO 1 à 8, sans les TODO « ÉTAPE 8 »).
- [ ] `templates/combat/afficher.php` : le bouton Se soigner désactivé si besoin, le journal, le bloc « Combat terminé ».

### Tester

Avec Force 4 / Défense 2 de chaque côté, une attaque réussie fait 11 − 2 = **9 dégâts**.

- [ ] **Attaquer** : les PV de l'adversaire baissent du bon nombre, une ligne apparaît dans le journal, la main passe à l'autre.
- [ ] Une attaque est parfois **esquivée** (jouez plusieurs tours) : « l'attaque est esquivée ! », 0 dégât.
- [ ] **Se soigner** : les PV remontent (sans dépasser le maximum). Le bouton est ensuite désactivé et redevient disponible 3 tours plus tard (soin au tour *N*, de nouveau possible au tour *N + 3* du joueur).
- [ ] Le PHP refuse de jouer hors de son tour : ouvrez le combat dans **deux onglets** du même navigateur, jouez dans le premier,
      puis cliquez sur Attaquer dans le second **sans le recharger** → « Ce n'est pas votre tour. »
- [ ] Un adversaire à **0 PV** → combat terminé, vainqueur affiché, boutons cachés.
- [ ] À l'accueil : les victoires / défaites ont augmenté, le combat n'est plus dans la liste, Personnage et Équipement sont de nouveau modifiables.
- [ ] **Abandonner** (même quand ce n'est pas son tour) → défaite immédiate.

> Le rafraîchissement automatique n'est pas encore fait : **rechargez la page** (F5) pour voir le coup de l'adversaire.
> Les boutons de l'étape 8 (Attaque puissante, Parer…) répondent « Action inconnue » : c'est normal.

### Pièges fréquents

- Les PV deviennent négatifs : utilisez `max(0, ...)`.
- Le soin n'est jamais disponible à nouveau : vérifiez que la recharge **diminue** dans `passerAuTourSuivant()`.
- On peut jouer deux fois de suite : `tourDeId` ne change pas dans `passerAuTourSuivant()`.
- Le combat est terminé mais les victoires ne bougent pas : vérifiez `terminer()` et le statut `'termine'` (sans accent).

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 6 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 6 : jouer`

---

## Étape 7 — Le rafraîchissement automatique

**Objectif** : l'écran de combat se met à jour tout seul quand l'adversaire joue, et les avatars sont animés.

**Notions** : réponse JSON, `json_encode`, code HTTP.

### À faire, dans cet ordre

- [ ] `src/Controller/AbstractController.php` : `json()`.
- [ ] `src/Controller/CombatController.php` : `decrireCombattant()` (les 4 clés de l'étape 7), puis `etat()`.
      Le format **exact** attendu est décrit au début de `public/assets/js/combat.js` : lisez-le avant d'écrire.

### Tester

- [ ] Ouvrez directement `index.php?page=etat_combat&id=1` (avec l'id d'un de vos combats) : vous voyez du JSON.
      Firefox l'affiche joliment ; avec Chrome, cochez « Impression élégante ».
- [ ] Comparez **clé par clé** avec l'exemple de `combat.js` : même nom, même type (`true` et pas `"1"`, un nombre et pas un texte).
- [ ] Déconnecté, la même adresse renvoie `{"erreur": ...}`.
- [ ] Deux navigateurs côte à côte : quand l'un joue, l'autre se met à jour en **5 secondes au plus**, sans recharger.
- [ ] Les avatars s'animent : élan de l'attaquant, « -9 » sur la cible, « Esquive ! », lueur verte du soin.
- [ ] En fin de combat, le vainqueur sautille et le perdant devient gris.

### Pièges fréquents

- Rien ne bouge : ouvrez la **console** du navigateur (F12, onglet Console). Une erreur JavaScript indique souvent une clé manquante ou mal nommée.
- Du HTML ou un message `Warning` apparaît avant le JSON : un `var_dump` ou un `echo` traîne quelque part, et le JavaScript ne peut plus lire la réponse.

**Vérifier** : faites les tests ci-dessus, puis demandez à l'assistant IA « Vérifie mon étape 7 » (voir [Faire vérifier une étape par l'IA](#faire-vérifier-une-étape-par-lia)).

**Commit** : `Étape 7 : rafraîchissement automatique`

> **Arrivé ici, le TD est complet.** Avant de passer au bonus, relisez la partie [Avant de rendre](#avant-de-rendre).

---

## Étape 8 — Gameplay avancé (bonus)

**Faites cette étape seulement si les étapes 1 à 7 fonctionnent entièrement.**
Les règles sont au §2.5 du cahier des charges. Les vues, le JavaScript et la base sont déjà prêts.

**Notions** : **polymorphisme** (une classe abstraite `Competence`, six classes filles), **composition** (`Combat` contient deux `EtatCombattant`).

Avancez par petits morceaux, en testant chacun. À chaque nouvelle action, ajoutez aussi son `elseif` dans `CombatController::action()`.

- [ ] **Nouvelles attaques** : dans `Combat`, `attaquePuissante()` et `attaqueRapide()` ; dans `Action::getDescription()`, la partie « étape 8 ».
      *Test* : les deux nouveaux boutons fonctionnent et le journal affiche la bonne phrase.
- [ ] **Coup critique et combo** : `porterCoup()`, TODO 2 et 4, et les paramètres supplémentaires du TODO 7.
      *Test* : un « COUP CRITIQUE ! » finit par apparaître ; le badge « Combo » augmente à chaque coup réussi.
- [ ] **Parade** : `parer()`, puis `porterCoup()` TODO 5 et 8, puis `passerAuTourSuivant()` TODO 3 (la protection disparaît).
      *Test* : parer puis se faire attaquer → dégâts divisés par 2 et une ligne « riposte ».
- [ ] **Compétences** : `Combat::competenceDisponible()` et `utiliserCompetence()`, le contrôle « competence » dans `action()`.
      Lisez `Rage.php` (fournie, c'est l'exemple), puis complétez `Bouclier`, `BouleDeFeu`, `TirPrecis`.
      *Test* : changez d'avatar entre deux combats pour essayer chaque compétence ; le bouton affiche la recharge.
- [ ] **Poison et régénération** : `EtatCombattant` (TODO), `Poison`, `Regeneration`, puis `appliquerEffet()` dans `Combat`.
      *Test* : la Voleuse empoisonne, l'adversaire perd 4 PV au début de ses 3 tours suivants.
- [ ] **Événements d'arène** : `declencherEvenement()`.
      *Test* : au tour 5, un événement s'affiche dans le journal.

**Commit** : un commit par morceau, par exemple `Étape 8 : parade`.

---

## Comprendre les messages d'erreur

PHP indique toujours **le fichier et la ligne** : commencez par aller voir cette ligne.

| Message (extrait) | Ce que ça veut dire | Où regarder |
|---|---|---|
| `Class "X" not found` | PHP ne trouve pas le fichier de la classe | `chargerClasse()` dans `bootstrap.php`, nom du fichier = nom de la classe |
| `Return value must be of type X, none returned` | La méthode n'a pas de `return` : souvent, elle n'est pas encore écrite | La méthode citée dans le message |
| `Call to a member function X() on null` | Vous appelez une méthode sur quelque chose qui vaut `null` | La variable juste avant `->X()` : la requête n'a rien trouvé, ou la méthode qui la renvoie n'est pas finie |
| `Call to undefined method X::y()` | La méthode n'existe pas, ou elle est mal orthographiée | La classe X |
| `Typed property X::$y must not be accessed before initialization` | Le constructeur n'a pas rempli cette propriété | Le constructeur de X |
| `Undefined variable $x` (dans une vue) | La variable n'a pas été donnée à la vue | Le tableau passé à `$this->render(...)` dans le contrôleur |
| `Undefined array key "x"` | La clé n'existe pas dans le tableau | `$_POST` : le `name="..."` du formulaire. `$ligne` : le nom de la colonne dans `sql/schema.sql` |
| `Argument #N must be of type int, string given` | Mauvais type de valeur, ou arguments dans le mauvais ordre | L'appel cité et l'ordre des paramètres du constructeur |
| `SQLSTATE[42S22] Unknown column` | Nom de colonne faux dans la requête | `sql/schema.sql` |
| `SQLSTATE[42000] Syntax error` | Faute dans le texte de la requête SQL | Virgules, guillemets, mots-clés |
| `SQLSTATE[HY093] Invalid parameter number` | Les `:parametres` et le tableau d'`execute()` ne correspondent pas | Comparez-les un par un |
| `SQLSTATE[HY000] [1049] Unknown database` | La base n'existe pas | Importer `sql/schema.sql` |
| `SQLSTATE[HY000] [2002]` | MySQL ne répond pas | Démarrer MySQL dans XAMPP, vérifier `config/config.php` |
| `Cannot modify header information - headers already sent` | Du texte a été affiché avant une redirection | Un `var_dump`/`echo` oublié, un espace avant `<?php` |
| Page **blanche**, sans erreur | La méthode du contrôleur n'affiche rien (ni `render`, ni redirection) | La méthode appelée dans `public/index.php` |

### Regarder ce que contient une variable

Pour savoir ce que vaut une variable à un endroit du code, ajoutez temporairement :

```php
var_dump($variable);
exit;
```

La page affiche alors la valeur et s'arrête là. **Retirez ces lignes** une fois le problème trouvé.

Pour vérifier ce qui est enregistré dans la base, ouvrez la table dans **phpMyAdmin**.

---

## Vous êtes bloqué ?

Dans cet ordre :

1. **Relisez le message d'erreur en entier**, avec le tableau ci-dessus. Allez à la ligne indiquée.
2. **Relisez le `TODO`** et l'**exemple** du même fichier : la réponse y est presque toujours.
3. **Cherchez la fonction** dans la documentation officielle : <https://www.php.net/manual/fr/>
   (par exemple `array_key_exists`, `password_verify`, `random_int`).
4. **Vérifiez les étapes précédentes** : un bug de l'étape 3 peut n'apparaître qu'à l'étape 5.
   Refaites les tests des étapes précédentes.
5. **Demandez à un assistant IA d'expliquer**, pas d'écrire : « que veut dire cette erreur ? »,
   « comment fonctionne `extract()` ? », ou « vérifie mon étape 4 ». Les consignes du projet (`AGENTS.md`…) le configurent pour ça.
6. **Notez la question** pour la prochaine séance, avec le message d'erreur exact et ce que vous avez déjà essayé.
   Ne restez pas bloqué plus de 30 minutes : passez au point suivant de la liste de l'étape s'il ne dépend pas du blocage,
   et signalez le problème dans `REPONSES.md`.

---

## Avant de rendre

- [ ] Tous les tests des étapes 1 à 7 passent encore (refaites-les rapidement, avec deux comptes neufs).
- [ ] Aucun `var_dump`, `print_r` ou `exit` de test ne reste dans le code.
- [ ] Chaque requête SQL utilise `prepare()` + `execute()`, sans variable collée dans le texte de la requête.
- [ ] Tout ce qui est affiché dans une vue passe par `e()` (sauf `$contenu` dans le layout).
- [ ] Au moins **un commit par étape**, avec un message clair, et tout est **poussé** (`git push`).
- [ ] `REPONSES.md` est rempli : nom, lien du dépôt, cases cochées, problèmes connus, utilisation de l'IA.
- [ ] L'enseignant a accès au dépôt.
