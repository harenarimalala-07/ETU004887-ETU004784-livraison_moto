<?php
namespace App\Controllers;

use App\Models\ParametreModel;
use Flight;

class ParametreController
{
    private function model(): ParametreModel { return new ParametreModel(Flight::db()); }

    public function index(?string $error = null): void
    {
        $m = $this->model();
        Flight::render('parametres', [
            'taux'     => $m->taux(),
            'minimums' => $m->minimums(),
            'motos'    => $m->motos(),
            'error'    => $error,
            'ok'       => !empty(Flight::request()->query->ok),
        ]);
    }

    /** Nouveau couple de taux (8 % / 25 %...) à partir d'une date : l'ancien est conservé. */
    public function storeTaux(): void
    {
        $d    = Flight::request()->data;
        $bas  = (float) $d->taux_bas;
        $haut = (float) $d->taux_haut;
        $date = (string) $d->date_debut_validite;

        if ($date === '' || $bas < 0 || $bas > 100 || $haut < 0 || $haut > 100) {
            $this->index('Taux entre 0 et 100 et date obligatoires.');
            return;
        }
        $this->model()->addTaux($bas, $haut, $date);
        Flight::redirect('/parametres?ok=1');
    }

    public function storeMinimum(): void
    {
        $d       = Flight::request()->data;
        $montant = (float) $d->montant;
        $date    = (string) $d->date_debut_validite;

        if ($date === '' || $montant < 0) {
            $this->index('Montant positif et date obligatoires.');
            return;
        }
        $this->model()->addMinimum((int) $d->moto_id, $montant, $date);
        Flight::redirect('/parametres?ok=1');
    }
}
