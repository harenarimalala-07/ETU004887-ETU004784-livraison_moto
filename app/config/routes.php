<?php
use App\Controllers\RapportController;
use App\Controllers\TourneeController;
use App\Controllers\PanneController;
use App\Controllers\ParametreController;

Flight::route('GET /', [RapportController::class, 'accueil']);

// Saisie des tournées
Flight::route('GET /tournees',          [TourneeController::class, 'index']);
Flight::route('GET /tournees/nouveau',  [TourneeController::class, 'form']);
Flight::route('POST /tournees',         [TourneeController::class, 'store']);

// Affichages demandés
Flight::route('GET /jours',         [RapportController::class, 'parJour']);
Flight::route('GET /benefices',     [RapportController::class, 'benefices']);
Flight::route('GET /disponibles',   [RapportController::class, 'disponibles']);
Flight::route('GET /taux-pannes',   [RapportController::class, 'tauxPannes']);
Flight::route('GET /salaires',      [RapportController::class, 'salaires']);

// Pannes
Flight::route('GET /pannes',   [PanneController::class, 'index']);
Flight::route('POST /pannes',  [PanneController::class, 'store']);

// Paramètres de salaire
Flight::route('GET /parametres',           [ParametreController::class, 'index']);
Flight::route('POST /parametres/taux',     [ParametreController::class, 'storeTaux']);
Flight::route('POST /parametres/minimum',  [ParametreController::class, 'storeMinimum']);
