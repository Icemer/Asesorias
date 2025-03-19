<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Asesores;

class StoreAsesoresRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'NoCuenta' => [
                'unique:Asesores,NoCuenta',
                //'exists:AlumnosUAS,NoCuenta',
                'max:8',
                'numeric'
            ],
            'IdFacultad' => [
                'numeric',
                //'exists:Facultades,IdFacultad'
            ],
            'Semestre' => [
                'numeric'
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'NoCuenta.unique' => 'El No. Cuenta esta repetido',
            //'NoCuenta.exists' => 'Este numero de cuenta no existe'
            'NoCuenta.max' => 'El No. Cuenta como maximo debe ser de 8 caracteres',
            'NoCuenta.numeric' => 'El No. Cuenta solo acepta numeros',

            //'IdFacultad.exists' => 'Esta facultad no existe'
        ];
    }
}
