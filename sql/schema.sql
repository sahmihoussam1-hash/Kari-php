-- Kraya : schema MySQL / MariaDB
-- Les montants sont en centimes (entiers), les dates au format AAAA-MM-JJ.

CREATE DATABASE IF NOT EXISTS kraya
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kraya;

DROP TABLE IF EXISTS paiement;
DROP TABLE IF EXISTS entretien;
DROP TABLE IF EXISTS reservation;
DROP TABLE IF EXISTS vehicule;
DROP TABLE IF EXISTS client;

CREATE TABLE client (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(40) NOT NULL,
    prenom      VARCHAR(40) NOT NULL,
    telephone   CHAR(10) NOT NULL UNIQUE,
    email       VARCHAR(100) NULL,
    ville       VARCHAR(60) NOT NULL,
    date_permis DATE NOT NULL,
    CONSTRAINT ck_client_tel CHECK (telephone REGEXP '^06[0-9]{8}$')
) ENGINE=InnoDB;

CREATE TABLE vehicule (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(10) NOT NULL UNIQUE,
    marque          VARCHAR(40) NOT NULL,
    modele          VARCHAR(40) NOT NULL,
    annee           SMALLINT NOT NULL,
    carburant       VARCHAR(20) NOT NULL,
    couleur         VARCHAR(30) NOT NULL,
    prix_jour       INT NOT NULL,
    kilometrage     INT NOT NULL,
    CONSTRAINT ck_vehicule_immat CHECK (BINARY immatriculation REGEXP '^[0-9]{5}-[A-Z]-[0-9]$'),
    CONSTRAINT ck_vehicule_annee CHECK (annee BETWEEN 1990 AND 2026),
    CONSTRAINT ck_vehicule_prix  CHECK (prix_jour BETWEEN 20000 AND 80000),
    CONSTRAINT ck_vehicule_km    CHECK (kilometrage >= 0)
) ENGINE=InnoDB;

CREATE TABLE reservation (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    client_id          INT NOT NULL,
    vehicule_id        INT NOT NULL,
    date_debut         DATE NOT NULL,
    date_fin           DATE NOT NULL,
    prix_jour_applique INT NOT NULL,
    caution            INT NOT NULL,
    statut             VARCHAR(20) NOT NULL DEFAULT 'enattente',
    date_creation      DATE NOT NULL DEFAULT (CURRENT_DATE),
    CONSTRAINT ck_resa_prix   CHECK (prix_jour_applique BETWEEN 20000 AND 80000),
    CONSTRAINT ck_resa_caut   CHECK (caution BETWEEN 0 AND 500000),
    CONSTRAINT ck_resa_statut CHECK (statut IN ('enattente','confirmee','encours','terminee','annulee')),
    CONSTRAINT ck_resa_dates  CHECK (date_fin > date_debut),
    CONSTRAINT fk_resa_client   FOREIGN KEY (client_id)   REFERENCES client(id)   ON DELETE RESTRICT,
    CONSTRAINT fk_resa_vehicule FOREIGN KEY (vehicule_id) REFERENCES vehicule(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE paiement (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    date_paiement  DATE NOT NULL,
    montant        INT NOT NULL,
    mode           VARCHAR(20) NOT NULL,
    CONSTRAINT ck_paiement_montant CHECK (montant > 0),
    CONSTRAINT ck_paiement_mode    CHECK (mode IN ('especes','carte','virement')),
    CONSTRAINT fk_paiement_resa FOREIGN KEY (reservation_id) REFERENCES reservation(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE entretien (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    vehicule_id    INT NOT NULL,
    type_entretien VARCHAR(60) NOT NULL,
    date_prevue    DATE NOT NULL,
    date_realisee  DATE NULL,
    cout           INT NOT NULL,
    CONSTRAINT ck_entretien_cout CHECK (cout >= 0),
    CONSTRAINT fk_entretien_vehicule FOREIGN KEY (vehicule_id) REFERENCES vehicule(id) ON DELETE RESTRICT
) ENGINE=InnoDB;