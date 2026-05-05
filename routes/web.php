<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

// Page d'accueil (qui affichera ton calendrier plus tard)
Route::get('/', function () {
    return view('welcome'); // C'est la vue par défaut de Laravel, on la modifiera ensuite
})->name('accueil');

// L'URL de traitement du formulaire de réservation (sécurisée en POST)
Route::post('/reserver', [ReservationController::class, 'store'])->name('reservation.store');