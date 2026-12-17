<?php

/**
 * Requêtes SQL sur les tables `combat` et `action_combat`.
 *
 * ÉTAPES 5 et 6 du TD.
 */
class CombatManager
{
    private PDO $pdo;
    private PersonnageManager $personnageManager;

    /**
     * Ce manager a besoin du PersonnageManager pour charger les deux combattants.
     */
    public function __construct(PDO $pdo, PersonnageManager $personnageManager)
    {
        $this->pdo = $pdo;
        $this->personnageManager = $personnageManager;
    }

    // ---------------------------------------------------------------
    //  Combats
    // ---------------------------------------------------------------

    /**
     * Crée un combat et renvoie son id.
     */
    public function creer(int $personnage1Id, int $personnage2Id, int $pv1, int $pv2, int $tourDeId): int
    {
        // TODO 1 : INSERT INTO combat (personnage1_id, personnage2_id, pv1, pv2, tour_de_id)
        //          VALUES (:personnage1_id, :personnage2_id, :pv1, :pv2, :tour_de_id)
        // TODO 2 : renvoyer l'id du nouveau combat :  return (int) $this->pdo->lastInsertId();
    }

    public function trouverParId(int $id): ?Combat
    {
        // TODO : SELECT * FROM combat WHERE id = :id
    }

    /**
     * Les combats en cours d'un personnage (qu'il soit personnage1 ou personnage2).
     *
     * @return Combat[]
     */
    public function listerEnCours(int $personnageId): array
    {
        // TODO : requête à utiliser (le même id est utilisé deux fois : il faut DEUX paramètres) :
        //
        //   SELECT * FROM combat
        //   WHERE statut = 'en_cours' AND (personnage1_id = :id1 OR personnage2_id = :id2)
        //   ORDER BY id DESC
        //
        //   avec : ['id1' => $personnageId, 'id2' => $personnageId]
    }

    /**
     * Existe-t-il un combat en cours entre ces deux personnages ?
     */
    public function existeEnCoursEntre(int $personnageAId, int $personnageBId): bool
    {
        $requete = $this->pdo->prepare(
            "SELECT COUNT(*) AS nombre FROM combat
             WHERE statut = 'en_cours'
               AND ((personnage1_id = :a1 AND personnage2_id = :b1)
                 OR (personnage1_id = :b2 AND personnage2_id = :a2))"
        );

        // TODO 1 : exécuter la requête avec 'a1' et 'a2' => $personnageAId, 'b1' et 'b2' => $personnageBId
        // TODO 2 : récupérer la ligne (fetch) et renvoyer true si $ligne['nombre'] est plus grand que 0
    }

    /**
     * Enregistre l'état du combat après une action.
     */
    public function mettreAJour(Combat $combat): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE combat
             SET pv1 = :pv1, pv2 = :pv2, tour_de_id = :tour_de_id, numero_tour = :numero_tour,
                 recharge_soin1 = :recharge_soin1, recharge_soin2 = :recharge_soin2,
                 statut = :statut, vainqueur_id = :vainqueur_id
             WHERE id = :id'
        );

        // TODO : exécuter la requête en donnant chaque valeur avec les getters du combat :
        //        'id' => $combat->getId(), 'pv1' => $combat->getPv1(), ...

        // Fourni (étape 8) : enregistre aussi l'état de chaque combattant
        $this->mettreAJourEtats($combat);
    }

    /**
     * Enregistre l'état (étape 8) de chaque combattant : compétence, protection, effet, combo. (Fournie)
     */
    private function mettreAJourEtats(Combat $combat): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE combat
             SET recharge_competence1 = :recharge_competence1, recharge_competence2 = :recharge_competence2,
                 protection1 = :protection1, protection2 = :protection2,
                 effet1 = :effet1, effet2 = :effet2,
                 duree_effet1 = :duree_effet1, duree_effet2 = :duree_effet2,
                 combo1 = :combo1, combo2 = :combo2
             WHERE id = :id'
        );

        $etat1 = $combat->getEtat1();
        $etat2 = $combat->getEtat2();

        $requete->execute([
            'id'                   => $combat->getId(),
            'recharge_competence1' => $etat1->getRechargeCompetence(),
            'recharge_competence2' => $etat2->getRechargeCompetence(),
            'protection1'          => $etat1->getProtection(),
            'protection2'          => $etat2->getProtection(),
            'effet1'               => $etat1->getEffet(),
            'effet2'               => $etat2->getEffet(),
            'duree_effet1'         => $etat1->getDureeEffet(),
            'duree_effet2'         => $etat2->getDureeEffet(),
            'combo1'               => $etat1->getCombo(),
            'combo2'               => $etat2->getCombo(),
        ]);
    }

    // ---------------------------------------------------------------
    //  Journal du combat
    // ---------------------------------------------------------------

    /**
     * Ajoute une ligne au journal (une action notée par le Combat pendant le tour).
     */
    public function ajouterAction(int $combatId, Action $action): void
    {
        // TODO : INSERT INTO action_combat (combat_id, personnage_id, numero_tour, type, valeur, esquive, critique)
        //        VALUES (:combat_id, :personnage_id, :numero_tour, :type, :valeur, :esquive, :critique)
        //
        //        Les valeurs viennent des getters de $action ($action->getPersonnageId(), ...).
        //        Pour 'esquive', donner (int) $action->estEsquivee() : true devient 1, false devient 0.
        //        Idem pour 'critique' avec (int) $action->estCritique().
    }

    /**
     * Le journal d'un combat, de l'action la plus récente à la plus ancienne.
     * (Fournie : la jointure (JOIN) permet de récupérer en même temps le nom du personnage.)
     *
     * @return Action[]
     */
    public function listerActions(int $combatId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT action_combat.*, personnage.nom AS nom_personnage
             FROM action_combat
             JOIN personnage ON personnage.id = action_combat.personnage_id
             WHERE action_combat.combat_id = :combat_id
             ORDER BY action_combat.id DESC'
        );
        $requete->execute(['combat_id' => $combatId]);

        $actions = [];
        foreach ($requete->fetchAll() as $ligne) {
            $actions[] = new Action(
                $ligne['personnage_id'],
                $ligne['nom_personnage'],
                $ligne['numero_tour'],
                $ligne['type'],
                $ligne['valeur'],
                $ligne['esquive'] == 1,
                $ligne['critique'] == 1
            );
        }

        return $actions;
    }

    // ---------------------------------------------------------------
    //  Transformation d'une ligne de la table en objet
    // ---------------------------------------------------------------

    private function creerObjet(array $ligne): Combat
    {
        // TODO 1 : charger les deux personnages avec $this->personnageManager->trouverParId(...)
        //          (colonnes personnage1_id et personnage2_id)

        // TODO 2 : renvoyer new Combat(...) avec, dans l'ordre :
        //          id, $personnage1, $personnage2, pv1, pv2, tour_de_id, numero_tour,
        //          recharge_soin1, recharge_soin2, statut, vainqueur_id,
        //          et enfin l'état de chaque combattant : $this->creerEtat($ligne, 1), $this->creerEtat($ligne, 2)
    }

    /**
     * L'état (étape 8) du personnage n°1 ou n°2, lu dans les colonnes qui finissent par 1 ou 2. (Fournie)
     */
    private function creerEtat(array $ligne, int $numero): EtatCombattant
    {
        return new EtatCombattant(
            $ligne['recharge_competence' . $numero],
            $ligne['protection' . $numero],
            $ligne['effet' . $numero],
            $ligne['duree_effet' . $numero],
            $ligne['combo' . $numero]
        );
    }
}
