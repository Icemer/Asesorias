<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubirEvidenciaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdAsesoria' => 'required|exists:asesorias,IdAsesoria',
            'Archivo' => 'required|file|mimes:pdf,jpg,jpeg,png,docx,zip|max:10240' // Máx. 10MB
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
