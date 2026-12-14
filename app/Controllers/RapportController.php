<?php
namespace App\Controllers;

use App\Models\RapportModel;
use Flight;

class RapportController
{
    private function model(): RapportModel { return new RapportModel(Flight::db()); }

    public function accueil(): void
    {
        Flight::render('accueil');
    }

    public function parJour(): void
    {
        Flight::render('jours', ['lignes' => $this->model()->parJour()]);
    }

    public function benefices(): void
    {
        $m = $this->model();
        Flight::render('benefices', [
            'parMoto'   => $m->beneficeParMoto(),
            'parJour'   => $m->beneficeParJour(),
            'rentables' => $m->tourneesRentables(),
        ]);
    }

    public function disponibles(): void
    {
        $date = (string) (Flight::request()->query->date ?: date('Y-m-d'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $date = date('Y-m-d'); }
        Flight::render('disponibles', ['date' => $date, 'motos' => $this->model()->motosDisponibles($date)]);
    }

    public function tauxPannes(): void
    {
        Flight::render('taux_pannes', ['lignes' => $this->model()->tauxPannes()]);
    }

    public function salaires(): void
    {
        Flight::render('salaires', ['lignes' => $this->model()->salaires()]);
    }
}
