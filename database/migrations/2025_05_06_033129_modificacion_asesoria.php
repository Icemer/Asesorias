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
        Schema::table('asesorias', function (Blueprint $table) {
            $table->dropColumn('ConfirmacionEvidencia');
            $table->char('EstadoEvidencia', length:1)->default('P');
            $table->char('EstadoAsesoria', length:1)->default('P');
            $table->string('MotivoCancelacionEvidencia');

            $table->dropColumn('IdMotivoCancelacionAsesoria');
            $table->foreignId('IdMotivoCancelacionAsesoria')->nullable()->constrained('motivo_cancelacion_asesoria', 'IdMotivoCancelacionAsesoria')->nullOnDelete();
            
            $table->string('MotivoRechazoEvidencia');
            
            $table->string('Modalidad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesorias', function (Blueprint $table) {
            //
        });
    }
};
