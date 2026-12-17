<?php

/**
 * Compétence du Chevalier : le prochain coup reçu ne fait aucun dégât.
 * (Comme la parade, la protection dure jusqu'au prochain tour du chevalier.)
 *
 * ÉTAPE 8 du TD (bonus) : seule la méthode utiliser() est à écrire.
 */
class Bouclier extends Competence
{
    public function getCle(): string
    {
        return 'bouclier';
    }

    public function getNom(): string
    {
        return 'Bouclier';
    }

    public function getDescription(): string
    {
        return 'Bloque entièrement le prochain coup reçu.';
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        // TODO 1 : la protection du lanceur devient 'bouclier'
        //          ($combat->getEtat($lanceur) donne son EtatCombattant, qui a un setProtection())
        // TODO 2 : noter l'action dans le journal : $combat->ajouterAuJournal($lanceur, $this->getCle());
    }
}
