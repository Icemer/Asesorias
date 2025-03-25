<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumnos extends Model
{
    protected $table = 'alumnos';
    protected $primaryKey = 'IdAlumno';

    protected $fillable = [
        'Nombre','ApellidoPaterno','ApellidoMaterno','Semestre','IdCarrera'
    ];

    protected $hidden = [];
}
