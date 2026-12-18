<?php
/**
 * Vue : formulaire d'inscription.
 * Contrôleur : SecuriteController::inscription()
 *
 * Variables disponibles :
 *   $erreurs : liste des erreurs
 *   $pseudo  : pseudo déjà tapé (pour ne pas le perdre en cas d'erreur)
 *
 * ÉTAPE 2 du TD.
 */
?>
<section class="carte carte-etroite">
    <h1>Créer un compte</h1>

    <?php require __DIR__ . '/../partials/erreurs.php'; ?>

    <form method="post" action="index.php?page=inscription" class="formulaire">
        <label for="pseudo">Pseudo</label>
        <?php /* TODO : pré-remplir value avec le pseudo déjà tapé : e($pseudo) */ ?>
        <input type="text" id="pseudo" name="pseudo" value="<?php echo e($pseudo); ?>" minlength="3" maxlength="20" required>

        <label for="mot_de_passe">Mot de passe <small>(8 caractères minimum)</small></label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" minlength="8" required>

        <button type="submit" class="bouton">Créer mon compte</button>
    </form>

    <p class="lien-secondaire">Déjà inscrit ? <a href="index.php?page=connexion">Se connecter</a></p>
</section>
