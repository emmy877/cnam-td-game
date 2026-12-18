<?php

/**
 * Inscription, connexion et déconnexion.
 *
 * Pages : index.php?page=inscription, ?page=connexion, ?page=deconnexion
 *
 * ÉTAPE 2 du TD. La méthode inscription() sert d'EXEMPLE de traitement de formulaire.
 */
class SecuriteController extends AbstractController
{
    /**
     * Formulaire d'inscription.
     * Vue : securite/inscription
     */
    public function inscription(): void
    {
        $erreurs = [];
        $pseudo = '';

        // Le formulaire a-t-il été envoyé ?
        if ($this->estPost()) {
            // 1. Récupérer ce que l'utilisateur a tapé
            $pseudo = trim($_POST['pseudo']);
            $motDePasse = $_POST['mot_de_passe'];
            $confirmation = $_POST['confirmation'];

            // 2. Vérifier les données : chaque problème ajoute un message dans $erreurs
            if (mb_strlen($pseudo) < Utilisateur::PSEUDO_LONGUEUR_MIN || mb_strlen($pseudo) > Utilisateur::PSEUDO_LONGUEUR_MAX) {
                $erreurs[] = 'Le pseudo doit contenir entre 3 et 20 caractères.';
            }

            // TODO : ajouter les vérifications suivantes, sur le même modèle :
            //   - le mot de passe fait au moins Utilisateur::MOT_DE_PASSE_LONGUEUR_MIN caractères
            //       → 'Le mot de passe doit contenir au moins 8 caractères.'
            if (mb_strlen($motDePasse) < Utilisateur::MOT_DE_PASSE_LONGUEUR_MIN) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            //   - $motDePasse et $confirmation sont identiques
            //       → 'Les deux mots de passe ne sont pas identiques.'
            if ($motDePasse !== $confirmation) {
                $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
            }
            //   - le pseudo n'est pas déjà pris ($this->utilisateurManager->trouverParPseudo(...) ne vaut pas null)
            //       → 'Ce pseudo est déjà utilisé.'
            if ($this->utilisateurManager->trouverParPseudo($pseudo) !== null) {
                $erreurs[] = 'Ce pseudo est déjà utilisé.';
            }

            // 3. S'il n'y a aucune erreur : créer le compte et aller à la page de connexion
            if (count($erreurs) === 0) {
                // TODO : créer le compte avec $this->utilisateurManager->creer(...)
                $this->utilisateurManager->creer($pseudo, $motDePasse);

                $this->ajouterMessage('succes', 'Compte créé ! Vous pouvez maintenant vous connecter.');
                $this->rediriger('index.php?page=connexion');
            }
        }

        // 4. Afficher le formulaire (avec les erreurs éventuelles)
        $this->render('securite/inscription', [
            'titre'   => 'Inscription',
            'erreurs' => $erreurs,
            'pseudo'  => $pseudo,
        ]);
    }

    /**
     * Formulaire de connexion.
     * Vue : securite/connexion
     */
    public function connexion(): void
    {
        $erreurs = [];
        $pseudo = '';

        if ($this->estPost()) {
            // TODO 1 : récupérer $pseudo (avec trim) et $motDePasse depuis $_POST
            $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : '';
            $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

            // TODO 2 : chercher l'utilisateur avec trouverParPseudo($pseudo)
            $utilisateur = $this->utilisateurManager->trouverParPseudo($pseudo);

            // TODO 3 : si l'utilisateur vaut null OU si son mot de passe est faux (verifierMotDePasse) :
            //            ajouter l'erreur 'Pseudo ou mot de passe incorrect.'
            //            (même message dans les deux cas : on ne dit pas quels pseudos existent)
            //          sinon :
            //            session_regenerate_id(true);   ← protection contre le vol de session
            //            $_SESSION['utilisateur_id'] = $utilisateur->getId();
            //            rediriger vers 'index.php?page=accueil'
            if ($utilisateur === null || !$utilisateur->verifierMotDePasse($motDePasse)) {
                $erreurs[] = 'Pseudo ou mot de passe incorrect.';
            } else {
                session_regenerate_id(true);
                $_SESSION['utilisateur_id'] = $utilisateur->getId();
                $this->rediriger('index.php?page=accueil');
            }
        }

        // TODO 4 : afficher la vue 'securite/connexion' (voir la fin de inscription())
        $this->render('securite/connexion', [
            'titre'   => 'Connexion',
            'erreurs' => $erreurs,
            'pseudo'  => $pseudo,
        ]);
    }

    /**
     * Déconnexion : on vide la session puis on retourne à la page de connexion.
     */
    public function deconnexion(): void
    {
        // TODO 1 : session_destroy();
        session_destroy();
        // TODO 2 : rediriger vers 'index.php?page=connexion'
        $this->rediriger('index.php?page=connexion');
    }
}
