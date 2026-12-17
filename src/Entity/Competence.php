<?php

/**
 * Une compétence spéciale (gameplay avancé, étape 8).
 *
 * Chaque avatar a sa propre compétence (voir Personnage::competencePourAvatar()) :
 *   Barbare → Rage          Chevalier → Bouclier      Mage    → BouleDeFeu
 *   Archère → TirPrecis     Voleuse   → Poison        Druide  → Regeneration
 *
 * Classe ABSTRAITE : on ne fait jamais `new Competence()`, seulement `new Rage()`, `new Poison()`…
 * Le contrôleur appelle $competence->utiliser(...) sans savoir de quelle compétence il s'agit :
 * c'est la sous-classe qui décide quoi faire. C'est le POLYMORPHISME.
 *
 * La recharge (Combat::DELAI_COMPETENCE) est gérée par Combat::utiliserCompetence().
 */
abstract class Competence
{
    /**
     * Le type enregistré dans le journal (colonne action_combat.type), ex. "boule_de_feu".
     */
    abstract public function getCle(): string;

    /**
     * Le nom affiché, ex. "Boule de feu".
     */
    abstract public function getNom(): string;

    /**
     * Une phrase qui explique l'effet, affichée sous l'avatar et dans le formulaire du personnage.
     */
    abstract public function getDescription(): string;

    /**
     * Le lanceur utilise la compétence dans ce combat.
     */
    abstract public function utiliser(Combat $combat, Personnage $lanceur): void;
}
