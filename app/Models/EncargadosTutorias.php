<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncargadosTutorias extends Model
{
    protected $table = 'encargados_tutorias';
    protected $primaryKey = 'IdEncargadoTutorias';

    protected $fillable = [
        'NoEmpleado','Nombre','IdFacultad'
    ];

    protected $hidden = [];
}
