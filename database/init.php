<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Activer les cles etrangeres
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec('DROP TABLE IF EXISTS salaire');
$pdo->exec('DROP TABLE IF EXISTS tournee');
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('DROP TABLE IF EXISTS affectation');
$pdo->exec('DROP TABLE IF EXISTS parametre_salaire');
$pdo->exec('DROP TABLE IF EXISTS zone');
$pdo->exec('DROP TABLE IF EXISTS moto');
$pdo->exec('DROP TABLE IF EXISTS livreur');
$pdo->exec('DROP TABLE IF EXISTS depot');

$pdo->exec('
CREATE TABLE depot (
    id_depot INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_depot TEXT NOT NULL,
    adresse TEXT
)');

$pdo->exec('
CREATE TABLE zone (
    id_zone INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_zone TEXT NOT NULL,
    distance_aller_km REAL NOT NULL CHECK(distance_aller_km > 0),
    id_depot INTEGER NOT NULL,

    FOREIGN KEY (id_depot) REFERENCES depot(id_depot),

    UNIQUE(nom_zone, id_depot)
)');

$pdo->exec('
CREATE TABLE moto (
    id_moto INTEGER PRIMARY KEY AUTOINCREMENT,
    modele TEXT
)');

$pdo->exec('
CREATE TABLE livreur (
    id_livreur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT UNIQUE
)');

$pdo->exec('
CREATE TABLE affectation (
    id_affectation INTEGER PRIMARY KEY AUTOINCREMENT,
    date_affectation TEXT NOT NULL,
    id_livreur INTEGER NOT NULL,
    id_moto INTEGER NOT NULL,

    FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    FOREIGN KEY (id_moto) REFERENCES moto(id_moto),

    UNIQUE(date_affectation, id_livreur),
    UNIQUE(date_affectation, id_moto)
)');

$pdo->exec('
CREATE TABLE tournee (
    id_tournee INTEGER PRIMARY KEY AUTOINCREMENT,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette INTEGER NOT NULL DEFAULT 0 CHECK(recette >= 0),
    carburant INTEGER NOT NULL DEFAULT 0 CHECK(carburant >= 0),
    distance_km REAL NOT NULL CHECK(distance_km > 0),

    id_affectation INTEGER NOT NULL,
    id_zone INTEGER NOT NULL,

    FOREIGN KEY (id_affectation)
        REFERENCES affectation(id_affectation),

    FOREIGN KEY (id_zone)
        REFERENCES zone(id_zone),

    CHECK(date_heure_fin >= date_heure_debut)
)');

$pdo->exec('
CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    motif TEXT,
    id_moto INTEGER NOT NULL,

    FOREIGN KEY (id_moto) REFERENCES moto(id_moto),

    CHECK(date_fin IS NULL OR date_fin >= date_debut)
)');

$pdo->exec('
CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT NOT NULL UNIQUE,
    taux_bas REAL NOT NULL CHECK(taux_bas >= 0 AND taux_bas <= 100),
    taux_haut REAL NOT NULL CHECK(taux_haut >= 0 AND taux_haut <= 100),
    versement_minimum INTEGER NOT NULL CHECK(versement_minimum >= 0),

    CHECK(taux_bas <= taux_haut)
)');

$pdo->exec('
CREATE TABLE salaire (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    date_salaire TEXT NOT NULL,
    montant_versement INTEGER NOT NULL CHECK(montant_versement >= 0),
    taux_applique REAL NOT NULL CHECK(taux_applique >= 0 AND taux_applique <= 100),
    minimum_applique INTEGER NOT NULL CHECK(minimum_applique >= 0),
    montant_salaire INTEGER NOT NULL CHECK(montant_salaire >= 0),

    id_affectation INTEGER NOT NULL UNIQUE,
    id_parametre INTEGER NOT NULL,

    FOREIGN KEY (id_affectation)
        REFERENCES affectation(id_affectation),

    FOREIGN KEY (id_parametre)
        REFERENCES parametre_salaire(id_parametre)
)');

$st = $pdo->prepare('
INSERT INTO depot (nom_depot, adresse)
VALUES (?, ?)
');

foreach ([
    ['Depot Analakely', 'Analakely, Antananarivo'],
    ['Depot Ivandry', 'Ivandry, Antananarivo']
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO zone (nom_zone, distance_aller_km, id_depot)
VALUES (?, ?, ?)
');

foreach ([
    ['Analakely', 5, 1],
    ['Ivandry', 8, 1],
    ['Ambohijatovo', 3, 1],
    ['Ankorondrano', 4, 2],
    ['Analakely', 9, 2]
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO moto (modele)
VALUES (?)
');

foreach ([
    ['Crypton'],
    ['Honda Wave'],
    ['Suzuki Smash']
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO livreur (nom, prenom, telephone)
VALUES (?, ?, ?)
');

foreach ([
    ['Rakoto', 'Jean', '0340000001'],
    ['Rabe', 'Paul', '0340000002'],
    ['Randria', 'Marie', '0340000003']
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO affectation (date_affectation, id_livreur, id_moto)
VALUES (?, ?, ?)
');

foreach ([
    ['2026-12-01', 1, 1],
    ['2026-12-01', 2, 2],
    ['2026-12-02', 1, 3],
    ['2026-12-02', 3, 2],
    ['2026-12-03', 1, 1],
    ['2026-12-03', 2, 3]
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO tournee (
    date_heure_debut,
    date_heure_fin,
    recette,
    carburant,
    distance_km,
    id_affectation,
    id_zone
)
VALUES (?, ?, ?, ?, ?, ?, ?)
');

foreach ([
    ['2026-12-01 08:00:00', '2026-12-01 09:00:00', 30000, 5000, 10, 1, 1],
    ['2026-12-01 10:00:00', '2026-12-01 11:00:00', 25000, 4000, 16, 1, 2],
    ['2026-12-01 08:30:00', '2026-12-01 09:30:00', 20000, 3500, 6, 2, 3],
    ['2026-12-02 08:00:00', '2026-12-02 09:00:00', 40000, 6000, 8, 3, 1],
    ['2026-12-02 10:00:00', '2026-12-02 11:00:00', 35000, 5000, 18, 3, 5],
    ['2026-12-02 08:00:00', '2026-12-02 09:00:00', 15000, 3000, 8, 4, 4],
    ['2026-12-03 08:00:00', '2026-12-03 09:00:00', 45000, 7000, 10, 5, 1],
    ['2026-12-03 08:30:00', '2026-12-03 09:30:00', 30000, 5000, 6, 6, 3]
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO panne (date_debut, date_fin, motif, id_moto)
VALUES (?, ?, ?, ?)
');

foreach ([
    ['2026-12-05', '2026-12-07', 'Probleme de moteur', 2],
    ['2026-12-10', null, 'Panne mecanique', 3]
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
INSERT INTO parametre_salaire (
    date_debut, taux_bas, taux_haut, versement_minimum
)
VALUES (?, ?, ?, ?)
');

foreach ([
    ['2026-12-01', 8, 25, 50000],
    ['2026-12-15', 10, 30, 60000]
] as $row) {
    $st->execute($row);
}

// Calcul automatique des salaires à partir des tournées.

$affectations = $pdo->query('
    SELECT
        a.id_affectation,
        a.date_affectation,
        SUM(t.recette) AS total_recette
    FROM affectation a
    LEFT JOIN tournee t
        ON t.id_affectation = a.id_affectation
    GROUP BY a.id_affectation, a.date_affectation
')->fetchAll(PDO::FETCH_ASSOC);

$st = $pdo->prepare('
INSERT INTO salaire (
    date_salaire,
    montant_versement,
    taux_applique,
    minimum_applique,
    montant_salaire,
    id_affectation,
    id_parametre
)
VALUES (?, ?, ?, ?, ?, ?, ?)
');

foreach ($affectations as $a) {

    $date = $a['date_affectation'];
    $versement = (int) $a['total_recette'];

    // Recuperer les parametres applicables a cette date

    $param = $pdo->prepare('
        SELECT *
        FROM parametre_salaire
        WHERE date_debut <= ?
        ORDER BY date_debut DESC
        LIMIT 1
    ');

    $param->execute([$date]);
    $p = $param->fetch(PDO::FETCH_ASSOC);

    if (!$p) {
        continue;
    }

    // Choisir le taux applicable

    if ($versement >= $p['versement_minimum']) {
        $taux = $p['taux_haut'];
    } else {
        $taux = $p['taux_bas'];
    }

    // Calcul du salaire

    $montant = round($versement * $taux / 100);

    $st->execute([
        $date,
        $versement,
        $taux,
        $p['versement_minimum'],
        $montant,
        $a['id_affectation'],
        $p['id_parametre']
    ]);
}

// ==========================================
// 5. FIN
// ==========================================

echo "Base de donnees creee avec succes !\n";
echo "Fichier : database/app.sqlite\n";

?>
