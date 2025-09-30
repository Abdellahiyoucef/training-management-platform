<?php
// database/migrations/xxxx_xx_xx_create_catalogues_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCataloguesTable extends Migration
{
    public function up()
    {
        Schema::create('catalogues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formations_id')->constrained()->onDelete('cascade'); 
            $table->text('description');
            $table->string('module');
            $table->string('duree');
            $table->text('objectifs');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('catalogues');
    }
}