<?php

/**
 * Ce fichier est inclus tout au début de public/index.php.
 * Il prépare tout ce dont l'application a besoin.
 *
 * ÉTAPE 1 du TD.
 */

// 1. Démarrer la session : c'est elle qui retient qui est connecté.
//    session_name() donne un nom propre à la session de ce projet, pour ne pas
//    la mélanger avec celle de vos autres projets sur http://localhost (fourni).
session_name('cnam_td_game');
// TODO : appeler la fonction session_start()
session_start();

// 2. Charger la configuration (identifiants de la base de données).
// TODO : faire un require du fichier config/config.php
//        Astuce : __DIR__ contient le chemin du dossier de CE fichier (src/),
//        donc le fichier de config est : __DIR__ . '/../config/config.php'
require __DIR__ . '/../config/config.php';

/**
 * 3. Chargement automatique des classes.
 *
 * Quand PHP rencontre une classe qu'il ne connaît pas encore (par exemple `new Personnage()`),
 * il appelle cette fonction en lui donnant le nom de la classe : "Personnage".
 * La fonction doit alors trouver et inclure le bon fichier : src/Entity/Personnage.php
 *
 * Les classes sont rangées dans 3 dossiers : src/Controller, src/Entity et src/Manager.
 * Un fichier porte toujours le nom de sa classe : Personnage → Personnage.php
 */
function chargerClasse(string $nomClasse): void
{
    $dossiers = ['Controller', 'Entity', 'Manager'];

    // TODO : pour chaque dossier du tableau $dossiers (boucle foreach) :
    //   - construire le chemin du fichier :  __DIR__ . '/' . $dossier . '/' . $nomClasse . '.php'
    //   - si ce fichier existe (fonction file_exists) : faire un require du fichier, puis return
    foreach ($dossiers as $dossier) {
        $cheminFichier = __DIR__ . '/' . $dossier . '/' . $nomClasse . '.php';
        if (file_exists($cheminFichier)) {
            require $cheminFichier;
            return;
        }
    }
}

// On dit à PHP d'utiliser notre fonction quand il cherche une classe
spl_autoload_register('chargerClasse');


/**
 * 4. Fonction e() : à utiliser dans les vues pour afficher une valeur sans risque.
 *
 *    <?= e($personnage->getNom()) ?>
 *
 * htmlspecialchars() transforme les caractères spéciaux (<, >, ", ') en texte inoffensif :
 * un joueur qui s'appelle "<script>" ne pourra pas injecter de code dans la page.
 *
 * (Cette fonction est fournie.)
 */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
