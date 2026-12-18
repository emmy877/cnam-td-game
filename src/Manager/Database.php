<?php

/**
 * Connexion à la base de données.
 *
 * ÉTAPE 1 du TD.
 */
class Database
{
    /**
     * Crée et renvoie la connexion PDO.
     *
     * Méthode STATIQUE : on l'appelle sans créer d'objet Database :
     *     $pdo = Database::getConnexion();
     */
    public static function getConnexion(): PDO
    {
        // Le « DSN » décrit la base à laquelle on se connecte.
        // Les constantes DB_HOST, DB_PORT, DB_NAME… viennent de config/config.php
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        // TODO 1 : créer la connexion :  $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);

        // TODO 2 : demander à PDO d'afficher une erreur claire en cas de problème SQL :
        //          $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // TODO 3 : demander à PDO de renvoyer des tableaux associatifs ($ligne['pseudo']…) :
        //          $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // TODO 4 : renvoyer $pdo
        return $pdo;
    }
}
