<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivosCancelacionSolicitudAsesoria extends Model
{
    protected $table = 'motivos_cancelacion_solicitud';
    protected $primaryKey = 'IdMotivoCancelacionSolicitudAsesoria';

    protected $fillable = [
        'IdSolicitudAsesoria','Cancelador','Motivo'
    ];

    protected $hidden = [];
}

