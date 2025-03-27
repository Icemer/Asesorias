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
        Schema::create('encargados_tutorias', function (Blueprint $table) {
            $table->bigIncrements('IdEncargadoTutorias');
            $table->integer('NoEmpleado');
            $table->string('Nombre');
            $table->foreignId('IdFacultad')->references('IdFacultad')->on('facultades');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encargados_tutorias');
    }
};
