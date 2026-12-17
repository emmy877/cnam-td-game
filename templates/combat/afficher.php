<?php
/**
 * Vue : écran de combat.
 * Contrôleur : CombatController::afficher()
 *
 * Variables disponibles :
 *   $combat         : le combat (objet Combat)
 *   $personnage     : le personnage du joueur connecté
 *   $adversaire     : son adversaire
 *   $actions        : le journal (objets Action), du plus récent au plus ancien
 *   $monTour        : true si c'est au joueur de jouer
 *   $soinDisponible : true si le joueur peut se soigner maintenant
 *   $competenceDisponible : true si le joueur peut utiliser sa compétence maintenant (étape 8)
 *
 * IMPORTANT : le JavaScript (assets/js/combat.js) met cette page à jour toutes les 5 secondes.
 * Il utilise les attributs id="..." et data-combat-id : ne les modifiez pas.
 * Il anime aussi les avatars (id="avatar-joueur" et id="avatar-adversaire") à chaque action.
 *
 * ÉTAPE 5 du TD. Les éléments de l'étape 8 (compétences, badges d'état, nouveaux boutons) sont fournis.
 */

// Largeur des barres de vie, en pourcentage (fourni)
$pourcentageJoueur = round($combat->getPv($personnage) / $personnage->getPvMax() * 100);
$pourcentageAdversaire = round($combat->getPv($adversaire) / $adversaire->getPvMax() * 100);

// Étape 8 : compétences et recharges (fourni)
$competence = $personnage->getCompetence();
$competenceAdversaire = $adversaire->getCompetence();
$rechargeSoin = $combat->getRechargeSoin($personnage);
$rechargeCompetence = $combat->getEtat($personnage)->getRechargeCompetence();
?>
<section class="carte" id="combat" data-combat-id="<?= e($combat->getId()) ?>">
    <h1>Combat n°<?= e($combat->getId()) ?></h1>

    <!-- Bandeau des événements d'arène, affiché par le JavaScript (ne rien changer) -->
    <p class="banniere-evenement" id="banniere-evenement" hidden></p>

    <div class="arene" id="arene">
        <!-- Déjà fait : le joueur -->
        <div class="combattant">
            <div class="scene-avatar">
                <img class="avatar avatar-grand" id="avatar-joueur" src="<?= e($personnage->getImageAvatar()) ?>" alt="">
            </div>
            <h2 id="nom-joueur"><?= e($personnage->getNom()) ?></h2>
            <div class="barre-pv"><div class="barre-pv-remplie" id="barre-pv-joueur" style="width: <?= e($pourcentageJoueur) ?>%"></div></div>
            <p><span id="pv-joueur"><?= e($combat->getPv($personnage)) ?></span> / <span id="pv-max-joueur"><?= e($personnage->getPvMax()) ?></span> PV</p>
            <p class="competence-info" title="<?= e($competence->getDescription()) ?>">✨ <?= e($competence->getNom()) ?></p>
            <ul class="etats" id="etats-joueur">
                <?php foreach ($combat->getEtat($personnage)->getBadges() as $badge): ?>
                    <li><?= e($badge) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="versus">VS</div>

        <?php /* TODO : l'adversaire, sur le modèle du joueur ci-dessus (avec $adversaire, $pourcentageAdversaire
                 et $competenceAdversaire) */ ?>
        <div class="combattant">
            <div class="scene-avatar">
                <img class="avatar avatar-grand" id="avatar-adversaire" src="assets/img/avatars/archere.svg" alt="">
            </div>
            <h2 id="nom-adversaire">Legolas</h2>
            <div class="barre-pv"><div class="barre-pv-remplie" id="barre-pv-adversaire" style="width: 60%"></div></div>
            <p><span id="pv-adversaire">18</span> / <span id="pv-max-adversaire">30</span> PV</p>
            <p class="competence-info" title="Tir impossible à esquiver, toujours critique.">✨ Tir précis</p>
            <ul class="etats" id="etats-adversaire">
                <li>🛡️ En garde</li>
            </ul>
        </div>
    </div>

    <?php /* TODO : afficher SOIT le bloc « Combat terminé » (si $combat->estTermine()),
             SOIT le bloc « Combat en cours » (sinon) :
                 if ($combat->estTermine()):  ...  else:  ...  endif; */ ?>

    <!-- ===== Bloc « Combat terminé » ===== -->
    <p class="indicateur-tour" id="indicateur-tour">Combat terminé</p>
    <div class="resultat" id="resultat">
        <?php /* TODO : le nom du vainqueur :  $combat->getVainqueur()->getNom() */ ?>
        🏆 <span id="texte-resultat">Aragorn remporte le combat !</span>
        <a href="index.php?page=accueil" class="bouton">Retour à l'accueil</a>
    </div>

    <!-- ===== Bloc « Combat en cours » ===== -->
    <?php /* TODO : « À vous de jouer ! » si $monTour, sinon « En attente de » + le nom de l'adversaire */ ?>
    <p class="indicateur-tour" id="indicateur-tour">À vous de jouer !</p>

    <!-- Bloc caché, affiché par le JavaScript quand le combat se termine (ne rien changer) -->
    <div class="resultat" id="resultat" hidden>
        🏆 <span id="texte-resultat"></span>
        <a href="index.php?page=accueil" class="bouton">Retour à l'accueil</a>
    </div>

    <form method="post" action="index.php?page=action" class="actions" id="form-actions">
        <input type="hidden" name="combat_id" value="<?= e($combat->getId()) ?>">

        <div class="actions-groupe">
            <!-- Déjà fait : le bouton Attaquer est désactivé si ce n'est pas le tour du joueur -->
            <button type="submit" name="action" value="attaque" class="bouton" id="btn-attaque"
                title="Attaque normale"
                <?php if (!$monTour) { echo 'disabled'; } ?>>⚔️ Attaquer</button>

            <!-- Fourni (étape 8) -->
            <button type="submit" name="action" value="attaque_puissante" class="bouton" id="btn-attaque-puissante"
                title="150 % des dégâts, mais l'adversaire a deux fois plus de chances d'esquiver"
                <?php if (!$monTour) { echo 'disabled'; } ?>>💥 Attaque puissante</button>

            <button type="submit" name="action" value="attaque_rapide" class="bouton" id="btn-attaque-rapide"
                title="60 % des dégâts, mais impossible à esquiver"
                <?php if (!$monTour) { echo 'disabled'; } ?>>⚡ Attaque rapide</button>
        </div>

        <div class="actions-groupe">
            <!-- Fourni (étape 8) -->
            <button type="submit" name="action" value="parade" class="bouton bouton-secondaire" id="btn-parade"
                title="Le prochain coup reçu fait moitié moins de dégâts, et vous ripostez (3 dégâts)"
                <?php if (!$monTour) { echo 'disabled'; } ?>>🛡️ Parer</button>

            <?php /* TODO : désactiver le bouton Se soigner si !$soinDisponible (même principe que Attaquer) */ ?>
            <button type="submit" name="action" value="soin" class="bouton bouton-secondaire" id="btn-soin"
                title="Récupère 30 % de vos PV max"
                >✚ Se soigner<span class="recharge" id="recharge-soin"><?php if ($rechargeSoin > 0) { echo ' (' . e($rechargeSoin) . ')'; } ?></span></button>

            <!-- Fourni (étape 8) -->
            <button type="submit" name="action" value="competence" class="bouton bouton-competence" id="btn-competence"
                title="<?= e($competence->getDescription()) ?>"
                <?php if (!$competenceDisponible) { echo 'disabled'; } ?>>✨ <?= e($competence->getNom()) ?><span class="recharge" id="recharge-competence"><?php if ($rechargeCompetence > 0) { echo ' (' . e($rechargeCompetence) . ')'; } ?></span></button>
        </div>

        <button type="submit" name="action" value="abandon" class="bouton bouton-danger" id="btn-abandon">🏳️ Abandonner</button>
    </form>

    <!-- Fourni (étape 8) : rappel des règles -->
    <details class="regles">
        <summary>Règles des actions</summary>
        <ul>
            <li><strong>Coup critique</strong> : chaque coup a 10 % de chances de faire double dégâts.</li>
            <li><strong>Combo</strong> : chaque coup qui touche d'affilée ajoute +1 dégât (jusqu'à +5). Une esquive, une parade ou un bouclier le remet à 0.</li>
            <li><strong>Parade et bouclier</strong> : ils protègent jusqu'à votre prochain tour.</li>
            <li><strong>Compétence</strong> : une fois tous les 4 tours. Le nombre entre parenthèses indique les tours restants.</li>
            <li><strong>Événements d'arène</strong> : tous les 5 tours, une pluie de flèches, une bénédiction ou une fontaine de jouvence touche les deux combattants.</li>
        </ul>
    </details>
    <!-- ===== Fin du bloc « Combat en cours » ===== -->

    <h2>Journal du combat</h2>
    <?php /* TODO : un <li> par action (foreach ($actions as $action)),
             avec getNumeroTour() et getDescription() */ ?>
    <ol class="journal" id="journal">
        <li><span class="journal-tour">Tour 2</span> Legolas attaque et inflige 9 dégâts.</li>
        <li><span class="journal-tour">Tour 1</span> Aragorn attaque, mais l'attaque est esquivée !</li>
    </ol>
</section>
