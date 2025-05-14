<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivosCancelacionAsesoria extends Model
{
    protected $table = 'motivo_cancelacion_asesoria';
    protected $primaryKey = 'IdMotivoCancelacionAsesoria';

    protected $fillable = [
        'IdAsesoria','Cancelador','Motivo'
    ];

    protected $hidden = [];
}

