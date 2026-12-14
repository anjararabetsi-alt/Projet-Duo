<?php
class PanneModel
{
    public static function create(int $moto, string $debut, string $fin): array
    {
        if (!$moto || !strtotime($debut) || !strtotime($fin)) return ["Champs invalides."];
        if (strtotime($fin) < strtotime($debut)) return ["La date de fin doit être postérieure ou égale au début."];
        Db::run("INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (:m, :d, :f)",
                [':m' => $moto, ':d' => $debut, ':f' => $fin]);
        return [];
    }

    public static function disponibles(string $date): array
    {
        return Db::all("SELECT m.immatriculation AS moto, m.versement_minimum
                        FROM moto m
                        WHERE NOT EXISTS (SELECT 1 FROM panne p
                                          WHERE p.moto_id = m.id AND :d BETWEEN p.date_debut AND p.date_fin)
                        ORDER BY m.immatriculation", [':d' => $date]);
    }

    public static function taux(string $mois): array
    {
        $debut = $mois . '-01';
        return Db::all("SELECT m.immatriculation AS moto,
                               COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(p.date_fin, LAST_DAY(:d)), GREATEST(p.date_debut, :d)) + 1)), 0) AS jours_panne,
                               ROUND(COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(p.date_fin, LAST_DAY(:d)), GREATEST(p.date_debut, :d)) + 1)), 0) * 100 / 25, 2) AS taux_pct
                        FROM moto m LEFT JOIN panne p ON p.moto_id = m.id
                        GROUP BY m.id, m.immatriculation ORDER BY m.immatriculation", [':d' => $debut]);
    }
}
