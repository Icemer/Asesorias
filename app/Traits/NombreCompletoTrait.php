<?php

namespace App\Traits;

trait NombreCompletoTrait
{
    /**
    *Construye el nombre completo de un alumno
    *
    *@param object|array  $person
    *@return string
    */




    public function construirNombreCompleto($person)
    {
        if (is_array($person)){
            return "{$person['Nombre']} {$person['ApellidoPaterno']} {$person['ApellidoMaterno']}";
        }

        return "{$person->Nombre} {$person->ApellidoPaterno} {$person->ApellidoMaterno}";
    }
}