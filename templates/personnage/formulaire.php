<?php
/**
 * Vue : création ou modification du personnage.
 * Contrôleur : PersonnageController::formulaire()
 *
 * Variables disponibles :
 *   $erreurs     : liste des erreurs
 *   $estCreation : true si le personnage n'existe pas encore
 *   $modifiable  : false si le personnage a des combats en cours
 *   $nom, $force, $agilite, $defense, $vie : valeurs à afficher dans le formulaire
 *   $avatar      : l'avatar choisi (ex. "mage")
 *   $avatars     : la liste des avatars, ex. ['chevalier' => 'Chevalier', 'mage' => 'Mage', ...]
 *
 * Le JavaScript (assets/js/personnage.js) compte les points restants automatiquement.
 *
 * ÉTAPE 3 du TD. Les TODO sont dans le HTML ci-dessous.
 */
?>
<section class="carte carte-etroite">
    <?php /* TODO : afficher « Créer mon personnage » si $estCreation, sinon « Modifier mon personnage »
             (avec  if ($estCreation):  ...  else:  ...  endif;) */ ?>
    <h1>Créer mon personnage</h1>

    <?php require __DIR__ . '/../partials/erreurs.php'; ?>

    <?php /* TODO : n'afficher ce bloc que si le personnage n'est pas modifiable (!$modifiable) */ ?>
    <div class="alerte alerte-info">
        Vous avez des combats en cours : terminez-les avant de modifier votre personnage.
    </div>

    <form method="post" action="index.php?page=personnage" class="formulaire" id="form-personnage" data-total="10">
        <?php /* TODO : si !$modifiable, ajouter l'attribut disabled au fieldset (les champs sont alors grisés) :
                 if (!$modifiable) { echo 'disabled'; } */ ?>
        <fieldset>
            <?php /* TODO : pré-remplir chaque champ (value="...") avec $nom, $force, $agilite, $defense, $vie */ ?>
            <label for="nom">Nom du personnage</label>
            <input type="text" id="nom" name="nom" value="" maxlength="30" required>

            <p class="etiquette" id="etiquette-avatar">Avatar</p>
            <div class="choix-avatars" role="radiogroup" aria-labelledby="etiquette-avatar">
                <?php /* TODO : remplacer les deux exemples ci-dessous par UN choix par avatar :
                         foreach ($avatars as $cle => $libelle):  ...  endforeach;
                         - value et l'image utilisent $cle (ex. "mage" → assets/img/avatars/mage.svg)
                         - le texte affiché est $libelle (ex. "Mage")
                         - ajouter checked si $cle === $avatar  (comme pour disabled plus haut)
                         - (fourni pour l'étape 8) sous le nom, la compétence de l'avatar :
                             <?php $competence = Personnage::competencePourAvatar($cle); ?>
                             <span class="choix-avatar-competence">✨ <?= e($competence->getNom()) ?></span>
                           et sur le <label> : title="<?= e($competence->getDescription()) ?>" */ ?>
                <label class="choix-avatar">
                    <input type="radio" name="avatar" value="chevalier" checked>
                    <img src="assets/img/avatars/chevalier.svg" alt="">
                    Chevalier
                    <span class="choix-avatar-competence">✨ Bouclier</span>
                </label>
                <label class="choix-avatar">
                    <input type="radio" name="avatar" value="mage">
                    <img src="assets/img/avatars/mage.svg" alt="">
                    Mage
                    <span class="choix-avatar-competence">✨ Boule de feu</span>
                </label>
            </div>

            <p class="compteur">
                Points restants : <strong id="points-restants">10</strong> / 10
            </p>

            <div class="grille-stats">
                <label for="force">💪 Force</label>
                <input type="number" id="force" name="force" class="stat" value="0" min="0" max="10" required>

                <label for="agilite">🏃 Agilité</label>
                <input type="number" id="agilite" name="agilite" class="stat" value="0" min="0" max="10" required>

                <label for="defense">🛡️ Défense</label>
                <input type="number" id="defense" name="defense" class="stat" value="0" min="0" max="10" required>

                <label for="vie">❤️ Vie</label>
                <input type="number" id="vie" name="vie" class="stat" value="0" min="0" max="10" required>
            </div>

            <button type="submit" class="bouton" id="btn-valider-personnage">Enregistrer</button>
        </fieldset>
    </form>

    <aside class="aide">
        <h2>Rappel des règles</h2>
        <ul>
            <li>PV maximum = 20 + 5 × Vie</li>
            <li>Dégâts = 3 + 2 × Force − Défense adverse (minimum 1)</li>
            <li>Chance d'esquive = 5 % × Agilité (maximum 50 %)</li>
            <li>Soin = 30 % des PV maximum, une fois tous les 3 tours</li>
            <?php /* Fourni (étape 8) : la compétence de chaque avatar */ ?>
            <li>Chaque avatar a sa compétence spéciale (une fois tous les 4 tours) :
                <ul>
                    <?php foreach ($avatars as $cle => $libelle): ?>
                        <?php $competence = Personnage::competencePourAvatar($cle); ?>
                        <li><?= e($libelle) ?> — <strong><?= e($competence->getNom()) ?></strong> : <?= e($competence->getDescription()) ?></li>
                    <?php endforeach; ?>
                </ul>
            </li>
        </ul>
    </aside>
</section>
