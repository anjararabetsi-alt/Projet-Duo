<?php
class TourneeModel
{
    public static function listeJour(): array
    {
        return Db::all("SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto, l.nom AS livreur,
                               SUM(tr.distance_km * 2) AS km, SUM(t.recette) AS recette, SUM(t.carburant) AS carburant
                        FROM tournee t
                        JOIN moto m ON m.id = t.moto_id
                        JOIN livreur l ON l.id = t.livreur_id
                        JOIN trajet tr ON tr.id = t.trajet_id
                        GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom
                        ORDER BY jour, moto");
    }

    public static function beneficeMoto(): array
    {
        return Db::all("SELECT m.immatriculation AS moto, SUM(t.recette) AS recette, SUM(t.carburant) AS carburant,
                               SUM(t.recette - t.carburant) AS benefice
                        FROM moto m LEFT JOIN tournee t ON t.moto_id = m.id
                        GROUP BY m.id, m.immatriculation ORDER BY benefice DESC");
    }

    public static function beneficeJour(): array
    {
        return Db::all("SELECT DATE(date_debut) AS jour, SUM(recette) AS recette, SUM(carburant) AS carburant,
                               SUM(recette - carburant) AS benefice
                        FROM tournee GROUP BY DATE(date_debut) ORDER BY jour");
    }

    public static function rentables(): array
    {
        return Db::all("SELECT x.* FROM (
                          SELECT t.id, DATE(t.date_debut) AS jour, m.immatriculation AS moto, l.nom AS livreur,
                                 d.nom AS depot, z.nom AS zone, (t.recette - t.carburant) AS benefice,
                                 RANK() OVER (PARTITION BY DATE(t.date_debut) ORDER BY (t.recette - t.carburant) DESC) AS rang
                          FROM tournee t
                          JOIN moto m ON m.id = t.moto_id
                          JOIN livreur l ON l.id = t.livreur_id
                          JOIN trajet tr ON tr.id = t.trajet_id
                          JOIN depot d ON d.id = tr.depot_id
                          JOIN zone z ON z.id = tr.zone_id
                        ) x WHERE x.rang = 1 ORDER BY x.jour");
    }

    public static function create(array $d): array
    {
        $e = [];
        $debut = str_replace('T', ' ', trim($d['date_debut'] ?? ''));
        $fin   = str_replace('T', ' ', trim($d['date_fin'] ?? ''));
        $moto = (int)($d['moto_id'] ?? 0);
        $liv  = (int)($d['livreur_id'] ?? 0);
        $traj = (int)($d['trajet_id'] ?? 0);
        $rec  = $d['recette'] ?? '';
        $carb = $d['carburant'] ?? '';

        if (!$moto || !$liv || !$traj) $e[] = "Moto, livreur et trajet sont obligatoires.";
        if (!strtotime($debut) || !strtotime($fin)) $e[] = "Dates de début et de fin invalides.";
        if (!is_numeric($rec) || $rec < 0 || !is_numeric($carb) || $carb < 0) $e[] = "Recette et carburant doivent être des nombres positifs.";
        if ($e) return $e;

        if (strtotime($fin) <= strtotime($debut)) return ["La fin doit être postérieure au début."];

        $n = Db::value("SELECT COUNT(*) FROM tournee WHERE livreur_id = :l AND date_debut < :f AND date_fin > :d",
                       [':l' => $liv, ':f' => $fin, ':d' => $debut]);
        if ($n > 0) $e[] = "Ce livreur a déjà une tournée qui chevauche cette période.";

        $n = Db::value("SELECT COUNT(*) FROM tournee WHERE moto_id = :m AND date_debut < :f AND date_fin > :d",
                       [':m' => $moto, ':f' => $fin, ':d' => $debut]);
        if ($n > 0) $e[] = "Cette moto a déjà une tournée qui chevauche cette période.";

        $n = Db::value("SELECT COUNT(*) FROM panne WHERE moto_id = :m AND DATE(:d) <= date_fin AND DATE(:f) >= date_debut",
                       [':m' => $moto, ':d' => $debut, ':f' => $fin]);
        if ($n > 0) $e[] = "Cette moto est en panne à cette date.";

        if ($e) return $e;

        Db::run("INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_debut, date_fin, recette, carburant)
                 VALUES (:m, :l, :t, :d, :f, :r, :c)",
                [':m' => $moto, ':l' => $liv, ':t' => $traj, ':d' => $debut, ':f' => $fin, ':r' => $rec, ':c' => $carb]);
        return [];
    }
}
