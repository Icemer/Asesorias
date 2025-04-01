<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroUsuarioRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que todos usen este request
    }

    public function rules()
    {
        return [
            'no_cuenta' => 'required|string|unique:users,NoCuenta',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'asesor' => 'sometimes|boolean',
            'asesorado' => 'sometimes|boolean',
        ];
    }

    public function messages(){
        return[
            'email.unique'=> 'Este correo ya está registrado',
            'no_cuenta.unique' => 'Este numero de cuenta ya fue registraado'
        ];
    }
}
