<?php

/**
 * Page d'accueil : fiche du personnage, combats en cours, adversaires.
 *
 * Page : index.php?page=accueil (page par défaut)
 *
 * ÉTAPE 4 du TD.
 */
class AccueilController extends AbstractController
{
    /**
     * Vue : accueil/index
     */
    public function index(): void
    {
        // TODO 1 : récupérer le personnage du joueur avec $this->exigerPersonnage()

        // TODO 2 : récupérer :
        //   - $combats     : ses combats en cours      ($this->combatManager->listerEnCours(...))
        //   - $adversaires : les autres personnages    ($this->personnageManager->listerAdversaires(...))
        //   (avant l'étape 5, mettez simplement $combats = []; )

        // TODO 3 : construire $adversairesEnCombat, la liste des id des adversaires
        //          contre qui un combat est déjà en cours :
        //
        //          $adversairesEnCombat = [];
        //          foreach ($combats as $combat) {
        //              $adversairesEnCombat[] = ... id de l'adversaire ($combat->getAdversaire($personnage)) ...
        //          }

        // TODO 4 : afficher la vue 'accueil/index' en lui donnant :
        //          'titre' => 'Accueil', 'personnage', 'combats', 'adversaires', 'adversairesEnCombat'
    }
}
