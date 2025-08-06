<?php

namespace Database\Factories;

use App\Models\Messages;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessagesFactory extends Factory
{
    protected $model = Messages::class;

    public function definition()
    {
        return [
            'sujet' => $this->faker->sentence(3),
            'contenu' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['texte', 'audio', 'image']),
            'statut' => $this->faker->randomElement(['envoye', 'brouillon', 'archive']),
            'dateEnvoie' => $this->faker->dateTimeBetween('-1 years', 'now'),
            'expediteur_id' => Utilisateur::inRandomOrder()->first()->id ?? Utilisateur::factory(), // Assure un utilisateur existant
        ];
    }
}
