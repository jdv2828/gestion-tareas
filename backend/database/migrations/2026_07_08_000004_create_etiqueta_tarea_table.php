<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('etiqueta_tarea', function (Blueprint $table) {
            $table->foreignId('tarea_id')->constrained()->onDelete('cascade');
            $table->foreignId('etiqueta_id')->constrained()->onDelete('cascade');
            $table->primary(['tarea_id', 'etiqueta_id']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('etiqueta_tarea');
    }
};