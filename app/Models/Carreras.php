<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carreras extends Model
{
    protected $table = 'carreras';
    protected $primaryKey = 'IdCarrera';

    protected $fillable = [
        'Nombre', 'IdFacultad'
    ];

    protected $hidden = [];
}
