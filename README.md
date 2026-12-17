# Arène CNAM — TD PHP (Licence 2)

Jeu web de combat au tour par tour entre joueurs, à développer **en PHP orienté objet**, avec une architecture **MVC simplifiée**.

Le sujet complet est dans le [cahier des charges](docs/cahier-des-charges.md).

## Ce qui est fourni / ce qui est à faire

| Fourni | À compléter (en suivant les `TODO`) |
|---|---|
| `sql/schema.sql` — base de données + équipements | `public/index.php` et `src/bootstrap.php` — le socle |
| `public/assets/` — CSS et JavaScript | `src/Controller/` — les contrôleurs |
| `templates/` — les vues, avec des données d'exemple | `src/Entity/` — les classes du jeu |
| `config/config.php` — à adapter si besoin | `src/Manager/` — les requêtes SQL |
| | `templates/` — remplacer les exemples par les vraies données |

**Suivez le [guide pas à pas](GUIDE.md)** : le TD se fait en 7 étapes (+ 1 bonus), chacune testable dans le navigateur.
Le guide indique dans quel ordre compléter les fichiers, comment tester chaque étape et quoi faire en cas d'erreur.

## Installation avec XAMPP (ou WAMP, MAMP…)

Prérequis : **PHP 8.1+** et **MySQL / MariaDB** (fournis par XAMPP 8.1 ou plus récent).

1. Décompresser le zip dans le dossier `htdocs` de XAMPP :
   `C:\xampp\htdocs\cnam-td-game` (avec WAMP : `C:\wamp64\www\cnam-td-game`).
2. Dans le panneau de contrôle de XAMPP, démarrer **Apache** et **MySQL**.
3. Créer la base : ouvrir <http://localhost/phpmyadmin>, onglet **Importer**,
   choisir le fichier `sql/schema.sql`, puis **Exécuter**. La base `cnam_td_game` est créée.
4. Vérifier `config/config.php` : avec XAMPP (utilisateur `root`, sans mot de passe), il n'y a rien à changer.
   Avec MAMP : mot de passe `root` et port `8889`.
5. Ouvrir <http://localhost/cnam-td-game/> : vous êtes redirigé vers `public/`, où se trouve l'application.

> Si vous avez nommé le dossier autrement, adaptez l'adresse : tous les liens du projet sont relatifs,
> l'application fonctionne quel que soit le nom du dossier.

> Pour tester un combat, créez deux comptes et utilisez deux navigateurs différents
> (ou une fenêtre de navigation privée) : une session par joueur.

<details>
<summary>Sans XAMPP : serveur intégré de PHP</summary>

```bash
php -S localhost:8000 -t public
```
puis ouvrir <http://localhost:8000>.
</details>

## Votre dépôt Git

Créez votre propre dépôt dès le début du TD :

```bash
git init
git add .
git commit -m "Sujet de départ"
```

Créez ensuite un dépôt sur GitHub ou GitLab, reliez-le (`git remote add origin <adresse>`) et poussez (`git push -u origin main`).

- **Faites au moins un commit par étape** du déroulé, par exemple `git commit -m "Étape 2 : comptes"`.
  L'historique fait partie de la note.
- Donnez le lien du dépôt à votre enseignant (dans `REPONSES.md`) et vérifiez qu'il y a accès.

## Utilisation de l'IA

Les assistants IA sont autorisés **pour comprendre** (une notion, un message d'erreur), pas pour écrire le code à votre place.
Les fichiers `AGENTS.md`, `CLAUDE.md`, `.github/copilot-instructions.md`… configurent les assistants de code en mode « tuteur ».

## Architecture (MVC)

```
index.php?page=combat&id=12
   └─► switch dans index.php ──► CombatController::afficher()
                                    ├─ managers + entités   (Modèle)
                                    └─ render() ──► templates/combat/afficher.php
                                                    dans templates/layout.php   (Vue)
```

## Arborescence

```
index.php                Redirige vers public/ (pour XAMPP)
config/config.php        Identifiants de la base
docs/                    Cahier des charges
public/index.php         Point d'entrée unique
public/assets/           CSS, JS
src/bootstrap.php        Session, config, autoload, fonction e()
src/Controller/          Contrôleurs (+ AbstractController, la classe mère)
src/Entity/              Modèle : les classes du jeu (aucun SQL)
src/Manager/             Modèle : les requêtes SQL (PDO)
templates/               Vues : layout, partials et une vue par page
sql/schema.sql           Script de création de la base
GUIDE.md                 Guide pas à pas (à suivre pendant tout le TD)
REPONSES.md              À remplir avant de rendre le projet
```
