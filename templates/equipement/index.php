<?php
/**
 * Vue : choix de l'équipement.
 * Contrôleur : EquipementController::index()
 *
 * Variables disponibles :
 *   $erreurs       : liste des erreurs
 *   $personnage    : le personnage du joueur (objet Personnage)
 *   $armes         : liste des armes (objets Arme)
 *   $objetsDefense : liste des objets de défense (objets ObjetDefense)
 *   $modifiable    : false si le personnage a des combats en cours
 *
 * ÉTAPE 4 du TD.
 */

// Id de l'équipement actuellement porté (null si aucun), pour cocher le bon bouton radio (fourni)
$armeActuelleId = null;
if ($personnage->getArme() !== null) {
    $armeActuelleId = $personnage->getArme()->getId();
}

$objetDefenseActuelId = null;
if ($personnage->getObjetDefense() !== null) {
    $objetDefenseActuelId = $personnage->getObjetDefense()->getId();
}
?>
<section class="carte">
    <h1>Équipement</h1>

    <?php require __DIR__ . '/../partials/erreurs.php'; ?>

    <?php /* TODO : n'afficher ce bloc que si !$modifiable */ ?>
    <div class="alerte alerte-info">
        Vous avez des combats en cours : terminez-les avant de changer d'équipement.
    </div>

    <form method="post" action="index.php?page=equipement" class="formulaire">
        <?php /* TODO : si !$modifiable, ajouter l'attribut disabled au fieldset (voir personnage/formulaire.php) */ ?>
        <fieldset>
            <div class="colonnes">
                <div>
                    <h2>🗡️ Arme</h2>
                    <!-- Choix « aucune arme » (déjà fait) -->
                    <label class="choix">
                        <input type="radio" name="arme_id" value="" <?php if ($armeActuelleId === null) { echo 'checked'; } ?>>
                        <span class="choix-nom">Aucune</span>
                    </label>

                    <!-- Déjà fait : un choix par arme -->
                    <?php foreach ($armes as $arme): ?>
                        <label class="choix">
                            <input type="radio" name="arme_id" value="<?= e($arme->getId()) ?>"
                                <?php if ($arme->getId() === $armeActuelleId) { echo 'checked'; } ?>>
                            <span class="choix-nom"><?= e($arme->getNom()) ?></span>
                            <span class="choix-bonus"><?= e($arme->getDescriptionBonus()) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div>
                    <h2>🛡️ Objet de défense</h2>
                    <?php /* TODO : sur le modèle des armes juste au-dessus :
                             - cocher « Aucun » si $objetDefenseActuelId vaut null ;
                             - un choix par objet de défense (foreach ($objetsDefense as $objetDefense)),
                               champ name="objet_defense_id". */ ?>
                    <label class="choix">
                        <input type="radio" name="objet_defense_id" value="" checked>
                        <span class="choix-nom">Aucun</span>
                    </label>

                    <label class="choix">
                        <input type="radio" name="objet_defense_id" value="5">
                        <span class="choix-nom">Bouclier en bois</span>
                        <span class="choix-bonus">+1 Défense +1 Vie</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bouton">Équiper</button>
        </fieldset>
    </form>
</section>
