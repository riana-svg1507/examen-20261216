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
