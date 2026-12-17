<?php

/**
 * Un équipement : arme ou objet de défense.
 *
 * Cette classe est ABSTRAITE : on ne peut pas faire `new Equipement(...)`.
 * On crée toujours une de ses deux classes filles : `new Arme(...)` ou `new ObjetDefense(...)`.
 * Les classes filles HÉRITENT de toutes les propriétés et méthodes écrites ici.
 *
 * ÉTAPE 3 du TD.
 */
abstract class Equipement
{
    // `protected` : accessible ici ET dans les classes filles (Arme, ObjetDefense)
    protected int $id;
    protected string $nom;
    protected int $bonusForce;
    protected int $bonusAgilite;
    protected int $bonusDefense;
    protected int $bonusVie;

    public function __construct(int $id, string $nom, int $bonusForce, int $bonusAgilite, int $bonusDefense, int $bonusVie)
    {
        // TODO : ranger chaque paramètre dans sa propriété (voir le constructeur d'Utilisateur)
    }

    /**
     * Méthode ABSTRAITE : elle n'a pas de code ici.
     * Chaque classe fille est OBLIGÉE de l'écrire (voir Arme.php et ObjetDefense.php).
     */
    abstract public function getType(): string;

    // TODO : écrire les 6 getters :
    //   getId(): int, getNom(): string,
    //   getBonusForce(): int, getBonusAgilite(): int, getBonusDefense(): int, getBonusVie(): int

    /**
     * Texte qui résume les bonus, par exemple : "+3 Force -1 Agilité".
     * Les bonus égaux à 0 ne sont pas affichés.
     */
    public function getDescriptionBonus(): string
    {
        $texte = '';

        // Exemple pour la force :
        if ($this->bonusForce != 0) {
            $texte = $texte . $this->formaterBonus($this->bonusForce) . ' Force ';
        }

        // TODO : faire la même chose pour l'agilité, la défense et la vie

        return trim($texte); // trim() enlève l'espace en trop à la fin
    }

    /**
     * Ajoute un "+" devant les nombres positifs : 2 → "+2", -1 → "-1".
     * (Fournie.)
     */
    private function formaterBonus(int $bonus): string
    {
        if ($bonus > 0) {
            return '+' . $bonus;
        }

        return (string) $bonus;
    }
}
