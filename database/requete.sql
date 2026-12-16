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
        OR date(p.date_fin) >= '2026-12-04'
    )
);
