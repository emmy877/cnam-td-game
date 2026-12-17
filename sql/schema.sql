-- =============================================================
--  TD PHP — Jeu de combat au tour par tour
--  Script de création de la base de données (FOURNI)
--  Compatible MySQL 8 / MariaDB 10.4+
-- =============================================================

CREATE DATABASE IF NOT EXISTS cnam_td_game
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cnam_td_game;

DROP TABLE IF EXISTS action_combat;
DROP TABLE IF EXISTS combat;
DROP TABLE IF EXISTS personnage;
DROP TABLE IF EXISTS equipement;
DROP TABLE IF EXISTS utilisateur;

-- -------------------------------------------------------------
--  Comptes joueurs
-- -------------------------------------------------------------
CREATE TABLE utilisateur (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pseudo        VARCHAR(20)  NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255) NOT NULL COMMENT 'Hash produit par password_hash()',
    date_creation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Catalogue d'équipements (tous accessibles dès le départ)
-- -------------------------------------------------------------
CREATE TABLE equipement (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(50) NOT NULL,
    type          ENUM('arme', 'defense') NOT NULL,
    bonus_force   TINYINT NOT NULL DEFAULT 0,
    bonus_agilite TINYINT NOT NULL DEFAULT 0,
    bonus_defense TINYINT NOT NULL DEFAULT 0,
    bonus_vie     TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Personnages (un seul par compte)
--  Remarque : "force" est un mot réservé en MySQL, d'où le
--  préfixe "points_" sur les caractéristiques.
-- -------------------------------------------------------------
CREATE TABLE personnage (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id   INT UNSIGNED NOT NULL UNIQUE,
    nom              VARCHAR(30)  NOT NULL,
    avatar           VARCHAR(20)  NOT NULL DEFAULT 'chevalier' COMMENT 'Nom de l''image dans public/assets/img/avatars/',
    points_force     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    points_agilite   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    points_defense   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    points_vie       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    arme_id          INT UNSIGNED NULL,
    objet_defense_id INT UNSIGNED NULL,
    victoires        INT UNSIGNED NOT NULL DEFAULT 0,
    defaites         INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT fk_personnage_utilisateur FOREIGN KEY (utilisateur_id)   REFERENCES utilisateur (id) ON DELETE CASCADE,
    CONSTRAINT fk_personnage_arme        FOREIGN KEY (arme_id)          REFERENCES equipement (id)  ON DELETE SET NULL,
    CONSTRAINT fk_personnage_defense     FOREIGN KEY (objet_defense_id) REFERENCES equipement (id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Combats
--  - pv1 / pv2 : PV de chaque personnage DANS CE COMBAT
--  - numero_tour : +1 à chaque action jouée (affiché dans le journal)
--  - tour_de_id : personnage qui doit jouer
--  - recharge_soin1 / recharge_soin2 : recharge du soin de chaque personnage
--    (0 = soin disponible ; passe à 3 après un soin ; -1 à chaque fois que
--    le personnage reprend la main)
--  Gameplay avancé (étape 8) — mêmes règles de recharge que le soin :
--  - recharge_competence1 / 2 : recharge de la compétence spéciale (0 = disponible)
--  - protection1 / 2 : 'parade', 'bouclier' ou NULL (protège jusqu'au prochain tour du joueur)
--  - effet1 / 2 + duree_effet1 / 2 : 'poison' ou 'regeneration' (ou NULL), et tours restants
--  - combo1 / 2 : nombre de coups réussis d'affilée (= bonus de dégâts)
-- -------------------------------------------------------------
CREATE TABLE combat (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    personnage1_id  INT UNSIGNED NOT NULL,
    personnage2_id  INT UNSIGNED NOT NULL,
    pv1             SMALLINT UNSIGNED NOT NULL,
    pv2             SMALLINT UNSIGNED NOT NULL,
    tour_de_id      INT UNSIGNED NOT NULL,
    numero_tour     INT UNSIGNED NOT NULL DEFAULT 1,
    recharge_soin1  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    recharge_soin2  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    recharge_competence1 TINYINT UNSIGNED NOT NULL DEFAULT 0,
    recharge_competence2 TINYINT UNSIGNED NOT NULL DEFAULT 0,
    protection1     VARCHAR(10) NULL,
    protection2     VARCHAR(10) NULL,
    effet1          VARCHAR(15) NULL,
    effet2          VARCHAR(15) NULL,
    duree_effet1    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    duree_effet2    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    combo1          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    combo2          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    statut          ENUM('en_cours', 'termine') NOT NULL DEFAULT 'en_cours',
    vainqueur_id    INT UNSIGNED NULL,
    date_debut      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_combat_p1        FOREIGN KEY (personnage1_id) REFERENCES personnage (id) ON DELETE CASCADE,
    CONSTRAINT fk_combat_p2        FOREIGN KEY (personnage2_id) REFERENCES personnage (id) ON DELETE CASCADE,
    CONSTRAINT fk_combat_tour      FOREIGN KEY (tour_de_id)     REFERENCES personnage (id) ON DELETE CASCADE,
    CONSTRAINT fk_combat_vainqueur FOREIGN KEY (vainqueur_id)   REFERENCES personnage (id) ON DELETE SET NULL,
    INDEX idx_combat_statut (statut)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Journal des actions d'un combat
--  - type : 'attaque', 'soin', 'abandon'
--           + étape 8 : 'attaque_puissante', 'attaque_rapide', 'parade', 'riposte',
--             les compétences ('rage', 'bouclier', 'boule_de_feu', 'tir_precis', 'poison', 'regeneration'),
--             les effets ('degats_poison', 'soin_regeneration')
--             et les événements d'arène ('pluie_de_fleches', 'benediction', 'fontaine')
--  - valeur : dégâts infligés (attaque) ou PV rendus (soin)
--  - critique : 1 si c'était un coup critique (étape 8)
-- -------------------------------------------------------------
CREATE TABLE action_combat (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    combat_id     INT UNSIGNED NOT NULL,
    personnage_id INT UNSIGNED NOT NULL,
    numero_tour   INT UNSIGNED NOT NULL,
    type          VARCHAR(20) NOT NULL,
    valeur        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    esquive       TINYINT(1) NOT NULL DEFAULT 0,
    critique      TINYINT(1) NOT NULL DEFAULT 0,
    date_action   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_action_combat     FOREIGN KEY (combat_id)     REFERENCES combat (id)     ON DELETE CASCADE,
    CONSTRAINT fk_action_personnage FOREIGN KEY (personnage_id) REFERENCES personnage (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Données de départ : catalogue d'équipements
-- -------------------------------------------------------------
INSERT INTO equipement (nom, type, bonus_force, bonus_agilite, bonus_defense, bonus_vie) VALUES
    ('Dague',            'arme',    1,  1, 0, 0),
    ('Épée',             'arme',    2,  0, 0, 0),
    ('Hache',            'arme',    3, -1, 0, 0),
    ('Arc',              'arme',    1,  2, 0, 0),
    ('Bouclier en bois', 'defense', 0,  0, 1, 1),
    ('Bouclier en fer',  'defense', 0, -1, 3, 0),
    ('Armure de cuir',   'defense', 0,  0, 1, 2),
    ('Cape elfique',     'defense', 0,  2, 0, 1);
