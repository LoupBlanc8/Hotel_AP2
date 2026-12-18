<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Chambre;
use App\Models\Reservation;

class ReservationController extends Controller
{
    // User Story 5 : Afficher le formulaire de réservation et chercher les chambres
    public function reservationSaisir(Request $request)
    {
        // Seul un client connecté peut réserver
        if (!session()->has('client')) {
            return redirect()->route('connexion');
        }

        $lesHotels = Hotel::all();
        $chambresDispo = null;
        $idHotel = $request->cbohotel;
        $dateDebut = $request->datedebut;
        $dateFin = $request->datefin;

        // Si l'hôtel et les deux dates sont renseignés, on cherche les chambres libres
        if ($idHotel && $dateDebut && $dateFin) {
            // Requête imbriquée whereNotIn comme dans la fiche de cours
            $chambresDispo = Chambre::where('hotel_id', $idHotel)
                ->whereNotIn('id', function($query) use ($dateDebut, $dateFin) {
                    $query->select('chambre_id')
                        ->from('chambre_reservation')
                        ->join('reservations', 'reservations.id', '=', 'chambre_reservation.reservation_id')
                        ->where('reservations.datedebut', '<=', $dateFin)
                        ->where('reservations.datefin', '>=', $dateDebut);
                })->get();
        }

        return view('reservation', [
            'lesHotels' => $lesHotels,
            'chambresDispo' => $chambresDispo,
            'idHotel' => $idHotel,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin
        ]);
    }

    // User Story 5 : Enregistrer la réservation et les chambres sélectionnées
    public function reservationCreer(Request $request)
    {
        if (!session()->has('client')) {
            return redirect()->route('connexion');
        }

        // On vérifie que des chambres ont été cochées
        if (isset($request->chambres) && is_array($request->chambres) && count($request->chambres) > 0) {
            $laReservation = new Reservation();
            $laReservation->datedebut = $request->datedebut;
            $laReservation->datefin = $request->datefin;
            $laReservation->hotel_id = $request->hotel_id;
            $laReservation->client_id = session('client')->id;
            $laReservation->save();

            // On attache chaque chambre cochée à la réservation
            foreach ($request->chambres as $idChambre) {
                $laReservation->chambres()->attach($idChambre);
            }
        }

        return redirect()->route('accueil');
    }

    // User Story 6 : Visualiser toutes les réservations du client connecté
    public function listerReservations()
    {
        if (!session()->has('client')) {
            return redirect()->route('connexion');
        }

        $lesReservations = Reservation::where('client_id', session('client')->id)
            ->orderBy('datedebut', 'desc')
            ->get();

        return view('reservations', ['lesReservations' => $lesReservations]);
    }
}
