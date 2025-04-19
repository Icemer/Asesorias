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
            'IdAsesor' => 'required',
            'Dia' => 'required|date',
            'IdHorarioAsesor' => 'required',
            'IdMateriaAsesor' => 'required',
            'ConfirmacionSolicitud' => 'sometimes',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
