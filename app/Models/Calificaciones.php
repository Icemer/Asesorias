<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificaciones extends Model
{
    protected $table = 'calificaciones';
    protected $primaryKey = 'IdCalificacion';

    protected $fillable = [
        'Calificacion','IdAlumno','IdMateria'
    ];

    protected $hidden = [];
}
