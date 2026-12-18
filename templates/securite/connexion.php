<?php
/**
 * Vue : formulaire de connexion.
 * Contrôleur : SecuriteController::connexion()
 *
 * Variables disponibles :
 *   $erreurs : liste des erreurs
 *   $pseudo  : pseudo déjà tapé
 *
 * ÉTAPE 2 du TD.
 */
?>
<section class="carte carte-etroite">
    <h1>Connexion</h1>

    <?php require __DIR__ . '/../partials/erreurs.php'; ?>

    <form method="post" action="index.php?page=connexion" class="formulaire">
        <label for="pseudo">Pseudo</label>
        <?php /* TODO : pré-remplir value avec le pseudo déjà tapé : e($pseudo) */ ?>
        <input type="text" id="pseudo" name="pseudo" value="<?php echo e($pseudo); ?>" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <button type="submit" class="bouton">Se connecter</button>
    </form>

    <p class="lien-secondaire">Pas encore de compte ? <a href="index.php?page=inscription">Créer un compte</a></p>
</section>
