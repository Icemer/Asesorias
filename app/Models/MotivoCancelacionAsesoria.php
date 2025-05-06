<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivoCancelacionAsesoria extends Model
{
    protected $table = 'motivo_cancelacion_asesoria';
    protected $primaryKey = 'IdMotivoCancelacionAsesoria';

    protected $fillable = [
        'Cancelador','Motivo'
    ];

    protected $hidden = [];
}

