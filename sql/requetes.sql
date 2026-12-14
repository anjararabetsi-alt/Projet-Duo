USE projet_duo;

SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto, l.nom AS livreur,
       SUM(tr.distance_km * 2) AS km, SUM(t.recette) AS recette, SUM(t.carburant) AS carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

SELECT m.immatriculation AS moto, SUM(t.recette - t.carburant) AS benefice
FROM moto m LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation;

SELECT DATE(date_debut) AS jour, SUM(recette - carburant) AS benefice
FROM tournee GROUP BY DATE(date_debut) ORDER BY jour;

SELECT x.* FROM (
  SELECT t.id, DATE(t.date_debut) AS jour, m.immatriculation AS moto, (t.recette - t.carburant) AS benefice,
         RANK() OVER (PARTITION BY DATE(t.date_debut) ORDER BY (t.recette - t.carburant) DESC) AS rang
  FROM tournee t JOIN moto m ON m.id = t.moto_id
) x WHERE x.rang = 1 ORDER BY x.jour;

SET @date = '2026-12-01';
SELECT m.* FROM moto m
WHERE NOT EXISTS (SELECT 1 FROM panne p WHERE p.moto_id = m.id AND @date BETWEEN p.date_debut AND p.date_fin);

SET @mois = '2026-12-01'; 
SELECT m.immatriculation AS moto,
       COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(p.date_fin, LAST_DAY(@mois)), GREATEST(p.date_debut, @mois)) + 1)), 0) AS jours_panne,
       ROUND(COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(p.date_fin, LAST_DAY(@mois)), GREATEST(p.date_debut, @mois)) + 1)), 0) * 100 / 25, 2) AS taux_pct
FROM moto m LEFT JOIN panne p ON p.moto_id = m.id
GROUP BY m.id, m.immatriculation;

SELECT s.*, ROUND(s.versement * s.pct / 100, 2) AS salaire FROM (
  SELECT v.jour, l.nom AS livreur, m.immatriculation AS moto, v.versement, m.versement_minimum,
         CASE WHEN v.versement >= m.versement_minimum THEN c.pct_haut ELSE c.pct_bas END AS pct
  FROM (SELECT DATE(date_debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
        FROM tournee GROUP BY DATE(date_debut), moto_id, livreur_id) v
  JOIN livreur l ON l.id = v.livreur_id
  JOIN moto m ON m.id = v.moto_id
  JOIN config_salaire c ON c.date_effet = (SELECT MAX(date_effet) FROM config_salaire WHERE date_effet <= v.jour)
) s ORDER BY s.jour, s.livreur;

