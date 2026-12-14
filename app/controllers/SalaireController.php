<?php
class SalaireController extends BaseController
{
    public function jour(): void
    {
        $this->table('Salaire journalier des livreurs', [
            'jour' => 'Jour', 'livreur' => 'Livreur', 'moto' => 'Moto', 'versement' => 'Versement',
            'versement_minimum' => 'Versement minimum', 'pct' => '% appliqué', 'salaire' => 'Salaire (Ar)',
        ], SalaireModel::journalier());
    }

    public function parametres(array $errors = []): void
    {
        $f = $this->flash();
        $this->page('parametres', 'Paramètres du salaire', [
            'configs' => SalaireModel::configs(), 'motos' => RefModel::motos(), 'errors' => $errors, 'ok' => $f['ok'],
        ]);
    }

    public function savePourcentages(): void
    {
        $d = Flight::request()->data;
        $errors = SalaireModel::saveConfig((string)$d['date_effet'], $d['pct_haut'], $d['pct_bas']);
        if ($errors) { $this->parametres($errors); return; }
        Flight::redirect('/parametres?ok=1');
    }

    public function saveVersementMin(): void
    {
        $d = Flight::request()->data;
        $errors = SalaireModel::saveVersementMin((int)$d['moto_id'], $d['montant']);
        if ($errors) { $this->parametres($errors); return; }
        Flight::redirect('/parametres?ok=1');
    }
}
