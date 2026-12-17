<?php

/**
 * Compétence du Druide : récupère des PV au début de ses 3 prochains tours.
 * Elle remplace l'effet en cours : elle guérit donc aussi du poison !
 * (Les PV sont rendus par Combat::passerAuTourSuivant().)
 *
 * ÉTAPE 8 du TD (bonus) : seule la méthode utiliser() est à écrire.
 */
class Regeneration extends Competence
{
    public function getCle(): string
    {
        return 'regeneration';
    }

    public function getNom(): string
    {
        return 'Régénération';
    }

    public function getDescription(): string
    {
        return '+' . Combat::SOIN_REGENERATION . ' PV par tour pendant ' . Combat::DUREE_EFFET . ' tours, et guérit du poison.';
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        // TODO 1 : ajouter l'effet 'regeneration' au LANCEUR, pour Combat::DUREE_EFFET tours
        // TODO 2 : noter l'action dans le journal (voir Bouclier)
    }
}
