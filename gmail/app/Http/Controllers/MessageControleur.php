<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageControleur extends Controller
{
    public function envoyer(Request $request)
    {
        $message = Message::create([
            'sujet' => $request->sujet,
            'contenu' => $request->contenu,
            'type' => 'envoyé',
            'statut' => 'non_lu',
            'date_envoie' => now(),
            'emetteur_id' => auth()->id(),
            'recepteur_id' => $request->recepteur_id,
            'fichier_joint' => $request->fichier_joint ?? null
        ]);

        return response()->json(['message' => 'Message envoyé avec succès'], 201);
    }

    public function reception()
    {
        return Message::where('recepteur_id', auth()->id())
                      ->orderBy('date_envoie', 'desc')
                      ->get();
    }

    public function envoi()
    {
        return Message::where('emetteur_id', auth()->id())
                      ->orderBy('date_envoie', 'desc')
                      ->get();
    }
}
