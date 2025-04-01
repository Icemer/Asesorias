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
        Schema::create('asesorias', function (Blueprint $table) {
            $table->bigIncrements('IdAsesoria');
            $table->foreignId('IdAsesor')->references('IdCarrera')->on('asesores');
            $table->foreignId('IdAsesorado')->references('IdAsesorado')->on('sesorados');
            $table->foreignId('IdCarrera')->references('IdCarrera')->on('carreras');
            $table->foreignId('IdMateria')->references('IdMateria')->on('materias');
            $table->date('Fecha');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesorias');
    }
};
