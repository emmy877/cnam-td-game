<?php

/**
 * Compétence de la Voleuse : empoisonne l'adversaire, qui perd des PV au début de ses 3 prochains tours.
 * (Les dégâts du poison sont appliqués par Combat::passerAuTourSuivant().)
 *
 * ÉTAPE 8 du TD (bonus) : seule la méthode utiliser() est à écrire.
 */
class Poison extends Competence
{
    public function getCle(): string
    {
        return 'poison';
    }

    public function getNom(): string
    {
        return 'Poison';
    }

    public function getDescription(): string
    {
        return "L'adversaire perd " . Combat::DEGATS_POISON . ' PV par tour pendant ' . Combat::DUREE_EFFET . ' tours.';
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        // TODO 1 : ajouter l'effet 'poison' à l'ADVERSAIRE du lanceur, pour Combat::DUREE_EFFET tours
        //          (méthode ajouterEffet() de son EtatCombattant)
        // TODO 2 : noter l'action dans le journal (voir Bouclier)
    }
}
