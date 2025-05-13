<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesorias extends Model
{
    protected $table = 'asesorias';
    protected $primaryKey = 'IdAsesoria';

    protected $fillable = [
        'IdSolicitudAsesoria', 'EstadoAsesoria','CalificacionAsesoria','CalificacionAsesor','CalificacionAsesorado','Evidencia', 'EstadoEvidencia','MotivoCancelacionEvidencia'
    ];

    protected $hidden = [];
}
