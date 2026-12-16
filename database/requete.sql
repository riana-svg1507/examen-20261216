SELECT t.id_tracteur, t.numero, SUM(i.recette) AS total_recette, SUM(i.montant_gasoil) AS total_gasoil, SUM(i.recette - i.montant_gasoil) AS benefice_total
FROM tracteur t
JOIN affectation a ON t.id_tracteur = a.id_tracteur
JOIN intervention i ON a.id_affectation = i.id_affectation
GROUP BY t.id_tracteur, t.numero;

SELECT
    a.date_jour,
    SUM(i.recette - i.montant_gasoil) AS benefice_total
FROM affectation a                                     
JOIN intervention i ON a.id_affectation = i.id_affectation
GROUP BY a.date_jour
ORDER BY a.date_jour;

SELECT
    t.id_tracteur,
    t.numero
FROM tracteur t
WHERE t.id_tracteur NOT IN (
    SELECT p.id_tracteur
    FROM panne p
    WHERE date(p.date_debut) < '2026-12-05'
    AND (
        p.date_fin IS NULL
        OR date(p.date_fin) >= '2026-12-05'
    )
);

SELECT
    c.id_chauffeur,
    c.nom,
    c.prenom,
    a.date_jour,
    s.recette_journaliere,
    s.recette_minimum_appliquee,
    s.taux_applique,
    s.montant_salaire
FROM salaire s
JOIN affectation a ON s.id_affectation = a.id_affectation
JOIN chauffeur c ON a.id_chauffeur = c.id_chauffeur
ORDER BY a.date_jour, c.nom;
