SELECT t.numero, c.nom, a.date_jour, p.nom, s.recette_journaliere, i.montant_gasoil FROM tracteur t 
JOIN affectation a ON a.id_tracteur=t.id_tracteur 
JOIN intervention i ON i.id_affectation=a.id_affectation 
JOIN chauffeur c ON c.id_chauffeur=a.id_chauffeur
JOIN parcelle p ON p.id_parcelle=i.id_parcelle
JOIN salaire s ON s.id_affectation=a.id_affectation; 