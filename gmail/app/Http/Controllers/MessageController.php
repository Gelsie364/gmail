<?php

namespace App\Http\Controllers;

use App\Models\Messages;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // 🔹 Afficher tous les messages
    public function index()
    {
        $messages = Messages::with(['expediteur', 'destinataires'])->get();
        return view('messages.index', compact('messages'));
    }

    // 🔹 Formulaire de création
    public function create()
    {
        $utilisateurs = Utilisateur::all();
        $message = new Messages(); // <- Ajout pour corriger l'erreur dans la vue
        return view('messages.create', compact('utilisateurs', 'message'));
    }

    // 🔹 Enregistrer un message
    public function store(Request $request)
    {
        $request->validate([
            'sujet' => 'required|string',
            'contenu' => 'required|string',
            'type' => 'required|string',
            'statut' => 'required|string',
            'dateEnvoie' => 'required|date',
            'expediteur_id' => 'required|exists:utilisateurs,id',
            'destinataires' => 'required|array',
        ]);

        $message = Messages::create($request->only([
            'sujet',
            'contenu',
            'type',
            'statut',
            'dateEnvoie',
            'expediteur_id'
        ]));

        $message->destinataires()->attach($request->destinataires);

        return redirect()->route('messages.index')->with('success', 'Message envoyé avec succès.');
    }

    // 🔹 Afficher un seul message
    public function show($id)
    {
        $message = Messages::with(['expediteur', 'destinataires'])->findOrFail($id);
        return view('messages.show', compact('message'));
    }

    // 🔹 Formulaire de modification
    public function edit($id)
    {
        $message = Messages::with('destinataires')->findOrFail($id);
        $utilisateurs = Utilisateur::all();
        return view('messages.edit', compact('message', 'utilisateurs'));
    }

    // 🔹 Mettre à jour un message
    public function update(Request $request, $id)
    {
        $request->validate([
            'sujet' => 'required|string',
            'contenu' => 'required|string',
            'type' => 'required|string',
            'statut' => 'required|string',
            'dateEnvoie' => 'required|date',
            'expediteur_id' => 'required|exists:utilisateurs,id',
            'destinataires' => 'required|array',
        ]);

        $message = Messages::findOrFail($id);
        $message->update($request->only([
            'sujet',
            'contenu',
            'type',
            'statut',
            'dateEnvoie',
            'expediteur_id'
        ]));

        $message->destinataires()->sync($request->destinataires);

        return redirect()->route('messages.index')->with('success', 'Message mis à jour avec succès.');
    }

    // 🔹 Supprimer un message
    public function destroy($id)
    {
        $message = Messages::findOrFail($id);
        $message->delete();

        return redirect()->route('messages.index')->with('success', 'Message supprimé.');
    }
}
