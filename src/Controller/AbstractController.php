<?php

/**
 * Classe mère de tous les contrôleurs.
 *
 * Un CONTRÔLEUR fait toujours la même chose :
 *   1. il lit ce que l'utilisateur a envoyé ($_GET, $_POST, $_SESSION) ;
 *   2. il utilise les managers pour lire / écrire dans la base ;
 *   3. il affiche une vue (render) OU il redirige vers une autre page (rediriger).
 *
 * Toutes les méthodes écrites ici sont disponibles dans les contrôleurs
 * qui héritent de cette classe (« extends AbstractController »).
 *
 * ÉTAPE 1 : __construct(), render(), rediriger()
 * ÉTAPE 2 : ajouterMessage(), recupererMessage(), getUtilisateurConnecte()
 * ÉTAPE 3 : exigerConnexion(), exigerPersonnage()
 * ÉTAPE 7 : json()
 */
abstract class AbstractController
{
    protected UtilisateurManager $utilisateurManager;
    protected EquipementManager $equipementManager;
    protected PersonnageManager $personnageManager;
    protected CombatManager $combatManager;

    /**
     * Crée la connexion à la base et tous les managers.
     */
    public function __construct()
    {
        $pdo = Database::getConnexion();

        // Exemple : le premier manager
        $this->utilisateurManager = new UtilisateurManager($pdo);

        // TODO : créer les 3 autres managers, DANS CET ORDRE :
        //   - $this->equipementManager : new EquipementManager($pdo)
        //   - $this->personnageManager : new PersonnageManager($pdo, $this->equipementManager)
        //   - $this->combatManager     : new CombatManager($pdo, $this->personnageManager)
        $this->equipementManager = new EquipementManager($pdo);
        $this->personnageManager = new PersonnageManager($pdo, $this->equipementManager);
        $this->combatManager = new CombatManager($pdo, $this->personnageManager);
    }

    // ---------------------------------------------------------------
    //  Affichage
    // ---------------------------------------------------------------

    /**
     * Affiche une vue à l'intérieur du layout.
     *
     * Exemple : $this->render('accueil/index', ['personnage' => $personnage]);
     *   → affiche templates/accueil/index.php, dans laquelle $personnage existe.
     *
     * @param string $vue     chemin de la vue dans templates/, sans ".php"
     * @param array  $donnees variables à transmettre à la vue (clé = nom de la variable)
     */
    protected function render(string $vue, array $donnees = []): void
    {
        // Variables disponibles dans TOUTES les vues et dans le layout (fourni)
        $donnees['connecte'] = isset($_SESSION['utilisateur_id']);
        $donnees['message'] = $this->recupererMessage();

        if (!isset($donnees['titre'])) {
            $donnees['titre'] = 'Arène CNAM';
        }
        if (!isset($donnees['erreurs'])) {
            $donnees['erreurs'] = [];
        }
        if (!isset($donnees['scripts'])) {
            $donnees['scripts'] = [];
        }

        // TODO 1 : appeler extract($donnees);
        //          extract() crée une variable pour chaque clé du tableau :
        //          ['titre' => 'Accueil'] devient $titre = 'Accueil'
        extract($donnees);

        // TODO 2 : « capturer » le HTML de la vue au lieu de l'afficher tout de suite :
        //          ob_start();
        //          require __DIR__ . '/../../templates/' . $vue . '.php';
        //          $contenu = ob_get_clean();
        ob_start();
        require __DIR__ . '/../../templates/' . $vue . '.php';
        $contenu = ob_get_clean();

        // TODO 3 : afficher le layout, qui affichera $contenu au bon endroit :
        //          require __DIR__ . '/../../templates/layout.php';
        require __DIR__ . '/../../templates/layout.php';
    }

    /**
     * Envoie le navigateur vers une autre page, puis arrête le script.
     *
     * Exemple : $this->rediriger('index.php?page=accueil');
     */
    protected function rediriger(string $url): void
    {
        // TODO 1 : envoyer l'en-tête de redirection :  header('Location: ' . $url);
        header('Location: ' . $url);
        // TODO 2 : arrêter le script :  exit;
        exit;
    }

    /**
     * Envoie une réponse au format JSON (pour le JavaScript), puis arrête le script.
     * (ÉTAPE 7)
     */
    protected function json(array $donnees, int $codeHttp = 200): void
    {
        // TODO 1 : http_response_code($codeHttp);
        // TODO 2 : header('Content-Type: application/json; charset=utf-8');
        // TODO 3 : echo json_encode($donnees);
        // TODO 4 : exit;
    }

    // ---------------------------------------------------------------
    //  Message « flash »
    //  Un message enregistré en session juste avant une redirection,
    //  affiché une seule fois sur la page suivante.
    // ---------------------------------------------------------------

    /**
     * @param string $type  "succes" ou "erreur"
     * @param string $texte le message à afficher
     */
    protected function ajouterMessage(string $type, string $texte): void
    {
        // TODO : enregistrer dans $_SESSION['message'] le tableau ['type' => $type, 'texte' => $texte]
        $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
    }

    /**
     * Renvoie le message en attente (ou null s'il n'y en a pas) et le supprime de la session.
     */
    protected function recupererMessage(): ?array
    {
        // Tant que l'étape 2 n'est pas faite, il n'y a jamais de message :
        //return null;

        // TODO (étape 2) : supprimer le « return null; » ci-dessus, puis :
        //   - si $_SESSION['message'] n'existe pas (isset) : renvoyer null
        //   - sinon : le mettre dans une variable $message, le supprimer avec unset($_SESSION['message']),
        //     puis renvoyer $message
        if (!isset($_SESSION['message'])) {
            return null;
        } else {
            $message = $_SESSION['message'];
            unset($_SESSION['message']);
            return $message;
        }
    }

    // ---------------------------------------------------------------
    //  Sécurité
    // ---------------------------------------------------------------

    /**
     * L'utilisateur connecté, ou null si personne n'est connecté.
     * (Lors de la connexion, on enregistre son id dans $_SESSION['utilisateur_id'].)
     */
    protected function getUtilisateurConnecte(): ?Utilisateur
    {
        // TODO :
        //   - si $_SESSION['utilisateur_id'] n'existe pas : renvoyer null
        //   - sinon : renvoyer $this->utilisateurManager->trouverParId($_SESSION['utilisateur_id'])
        if (!isset($_SESSION['utilisateur_id'])) {
            return null;
        } else {
            return $this->utilisateurManager->trouverParId($_SESSION['utilisateur_id']);
        }
    }

    /**
     * À appeler au début des pages réservées aux joueurs connectés.
     * Renvoie l'utilisateur connecté, ou redirige vers la page de connexion.
     */
    protected function exigerConnexion(): Utilisateur
    {
        // TODO :
        //   - récupérer l'utilisateur connecté (méthode ci-dessus)
        //   - s'il vaut null : ajouter le message d'erreur
        //     'Vous devez être connecté pour accéder à cette page.'
        //     puis rediriger vers 'index.php?page=connexion'
        //   - renvoyer l'utilisateur
    }

    /**
     * À appeler au début des pages qui ont besoin du personnage du joueur.
     * Renvoie son personnage, ou redirige vers la page de création s'il n'en a pas encore.
     */
    protected function exigerPersonnage(): Personnage
    {
        // TODO :
        //   - $utilisateur = $this->exigerConnexion();
        //   - chercher son personnage : $this->personnageManager->trouverParUtilisateur($utilisateur->getId())
        //   - s'il vaut null : rediriger vers 'index.php?page=personnage'
        //   - renvoyer le personnage
    }

    /**
     * Le formulaire a-t-il été envoyé ? (méthode POST)
     * (Fournie.)
     */
    protected function estPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
