<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorariosAsesor extends Model
{
    protected $table = 'horarios_asesor';
    protected $primaryKey = 'IdHorarioAsesor';

    protected $fillable = [
        'IdAsesor', 'HoraInicial', 'HoraFinal'
    ];

    protected $hidden = [];

    public function solicitudes()
{
    return $this->hasMany(SolicitudesAsesoria::class, 'IdHorarioAsesor');
}

}
