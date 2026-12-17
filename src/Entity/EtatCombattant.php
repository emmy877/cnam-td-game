<?php

/**
 * L'état d'un combattant pendant un combat (gameplay avancé, étape 8) :
 * recharge de sa compétence, protection en cours, effet en cours, combo.
 *
 * Chaque Combat possède deux EtatCombattant (un par personnage) : c'est de la COMPOSITION
 * (un objet qui contient d'autres objets), à comparer avec l'HÉRITAGE d'Equipement.
 *
 * Les PV et la recharge du soin restent dans Combat (étapes 5 et 6).
 *
 * ÉTAPE 8 du TD (bonus). Constructeur, getters, setters et badges : fournis.
 */
class EtatCombattant
{
    private int $rechargeCompetence; // 0 = compétence disponible
    private ?string $protection;     // "parade", "bouclier" ou null
    private ?string $effet;          // "poison", "regeneration" ou null
    private int $dureeEffet;         // nombre de tours restants pour l'effet
    private int $combo;              // nombre de coups réussis d'affilée

    public function __construct(int $rechargeCompetence, ?string $protection, ?string $effet, int $dureeEffet, int $combo)
    {
        $this->rechargeCompetence = $rechargeCompetence;
        $this->protection = $protection;
        $this->effet = $effet;
        $this->dureeEffet = $dureeEffet;
        $this->combo = $combo;
    }

    // ---------------------------------------------------------------
    //  Getters / setters
    // ---------------------------------------------------------------

    public function getRechargeCompetence(): int
    {
        return $this->rechargeCompetence;
    }

    public function setRechargeCompetence(int $rechargeCompetence): void
    {
        $this->rechargeCompetence = $rechargeCompetence;
    }

    public function getProtection(): ?string
    {
        return $this->protection;
    }

    public function setProtection(?string $protection): void
    {
        $this->protection = $protection;
    }

    public function getEffet(): ?string
    {
        return $this->effet;
    }

    public function getDureeEffet(): int
    {
        return $this->dureeEffet;
    }

    public function getCombo(): int
    {
        return $this->combo;
    }

    public function setCombo(int $combo): void
    {
        $this->combo = $combo;
    }

    // ---------------------------------------------------------------
    //  Effets (poison, régénération)
    // ---------------------------------------------------------------

    /**
     * Applique un effet pour plusieurs tours. Il remplace l'effet en cours :
     * une régénération soigne donc aussi le poison !
     */
    public function ajouterEffet(string $effet, int $duree): void
    {
        // TODO : ranger $effet et $duree dans les propriétés effet et dureeEffet
    }

    /**
     * Un tour d'effet est passé : quand il n'en reste plus, l'effet disparaît.
     */
    public function diminuerDureeEffet(): void
    {
        // TODO 1 : diminuer dureeEffet de 1
        // TODO 2 : s'il ne reste plus de tour (dureeEffet <= 0) : effet devient null et dureeEffet 0
    }

    // ---------------------------------------------------------------
    //  Affichage
    // ---------------------------------------------------------------

    /**
     * Les petites étiquettes affichées sous l'avatar, ex. ["🛡️ En garde", "🔥 Combo +2"].
     *
     * @return string[]
     */
    public function getBadges(): array
    {
        $badges = [];

        if ($this->protection === 'parade') {
            $badges[] = '🛡️ En garde';
        } elseif ($this->protection === 'bouclier') {
            $badges[] = '🔰 Bouclier';
        }

        if ($this->effet === 'poison') {
            $badges[] = '☠️ Empoisonné (' . $this->formaterTours($this->dureeEffet) . ')';
        } elseif ($this->effet === 'regeneration') {
            $badges[] = '🌿 Régénération (' . $this->formaterTours($this->dureeEffet) . ')';
        }

        if ($this->combo > 0) {
            $badges[] = '🔥 Combo +' . $this->combo;
        }

        return $badges;
    }

    private function formaterTours(int $tours): string
    {
        if ($tours > 1) {
            return $tours . ' tours';
        }

        return $tours . ' tour';
    }
}
