<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Messages extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = ['sujet', 'contenu', 'type', 'statut', 'dateEnvoie', 'expediteur_id',];

    public $timestamps = false;

    // Relation : l'expéditeur
    public function expediteur()
    {
        return $this->belongsTo(Utilisateur::class, 'expediteur_id');
    }

    // Relation : les destinataires
    public function destinataires()
    {
        return $this->belongsToMany(
            Utilisateur::class,
            'destinataires_emails',
            'email_id',       // Clé étrangère de ce modèle
            'utilisateur_id'  // Clé étrangère du modèle lié
        );
    }
}
