
<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec('DROP TABLE IF EXISTS salaire');
$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('DROP TABLE IF EXISTS affectation');
$pdo->exec('DROP TABLE IF EXISTS parametre_salaire');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');

$pdo->exec("
    CREATE TABLE tracteur (
        id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
        numero TEXT NOT NULL UNIQUE,
        recette_minimum REAL NOT NULL CHECK (recette_minimum >= 0)
    )
");

$pdo->exec("
    CREATE TABLE chauffeur (
        id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        prenom TEXT NOT NULL
    )
");

$pdo->exec("
    CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    superficie REAL NOT NULL
    )
");

$pdo->exec("
    CREATE TABLE affectation (
        id_affectation INTEGER PRIMARY KEY AUTOINCREMENT,
        date_jour TEXT NOT NULL,
        id_tracteur INTEGER NOT NULL,
        id_chauffeur INTEGER NOT NULL,

        UNIQUE (date_jour, id_chauffeur),
        UNIQUE (date_jour, id_tracteur),

        FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur),
        FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur)
    )
");

$pdo->exec("
    CREATE TABLE intervention (
        id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
        id_affectation INTEGER NOT NULL,
        id_parcelle INTEGER NOT NULL,
        date_heure_debut TEXT NOT NULL,
        date_heure_fin TEXT NOT NULL,
        recette REAL NOT NULL CHECK (recette >= 0),
        montant_gasoil REAL NOT NULL CHECK (montant_gasoil >= 0),

        CHECK (date_heure_debut < date_heure_fin),

        FOREIGN KEY (id_affectation) REFERENCES affectation(id_affectation),
        FOREIGN KEY (id_parcelle) REFERENCES parcelle(id_parcelle)
    )
");

$pdo->exec("
    CREATE TABLE panne (
        id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
        date_debut TEXT NOT NULL,
        date_fin TEXT,
        id_tracteur INTEGER NOT NULL,

        CHECK (date_fin IS NULL OR date_fin > date_debut),

        FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
    )
");

$pdo->exec("
    CREATE TABLE parametre_salaire (
        id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
        date_debut TEXT NOT NULL UNIQUE,
        taux_bas REAL NOT NULL,
        taux_haut REAL NOT NULL,

        CHECK (taux_bas >= 0 AND taux_bas <= 100),
        CHECK (taux_haut >= 0 AND taux_haut <= 100)
    )
");

$pdo->exec("
    CREATE TABLE salaire (
        id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
        recette_journaliere REAL NOT NULL,
        recette_minimum_appliquee REAL NOT NULL,
        taux_applique REAL NOT NULL,
        montant_salaire REAL NOT NULL,
        date_calcul TEXT NOT NULL,
        id_affectation INTEGER NOT NULL UNIQUE,
        id_parametre INTEGER NOT NULL,

        FOREIGN KEY (id_affectation) REFERENCES affectation(id_affectation),
        FOREIGN KEY (id_parametre) REFERENCES parametre_salaire(id_parametre)
    )
");

$tracteurs = [
    [1, 'T001', 200000],
    [2, 'T002', 180000],
    [3, 'T003', 220000]
];

$req = $pdo->prepare("
    INSERT INTO tracteur
    (id_tracteur, numero,recette_minimum)
    VALUES (?, ?, ?)
");

foreach ($tracteurs as $t) {
    $req->execute($t);
}

$chauffeurs = [
    [1, 'Rakoto', 'Jean'],
    [2, 'Rabe', 'Paul'],
    [3, 'Randria', 'Koto']
];

$req = $pdo->prepare("
    INSERT INTO chauffeur
    (id_chauffeur, nom, prenom)
    VALUES (?, ?, ?)
");

foreach ($chauffeurs as $c) {
    $req->execute($c);
}

$parcelles = [
    ['Parcelle Antanety', 2.5],
    ['Parcelle Vinaninkarena', 3.0],
    ['Parcelle Ambohimena', 1.8],
    ['Parcelle Soanindrariny', 4.2],
    ['Parcelle Andranomanelatra', 2.0]
];

$req = $pdo->prepare('INSERT INTO parcelle (nom, superficie) VALUES (?, ?)');

foreach ($parcelles as $parcelle) {
    $req->execute($parcelle);
}

$affectations = [
    [1, '2026-12-01', 1, 1],
    [2, '2026-12-01', 2, 2],
    [3, '2026-12-01', 3, 3],

    [4, '2026-12-02', 2, 1],
    [5, '2026-12-02', 1, 2],
    [6, '2026-12-02', 3, 3],

    [7, '2026-12-03', 1, 1],
    [8, '2026-12-03', 3, 2],
    [9, '2026-12-03', 2, 3]
];

$req = $pdo->prepare("
    INSERT INTO affectation
    (id_affectation, date_jour, id_tracteur, id_chauffeur)
    VALUES (?, ?, ?, ?)
");

foreach ($affectations as $a) {
    $req->execute($a);
}

$interventions = [
    [1, 1, 1, '2026-12-01 07:00', '2026-12-01 10:00', 150000, 30000],
    [2, 1, 2, '2026-12-01 10:30', '2026-12-01 13:00', 100000, 25000],

    [3, 2, 3, '2026-12-01 08:00', '2026-12-01 11:00', 120000, 28000],

    [4, 3, 4, '2026-12-01 07:30', '2026-12-01 12:00', 250000, 50000],

    [5, 4, 5, '2026-12-02 07:00', '2026-12-02 10:00', 230000, 45000],
    [6, 4, 1, '2026-12-02 10:30', '2026-12-02 13:00', 90000, 20000],

    [7, 5, 2, '2026-12-02 08:00', '2026-12-02 12:00', 210000, 40000],

    [8, 6, 3, '2026-12-02 07:00', '2026-12-02 11:00', 180000, 35000],

    [9, 7, 4, '2026-12-03 07:00', '2026-12-03 10:30', 260000, 48000],
    [10, 7, 5, '2026-12-03 11:00', '2026-12-03 13:00', 80000, 18000],

    [11, 8, 1, '2026-12-03 08:00', '2026-12-03 12:00', 240000, 42000],

    [12, 9, 2, '2026-12-03 07:30', '2026-12-03 11:30', 190000, 38000]
];

$req = $pdo->prepare("
    INSERT INTO intervention
    (id_intervention, id_affectation, id_parcelle,
     date_heure_debut, date_heure_fin, recette, montant_gasoil)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

foreach ($interventions as $i) {
    $req->execute($i);
}

$pannes = [
    [1, '2026-12-04 08:00', '2026-12-05 17:00', 1],
    [2, '2026-12-02 14:00', '2026-12-02 18:00', 3]
];

$req = $pdo->prepare("
    INSERT INTO panne
    (id_panne, date_debut, date_fin, id_tracteur)
    VALUES (?, ?, ?, ?)
");

foreach ($pannes as $p) {
    $req->execute($p);
}

$parametres = [
    [1, '2026-12-01', 6, 20],
    [2, '2026-12-03', 8, 25]
];

$req = $pdo->prepare("
    INSERT INTO parametre_salaire
    (id_parametre, date_debut, taux_bas, taux_haut)
    VALUES (?, ?, ?, ?)
");

foreach ($parametres as $p) {
    $req->execute($p);
}

$salaires = [
    [1, 250000, 200000, 20, 50000, '2026-12-01', 1, 1],
    [2, 120000, 180000, 6, 7200, '2026-12-01', 2, 1],
    [3, 250000, 220000, 20, 50000, '2026-12-01', 3, 1],

    [4, 320000, 180000, 20, 64000, '2026-12-02', 4, 1],
    [5, 210000, 200000, 20, 42000, '2026-12-02', 5, 1],
    [6, 180000, 220000, 6, 10800, '2026-12-02', 6, 1],

    [7, 340000, 200000, 25, 85000, '2026-12-03', 7, 2],
    [8, 240000, 220000, 25, 60000, '2026-12-03', 8, 2],
    [9, 190000, 180000, 25, 47500, '2026-12-03', 9, 2]
];

$req = $pdo->prepare("
    INSERT INTO salaire
    (id_salaire, recette_journaliere, recette_minimum_appliquee,
     taux_applique, montant_salaire, date_calcul,
     id_affectation, id_parametre)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($salaires as $s) {
    $req->execute($s);
}

echo "Base de données créée avec succès !";

?>
