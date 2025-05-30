<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesorias extends Model
{
    protected $table = 'asesorias';
    protected $primaryKey = 'IdAsesoria';

    protected $fillable = [
        'IdSolicitudAsesoria', 'EstadoAsesoria','CalificacionAsesoria','CalificacionAsesor','CalificacionAsesorado','Evidencia', 'EstadoEvidencia','MotivoCancelacionEvidencia'
    ];

    protected $hidden = [];


    public function asesor()
{
    return $this->belongsTo(Asesores::class, 'IdAsesor', 'IdAsesor'); 
}

public function asesorado()
{
    return $this->belongsTo(Asesorados::class, 'IdAsesorado', 'IdAsesorado'); 
}
public function solicitud()
{
    return $this->belongsTo(SolicitudesAsesoria::class, 'IdSolicitudAsesoria', 'IdSolicitudAsesoria'); 
}


}
