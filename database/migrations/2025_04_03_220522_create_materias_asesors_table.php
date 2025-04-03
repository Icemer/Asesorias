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
        Schema::create('materias_asesor', function (Blueprint $table) {
            $table->bigIncrements('IdMateriaAsesor');
            $table->foreignId('IdMateria')->references('IdMateria')->on('materias');
            $table->foreignId('IdAsesor')->references('IdAsesor')->on('asesores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materias_asesor');
    }
};
