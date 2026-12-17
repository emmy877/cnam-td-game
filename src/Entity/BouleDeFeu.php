<?php

/**
 * Compétence du Mage : une attaque qui ignore la Défense de l'adversaire.
 *
 * ÉTAPE 8 du TD (bonus) : seule la méthode utiliser() est à écrire.
 */
class BouleDeFeu extends Competence
{
    public function getCle(): string
    {
        return 'boule_de_feu';
    }

    public function getNom(): string
    {
        return 'Boule de feu';
    }

    public function getDescription(): string
    {
        return "Attaque qui ignore la Défense de l'adversaire.";
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        // TODO : porter un coup avec les dégâts normaux du lanceur et la chance d'esquive normale
        //        de l'adversaire, MAIS sans retirer sa Défense. Regardez Rage::utiliser() et les
        //        paramètres de Combat::porterCoup() : il faut donner les 6 paramètres, le dernier à true
        //        (et Combat::CHANCE_CRITIQUE pour le 5e).
    }
}
