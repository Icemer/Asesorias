<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalificarAsesorRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdAsesoria' => 'required',
            'CalificacionAsesor' => 'required',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
