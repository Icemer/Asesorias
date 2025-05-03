<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesores extends Model
{
    protected $table = 'asesores';
    protected $primaryKey = 'IdAsesor';

    protected $fillable = [
        'NoCuenta', 'Nombre', 'IdCarrera', 'Semestre'
    ];

    protected $hidden = [];

    public function usuario(){
        return $this->belongsTo(User::class,'NoCuenta','Usuario');
    }
}
