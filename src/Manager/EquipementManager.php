<?php

/**
 * Requêtes SQL sur la table `equipement` (le catalogue, en lecture seule).
 *
 * ÉTAPE 3 du TD.
 */
class EquipementManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Toutes les armes, triées par nom.
     * (EXEMPLE de méthode qui renvoie une LISTE d'objets.)
     *
     * @return Arme[]
     */
    public function listerArmes(): array
    {
        $requete = $this->pdo->prepare("SELECT * FROM equipement WHERE type = 'arme' ORDER BY nom");
        $requete->execute();

        // fetchAll() renvoie TOUTES les lignes ; on transforme chacune en objet Arme
        $armes = [];
        foreach ($requete->fetchAll() as $ligne) {
            $armes[] = $this->creerArme($ligne);
        }

        return $armes;
    }

    /**
     * Tous les objets de défense, triés par nom.
     *
     * @return ObjetDefense[]
     */
    public function listerObjetsDefense(): array
    {
        // TODO : comme listerArmes(), avec type = 'defense' et creerObjetDefense()
    }

    /**
     * L'arme qui a cet id, ou null si ce n'est pas une arme (ou si elle n'existe pas).
     */
    public function trouverArme(int $id): ?Arme
    {
        // TODO : comme UtilisateurManager::trouverParId(), avec la requête :
        //        SELECT * FROM equipement WHERE id = :id AND type = 'arme'
        //        et creerArme($ligne) pour créer l'objet
    }

    /**
     * L'objet de défense qui a cet id, ou null si ce n'en est pas un (ou s'il n'existe pas).
     */
    public function trouverObjetDefense(int $id): ?ObjetDefense
    {
        // TODO : comme trouverArme(), avec type = 'defense' et creerObjetDefense()
    }

    /**
     * Transforme une ligne de la table en objet Arme.
     * (Fournie.)
     */
    private function creerArme(array $ligne): Arme
    {
        return new Arme(
            $ligne['id'],
            $ligne['nom'],
            $ligne['bonus_force'],
            $ligne['bonus_agilite'],
            $ligne['bonus_defense'],
            $ligne['bonus_vie']
        );
    }

    /**
     * Transforme une ligne de la table en objet ObjetDefense.
     */
    private function creerObjetDefense(array $ligne): ObjetDefense
    {
        // TODO : comme creerArme(), avec new ObjetDefense(...)
    }
}
