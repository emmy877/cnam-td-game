<?php
/**
 * LAYOUT : la structure commune à toutes les pages (en-tête, menu, message, pied de page).
 * Il est affiché par la méthode render() d'AbstractController, APRÈS la vue de la page.
 *
 * Variables disponibles :
 *   $titre    : titre de la page
 *   $connecte : true si un joueur est connecté
 *   $message  : message flash à afficher (ou null), ex. ['type' => 'succes', 'texte' => '...']
 *   $contenu  : le HTML de la page (déjà préparé par render())
 *   $scripts  : liste des fichiers JavaScript à inclure
 *
 * Le HTML ci-dessous contient des EXEMPLES à remplacer par les vraies données (voir les TODO).
 * Rappel : on affiche une valeur avec <?= e($valeur) ?>
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php /* TODO (étape 1) : remplacer "Accueil" par le titre de la page : e($titre) */ ?>
    <title><?= e($titre) ?> — Arène CNAM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="index.php?page=accueil">⚔️ Arène CNAM</a>

    <?php /* TODO (étape 2) : n'afficher ce menu (<nav>) que si un joueur est connecté.
             Mettre  if ($connecte):  avant le <nav>, et  endif;  après. */ ?>
    <?php if ($connecte): ?>
        <nav class="menu">
            <a href="index.php?page=accueil">Accueil</a>
            <a href="index.php?page=personnage">Mon personnage</a>
            <a href="index.php?page=equipement">Équipement</a>
            <a href="index.php?page=deconnexion" class="menu-deconnexion">Déconnexion</a>
        </nav>
    <?php endif; ?>
</header>

<main class="contenu">
    <?php /* TODO (étape 2) : afficher le message flash seulement s'il existe ($message !== null).
             - la classe CSS dépend du type : "alerte-" suivi de $message['type'] (succes ou erreur)
             - le texte est dans $message['texte']
             Exemple de résultat attendu : */ ?>
    <?php if ($message !== null): ?>
        <div class="alerte alerte-<?php echo e($message['type']); ?>">
            <?php echo e($message['texte']); ?>
        </div>
    <?php endif; ?>

    <?php /* TODO (étape 1) : afficher ici le contenu de la page : echo $contenu;
             (sans e() : c'est du HTML déjà préparé par la vue) */ 
             echo $contenu;?>
</main>

<footer class="pied">
    TD PHP — Licence 2 — CNAM
</footer>

<?php /* TODO (étape 3) : une balise <script> pour chaque fichier de $scripts (boucle foreach).
         Exemple de résultat attendu :   <script src="assets/js/personnage.js"></script> */ ?>
</body>
</html>
