<?php
namespace App\Controllers;

use App\Models\PanneModel;
use Flight;

class PanneController
{
    private function model(): PanneModel { return new PanneModel(Flight::db()); }

    public function index(?string $error = null): void
    {
        $m = $this->model();
        Flight::render('pannes', [
            'lignes' => $m->findAll(),
            'motos'  => $m->motos(),
            'error'  => $error,
            'ok'     => !empty(Flight::request()->query->ok),
        ]);
    }

    public function store(): void
    {
        $d     = Flight::request()->data;
        $debut = (string) $d->date_debut;
        $fin   = (string) $d->date_fin;
        $fin   = $fin === '' ? null : $fin;           // vide = panne toujours en cours

        if ($debut === '') {
            $this->index('La date de début est obligatoire.');
            return;
        }
        if ($fin !== null && $fin < $debut) {
            $this->index('La date de fin doit être après la date de début.');
            return;
        }
        $this->model()->create((int) $d->moto_id, $debut, $fin);
        Flight::redirect('/pannes?ok=1');
    }
}
