<?php

/**
 * Un compte joueur.
 *
 * Les objets Utilisateur sont créés par l'UtilisateurManager à partir de la base de données.
 *
 * ÉTAPE 2 du TD. Cette classe sert d'EXEMPLE : le constructeur et getId() sont déjà écrits.
 */
class Utilisateur
{
    // Constantes : des valeurs fixes, utilisables partout avec Utilisateur::PSEUDO_LONGUEUR_MIN
    public const PSEUDO_LONGUEUR_MIN = 3;
    public const PSEUDO_LONGUEUR_MAX = 20;
    public const MOT_DE_PASSE_LONGUEUR_MIN = 8;

    // Propriétés `private` : on ne peut les lire que depuis l'intérieur de la classe.
    // Depuis l'extérieur, on passe par les getters (getId(), getPseudo()…).
    private int $id;
    private string $pseudo;
    private string $motDePasse; // le mot de passe HACHÉ (jamais le mot de passe en clair)

    /**
     * Le constructeur est appelé quand on fait : new Utilisateur(1, 'alice', '$2y$10$...')
     * Il range chaque paramètre dans la propriété correspondante.
     */
    public function __construct(int $id, string $pseudo, string $motDePasse)
    {
        $this->id = $id;
        $this->pseudo = $pseudo;
        $this->motDePasse = $motDePasse;
    }

    /**
     * Exemple de getter : il renvoie simplement la valeur d'une propriété.
     */
    public function getId(): int
    {
        return $this->id;
    }

    public function getPseudo(): string
    {
        // TODO : sur le modèle de getId()
        return $this->pseudo;
    }

    /**
     * Vérifie qu'un mot de passe tapé par l'utilisateur correspond au mot de passe haché.
     */
    public function verifierMotDePasse(string $motDePasseSaisi): bool
    {
        // TODO : renvoyer le résultat de password_verify($motDePasseSaisi, $this->motDePasse)
        return password_verify($motDePasseSaisi, $this->motDePasse);
    }
}
