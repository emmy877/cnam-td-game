<?php

/**
 * Un combat entre deux personnages.
 *
 * Les objets Combat sont créés par le CombatManager à partir de la table combat.
 * Les méthodes de cette classe modifient l'objet (PV, tour…) et notent ce qui se passe
 * dans une liste de « nouvelles actions » (le journal du tour, avec ajouterAuJournal()) ;
 * c'est ensuite le contrôleur qui enregistre le tout en base.
 *
 * Déroulement d'un tour (voir CombatController::action()) :
 *   1. une action : attaquer(), soigner()… (étape 8 : parer(), utiliserCompetence()…)
 *   2. finirTour() : fin du combat si quelqu'un est à 0 PV, sinon passerAuTourSuivant()
 *
 * Pour savoir si un personnage est le n°1 ou le n°2 du combat, on compare les id :
 *     if ($personnage->getId() === $this->personnage1->getId()) { ... c'est le n°1 ... }
 *
 * Recharge du soin :
 *   - après un soin, la recharge du joueur passe à 3 (DELAI_SOIN) ;
 *   - à chaque fois que le joueur reprend la main, sa recharge diminue de 1 ;
 *   - le soin est disponible quand la recharge vaut 0.
 *
 * ÉTAPES 5 et 6 du TD. Les parties marquées « ÉTAPE 8 » sont le bonus « gameplay avancé » :
 * laissez-les de côté tant que les étapes 1 à 7 ne fonctionnent pas.
 */
class Combat
{
    public const DEGATS_MINIMUM = 1;
    public const DELAI_SOIN = 3;

    // --- Gameplay avancé (étape 8) : les règles sont décrites au §2.5 du cahier des charges ---
    public const DELAI_COMPETENCE = 4;          // recharge de la compétence spéciale
    public const CHANCE_CRITIQUE = 10;          // % de chances de coup critique…
    public const MULTIPLICATEUR_CRITIQUE = 2;   // … qui double les dégâts
    public const COMBO_MAX = 5;                 // bonus de combo maximum
    public const POURCENTAGE_PUISSANTE = 150;   // attaque puissante : 150 % des dégâts…
    public const ESQUIVE_MAX_PUISSANTE = 75;    // … mais esquive adverse doublée (75 % max)
    public const POURCENTAGE_RAPIDE = 60;       // attaque rapide : 60 % des dégâts, impossible à esquiver
    public const DEGATS_RIPOSTE = 3;            // riposte après une parade
    public const DUREE_EFFET = 3;               // poison et régénération durent 3 tours
    public const DEGATS_POISON = 4;             // PV perdus par tour de poison
    public const SOIN_REGENERATION = 5;         // PV récupérés par tour de régénération
    public const FREQUENCE_EVENEMENT = 5;       // un événement d'arène tous les 5 tours
    public const DEGATS_PLUIE_DE_FLECHES = 3;
    public const SOIN_BENEDICTION = 5;

    private int $id;
    private Personnage $personnage1;
    private Personnage $personnage2;
    private int $pv1;              // PV du personnage 1 dans ce combat
    private int $pv2;              // PV du personnage 2 dans ce combat
    private int $tourDeId;         // id du personnage qui doit jouer
    private int $numeroTour;       // +1 à chaque action jouée
    private int $rechargeSoin1;    // 0 = soin disponible pour le personnage 1
    private int $rechargeSoin2;    // 0 = soin disponible pour le personnage 2
    private string $statut;        // "en_cours" ou "termine"
    private ?int $vainqueurId;     // null tant que le combat n'est pas terminé
    private EtatCombattant $etat1; // compétence, protection, effet, combo du personnage 1 (étape 8)
    private EtatCombattant $etat2; // … et du personnage 2

    /** @var Action[] les actions jouées pendant ce tour, pas encore enregistrées en base */
    private array $nouvellesActions = [];

    public function __construct(
        int $id,
        Personnage $personnage1,
        Personnage $personnage2,
        int $pv1,
        int $pv2,
        int $tourDeId,
        int $numeroTour,
        int $rechargeSoin1,
        int $rechargeSoin2,
        string $statut,
        ?int $vainqueurId,
        EtatCombattant $etat1,
        EtatCombattant $etat2
    ) {
        // TODO : ranger chaque paramètre dans sa propriété (y compris $etat1 et $etat2)
    }

    // ---------------------------------------------------------------
    //  Getters (utilisés par le CombatManager pour enregistrer le combat)
    // ---------------------------------------------------------------

    // TODO : getId(), getPv1(), getPv2(), getTourDeId(), getNumeroTour(),
    //        getRechargeSoin1(), getRechargeSoin2(), getStatut(), getVainqueurId(): ?int,
    //        getEtat1(): EtatCombattant, getEtat2(): EtatCombattant

    /**
     * Les actions jouées pendant ce tour (à enregistrer dans le journal). (Fournie)
     *
     * @return Action[]
     */
    public function getNouvellesActions(): array
    {
        return $this->nouvellesActions;
    }

    // ---------------------------------------------------------------
    //  Questions sur le combat
    // ---------------------------------------------------------------

    /**
     * Ce personnage est-il l'un des deux combattants ?
     */
    public function participe(Personnage $personnage): bool
    {
        // TODO : true si son id est celui du personnage 1 OU (||) celui du personnage 2
    }

    /**
     * L'adversaire du personnage donné.
     * (Exemple de méthode qui compare les id.)
     */
    public function getAdversaire(Personnage $personnage): Personnage
    {
        if ($personnage->getId() === $this->personnage1->getId()) {
            return $this->personnage2;
        }

        return $this->personnage1;
    }

    /**
     * Les PV actuels du personnage donné, dans ce combat.
     */
    public function getPv(Personnage $personnage): int
    {
        // TODO : $this->pv1 si c'est le personnage 1, sinon $this->pv2 (voir getAdversaire)
    }

    /**
     * La recharge du soin du personnage donné. (Fournie)
     */
    public function getRechargeSoin(Personnage $personnage): int
    {
        if ($personnage->getId() === $this->personnage1->getId()) {
            return $this->rechargeSoin1;
        }

        return $this->rechargeSoin2;
    }

    /**
     * L'état (compétence, protection, effet, combo) du personnage donné. (Fournie, étape 8)
     */
    public function getEtat(Personnage $personnage): EtatCombattant
    {
        if ($personnage->getId() === $this->personnage1->getId()) {
            return $this->etat1;
        }

        return $this->etat2;
    }

    public function estTourDe(Personnage $personnage): bool
    {
        // TODO : true si l'id du personnage est égal à $this->tourDeId
    }

    public function soinDisponible(Personnage $personnage): bool
    {
        // TODO : true si la recharge du soin de CE personnage (getRechargeSoin) vaut 0
    }

    public function competenceDisponible(Personnage $personnage): bool
    {
        // TODO (ÉTAPE 8) : true si la recharge de compétence de son EtatCombattant vaut 0.
        //   En attendant l'étape 8, on renvoie false : le bouton de compétence reste désactivé.
        return false;
    }

    public function estTermine(): bool
    {
        // TODO : true si le statut vaut 'termine'
    }

    /**
     * Le vainqueur, ou null si le combat n'est pas terminé.
     */
    public function getVainqueur(): ?Personnage
    {
        // TODO :
        //   - si $this->vainqueurId vaut null : renvoyer null
        //   - si c'est l'id du personnage 1 : renvoyer $this->personnage1
        //   - sinon : renvoyer $this->personnage2
    }

    // ---------------------------------------------------------------
    //  Actions
    //  Le contrôleur vérifie AVANT d'appeler ces méthodes que l'action est permise
    //  (combat en cours, tour du joueur, soin ou compétence disponible).
    //  Chaque action NOTE ce qui se passe avec $this->ajouterAuJournal(...).
    // ---------------------------------------------------------------

    /**
     * Attaque normale.
     */
    public function attaquer(Personnage $attaquant): void
    {
        // TODO : appeler $this->porterCoup(...) (plus bas) avec :
        //        le type 'attaque', les dégâts de l'attaquant (getDegats)
        //        et la chance d'esquive de son adversaire (getChanceEsquive)
    }

    /**
     * Le personnage se soigne, sans dépasser ses PV max, et sa recharge repart à 3.
     */
    public function soigner(Personnage $personnage): void
    {
        // TODO 1 : $pvAvant = ses PV actuels
        // TODO 2 : $pvApres = $pvAvant + $personnage->getSoin(), mais pas plus que getPvMax() (min)
        // TODO 3 : enregistrer $pvApres avec $this->modifierPv(...)
        // TODO 4 : mettre SA recharge (1 ou 2) à self::DELAI_SOIN
        // TODO 5 : noter l'action : $this->ajouterAuJournal($personnage, 'soin', $pvApres - $pvAvant);
    }

    /**
     * Le personnage abandonne : son adversaire gagne.
     */
    public function abandonner(Personnage $personnage): void
    {
        // TODO 1 : noter l'action 'abandon' dans le journal (valeur : rien à donner, elle vaut 0 par défaut)
        // TODO 2 : terminer le combat : c'est l'ADVERSAIRE qui gagne
    }

    /**
     * Attaque puissante : plus de dégâts, mais l'adversaire esquive deux fois plus souvent. (ÉTAPE 8)
     */
    public function attaquePuissante(Personnage $attaquant): void
    {
        // TODO 1 : $degats = dégâts de l'attaquant × POURCENTAGE_PUISSANTE / 100, arrondi en dessous ((int) floor(...))
        // TODO 2 : $chanceEsquive = 2 × la chance d'esquive de l'adversaire, sans dépasser ESQUIVE_MAX_PUISSANTE (min)
        // TODO 3 : porter le coup, avec le type 'attaque_puissante'
    }

    /**
     * Attaque rapide : moins de dégâts, mais impossible à esquiver. (ÉTAPE 8)
     */
    public function attaqueRapide(Personnage $attaquant): void
    {
        // TODO : porter un coup de type 'attaque_rapide' : dégâts × POURCENTAGE_RAPIDE / 100 (arrondi en dessous),
        //        et 0 % de chance d'esquive
    }

    /**
     * Parade : le prochain coup reçu fait moitié moins de dégâts, et on riposte. (ÉTAPE 8)
     */
    public function parer(Personnage $personnage): void
    {
        // TODO 1 : la protection de SON EtatCombattant devient 'parade'
        // TODO 2 : noter l'action 'parade' dans le journal
    }

    /**
     * Le personnage utilise sa compétence spéciale, qui repart en recharge. (ÉTAPE 8)
     */
    public function utiliserCompetence(Personnage $personnage): void
    {
        // TODO 1 : $personnage->getCompetence()->utiliser($this, $personnage);
        //          (On ne sait pas ici si c'est une Rage, un Poison… : c'est le POLYMORPHISME.)
        // TODO 2 : la recharge de compétence de son EtatCombattant passe à self::DELAI_COMPETENCE
    }

    /**
     * Fin du tour : si quelqu'un est à 0 PV, le combat se termine ;
     * sinon, on passe la main à l'autre joueur (qui peut alors mourir du poison). (Fournie)
     */
    public function finirTour(): void
    {
        if ($this->verifierKo()) {
            return;
        }

        $this->passerAuTourSuivant();
        $this->verifierKo();
    }

    // ---------------------------------------------------------------
    //  Méthodes utilisées par les compétences (public, car appelées depuis Rage, Poison…)
    // ---------------------------------------------------------------

    /**
     * L'attaquant porte un coup à son adversaire.
     *
     * @param string $type           le type noté dans le journal ("attaque", "rage"…)
     * @param int    $degats         les dégâts de base du coup
     * @param int    $chanceEsquive  chance d'esquive du défenseur, en % (0 = impossible à esquiver)
     * @param int    $chanceCritique chance de coup critique, en % (100 = toujours critique) — étape 8
     * @param bool   $ignorerDefense true pour ne pas retirer la Défense du défenseur — étape 8
     */
    public function porterCoup(
        Personnage $attaquant,
        string $type,
        int $degats,
        int $chanceEsquive,
        int $chanceCritique = self::CHANCE_CRITIQUE,
        bool $ignorerDefense = false
    ): void {
        $defenseur = $this->getAdversaire($attaquant);
        $etatAttaquant = $this->getEtat($attaquant);
        $etatDefenseur = $this->getEtat($defenseur);

        // TODO 1 : esquive. Tirer un nombre entre 1 et 100 avec random_int(1, 100).
        //          S'il est inférieur ou égal à $chanceEsquive :
        //            - (ÉTAPE 8) le combo de l'attaquant retombe à 0 ($etatAttaquant->setCombo(0))
        //            - noter l'action : $this->ajouterAuJournal($attaquant, $type, 0, true);
        //            - return; (on s'arrête là)

        // TODO 2 (ÉTAPE 8) : coup critique. Si random_int(1, 100) <= $chanceCritique,
        //          $critique vaut true et $degats est multiplié par self::MULTIPLICATEUR_CRITIQUE.
        //          (Sinon $critique vaut false.)

        // TODO 3 : retirer la Défense totale du défenseur à $degats
        //          (ÉTAPE 8 : seulement si $ignorerDefense vaut false).
        //          Si $degats est plus petit que self::DEGATS_MINIMUM, il vaut self::DEGATS_MINIMUM.

        // TODO 4 (ÉTAPE 8) : combo. Ajouter à $degats le combo de l'attaquant ($etatAttaquant->getCombo()).

        // TODO 5 (ÉTAPE 8) : protection du défenseur.
        //   - $protection = $etatDefenseur->getProtection();  puis retirer la protection (setProtection(null))
        //   - 'bouclier' → $degats vaut 0 ; 'parade' → $degats est divisé par 2 (arrondi en dessous)
        //   - pas de protection (null) → le combo de l'attaquant augmente de 1, sans dépasser self::COMBO_MAX
        //     sinon → le combo de l'attaquant retombe à 0

        // TODO 6 : nouveaux PV du défenseur = ses PV actuels − $degats, sans descendre sous 0 (max).
        //          Les enregistrer avec $this->modifierPv($defenseur, $nouveauxPv);

        // TODO 7 : noter l'action : $this->ajouterAuJournal($attaquant, $type, $degats);
        //          (ÉTAPE 8 : ajouter les paramètres false, $critique)

        // TODO 8 (ÉTAPE 8) : riposte. Si $protection vaut 'parade' et que le défenseur a encore des PV :
        //          l'attaquant perd self::DEGATS_RIPOSTE PV (sans descendre sous 0),
        //          et on note l'action 'riposte' AU NOM DU DÉFENSEUR, avec la valeur self::DEGATS_RIPOSTE.
    }

    /**
     * Ajoute une ligne au journal du tour. (Fournie)
     */
    public function ajouterAuJournal(Personnage $personnage, string $type, int $valeur = 0, bool $esquive = false, bool $critique = false): void
    {
        $this->nouvellesActions[] = new Action(
            $personnage->getId(),
            $personnage->getNom(),
            $this->numeroTour,
            $type,
            $valeur,
            $esquive,
            $critique
        );
    }

    /**
     * Termine le combat. (Les victoires / défaites sont enregistrées par le contrôleur.)
     */
    public function terminer(Personnage $vainqueur): void
    {
        // TODO : le statut devient 'termine' et $this->vainqueurId devient l'id du vainqueur
    }

    // ---------------------------------------------------------------
    //  Méthodes internes (private : utilisables seulement dans cette classe)
    // ---------------------------------------------------------------

    /**
     * Donne la main à l'autre joueur.
     */
    private function passerAuTourSuivant(): void
    {
        // TODO 1 : augmenter $this->numeroTour de 1
        // TODO 2 : si c'était au personnage 1 de jouer :
        //            - $this->tourDeId devient l'id du personnage 2
        //            - la recharge du personnage 2 diminue de 1, sans descendre sous 0 (max)
        //            - $joueur = $this->personnage2;   (celui qui prend la main, pour l'étape 8)
        //          sinon : l'inverse

        // TODO 3 (ÉTAPE 8) : au début du tour de $joueur :
        //   - la recharge de compétence de son EtatCombattant diminue de 1, sans descendre sous 0
        //   - sa protection disparaît (setProtection(null))
        //   - son effet s'applique : $this->appliquerEffet($joueur);
        //   - si $joueur a encore des PV ET que le numéro de tour est un multiple de self::FREQUENCE_EVENEMENT
        //     ($this->numeroTour % self::FREQUENCE_EVENEMENT === 0) : $this->declencherEvenement($joueur);
    }

    /**
     * Applique l'effet en cours (poison ou régénération) au personnage. (ÉTAPE 8)
     */
    private function appliquerEffet(Personnage $personnage): void
    {
        $etat = $this->getEtat($personnage);
        $pvAvant = $this->getPv($personnage);

        // TODO 1 : si son effet est 'poison' : il perd self::DEGATS_POISON PV (sans descendre sous 0),
        //          et on note 'degats_poison' avec les PV réellement perdus ($pvAvant - $pvApres)
        // TODO 2 : si son effet est 'regeneration' : il récupère self::SOIN_REGENERATION PV
        //          (sans dépasser ses PV max), et on note 'soin_regeneration' avec les PV réellement récupérés
        // TODO 3 : s'il a un effet (différent de null) : $etat->diminuerDureeEffet();
    }

    /**
     * Un événement d'arène, tiré au sort, touche les deux combattants. (ÉTAPE 8)
     * Il est noté dans le journal au nom du joueur qui prend la main.
     */
    private function declencherEvenement(Personnage $joueur): void
    {
        $combattants = [$this->personnage1, $this->personnage2];
        $tirage = random_int(1, 3);

        if ($tirage === 1) {
            // TODO : pluie de flèches. Pour chaque combattant (foreach ($combattants as $combattant)) :
            //        il perd self::DEGATS_PLUIE_DE_FLECHES PV, mais garde au moins 1 PV (max(1, ...)).
            //        Puis noter 'pluie_de_fleches' (au nom de $joueur) avec la valeur self::DEGATS_PLUIE_DE_FLECHES.
        } elseif ($tirage === 2) {
            // TODO : bénédiction. Chaque combattant récupère self::SOIN_BENEDICTION PV, sans dépasser ses PV max.
            //        Puis noter 'benediction' avec la valeur self::SOIN_BENEDICTION.
        } else {
            // Exemple : fontaine de jouvence, soins et compétences rechargés
            $this->rechargeSoin1 = 0;
            $this->rechargeSoin2 = 0;
            $this->etat1->setRechargeCompetence(0);
            $this->etat2->setRechargeCompetence(0);
            $this->ajouterAuJournal($joueur, 'fontaine');
        }
    }

    /**
     * Si un personnage est à 0 PV, l'autre gagne. (Fournie)
     *
     * @return bool true si le combat vient de se terminer
     */
    private function verifierKo(): bool
    {
        if ($this->pv1 === 0) {
            $this->terminer($this->personnage2);
            return true;
        }
        if ($this->pv2 === 0) {
            $this->terminer($this->personnage1);
            return true;
        }

        return false;
    }

    /**
     * Change les PV du personnage donné. (Fournie)
     */
    private function modifierPv(Personnage $personnage, int $pv): void
    {
        if ($personnage->getId() === $this->personnage1->getId()) {
            $this->pv1 = $pv;
        } else {
            $this->pv2 = $pv;
        }
    }
}
