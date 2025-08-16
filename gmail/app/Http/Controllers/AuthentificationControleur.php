<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class AuthentificationControleur extends Controller
{
    public function inscription(Request $request)
    {
        $utilisateur = Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_de_naissance' => $request->date_de_naissance,
            'numero_telephone' => $request->numero_telephone,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe)
        ]);

        return response()->json(['message' => 'Inscription réussie'], 201);
    }

    public function connexion(Request $request)
    {
        $utilisateur = Utilisateur::where('email', $request->email)->first();

        if (!$utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        $token = $utilisateur->createToken('token')->plainTextToken;

        return response()->json(['token' => $token], 200);
    }
}
