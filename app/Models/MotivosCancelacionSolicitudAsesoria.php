<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivosCancelacionSolicitudAsesoria extends Model
{
    protected $table = 'motivos_cancelacion_solicitud_asesoria';
    protected $primaryKey = 'IdMotivoCancelacionSolicitudAsesoria';

    protected $fillable = [
        'IdAsesoria','Cancelador','Motivo'
    ];

    protected $hidden = [];
}

