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
        Schema::create('formulaire_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->constrained('formulaire')->onDelete('cascade'); // Relation avec formulaires
            $table->foreignId('question_id')->constrained('question')->onDelete('cascade'); // Relation avec questions
            $table->timestamps(); // Ajoute created_at et updated_at
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulaire_question');
    }
};







