<?php
class TourneeController extends BaseController
{
    public function form(array $errors = [], array $old = []): void
    {
        $f = $this->flash();
        $this->page('tournee_form', 'Nouvelle tournée', [
            'motos' => RefModel::motos(), 'livreurs' => RefModel::livreurs(), 'trajets' => RefModel::trajets(),
            'errors' => $errors, 'old' => $old, 'ok' => $f['ok'],
        ]);
    }

    public function store(): void
    {
        $data = Flight::request()->data->getData();
        $errors = TourneeModel::create($data);
        if ($errors) { $this->form($errors, $data); return; }
        Flight::redirect('/tournees/nouvelle?ok=1');
    }

    public function listeJour(): void
    {
        $this->table('Liste par jour : motos et livreurs', [
            'jour' => 'Jour', 'moto' => 'Moto', 'livreur' => 'Livreur',
            'km' => 'Kilomètres effectués', 'recette' => 'Recette (Ar)', 'carburant' => 'Carburant (Ar)',
        ], TourneeModel::listeJour());
    }

    public function beneficeMoto(): void
    {
        $this->table('Bénéfice total par moto', [
            'moto' => 'Moto', 'recette' => 'Recette', 'carburant' => 'Carburant', 'benefice' => 'Bénéfice',
        ], TourneeModel::beneficeMoto());
    }

    public function beneficeJour(): void
    {
        $this->table('Bénéfice total par jour', [
            'jour' => 'Jour', 'recette' => 'Recette', 'carburant' => 'Carburant', 'benefice' => 'Bénéfice',
        ], TourneeModel::beneficeJour());
    }

    public function rentables(): void
    {
        $this->table('Tournées les plus rentables par jour', [
            'jour' => 'Jour', 'moto' => 'Moto', 'livreur' => 'Livreur', 'depot' => 'Dépôt',
            'zone' => 'Zone', 'benefice' => 'Bénéfice',
        ], TourneeModel::rentables());
    }
}
