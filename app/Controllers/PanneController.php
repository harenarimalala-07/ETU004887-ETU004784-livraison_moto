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

        $motoId = (int) $d->moto_id;
        $dateValide = static function (string $date): bool {
            $objet = \DateTime::createFromFormat('!Y-m-d', $date);
            return $objet !== false && $objet->format('Y-m-d') === $date;
        };

        if ($motoId <= 0 || !$dateValide($debut)) {
            $this->index('Choisissez une moto et une date de début valide.');
            return;
        }
        if ($fin !== null && (!$dateValide($fin) || $fin < $debut)) {
            $this->index('La date de fin doit être valide et postérieure ou égale au début.');
            return;
        }
        $this->model()->create($motoId, $debut, $fin);
        Flight::redirect('/pannes?ok=1');
    }
}
