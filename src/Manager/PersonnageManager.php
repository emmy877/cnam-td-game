<?php

/**
 * Requêtes SQL sur la table `personnage`.
 *
 * Colonnes : id, utilisateur_id, nom, points_force, points_agilite, points_defense, points_vie,
 *            arme_id, objet_defense_id, victoires, defaites
 *
 * ÉTAPES 3 et 4 du TD (ajouterVictoire / ajouterDefaite : étape 6).
 */
class PersonnageManager
{
    private PDO $pdo;
    private EquipementManager $equipementManager;

    /**
     * Ce manager a besoin de l'EquipementManager pour charger l'arme
     * et l'objet de défense de chaque personnage.
     */
    public function __construct(PDO $pdo, EquipementManager $equipementManager)
    {
        $this->pdo = $pdo;
        $this->equipementManager = $equipementManager;
    }

    // ---------------------------------------------------------------
    //  Lecture
    // ---------------------------------------------------------------

    public function trouverParId(int $id): ?Personnage
    {
        // TODO : SELECT * FROM personnage WHERE id = :id
        //        (même principe que UtilisateurManager::trouverParId)
    }

    /**
     * Le personnage d'un utilisateur, ou null s'il ne l'a pas encore créé.
     */
    public function trouverParUtilisateur(int $utilisateurId): ?Personnage
    {
        // TODO : SELECT * FROM personnage WHERE utilisateur_id = :utilisateur_id
    }

    /**
     * Tous les personnages SAUF celui dont l'id est donné, triés par nom.
     *
     * @return Personnage[]
     */
    public function listerAdversaires(int $personnageId): array
    {
        // TODO : SELECT * FROM personnage WHERE id != :id ORDER BY nom
        //        (même principe que EquipementManager::listerArmes)
    }

    // ---------------------------------------------------------------
    //  Écriture
    // ---------------------------------------------------------------

    public function creer(int $utilisateurId, string $nom, string $avatar, int $force, int $agilite, int $defense, int $vie): void
    {
        // TODO : INSERT INTO personnage (utilisateur_id, nom, avatar, points_force, points_agilite, points_defense, points_vie)
        //        VALUES (:utilisateur_id, :nom, :avatar, :force, :agilite, :defense, :vie)
    }

    public function modifier(int $id, string $nom, string $avatar, int $force, int $agilite, int $defense, int $vie): void
    {
        // TODO : UPDATE personnage
        //        SET nom = :nom, avatar = :avatar, points_force = :force, points_agilite = :agilite,
        //            points_defense = :defense, points_vie = :vie
        //        WHERE id = :id
    }

    /**
     * Change l'équipement. null = pas d'arme / pas d'objet de défense.
     */
    public function changerEquipement(int $id, ?int $armeId, ?int $objetDefenseId): void
    {
        // TODO : UPDATE personnage SET arme_id = :arme_id, objet_defense_id = :objet_defense_id WHERE id = :id
    }

    public function ajouterVictoire(int $id): void
    {
        // TODO : UPDATE personnage SET victoires = victoires + 1 WHERE id = :id
    }

    public function ajouterDefaite(int $id): void
    {
        // TODO : UPDATE personnage SET defaites = defaites + 1 WHERE id = :id
    }

    // ---------------------------------------------------------------
    //  Transformation d'une ligne de la table en objet
    // ---------------------------------------------------------------

    private function creerObjet(array $ligne): Personnage
    {
        // L'arme (si le personnage en a une) — fourni
        $arme = null;
        if ($ligne['arme_id'] !== null) {
            $arme = $this->equipementManager->trouverArme($ligne['arme_id']);
        }

        // TODO : l'objet de défense, sur le même modèle (colonne objet_defense_id, trouverObjetDefense)
        $objetDefense = null;

        // TODO : renvoyer new Personnage(...) avec, dans l'ordre :
        //        id, nom, avatar, points_force, points_agilite, points_defense, points_vie,
        //        $arme, $objetDefense, victoires, defaites
    }
}
