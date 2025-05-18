<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalificarAsesoradoRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdAsesoria' => 'required',
            'CalificacionAsesorado' => 'required',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
