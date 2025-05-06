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
        Schema::create('asesores_favoritos', function (Blueprint $table) {
            $table->bigIncrements('IdAsesorFavorito');
            $table->foreignId('IdAsesor')->references('IdAsesor')->on('asesores');
            $table->foreignId('IdAsesorado')->references('IdAsesorado')->on('asesorados');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesores_favoritos');
    }
};
