<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmarSolicitudAsesoriaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdSolicitudAsesoria' => 'required',
            'Confirmar' => 'sometimes|boolean',
            'Rechazar' => 'sometimes|boolean',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
