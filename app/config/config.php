<?php
return [

    /*
    |---------------------------------------
    | Usuarios hardcodeados (prototipo)
    |---------------------------------------
    | En un sistema real esto estaría en DB
    */
    'users' => [
        'admin' => [
            'password' => 'admin123',
            'role'     => 'admin',
        ],
        'tutor1' => [
            'password' => 'tutor123',
            'role'     => 'tutor',
        ],
        'invitado' => [
            'password' => 'invitado123',
            'role'     => 'guest',
        ],
    ],

];
