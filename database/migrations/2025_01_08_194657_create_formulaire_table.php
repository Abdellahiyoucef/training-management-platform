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
            $table->string('nom_participant');
            $table->string('commentaire');
            $table->foreignId('planning_id')->constrained('planning')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('question')->onDelete('cascade');
            $table->foreignId('choix_id')->constrained('choix')->onDelete('cascade');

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