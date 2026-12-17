<?php

/**
 * Compétence de l'Archère : un tir impossible à esquiver, et toujours critique.
 *
 * ÉTAPE 8 du TD (bonus) : seule la méthode utiliser() est à écrire.
 */
class TirPrecis extends Competence
{
    public function getCle(): string
    {
        return 'tir_precis';
    }

    public function getNom(): string
    {
        return 'Tir précis';
    }

    public function getDescription(): string
    {
        return 'Tir impossible à esquiver, toujours critique.';
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        // TODO : porter un coup avec les dégâts normaux du lanceur,
        //        0 % de chance d'esquive et 100 % de chance de critique (voir Rage::utiliser())
    }
}
