<?php

/**
 * Une arme.
 * « extends Equipement » : Arme hérite de tout ce qui est écrit dans Equipement
 * (propriétés, constructeur, getters…). Il ne reste qu'à écrire la méthode abstraite.
 *
 * ÉTAPE 3 du TD.
 */
class Arme extends Equipement
{
    public function getType(): string
    {
        // TODO : renvoyer le texte 'arme'
    }
}
