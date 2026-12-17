<?php

/**
 * Choix de l'arme et de l'objet de défense.
 *
 * Page : index.php?page=equipement
 *
 * ÉTAPE 4 du TD.
 */
class EquipementController extends AbstractController
{
    /**
     * Vue : equipement/index
     */
    public function index(): void
    {
        $personnage = $this->exigerPersonnage();
        $erreurs = [];

        // TODO 1 : $modifiable vaut true seulement si le personnage n'a aucun combat en cours
        //          (voir PersonnageController)

        if ($this->estPost()) {
            // TODO 2 : si !$modifiable : ajouter l'erreur
            //          "Vous avez des combats en cours : vous ne pouvez pas changer d'équipement."

            // Arme choisie ("" = aucune arme) — exemple fourni
            $armeId = null;
            if ($_POST['arme_id'] !== '') {
                $arme = $this->equipementManager->trouverArme((int) $_POST['arme_id']);
                if ($arme === null) {
                    $erreurs[] = "Cette arme n'existe pas.";
                } else {
                    $armeId = $arme->getId();
                }
            }

            // TODO 3 : même chose pour l'objet de défense
            //          ($_POST['objet_defense_id'], trouverObjetDefense, $objetDefenseId)
            $objetDefenseId = null;

            // TODO 4 : s'il n'y a pas d'erreur :
            //   - enregistrer avec $this->personnageManager->changerEquipement(...)
            //   - ajouter le message 'Votre équipement a bien été mis à jour.'
            //   - rediriger vers 'index.php?page=equipement'
        }

        // TODO 5 : afficher la vue 'equipement/index' en lui donnant :
        //   'titre' => 'Équipement', 'erreurs', 'personnage', 'modifiable',
        //   'armes'         => $this->equipementManager->listerArmes(),
        //   'objetsDefense' => $this->equipementManager->listerObjetsDefense()
    }
}
