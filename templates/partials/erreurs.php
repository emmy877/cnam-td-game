<?php
/**
 * Morceau de vue réutilisable : la liste des erreurs d'un formulaire.
 * On l'inclut dans une vue avec :  <?php require __DIR__ . '/../partials/erreurs.php'; ?>
 *
 * Variable disponible :
 *   $erreurs : liste des messages d'erreur (tableau vide s'il n'y en a pas)
 *
 * ÉTAPE 2 du TD.
 * TODO :
 *   - n'afficher le bloc que s'il y a des erreurs :  <?php if (count($erreurs) > 0): ?> ... <?php endif; ?>
 *   - remplacer le <li> d'exemple par un <li> par erreur :
 *         <?php foreach ($erreurs as $erreur): ?> ... <?php endforeach; ?>
 */
?>
<div class="alerte alerte-erreur">
    <ul>
        <li>Exemple : le pseudo doit contenir entre 3 et 20 caractères.</li>
    </ul>
</div>
