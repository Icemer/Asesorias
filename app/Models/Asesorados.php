<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesorados extends Model
{
    protected $table = 'asesorados';
    protected $primaryKey = 'IdAsesorado';

    protected $fillable = [
        'NoCuenta', 'Nombre', 'IdCarrera', 'Semestre'
    ];

    protected $hidden = [];
    
    public function usuario() {
        return $this->belongsTo(User::class, 'NoCuenta', 'usuario');
    }
    
}
