<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facultades extends Model
{
    protected $table = 'facultades';
    protected $primaryKey = 'IdFacultad';

    protected $fillable = [
        'Nombre', 'Zona'
    ];

    protected $hidden = [];
}
