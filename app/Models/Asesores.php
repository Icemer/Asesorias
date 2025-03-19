<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesores extends Model
{
    protected $table = 'asesores';
    protected $primaryKey = 'IdAsesor';

    protected $fillable = [
        'NoCuenta', 'Nombre', 'IdFacultad', 'Semestre'
    ];

    protected $hidden = [];
}
