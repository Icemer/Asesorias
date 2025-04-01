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
        Schema::create('asesorados', function (Blueprint $table) {
            $table->bigIncrements('IdAsesorado');
            $table->integer('NoCuenta');
            $table->string('Nombre');
            $table->foreignId('IdCarrera')->references('IdCarrera')->on('carreras');
            $table->tinyInteger('Semestre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesorados');
    }
};
