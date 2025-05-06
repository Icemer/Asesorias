<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsesoresFavoritos extends Model
{
    protected $table = 'asesores_favoritos';
    protected $primaryKey = 'IdAsesorFavorito';

    protected $fillable = [
        'IdAsesorado','IdAsesor'
    ];

    protected $hidden = [];
}
