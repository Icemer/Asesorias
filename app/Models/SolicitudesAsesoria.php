<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudesAsesoria extends Model
{
    protected $table = 'solicitudes_asesoria';
    protected $primaryKey = 'IdSolicitudAsesoria';

    protected $fillable = [
        'IdAsesorado','IdAsesor','Dia','IdMateriaAsesor','IdHorarioAsesor','EstadoSolicitud',"Modalidad"
    ];

    protected $hidden = [];

    public function horario()
{
    return $this->belongsTo(HorariosAsesor::class, 'IdHorarioAsesor','IdHorarioAsesor');
}
    public function asesor(){
        return $this->belongsTo(Asesores::class, 'IdAsesor','IdAsesor');
    }

    public function asesorado(){
        return $this->belongsTo(Asesorados::class, 'IdAsesorado','IdAsesorado');
    }

    public function materias(){
        return $this->belongsTo(Materias::class,'IdMateria','IdMateria');
    }

    public function materiaAsesor() {
        return $this->belongsTo(MateriasAsesor::class, 'IdMateriaAsesor', 'IdMateriaAsesor');
    }
    


}
