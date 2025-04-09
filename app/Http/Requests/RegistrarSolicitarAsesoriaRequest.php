<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrarSolicitarAsesoriaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            //'IdAsesorado' => 'required|date',
            //'IdAsesor' => 'required|date',
            //'Dia' => 'required|date',
            //'IdHorarioAsesor' => 'required|date',
            //'ConfirmacionSolicitud' => 'required|date',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
