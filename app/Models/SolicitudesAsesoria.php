<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudesAsesoria extends Model
{
    protected $table = 'solicitudes_asesoria';
    protected $primaryKey = 'IdSolicitudAsesoria';

    protected $fillable = [
        'IdAsesorado','IdAsesor','Dia','IdMateriaAsesor','IdHorarioAsesor','ConfirmacionSolicitud'
    ];

    protected $hidden = [];

    public function horario()
{
    return $this->belongsTo(HorarioAsesor::class, 'IdHorarioAsesor');
}

}
