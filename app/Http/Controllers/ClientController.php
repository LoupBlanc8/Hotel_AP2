<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;

class ClientController extends Controller
{
    // User Story 3 : afficher le formulaire de création de compte
    public function clientSaisir()
    {
        return view('client');
    }

    // User Story 3 : enregistrer le client et rediriger vers la première page
    public function clientCreer(Request $request)
    {
        $leClient = new Client();
        $leClient->nom = $request->nom;
        $leClient->mail = $request->mail;
        // Mot de passe haché
        $leClient->motpasse = Hash::make($request->motpasse);
        $leClient->save();

        return redirect()->route('accueil');
    }

    // User Story 4 : afficher le formulaire de connexion
    public function connexionSaisir()
    {
        return view('connexion');
    }

    // User Story 4 : vérifier les identifiants et connecter le client
    public function connexionValider(Request $request)
    {
        $leClient = Client::where('mail', $request->mail)->first();

        // On vérifie que le client existe et que le mot de passe correspond au hash
        if ($leClient && Hash::check($request->motpasse, $leClient->motpasse)) {
            session(['client' => $leClient]);
            return redirect()->route('accueil');
        }

        // Si identifiants incorrects
        return view('connexion', ['erreur' => 'Adresse email ou mot de passe incorrect.']);
    }

    // User Story 4 : déconnexion
    public function deconnexion()
    {
        session()->forget('client');
        return redirect()->route('accueil');
    }
}
