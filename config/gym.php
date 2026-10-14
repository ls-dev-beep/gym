<?php

return [

    // Nombre que aparece en el menú, login y títulos. Se cambia en .env (GYM_NOMBRE)
    'nombre' => env('GYM_NOMBRE', 'Iron Gym'),
    'telefono' => env('GYM_TELEFONO', ''),
    'correo' => env('GYM_CORREO', ''),
    'direccion' => env('GYM_DIRECCION', ''),
    'horario' => env('GYM_HORARIO', ''),

    // Tema de color: amarillo, morado, rojo, naranja o verde. Se cambia en .env (GYM_TEMA)
    'tema' => env('GYM_TEMA', 'amarillo',),

];
