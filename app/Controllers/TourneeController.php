<?php
namespace App\Controllers;

use App\Models\TourneeModel;
use Flight;
use PDOException;

class TourneeController
{
    private function model(): TourneeModel { return new TourneeModel(Flight::db()); }

    public function index(): void
    {
        Flight::render('tournees', [
            'lignes' => $this->model()->findAll(),
            'ok'     => !empty(Flight::request()->query->ok),
        ]);
    }

    public function form(array $extra = []): void
    {
        Flight::render('tournee_form', $extra + $this->model()->references() + ['error' => null, 'old' => []]);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        // <input type="datetime-local"> envoie "2026-12-01T08:00" -> "2026-12-01 08:00"
        $debut = str_replace('T', ' ', (string) $d->date_debut);
        $fin   = str_replace('T', ' ', (string) $d->date_fin);
        $old   = [
            'moto' => (int) $d->moto_id, 'livreur' => (int) $d->livreur_id,
            'depot' => (int) $d->depot_id, 'zone' => (int) $d->zone_id,
            'debut' => $debut, 'fin' => $fin,
            'recette' => $d->recette, 'carburant' => $d->carburant,
        ];

        $error = null;
        if ($debut === '' || $fin === '') {
            $error = 'Les dates de début et de fin sont obligatoires.';
        } elseif ($fin < $debut) {
            $error = 'La fin de la tournée doit être après son début.';
        } elseif ((float) $d->recette < 0 || (float) $d->carburant < 0) {
            $error = 'Recette et carburant doivent être positifs.';
        }

        if (!$error) {
            try {
                $this->model()->create([
                    'moto' => $old['moto'], 'livreur' => $old['livreur'],
                    'depot' => $old['depot'], 'zone' => $old['zone'],
                    'debut' => $debut, 'fin' => $fin,
                    'recette' => (float) $d->recette, 'carburant' => (float) $d->carburant,
                ]);
                Flight::redirect('/tournees?ok=1');
                return;
            } catch (PDOException $e) {
                $error = "Enregistrement impossible : aucune distance n'est définie pour ce dépôt et cette zone.";
            }
        }
        $this->form(['error' => $error, 'old' => $old]);
    }
}
