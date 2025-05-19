<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerSolicitudesPorModalidadRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdAsesor' => 'nullable|integer|sometimes',
            'IdAsesorado' => 'nullable|integer|sometimes',
            'Modalidad' => 'string|required',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
