<?php

namespace App\Models;

use GuzzleHttp\Psr7\Message;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs'; // obligatoire si tu n'utilises pas le pluriel anglais

    protected $fillable = ['nom', 'prenom', 'date_de_naissance', 'numero_telephone', 'email', 'mot_de_passe',];

    //Relation : messages envoyés
    public function messagesEnvoyes()
    {
        return $this->hasMany(Message::class, 'expediteur_id');
    }

    //Relation : messages reçus (via table pivot)
    public function messagesRecus()
    {
        return $this->belongsToMany(
            Message::class,
            'destinataires_emails',
            'utilisateur_id', // Clé étrangère de ce modèle
            'email_id'         // Clé étrangère du modèle lié
        );
    }
}
