<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReservationController;

// Accueil
Route::get('/', [HotelController::class, 'accueil'])->name('accueil');
Route::get('/accueil', [HotelController::class, 'accueil']);

// User Story 1 : liste des hôtels
Route::get('/hotels', [HotelController::class, 'listerHotels'])->name('hotels');

// User Story 2 : recherche / sélection d'un hôtel
Route::get('/rechercher', [HotelController::class, 'rechercherHotel'])->name('rechercher');

// User Story 3 : création compte client
Route::get('/client', [ClientController::class, 'clientSaisir'])->name('client');
Route::post('/client', [ClientController::class, 'clientCreer']);

// User Story 4 : connexion et déconnexion
Route::get('/connexion', [ClientController::class, 'connexionSaisir'])->name('connexion');
Route::post('/connexion', [ClientController::class, 'connexionValider']);
Route::get('/deconnexion', [ClientController::class, 'deconnexion'])->name('deconnexion');

// User Story 5 : effectuer une réservation
Route::get('/reservation', [ReservationController::class, 'reservationSaisir'])->name('reservation');
Route::post('/reservation', [ReservationController::class, 'reservationCreer'])->name('reservation.creer');

// User Story 6 : visualiser ses réservations
Route::get('/reservations', [ReservationController::class, 'listerReservations'])->name('reservations');
