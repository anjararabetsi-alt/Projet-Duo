<?php
class PanneController extends BaseController
{
    public function form(array $errors = []): void
    {
        $f = $this->flash();
        $this->page('panne_form', 'Saisir une panne', ['motos' => RefModel::motos(), 'errors' => $errors, 'ok' => $f['ok']]);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        $errors = PanneModel::create((int)$d['moto_id'], (string)$d['date_debut'], (string)$d['date_fin']);
        if ($errors) { $this->form($errors); return; }
        Flight::redirect('/pannes/nouvelle?ok=1');
    }

    public function disponibles(): void
    {
        $date = Flight::request()->query['date'] ?: date('Y-m-d');
        $filter = '<form method="get">Date : <input type="date" name="date" value="' . htmlspecialchars($date) . '"> <button>Afficher</button></form>';
        $this->table("Motos disponibles le $date", [
            'moto' => 'Moto', 'versement_minimum' => 'Versement minimum',
        ], PanneModel::disponibles($date), $filter);
    }

    public function taux(): void
    {
        $mois = Flight::request()->query['mois'] ?: date('Y-m');
        $filter = '<form method="get">Mois : <input type="month" name="mois" value="' . htmlspecialchars($mois) . '"> <button>Afficher</button></form>';
        $this->table("Taux de pannes en $mois (base : 25 jours de travail)", [
            'moto' => 'Moto', 'jours_panne' => 'Jours de panne', 'taux_pct' => 'Taux de panne (%)',
        ], PanneModel::taux($mois), $filter);
    }
}
