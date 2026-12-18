<?php

/**
 * Pages d'erreur.
 *
 * ÉTAPE 1 du TD : c'est le premier contrôleur à écrire, le plus simple.
 */
class ErreurController extends AbstractController
{
    /**
     * Page affichée quand l'adresse demandée n'existe pas.
     * Vue : erreur/404
     */
    public function pageIntrouvable(): void
    {
        // TODO 1 : indiquer au navigateur que la page n'existe pas :  http_response_code(404);
        http_response_code(404);

        // TODO 2 : afficher la vue 'erreur/404' avec le titre 'Page introuvable' :
        //          $this->render('erreur/404', ['titre' => 'Page introuvable']);
        $this->render('erreur/404', ['titre' => 'Page introuvable']);
    }
}
