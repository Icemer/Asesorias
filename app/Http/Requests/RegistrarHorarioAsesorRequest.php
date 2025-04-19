<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrarHorarioAsesorRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'HoraInicial' => 'required|date_format:H:i:s',
            'HoraFinal' => 'required|date_format:H:i:s|after:HoraInicial',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
