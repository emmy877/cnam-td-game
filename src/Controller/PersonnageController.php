<?php

/**
 * Création ou modification du personnage.
 *
 * Page : index.php?page=personnage
 *
 * ÉTAPE 3 du TD.
 */
class PersonnageController extends AbstractController
{
    /**
     * Vue : personnage/formulaire
     */
    public function formulaire(): void
    {
        // Attention : PAS exigerPersonnage() ici, car le personnage n'existe peut-être pas encore !
        $utilisateur = $this->exigerConnexion();
        $personnage = $this->personnageManager->trouverParUtilisateur($utilisateur->getId());

        $erreurs = [];

        // Valeurs affichées dans le formulaire
        if ($personnage === null) {
            // Création : formulaire vide
            $nom = '';
            $avatar = 'chevalier';
            $force = 0;
            $agilite = 0;
            $defense = 0;
            $vie = 0;
            $modifiable = true;
        } else {
            // TODO 1 : Modification : formulaire pré-rempli.
            //          Remplir $nom, $avatar, $force, $agilite, $defense, $vie avec les getters du personnage.

            // TODO 2 : Le personnage n'est modifiable que s'il n'a aucun combat en cours.
            //          Remplacer la ligne ci-dessous par :
            //          $combats = $this->combatManager->listerEnCours($personnage->getId());
            //          $modifiable = count($combats) === 0;
            $modifiable = true;
        }

        if ($this->estPost()) {
            // 1. Récupérer les valeurs ((int) transforme le texte "4" en nombre 4)
            $nom = trim($_POST['nom']);
            $avatar = $_POST['avatar'];
            $force = (int) $_POST['force'];
            $agilite = (int) $_POST['agilite'];
            $defense = (int) $_POST['defense'];
            $vie = (int) $_POST['vie'];

            // 2. Vérifier
            // TODO 3 : ajouter une erreur dans $erreurs si :
            //   - !$modifiable
            //       → 'Vous avez des combats en cours : votre personnage ne peut pas être modifié.'
            //   - le nom est vide, ou fait plus de Personnage::NOM_LONGUEUR_MAX caractères (mb_strlen)
            //       → 'Le nom est obligatoire (30 caractères maximum).'
            //   - l'avatar n'est pas dans la liste (Personnage::avatarValide(...))
            //       → 'Veuillez choisir un avatar dans la liste.'
            //   - la répartition n'est pas valide (Personnage::repartitionValide(...))
            //       → 'Vous devez répartir exactement 10 points (aucune valeur négative).'

            // 3. Enregistrer
            if (count($erreurs) === 0) {
                // TODO 4 :
                //   - si $personnage vaut null : le créer ($this->personnageManager->creer(...))
                //     et ajouter le message 'Bienvenue dans l\'arène, ' . $nom . ' !'
                //   - sinon : le modifier ($this->personnageManager->modifier(...))
                //     et ajouter le message 'Votre personnage a bien été modifié.'
                //   - dans les deux cas : rediriger vers 'index.php?page=accueil'
            }
        }

        // 4. Afficher le formulaire (fourni)
        $this->render('personnage/formulaire', [
            'titre'       => 'Mon personnage',
            'erreurs'     => $erreurs,
            'scripts'     => ['assets/js/personnage.js'],
            'estCreation' => $personnage === null,
            'modifiable'  => $modifiable,
            'nom'         => $nom,
            'avatar'      => $avatar,
            'avatars'     => Personnage::AVATARS,
            'force'       => $force,
            'agilite'     => $agilite,
            'defense'     => $defense,
            'vie'         => $vie,
        ]);
    }
}
