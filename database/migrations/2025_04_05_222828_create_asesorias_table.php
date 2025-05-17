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
            $table->foreignId('IdSolicitudAsesoria')->references('IdSolicitudAsesoria')->on('solicitudes_asesoria');
            $table->char('EstadoAsesoria', length:1)->default('P');

            $table->smallInteger('CalificacionAsesoria')->default(0);
            $table->smallInteger('CalificacionAsesor')->default(0);
            $table->smallInteger('CalificacionAsesorado')->default(0);

            $table->string('Evidencia')->default('Sin evidencia');
            $table->char('EstadoEvidencia', length:1)->default('P');
            $table->string('MotivoCancelacionEvidencia')->default('Sin motivo');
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
