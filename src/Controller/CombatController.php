<?php

/**
 * Les combats.
 *
 * Pages :
 *   index.php?page=defier              (formulaire)  lance un combat        — ÉTAPE 5
 *   index.php?page=combat&id=12                      affiche un combat     — ÉTAPE 5
 *   index.php?page=action              (formulaire)  joue une action       — ÉTAPE 6
 *   index.php?page=etat_combat&id=12                 état du combat (JSON) — ÉTAPE 7
 */
class CombatController extends AbstractController
{
    /**
     * Lance un combat contre l'adversaire choisi sur la page d'accueil.
     * Pas de vue : on redirige toujours.
     */
    public function defier(): void
    {
        $personnage = $this->exigerPersonnage();

        if (!$this->estPost()) {
            $this->rediriger('index.php?page=accueil');
        }

        $adversaire = $this->personnageManager->trouverParId((int) $_POST['adversaire_id']);

        // TODO 1 : vérifications. Pour chaque problème : ajouter un message d'erreur
        //          et rediriger vers 'index.php?page=accueil'.
        //   - l'adversaire vaut null, ou c'est le joueur lui-même (même id)
        //       → 'Adversaire invalide.'
        //   - un combat est déjà en cours entre eux ($this->combatManager->existeEnCoursEntre(...))
        //       → 'Un combat est déjà en cours contre ' . $adversaire->getNom() . '.'

        // TODO 2 : tirage au sort du premier joueur :
        //          si random_int(1, 2) vaut 1, $premierJoueur = $personnage ; sinon $premierJoueur = $adversaire

        // TODO 3 : créer le combat. Chacun commence avec ses PV au maximum (getPvMax) :
        //          $combatId = $this->combatManager->creer(id du joueur, id de l'adversaire,
        //                                                  PV max du joueur, PV max de l'adversaire,
        //                                                  id du premier joueur);

        // TODO 4 : ajouter le message 'Le combat commence ! Tirage au sort : ' . $premierJoueur->getNom() . ' joue en premier.'
        //          puis rediriger vers 'index.php?page=combat&id=' . $combatId
    }

    /**
     * Affiche un combat.
     * Vue : combat/afficher
     */
    public function afficher(): void
    {
        $personnage = $this->exigerPersonnage();
        $combat = $this->chargerCombat((int) $_GET['id'], $personnage);

        // TODO 1 : $adversaire = l'adversaire du joueur dans ce combat

        // TODO 2 : $monTour vaut true si le combat n'est PAS terminé ET que c'est au tour du joueur

        // TODO 3 : afficher la vue 'combat/afficher' en lui donnant :
        //   'titre'          => 'Combat contre ' . $adversaire->getNom(),
        //   'scripts'        => ['assets/js/combat.js'],
        //   'combat', 'personnage', 'adversaire', 'monTour',
        //   'actions'        => le journal ($this->combatManager->listerActions(...)),
        //   'soinDisponible' => $monTour && $combat->soinDisponible($personnage),
        //   'competenceDisponible' => $monTour && $combat->competenceDisponible($personnage)   (pour l'étape 8)
    }

    /**
     * Joue l'action choisie : "attaque", "soin" ou "abandon"
     * (étape 8 : aussi "attaque_puissante", "attaque_rapide", "parade" et "competence").
     * Pas de vue : on redirige toujours vers le combat.
     */
    public function action(): void
    {
        $personnage = $this->exigerPersonnage();

        if (!$this->estPost()) {
            $this->rediriger('index.php?page=accueil');
        }

        $combat = $this->chargerCombat((int) $_POST['combat_id'], $personnage);
        $action = $_POST['action'];
        $urlCombat = 'index.php?page=combat&id=' . $combat->getId();

        // --- Vérification : le combat ne doit pas être terminé ---
        if ($combat->estTermine()) {
            $this->ajouterMessage('erreur', 'Ce combat est terminé.');
            $this->rediriger($urlCombat);
        }

        // --- Abandon (possible même si ce n'est pas son tour) ---
        if ($action === 'abandon') {
            // TODO 1 : faire abandonner le joueur ($combat->abandonner(...))
            // TODO 2 : enregistrer le combat : $this->enregistrer($combat);  (méthode fournie plus bas)
            // TODO 3 : rediriger vers $urlCombat
        }

        // TODO 4 : si ce n'est pas le tour du joueur : message "Ce n'est pas votre tour."
        //          puis rediriger vers $urlCombat

        // TODO 5 : si l'action est 'soin' et que le soin n'est pas disponible :
        //          message "Le soin n'est pas encore rechargé." puis rediriger vers $urlCombat

        // TODO (ÉTAPE 8) : même chose pour 'competence' (competenceDisponible) :
        //          message "La compétence n'est pas encore rechargée."

        // --- L'action choisie ---
        if ($action === 'attaque') {
            // TODO 6 : $combat->attaquer($personnage);
        } elseif ($action === 'soin') {
            // TODO 7 : faire soigner le joueur
        }
        // TODO (ÉTAPE 8) : ajouter ici un elseif pour chaque nouvelle action :
        //          'attaque_puissante' → attaquePuissante(), 'attaque_rapide' → attaqueRapide(),
        //          'parade' → parer(), 'competence' → utiliserCompetence()
        else {
            $this->ajouterMessage('erreur', 'Action inconnue.');
            $this->rediriger($urlCombat);
        }

        // TODO 8 : fin du tour :
        //   - $combat->finirTour();   (fin du combat si quelqu'un est à 0 PV, sinon la main passe à l'adversaire)
        //   - $this->enregistrer($combat);
        //   - rediriger vers $urlCombat
    }

    /**
     * Renvoie l'état d'un combat en JSON, pour le JavaScript de la page de combat.
     * Le format attendu est décrit au début de public/assets/js/combat.js.
     *
     * ÉTAPE 7 du TD.
     */
    public function etat(): void
    {
        // Ici on ne redirige pas en cas d'erreur (le JavaScript attend du JSON) :
        // on renvoie un message d'erreur avec un code HTTP.
        $utilisateur = $this->getUtilisateurConnecte();
        if ($utilisateur === null) {
            $this->json(['erreur' => 'Vous devez être connecté.'], 403);
        }

        $personnage = $this->personnageManager->trouverParUtilisateur($utilisateur->getId());
        $combat = $this->combatManager->trouverParId((int) $_GET['id']);

        if ($personnage === null || $combat === null || !$combat->participe($personnage)) {
            $this->json(['erreur' => 'Combat introuvable.'], 404);
        }

        // TODO 1 : $adversaire et $monTour (comme dans afficher())

        // TODO 2 : construire $journal : un tableau avec, pour chaque action du combat
        //          ($this->combatManager->listerActions(...)), le tableau :
        //          ['numero_tour' => ..., 'personnage_id' => ..., 'type' => ..., 'valeur' => ...,
        //           'esquive' => ..., 'critique' => ..., 'description' => ...]
        //          (C'est lui qui permet au JavaScript d'animer les avatars.)

        // TODO 3 : $vainqueur = null ; si le combat est terminé : le nom du vainqueur

        // TODO 4 : envoyer la réponse avec $this->json([...]) en respectant EXACTEMENT
        //          les clés décrites au début de public/assets/js/combat.js :
        //          id, statut, numero_tour, mon_tour, soin_disponible, competence_disponible,
        //          joueur     => $this->decrireCombattant($combat, $personnage),
        //          adversaire => $this->decrireCombattant($combat, $adversaire),
        //          vainqueur, journal
    }

    // ---------------------------------------------------------------
    //  Méthodes internes (fournies)
    // ---------------------------------------------------------------

    /**
     * Charge un combat… seulement si le personnage y participe.
     * Sinon : message d'erreur et retour à l'accueil.
     */
    private function chargerCombat(int $combatId, Personnage $personnage): Combat
    {
        $combat = $this->combatManager->trouverParId($combatId);

        if ($combat === null || !$combat->participe($personnage)) {
            $this->ajouterMessage('erreur', 'Combat introuvable.');
            $this->rediriger('index.php?page=accueil');
        }

        return $combat;
    }

    /**
     * Enregistre le tour : les nouvelles lignes du journal, puis l'état du combat.
     * Si le combat vient de se terminer, enregistre aussi la victoire et la défaite.
     */
    private function enregistrer(Combat $combat): void
    {
        foreach ($combat->getNouvellesActions() as $action) {
            $this->combatManager->ajouterAction($combat->getId(), $action);
        }
        $this->combatManager->mettreAJour($combat);

        if ($combat->estTermine()) {
            $vainqueur = $combat->getVainqueur();
            $perdant = $combat->getAdversaire($vainqueur);
            $this->personnageManager->ajouterVictoire($vainqueur->getId());
            $this->personnageManager->ajouterDefaite($perdant->getId());
        }
    }

    /**
     * Un combattant, pour le JSON de etat().
     */
    private function decrireCombattant(Combat $combat, Personnage $personnage): array
    {
        $etat = $combat->getEtat($personnage);

        return [
            // TODO (étape 7) : les clés 'id', 'nom', 'pv' (dans CE combat) et 'pv_max'

            // Fourni (étape 8) : recharges, compétence et badges d'état
            'recharge_soin'       => $combat->getRechargeSoin($personnage),
            'recharge_competence' => $etat->getRechargeCompetence(),
            'competence'          => $personnage->getCompetence()->getNom(),
            'etats'               => $etat->getBadges(),
        ];
    }
}
