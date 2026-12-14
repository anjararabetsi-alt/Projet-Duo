<?php
class RefModel
{
    public static function motos(): array    { return Db::all("SELECT * FROM moto ORDER BY immatriculation"); }
    public static function livreurs(): array { return Db::all("SELECT * FROM livreur ORDER BY nom"); }
    public static function trajets(): array
    {
        return Db::all("SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
                        FROM trajet tr JOIN depot d ON d.id = tr.depot_id JOIN zone z ON z.id = tr.zone_id
                        ORDER BY d.nom, z.nom");
    }
}
