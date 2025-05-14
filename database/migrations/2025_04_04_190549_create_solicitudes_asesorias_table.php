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
        Schema::create('solicitudes_asesoria', function (Blueprint $table) {
            $table->bigIncrements('IdSolicitudAsesoria');
            $table->foreignId('IdAsesorado')->references('IdAsesorado')->on('asesorados');
            $table->foreignId('IdAsesor')->references('IdAsesor')->on('asesores');
            $table->date('Dia');
            $table->foreignId('IdMateriaAsesor')->references('IdMateriaAsesor')->on('materias_asesor');
            $table->foreignId('IdHorarioAsesor')->references('IdHorarioAsesor')->on('horarios_asesor');
            $table->string('Modalidad');
            
            $table->char('EstadoSolicitud', length:1)->default('P');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_asesoria');
    }
};
