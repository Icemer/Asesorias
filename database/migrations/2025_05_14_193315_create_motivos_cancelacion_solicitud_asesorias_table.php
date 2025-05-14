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
        Schema::create('motivos_cancelacion_solicitud', function (Blueprint $table) {
            $table->bigIncrements('IdMotivoCancelacionSolicitudAsesoria');
            $table->foreignId('IdSolicitudAsesoria')->references('IdSolicitudAsesoria')->on('solicitudes_asesoria');
            $table->string('Cancelador');
            $table->string('Motivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motivos_cancelacion_solicitud_asesorias');
    }
};
