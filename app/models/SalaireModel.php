<?php
class SalaireModel
{
    public static function journalier(): array
    {
        return Db::all("SELECT s.*, ROUND(s.versement * s.pct / 100, 2) AS salaire FROM (
                          SELECT v.jour, l.nom AS livreur, m.immatriculation AS moto, v.versement,
                                 m.versement_minimum,
                                 CASE WHEN v.versement >= m.versement_minimum THEN c.pct_haut ELSE c.pct_bas END AS pct
                          FROM (SELECT DATE(date_debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
                                FROM tournee GROUP BY DATE(date_debut), moto_id, livreur_id) v
                          JOIN livreur l ON l.id = v.livreur_id
                          JOIN moto m ON m.id = v.moto_id
                          JOIN config_salaire c ON c.date_effet = (SELECT MAX(date_effet) FROM config_salaire WHERE date_effet <= v.jour)
                        ) s ORDER BY s.jour, s.livreur");
    }

    public static function configs(): array
    {
        return Db::all("SELECT date_effet, pct_haut, pct_bas FROM config_salaire ORDER BY date_effet DESC");
    }

    public static function saveConfig(string $date, $haut, $bas): array
    {
        if (!strtotime($date) || !is_numeric($haut) || !is_numeric($bas) || $haut < 0 || $bas < 0 || $haut > 100 || $bas > 100)
            return ["Valeurs invalides (pourcentages entre 0 et 100)."];
        Db::run("INSERT INTO config_salaire (date_effet, pct_haut, pct_bas) VALUES (:d, :h, :b)
                 ON DUPLICATE KEY UPDATE pct_haut = VALUES(pct_haut), pct_bas = VALUES(pct_bas)",
                [':d' => $date, ':h' => $haut, ':b' => $bas]);
        return [];
    }

    public static function saveVersementMin(int $moto, $montant): array
    {
        if (!$moto || !is_numeric($montant) || $montant < 0) return ["Valeurs invalides."];
        Db::run("UPDATE moto SET versement_minimum = :v WHERE id = :m", [':v' => $montant, ':m' => $moto]);
        return [];
    }
}
