<?php

/**
 * CONTRÔLEUR FRONTAL : c'est le SEUL fichier PHP appelé par le navigateur.
 *
 * Toutes les adresses du site passent par lui :
 *     index.php                      → page d'accueil
 *     index.php?page=connexion       → page de connexion
 *     index.php?page=combat&id=12    → affichage du combat n°12
 *
 * Son rôle : lire le paramètre "page" dans l'URL, puis appeler
 * la bonne méthode du bon contrôleur. C'est ce qu'on appelle le ROUTAGE.
 *
 * ÉTAPE 1 du TD (puis on ajoute un « case » à chaque nouvelle page).
 */

require __DIR__ . '/../src/bootstrap.php';

// Page demandée (par défaut : l'accueil)
$page = 'accueil';

// TODO : si $_GET['page'] existe (fonction isset), mettre sa valeur dans $page
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}


switch ($page) {
    // Exemple de « case » : la page d'accueil
    case 'accueil':
        $controleur = new AccueilController();
        $controleur->index();
        break;

    // TODO : ajouter un « case » pour chacune de ces pages, sur le modèle ci-dessus :
    //
    //   page            contrôleur              méthode
    //   ----------------------------------------------------------
    //   'inscription'   SecuriteController      inscription()
    //   'connexion'     SecuriteController      connexion()
    //   'deconnexion'   SecuriteController      deconnexion()
    //   'personnage'    PersonnageController    formulaire()
    //   'equipement'    EquipementController    index()
    //   'defier'        CombatController        defier()
    //   'combat'        CombatController        afficher()
    //   'action'        CombatController        action()
    //   'etat_combat'   CombatController        etat()

    case 'inscription':
        $controleur = new SecuriteController();
        $controleur->inscription();
        break;
    
    case 'connexion':
        $controleur = new SecuriteController();
        $controleur->connexion();
        break;
    
    case 'deconnexion':
        $controleur = new SecuriteController();
        $controleur->deconnexion();
        break;
    
    case 'personnage':
        $controleur = new PersonnageController();
        $controleur->formulaire();
        break;

    case 'equipement':
        $controleur = new EquipementController();
        $controleur->index();
        break;

    case 'defier':
        $controleur = new CombatController();
        $controleur->defier();
        break;

    case 'combat':  
        $controleur = new CombatController();
        $controleur->afficher();
        break;

    case 'action':
        $controleur = new CombatController();
        $controleur->action();
        break;

    case 'etat_combat':
        $controleur = new CombatController();
        $controleur->etat();
        break;

    default:
        // Page inconnue
        // TODO : créer un ErreurController et appeler sa méthode pageIntrouvable()
        $controleur = new ErreurController();
        $controleur->pageIntrouvable();
        break;
}
