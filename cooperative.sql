PRAGMA foreign_keys = ON;

CREATE TABLE DEPOT (
    id_depot INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_depot TEXT NOT NULL,
    adresse TEXT
);

CREATE TABLE ZONE (
    id_zone INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_zone TEXT NOT NULL,
    distance_aller_km REAL NOT NULL CHECK(distance_aller_km > 0),
    id_depot INTEGER NOT NULL,

    FOREIGN KEY (id_depot) REFERENCES DEPOT(id_depot),
    UNIQUE(nom_zone, id_depot)
);

CREATE TABLE MOTO (
    id_moto INTEGER PRIMARY KEY AUTOINCREMENT,
    modele_moto TEXT
);

CREATE TABLE LIVREUR (
    id_livreur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT UNIQUE
);

CREATE TABLE AFFECTATION (
    id_affectation INTEGER PRIMARY KEY AUTOINCREMENT,
    date_affectation TEXT NOT NULL,
    id_livreur INTEGER NOT NULL,
    id_moto INTEGER NOT NULL,

    FOREIGN KEY (id_livreur) REFERENCES LIVREUR(id_livreur),
    FOREIGN KEY (id_moto) REFERENCES MOTO(id_moto),

    UNIQUE(date_affectation, id_livreur),
    UNIQUE(date_affectation, id_moto)
);

CREATE TABLE TOURNEE (
    id_tournee INTEGER PRIMARY KEY AUTOINCREMENT,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette REAL NOT NULL DEFAULT 0 CHECK(recette >= 0),
    carburant REAL NOT NULL DEFAULT 0 CHECK(carburant >= 0),
    distance_km REAL NOT NULL CHECK(distance_km > 0),
    id_affectation INTEGER NOT NULL,
    id_zone INTEGER NOT NULL,

    FOREIGN KEY (id_affectation)
        REFERENCES AFFECTATION(id_affectation),

    FOREIGN KEY (id_zone)
        REFERENCES ZONE(id_zone),

    CHECK(date_heure_fin >= date_heure_debut)
);

CREATE TABLE PANNE (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    motif TEXT,
    id_moto INTEGER NOT NULL,
    FOREIGN KEY (id_moto) REFERENCES MOTO(id_moto),
    CHECK(date_fin IS NULL OR date_fin >= date_debut)
);

CREATE TABLE PARAMETRE_SALAIRE (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL UNIQUE,
    taux_bas REAL NOT NULL CHECK(taux_bas >= 0 AND taux_bas <= 100),
    taux_haut REAL NOT NULL CHECK(taux_haut >= 0 AND taux_haut <= 100),
    versement_minimum REAL NOT NULL CHECK(versement_minimum >= 0),

    CHECK(taux_bas <= taux_haut)
);

CREATE TABLE SALAIRE (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    date_salaire TEXT NOT NULL,
    montant_versement REAL NOT NULL CHECK(montant_versement >= 0),
    taux_applique REAL NOT NULL CHECK(taux_applique >= 0 AND taux_applique <= 100),
    minimum_applique REAL NOT NULL CHECK(minimum_applique >= 0),
    montant_salaire REAL NOT NULL CHECK(montant_salaire >= 0),

    id_affectation INTEGER NOT NULL UNIQUE,
    id_parametre INTEGER NOT NULL,

    FOREIGN KEY (id_affectation)
        REFERENCES AFFECTATION(id_affectation),

    FOREIGN KEY (id_parametre)
        REFERENCES PARAMETRE_SALAIRE(id_parametre)
);

-- TRIGGERS DE CONTROLE

-- Vérifier que la date de la tournée correspond
-- à la date de l'affectation.

CREATE TRIGGER verifier_date_tournee
BEFORE INSERT ON TOURNEE
FOR EACH ROW
WHEN date(NEW.date_heure_debut) != (
    SELECT date_affectation
    FROM AFFECTATION
    WHERE id_affectation = NEW.id_affectation
)
OR date(NEW.date_heure_fin) != (
    SELECT date_affectation
    FROM AFFECTATION
    WHERE id_affectation = NEW.id_affectation
)
BEGIN
    SELECT RAISE(ABORT, 'Date de tournee incorrecte');
END;

-- Empêcher l'affectation d'une moto en panne.

CREATE TRIGGER verifier_panne_affectation
BEFORE INSERT ON AFFECTATION
FOR EACH ROW
WHEN EXISTS (
    SELECT 1
    FROM PANNE
    WHERE id_moto = NEW.id_moto
    AND date_debut <= NEW.date_affectation
    AND (
        date_fin IS NULL
        OR date_fin >= NEW.date_affectation
    )
)
BEGIN
    SELECT RAISE(ABORT, 'Moto indisponible');
END;

-- Vérifier la date du salaire.

CREATE TRIGGER verifier_date_salaire
BEFORE INSERT ON SALAIRE
FOR EACH ROW
WHEN NEW.date_salaire != (
    SELECT date_affectation
    FROM AFFECTATION
    WHERE id_affectation = NEW.id_affectation
)
BEGIN
    SELECT RAISE(ABORT, 'Date de salaire incorrecte');
END;


-- INDEX


CREATE INDEX idx_tournee_debut
ON TOURNEE(date_heure_debut);

CREATE INDEX idx_affectation_date
ON AFFECTATION(date_affectation);

CREATE INDEX idx_panne_moto
ON PANNE(id_moto);

CREATE INDEX idx_salaire_date
ON SALAIRE(date_salaire);
