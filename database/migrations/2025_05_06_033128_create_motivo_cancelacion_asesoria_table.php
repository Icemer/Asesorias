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
        Schema::create('motivo_cancelacion_asesoria', function (Blueprint $table) {
            $table->bigIncrements('IdMotivoCancelacionAsesoria');
            $table->foreignId('IdAsesoria')->references('IdAsesoria')->on('asesorias');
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
        Schema::dropIfExists('motivo_cancelacion_asesoria');
    }
};
