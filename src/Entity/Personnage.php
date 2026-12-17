<?php

/**
 * Le personnage d'un joueur (un seul par compte).
 *
 * - Caractéristiques de BASE : les 10 points répartis par le joueur (getForce(), getAgilite()…).
 * - Caractéristiques TOTALES : base + bonus de l'arme + bonus de l'objet de défense
 *   (getForceTotale(), getAgiliteTotale()…). Elles ne sont jamais négatives.
 *
 * En combat, on utilise toujours les caractéristiques TOTALES.
 *
 * ÉTAPE 3 du TD.
 */
class Personnage
{
    // Règles de création
    public const POINTS_A_REPARTIR = 10;
    public const NOM_LONGUEUR_MAX = 30;

    // Règles de combat (voir le cahier des charges)
    public const PV_BASE = 20;                  // PV max = 20 + 5 × Vie
    public const PV_PAR_POINT_VIE = 5;
    public const DEGATS_BASE = 3;               // Dégâts = 3 + 2 × Force
    public const DEGATS_PAR_POINT_FORCE = 2;
    public const ESQUIVE_PAR_POINT_AGILITE = 5; // Esquive = 5 % × Agilité…
    public const ESQUIVE_MAX = 50;              // … sans dépasser 50 %
    public const SOIN_POURCENTAGE = 30;         // Soin = 30 % des PV max

    // Avatars disponibles (fourni) : nom du fichier image (sans .svg) => nom affiché
    // Les images sont dans public/assets/img/avatars/
    public const AVATARS = [
        'chevalier' => 'Chevalier',
        'archere'   => 'Archère',
        'mage'      => 'Mage',
        'barbare'   => 'Barbare',
        'voleuse'   => 'Voleuse',
        'druide'    => 'Druide',
    ];

    private int $id;
    private string $nom;
    private string $avatar;              // une des clés de AVATARS, ex. "mage"
    private int $force;
    private int $agilite;
    private int $defense;
    private int $vie;
    private ?Arme $arme;                 // le « ? » veut dire : peut valoir null (pas d'arme)
    private ?ObjetDefense $objetDefense; // null si pas d'objet de défense
    private int $victoires;
    private int $defaites;

    public function __construct(
        int $id,
        string $nom,
        string $avatar,
        int $force,
        int $agilite,
        int $defense,
        int $vie,
        ?Arme $arme,
        ?ObjetDefense $objetDefense,
        int $victoires,
        int $defaites
    ) {
        // TODO : ranger chaque paramètre dans sa propriété
    }

    // ---------------------------------------------------------------
    //  Getters
    // ---------------------------------------------------------------

    // TODO : écrire un getter pour chaque propriété :
    //   getId(): int, getNom(): string, getAvatar(): string,
    //   getForce(): int, getAgilite(): int, getDefense(): int, getVie(): int,
    //   getArme(): ?Arme, getObjetDefense(): ?ObjetDefense,
    //   getVictoires(): int, getDefaites(): int

    /**
     * Chemin de l'image de l'avatar, à utiliser dans une vue :  <img src="...">
     * Exemple : pour l'avatar "mage", renvoie "assets/img/avatars/mage.svg"
     */
    public function getImageAvatar(): string
    {
        // TODO : coller (avec le point .) 'assets/img/avatars/', $this->avatar et '.svg'
    }

    // ---------------------------------------------------------------
    //  Caractéristiques totales (base + bonus des équipements)
    // ---------------------------------------------------------------

    /**
     * Exemple : la force totale.
     */
    public function getForceTotale(): int
    {
        $total = $this->force;

        // Si le personnage a une arme, on ajoute son bonus de force
        if ($this->arme !== null) {
            $total = $total + $this->arme->getBonusForce();
        }
        // Si le personnage a un objet de défense, on ajoute aussi son bonus de force
        if ($this->objetDefense !== null) {
            $total = $total + $this->objetDefense->getBonusForce();
        }

        // max(0, $total) : renvoie 0 si $total est négatif
        return max(0, $total);
    }

    public function getAgiliteTotale(): int
    {
        // TODO : sur le modèle de getForceTotale(), avec getBonusAgilite()
    }

    public function getDefenseTotale(): int
    {
        // TODO : sur le modèle de getForceTotale(), avec getBonusDefense()
    }

    public function getVieTotale(): int
    {
        // TODO : sur le modèle de getForceTotale(), avec getBonusVie()
    }

    // ---------------------------------------------------------------
    //  Valeurs de combat
    //  Utilisez les constantes de la classe (self::PV_BASE…) plutôt que les nombres.
    // ---------------------------------------------------------------

    /**
     * PV max = 20 + 5 × Vie totale
     */
    public function getPvMax(): int
    {
        return self::PV_BASE + self::PV_PAR_POINT_VIE * $this->getVieTotale();
    }

    /**
     * Dégâts = 3 + 2 × Force totale
     */
    public function getDegats(): int
    {
        // TODO : sur le modèle de getPvMax()
    }

    /**
     * Chance d'esquive en % = 5 × Agilité totale, mais jamais plus de 50.
     */
    public function getChanceEsquive(): int
    {
        // TODO : calculer la chance, puis renvoyer le plus petit des deux nombres
        //        entre cette chance et self::ESQUIVE_MAX (fonction min)
    }

    /**
     * Soin = 30 % des PV max, arrondi à l'entier inférieur.
     */
    public function getSoin(): int
    {
        // TODO : renvoyer (int) floor($this->getPvMax() * self::SOIN_POURCENTAGE / 100)
    }

    // ---------------------------------------------------------------
    //  Compétence spéciale (étape 8 — fourni : utilisé par les vues dès l'étape 3)
    // ---------------------------------------------------------------

    /**
     * La compétence spéciale du personnage, qui dépend de son avatar.
     */
    public function getCompetence(): Competence
    {
        return self::competencePourAvatar($this->avatar);
    }

    /**
     * La compétence liée à un avatar (statique : utilisée aussi par le formulaire du personnage).
     *
     * `match` compare la valeur à chaque cas et renvoie le résultat du cas trouvé
     * (comme un switch, mais en plus court).
     */
    public static function competencePourAvatar(string $avatar): Competence
    {
        return match ($avatar) {
            'barbare' => new Rage(),
            'mage'    => new BouleDeFeu(),
            'archere' => new TirPrecis(),
            'voleuse' => new Poison(),
            'druide'  => new Regeneration(),
            default   => new Bouclier(), // le chevalier
        };
    }

    // ---------------------------------------------------------------
    //  Règle de répartition des points
    // ---------------------------------------------------------------

    /**
     * Vérifie une répartition de points : aucune valeur négative, et un total de 10.
     *
     * Méthode STATIQUE : elle ne dépend d'aucun personnage précis,
     * on l'appelle directement sur la classe : Personnage::repartitionValide(4, 2, 2, 2)
     */
    public static function repartitionValide(int $force, int $agilite, int $defense, int $vie): bool
    {
        // TODO :
        //   - si une des 4 valeurs est négative (< 0) : renvoyer false
        //   - sinon : renvoyer true si la somme des 4 valeurs vaut self::POINTS_A_REPARTIR, false sinon
    }

    /**
     * L'avatar choisi fait-il partie de la liste AVATARS ?
     * (Méthode statique, comme repartitionValide.)
     */
    public static function avatarValide(string $avatar): bool
    {
        // TODO : renvoyer true si $avatar est une CLÉ du tableau self::AVATARS
        //        (fonction array_key_exists($cle, $tableau))
    }
}
