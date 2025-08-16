<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->string('sujet');
        $table->text('contenu');
        $table->enum('type', ['reçu','envoyé']);
        $table->enum('statut', ['lu','non_lu']);
        $table->dateTime('date_envoie');
        $table->unsignedBigInteger('emetteur_id');
        $table->unsignedBigInteger('recepteur_id');
        $table->string('fichier_joint')->nullable();
        $table->timestamps();

        $table->foreign('emetteur_id')->references('id')->on('utilisateurs')->onDelete('cascade');
        $table->foreign('recepteur_id')->references('id')->on('utilisateurs')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
