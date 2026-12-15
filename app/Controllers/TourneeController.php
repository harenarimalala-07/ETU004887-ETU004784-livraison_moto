<?php
namespace App\Controllers;

use App\Models\TourneeModel;
use Flight;
use PDOException;
use DateTime;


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
        // datetime-local envoie par exemple : 2026-12-14T08:00
        $debutBrut = trim((string) $d->date_debut);
        $finBrut   = trim((string) $d->date_fin);
        $debut = str_replace('T', ' ', $debutBrut);
        $fin   = str_replace('T', ' ', $finBrut);

        $old = [
            'moto' => (int) $d->moto_id,
            'livreur' => (int) $d->livreur_id,
            'depot' => (int) $d->depot_id,
            'zone' => (int) $d->zone_id,
            'debut' => $debut,
            'fin' => $fin,
            'recette' => (string) $d->recette,
            'carburant' => (string) $d->carburant,
        ];

        $error = null;
        $formatValide = static function (string $value): bool {
            $date = DateTime::createFromFormat('!Y-m-d\\TH:i', $value);
            return $date !== false && $date->format('Y-m-d\\TH:i') === $value;
        };

        if ($old['moto'] <= 0 || $old['livreur'] <= 0 || $old['depot'] <= 0 || $old['zone'] <= 0) {
            $error = 'Veuillez choisir une moto, un livreur, un dépôt et une zone.';
        } elseif (!$formatValide($debutBrut) || !$formatValide($finBrut)) {
            $error = 'Les dates et heures de début et de fin doivent être valides.';
        } elseif ($fin <= $debut) {
            $error = 'La fin de la tournée doit être strictement postérieure au début.';
        } elseif (!is_numeric($old['recette']) || !is_numeric($old['carburant'])
            || (float) $old['recette'] < 0 || (float) $old['carburant'] < 0) {
            $error = 'La recette et le carburant doivent être des nombres positifs ou nuls.';
        }

        if (!$error) {
            try {
                if ($this->model()->hasOverlappingTourWithDifferentMoto(
                    $old['livreur'], $old['moto'], $debut, $fin
                )) {
                    $error = 'Ce livreur a déjà une tournée qui chevauche cette période avec une autre moto. Il ne peut pas changer de moto pendant une tournée.';
                } else {
                    $this->model()->create([
                        'moto' => $old['moto'], 'livreur' => $old['livreur'],
                        'depot' => $old['depot'], 'zone' => $old['zone'],
                        'debut' => $debut, 'fin' => $fin,
                        'recette' => (float) $old['recette'],
                        'carburant' => (float) $old['carburant'],
                    ]);
                    Flight::redirect('/tournees?ok=1');
                    return;
                }
            } catch (PDOException $e) {
                $error = "Enregistrement impossible : vérifiez les références et la distance définie pour ce dépôt et cette zone.";
            }
        }

        $this->form(['error' => $error, 'old' => $old]);
    }
}
