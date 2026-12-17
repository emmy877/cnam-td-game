<?php
/**
 * Vue : page d'accueil.
 * Contrôleur : AccueilController::index()
 *
 * Variables disponibles :
 *   $personnage          : le personnage du joueur (objet Personnage)
 *   $combats             : ses combats en cours (objets Combat)
 *   $adversaires         : les autres personnages (objets Personnage)
 *   $adversairesEnCombat : liste des id des adversaires déjà en combat contre le joueur
 *
 * ÉTAPES 4 et 5 du TD.
 * Le HTML contient des EXEMPLES (Aragorn, Legolas…) à remplacer par les vraies données.
 * Quelques lignes sont déjà faites : servez-vous-en comme modèle.
 */
?>
<div class="colonnes">
    <!-- ========== Fiche du personnage ========== -->
    <section class="carte">
        <div class="fiche-entete">
            <!-- Déjà fait : l'avatar et le nom du personnage -->
            <img class="avatar avatar-moyen" src="<?= e($personnage->getImageAvatar()) ?>" alt="">
            <div>
                <h1><?= e($personnage->getNom()) ?></h1>

                <?php /* TODO : nombre de victoires (getVictoires) et de défaites (getDefaites) */ ?>
                <p class="sous-titre">
                    Victoires : <strong>3</strong>
                    · Défaites : <strong>1</strong>
                </p>
            </div>
        </div>

        <table class="tableau tableau-stats">
            <thead>
            <tr><th>Caractéristique</th><th>Base</th><th>Avec équipement</th></tr>
            </thead>
            <tbody>
            <!-- Déjà fait : la ligne Force -->
            <tr><td>💪 Force</td><td><?= e($personnage->getForce()) ?></td><td><strong><?= e($personnage->getForceTotale()) ?></strong></td></tr>
            <?php /* TODO : les 3 autres lignes, sur le même modèle */ ?>
            <tr><td>🏃 Agilité</td><td>2</td><td><strong>2</strong></td></tr>
            <tr><td>🛡️ Défense</td><td>2</td><td><strong>3</strong></td></tr>
            <tr><td>❤️ Vie</td><td>2</td><td><strong>3</strong></td></tr>
            </tbody>
        </table>

        <?php /* TODO : getPvMax(), getDegats(), getChanceEsquive(), getSoin() */ ?>
        <ul class="resume-combat">
            <li>PV max : <strong>35</strong></li>
            <li>Dégâts : <strong>15</strong></li>
            <li>Esquive : <strong>10 %</strong></li>
            <li>Soin : <strong>10 PV</strong></li>
        </ul>

        <?php /* TODO : le nom de l'arme, ou « aucune » si getArme() vaut null.
                 Même chose pour l'objet de défense (getObjetDefense()).
                 Exemple :  if ($personnage->getArme() !== null):  ...  else:  ...  endif; */ ?>
        <p>
            🗡️ Arme : <strong>Épée</strong>
            · 🛡️ Défense : <strong>Bouclier en bois</strong>
        </p>
    </section>

    <!-- ========== Combats en cours (étape 5) ========== -->
    <section class="carte">
        <h2>Mes combats en cours</h2>

        <?php /* TODO : si $combats est vide (count), afficher le paragraphe .vide ;
                 sinon, afficher le tableau avec UNE ligne <tr> par combat (foreach).
                 Dans la boucle, récupérer l'adversaire :  $adversaire = $combat->getAdversaire($personnage);
                 Les PV d'un personnage dans ce combat :   $combat->getPv($personnage)
                 Le badge dépend de $combat->estTourDe($personnage). */ ?>
        <p class="vide">Aucun combat en cours. Défiez un adversaire ci-dessous !</p>

        <table class="tableau">
            <thead>
            <tr><th>Adversaire</th><th>Mes PV</th><th>Ses PV</th><th>Tour</th><th></th></tr>
            </thead>
            <tbody>
            <tr>
                <td>
                    <?php /* Avatar de l'adversaire : $adversaire->getImageAvatar() */ ?>
                    <span class="nom-avec-avatar">
                        <img class="avatar avatar-petit" src="assets/img/avatars/archere.svg" alt="">
                        Legolas
                    </span>
                </td>
                <td>24 / 35</td>
                <td>18 / 30</td>
                <td><span class="badge badge-actif">À vous de jouer</span></td>
                <td><a class="bouton bouton-petit" href="index.php?page=combat&id=1">Ouvrir</a></td>
            </tr>
            <tr>
                <td>
                    <span class="nom-avec-avatar">
                        <img class="avatar avatar-petit" src="assets/img/avatars/barbare.svg" alt="">
                        Gimli
                    </span>
                </td>
                <td>35 / 35</td>
                <td>40 / 40</td>
                <td><span class="badge">En attente</span></td>
                <td><a class="bouton bouton-petit" href="index.php?page=combat&id=2">Ouvrir</a></td>
            </tr>
            </tbody>
        </table>
    </section>
</div>

<!-- ========== Adversaires ========== -->
<section class="carte">
    <h2>Adversaires</h2>

    <?php /* TODO : si $adversaires est vide, afficher le paragraphe .vide ; sinon le tableau,
             avec UNE ligne par adversaire (foreach ($adversaires as $adversaire)).

             Dernière colonne :
               - si l'adversaire est déjà en combat contre le joueur, afficher le badge « Combat en cours »
                 (test :  in_array($adversaire->getId(), $adversairesEnCombat) )
               - sinon, afficher le formulaire « Défier » avec l'id de l'adversaire dans le champ caché */ ?>
    <p class="vide">Aucun autre joueur pour le moment.</p>

    <table class="tableau">
        <thead>
        <tr><th>Nom</th><th>PV max</th><th>Victoires</th><th>Défaites</th><th></th></tr>
        </thead>
        <tbody>
        <tr>
            <td>
                <span class="nom-avec-avatar">
                    <img class="avatar avatar-petit" src="assets/img/avatars/archere.svg" alt="">
                    Legolas
                </span>
            </td>
            <td>30</td>
            <td>2</td>
            <td>2</td>
            <td><span class="badge">Combat en cours</span></td>
        </tr>
        <tr>
            <td>
                <span class="nom-avec-avatar">
                    <img class="avatar avatar-petit" src="assets/img/avatars/chevalier.svg" alt="">
                    Boromir
                </span>
            </td>
            <td>45</td>
            <td>0</td>
            <td>4</td>
            <td>
                <form method="post" action="index.php?page=defier">
                    <input type="hidden" name="adversaire_id" value="4">
                    <button type="submit" class="bouton bouton-petit">Défier</button>
                </form>
            </td>
        </tr>
        </tbody>
    </table>
</section>
