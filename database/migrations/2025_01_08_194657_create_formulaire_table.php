<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('formulaire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('planning')->onDelete('cascade');
            $table->string('nom_participant');

            $table->string('logistique_1');
            $table->string('logistique_2');
            $table->string('logistique_3');
            $table->string('logistique_commentaire');
      

            $table->string('contenu_1');
            $table->string('contenu_2');
            $table->string('contenu_3');
            $table->string('contenu_4');
            $table->string('contenu_5');
            $table->string('contenu_6');
            $table->string('contenu_commentaire');


            $table->string('animateur_1');
            $table->string('animateur_2');
            $table->string('animateur_3');
            $table->string('animateur_4');
            $table->string('animateur_commentaire');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulaire');
    }
};