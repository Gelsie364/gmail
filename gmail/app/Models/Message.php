<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';

    protected $fillable = [
        'sujet',
        'contenu',
        'type',
        'statut',
        'date_envoie',
        'emetteur_id',
        'recepteur_id',
        'fichier_joint'
    ];

    public function emetteur()
    {
        return $this->belongsTo(Utilisateur::class, 'emetteur_id');
    }

    public function recepteur()
    {
        return $this->belongsTo(Utilisateur::class, 'recepteur_id');
    }
}
