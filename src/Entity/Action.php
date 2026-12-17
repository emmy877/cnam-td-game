<?php

/**
 * Une ligne du journal de combat (« Aragorn attaque et inflige 9 dégâts. »).
 *
 * Les objets Action sont créés :
 *   - par le Combat, pendant un tour (Combat::ajouterAuJournal()), puis enregistrés par le CombatManager ;
 *   - par le CombatManager, quand il relit le journal dans la table action_combat.
 *
 * ÉTAPE 5 du TD (+ étape 8 pour les nouveaux types d'action).
 */
class Action
{
    /**
     * (Fourni, étape 8) Les actions qui portent un coup à l'adversaire (type => verbe utilisé dans la phrase).
     * Exemple : self::COUPS['boule_de_feu'] vaut 'lance une boule de feu'.
     */
    private const COUPS = [
        'attaque'           => 'attaque',
        'attaque_puissante' => 'lance une attaque puissante',
        'attaque_rapide'    => 'lance une attaque rapide',
        'rage'              => 'entre en rage',
        'boule_de_feu'      => 'lance une boule de feu',
        'tir_precis'        => 'décoche un tir précis',
    ];

    private int $personnageId;     // id du personnage qui a fait l'action
    private string $nomPersonnage; // son nom
    private int $numeroTour;
    private string $type;          // "attaque", "soin", "abandon" (+ étape 8 : "parade", "rage"…)
    private int $valeur;           // dégâts infligés ou PV récupérés
    private bool $esquive;         // true si l'attaque a été esquivée
    private bool $critique;        // true si c'était un coup critique (étape 8)

    public function __construct(int $personnageId, string $nomPersonnage, int $numeroTour, string $type, int $valeur, bool $esquive, bool $critique = false)
    {
        // TODO : ranger chaque paramètre dans sa propriété
    }

    // TODO : écrire les getters
    //   getPersonnageId(): int, getNumeroTour(): int, getType(): string, getValeur(): int,
    //   estEsquivee(): bool qui renvoie $this->esquive,
    //   et estCritique(): bool qui renvoie $this->critique

    /**
     * La phrase affichée dans le journal. Selon le type d'action :
     *   soin      → "Aragorn se soigne et récupère 10 PV."
     *   abandon   → "Aragorn abandonne le combat."
     *   attaque   → "Aragorn attaque, mais l'attaque est esquivée !"   (si $this->esquive vaut true)
     *             → "Aragorn attaque et inflige 9 dégâts."              (sinon)
     */
    public function getDescription(): string
    {
        // Exemple pour le soin :
        if ($this->type === 'soin') {
            return $this->nomPersonnage . ' se soigne et récupère ' . $this->valeur . ' PV.';
        }

        // TODO (étape 5) : les autres cas (abandon, attaque esquivée, attaque réussie)

        // TODO (étape 8) :
        //   1. Remplacer le cas « attaque » par TOUS les coups de self::COUPS :
        //        if (array_key_exists($this->type, self::COUPS)) { ... }
        //      La phrase commence par le nom + le verbe (ex. "Merlin lance une boule de feu"), puis :
        //        - esquivé          → ", mais l'attaque est esquivée !"
        //        - valeur à 0       → ", mais le coup est bloqué !"             (bouclier)
        //        - coup critique    → " : COUP CRITIQUE ! 18 dégâts."
        //        - sinon            → " et inflige 9 dégâts."
        //   2. Les autres nouveaux types :
        //        parade            → "Aragorn se met en garde."
        //        riposte           → "Aragorn pare et riposte : 3 dégâts."
        //        bouclier          → "Aragorn lève son bouclier : le prochain coup sera bloqué."
        //        poison            → "Aragorn lance une fiole de poison sur son adversaire !"
        //        regeneration      → "Aragorn invoque la régénération."
        //        degats_poison     → "Aragorn souffre du poison et perd 4 PV."
        //        soin_regeneration → "Aragorn se régénère et récupère 5 PV."
        //        pluie_de_fleches  → "⚡ Une pluie de flèches s'abat sur l'arène : chacun perd 3 PV !"
        //        benediction       → "⚡ Bénédiction des dieux : chacun récupère 5 PV !"
        //        fontaine          → "⚡ Fontaine de jouvence : soins et compétences sont rechargés !"
        //      Astuce : une suite de if, ou une expression match ($this->type) { 'parade' => ..., ... }

        return $this->nomPersonnage . ' fait une action inconnue.';
    }
}
