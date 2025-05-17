<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelarSolicitudAsesoriaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdSolicitudAsesoria' => 'required',
            'Motivo' => 'required',
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
