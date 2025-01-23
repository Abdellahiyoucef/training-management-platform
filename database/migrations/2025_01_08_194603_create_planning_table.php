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
        Schema::create('planning', function (Blueprint $table) {
            $table->id();
            $table->string('nom_formateur');
            $table->string('date_début');
            $table->string('date_fin');
            $table->string('lieu_formation');
            $table->foreignId('formation_id')->constrained('formation')->onDelete('cascade');

            $table->timestamps();

        });
        
    }
   
    

    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planning');
    }
};