<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelController extends Controller
{
    // Page d'accueil
    public function accueil()
    {
        return view('accueil');
    }

    // User Story 1 : liste de tous les hôtels
    public function listerHotels()
    {
        $lesHotels = Hotel::all();
        return view('hotels', ['lesHotels' => $lesHotels]);
    }

    // User Story 2 : sélection d'un hôtel dans une liste déroulante
    public function rechercherHotel(Request $request)
    {
        $lesHotels = Hotel::all();
        $unHotel = null;

        if (isset($request->cbohotel)) {
            $unHotel = Hotel::where('id', $request->cbohotel)->first();
        }

        return view('recherche', [
            'lesHotels' => $lesHotels,
            'unHotel' => $unHotel
        ]);
    }
}
