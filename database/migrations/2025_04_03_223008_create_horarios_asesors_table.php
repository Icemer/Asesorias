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
        Schema::create('horarios_asesor', function (Blueprint $table) {
            $table->bigIncrements('IdHorarioAsesor');
            $table->foreignId('IdAsesor')->references('IdAsesor')->on('asesores');
            $table->time('HoraInicial', precision: 0);
            $table->time('HoraFinal', precision: 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_asesor');
    }
};
