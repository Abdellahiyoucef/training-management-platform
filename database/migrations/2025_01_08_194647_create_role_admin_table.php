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
        Schema::create('role_admin', function (Blueprint $table) {
            $table->id();
         $table->foreignId('role_id')->constrained('role')->onDelete('cascade');// Relation avec roles
         $table->foreignId('admin_id')->constrained('admin')->onDelete('cascade'); // Relation avec users
        $table->timestamps();
        });
        

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_admin');
    }
};