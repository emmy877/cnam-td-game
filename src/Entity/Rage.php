<?php

/**
 * Compétence du Barbare : une attaque d'autant plus forte qu'il est blessé.
 *
 * ÉTAPE 8 du TD (bonus) : FOURNIE, comme exemple pour écrire les autres compétences.
 */
class Rage extends Competence
{
    public const POURCENTAGE_DEGATS = 150; // 150 % des dégâts…
    public const SEUIL_FUREUR = 30;        // … et le double sous 30 % des PV max

    public function getCle(): string
    {
        return 'rage';
    }

    public function getNom(): string
    {
        return 'Rage';
    }

    public function getDescription(): string
    {
        return 'Attaque à 150 % des dégâts, et au double sous 30 % de PV.';
    }

    public function utiliser(Combat $combat, Personnage $lanceur): void
    {
        $degats = (int) floor($lanceur->getDegats() * self::POURCENTAGE_DEGATS / 100);

        // Furieux : plus que 30 % de ses PV ou moins → dégâts doublés
        if ($combat->getPv($lanceur) <= $lanceur->getPvMax() * self::SEUIL_FUREUR / 100) {
            $degats = $lanceur->getDegats() * 2;
        }

        $chanceEsquive = $combat->getAdversaire($lanceur)->getChanceEsquive();
        $combat->porterCoup($lanceur, $this->getCle(), $degats, $chanceEsquive);
    }
}
