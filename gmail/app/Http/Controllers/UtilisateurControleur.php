<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    // Liste tous les utilisateurs
    public function index()
    {
        $utilisateurs = Utilisateur::all();
        return response()->json($utilisateurs);
    }

    // Crée un nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_de_naissance' => 'required|date',
            'numero_telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:utilisateurs,email',
            'mot_de_passe' => 'required|string|min:6',
        ]);

        $utilisateur = Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_de_naissance' => $request->date_de_naissance,
            'numero_telephone' => $request->numero_telephone,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'utilisateur' => $utilisateur
        ], 201);
    }

    // Affiche un utilisateur spécifique
    public function show($id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        return response()->json($utilisateur);
    }

    // Met à jour un utilisateur
    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'date_de_naissance' => 'sometimes|date',
            'numero_telephone' => 'sometimes|string|max:20',
            'email' => ['sometimes','email', Rule::unique('utilisateurs')->ignore($utilisateur->id)],
            'mot_de_passe' => 'sometimes|string|min:6',
        ]);

        $utilisateur->nom = $request->nom ?? $utilisateur->nom;
        $utilisateur->prenom = $request->prenom ?? $utilisateur->prenom;
        $utilisateur->date_de_naissance = $request->date_de_naissance ?? $utilisateur->date_de_naissance;
        $utilisateur->numero_telephone = $request->numero_telephone ?? $utilisateur->numero_telephone;
        $utilisateur->email = $request->email ?? $utilisateur->email;

        if ($request->mot_de_passe) {
            $utilisateur->mot_de_passe = Hash::make($request->mot_de_passe);
        }

        $utilisateur->save();

        return response()->json([
            'message' => 'Utilisateur mis à jour avec succès',
            'utilisateur' => $utilisateur
        ]);
    }

    // Supprime un utilisateur
    public function destroy($id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $utilisateur->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }
}
