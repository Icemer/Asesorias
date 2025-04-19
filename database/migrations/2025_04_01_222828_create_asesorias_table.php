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
            $table->foreignId('IdAsesor')->references('IdAsesor')->on('asesores');
            $table->foreignId('IdAsesorado')->references('IdAsesorado')->on('asesorados');
            $table->foreignId('IdCarrera')->references('IdCarrera')->on('carreras');
            $table->foreignId('IdMateria')->references('IdMateria')->on('materias');
            $table->string('Evidencia')->default('Sin evidencia');
            $table->boolean('ConfirmacionEvidencia')->default(false);
            $table->dateTime('Fecha');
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
