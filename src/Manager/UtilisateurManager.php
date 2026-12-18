<?php

/**
 * Requêtes SQL sur la table `utilisateur`.
 *
 * Rappel : on utilise TOUJOURS prepare() + execute() avec des paramètres (:pseudo, :id…),
 * jamais de variable directement dans le texte de la requête (risque d'injection SQL).
 *
 * ÉTAPE 2 du TD. La méthode trouverParId() sert d'EXEMPLE pour toutes les autres.
 */
class UtilisateurManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Renvoie l'utilisateur qui a cet id, ou null s'il n'existe pas.
     * (EXEMPLE complet : lisez-le attentivement.)
     */
    public function trouverParId(int $id): ?Utilisateur
    {
        // 1. Préparer la requête, avec un paramètre :id à la place de la valeur
        $requete = $this->pdo->prepare('SELECT * FROM utilisateur WHERE id = :id');

        // 2. L'exécuter en donnant la valeur du paramètre
        $requete->execute(['id' => $id]);

        // 3. Récupérer la ligne trouvée (un tableau), ou false s'il n'y en a pas
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }

        // 4. Transformer la ligne en objet Utilisateur
        return $this->creerObjet($ligne);
    }

    /**
     * Renvoie l'utilisateur qui a ce pseudo, ou null s'il n'existe pas.
     */
    public function trouverParPseudo(string $pseudo): ?Utilisateur
    {
        // TODO : comme trouverParId(), avec la requête :
        //        SELECT * FROM utilisateur WHERE pseudo = :pseudo
        $requete = $this->pdo->prepare('SELECT * FROM utilisateur WHERE pseudo = :pseudo');
        $requete->execute(['pseudo' => $pseudo]);
        $ligne = $requete->fetch();
        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    /**
     * Enregistre un nouveau compte. Le mot de passe doit être haché avant d'être enregistré.
     */
    public function creer(string $pseudo, string $motDePasse): void
    {
        // TODO 1 : préparer la requête :
        //          INSERT INTO utilisateur (pseudo, mot_de_passe) VALUES (:pseudo, :mot_de_passe)
        $requete = $this->pdo->prepare('INSERT INTO utilisateur (pseudo, mot_de_passe) VALUES (:pseudo, :mot_de_passe)');
        // TODO 2 : l'exécuter avec :
        //          'pseudo'       => $pseudo
        //          'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT)
        $requete->execute([
            'pseudo' => $pseudo,
            'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT)
        ]);
    }

    /**
     * Transforme une ligne de la table (tableau) en objet Utilisateur.
     * (Fournie.)
     */
    private function creerObjet(array $ligne): Utilisateur
    {
        return new Utilisateur($ligne['id'], $ligne['pseudo'], $ligne['mot_de_passe']);
    }
}
