<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmarEvidenciaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'IdAsesoria' => 'required|exists:asesorias,IdAsesoria',
            'Estado' => 'required|in:A,R',
            'Motivo' => 'required_if:Estado,R|max:255'
        ];
    }

    public function messages(){
        return[
            
        ];
    }
}
