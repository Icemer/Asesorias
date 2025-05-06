<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesorias extends Model
{
    protected $table = 'asesorias';
    protected $primaryKey = 'IdAsesoria';

    protected $fillable = [
        'IdAsesor', 'IdAsesorado', 'IdCarrera', 'IdMateria', 'Fecha', 'Evidencia', 'EstadoEvidencia','EstadoAsesoria','IdMotivoCancelacionAsesoria','MotivoCancelacionEvidencia'
    ];

    protected $hidden = [];
}
