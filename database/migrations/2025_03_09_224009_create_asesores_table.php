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
        Schema::create('asesores', function (Blueprint $table) {
            $table->bigIncrements('IdAsesor');
            $table->integer('NoCuenta');
            $table->string('Nombre');
            $table->foreignId('IdFacultad')->references('IdFacultad')->on('facultades');
            $table->tinyInteger('Semestre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesores');
    }
};
