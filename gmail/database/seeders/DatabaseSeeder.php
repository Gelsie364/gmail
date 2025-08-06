<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use App\Models\Messages;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Création de 3 utilisateurs
        $utilisateurs = Utilisateur::factory(3)->create();

        // Création de 3 messages, avec expéditeur existant
        $messages = Messages::factory(3)->make()->each(function ($message) use ($utilisateurs) {
            // Assigner aléatoirement un expéditeur parmi les utilisateurs existants
            $message->expediteur_id = $utilisateurs->random()->id;
            $message->save();

            // Attacher entre 1 et 3 destinataires aléatoires (différents de l'expéditeur)
            $destinataires = $utilisateurs->where('id', '!=', $message->expediteur_id)->random(rand(1, 2))->pluck('id')->toArray();
            $message->destinataires()->attach($destinataires);
        });
    }
}
