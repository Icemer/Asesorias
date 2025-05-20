<?php

namespace App\Traits;

trait CrearUsuarioTrait
{
    /**
    *Construye el nombre completo de un alumno
    *
    *@param object|array  $person
    *@return string
    */




    public function CrearUsuarioTrait($request,$nombreCompleto,$TipoUsuario)
    {
        $user = User::create([
            'name' => $nombreCompleto,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'Usuario' => $request->no_cuenta,
            'TipoUsuario' => $TipoUsuario,
        ]);

        return $user;
    }
}