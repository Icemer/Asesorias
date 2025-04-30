<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriasAsesor extends Model
{
    protected $table = 'materias_asesor';
    protected $primaryKey = 'IdMateriaAsesor';

    protected $fillable = [
        'IdMateria', 'IdAsesor'
    ];

    protected $hidden = [];

    public function materia()
{
    return $this->belongsTo(Materias::class, 'IdMateria', 'IdMateria');
}

}
