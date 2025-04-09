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
            //'HoraInicial' => 'required|date',
            //'HoraFinal' => 'required|date',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
