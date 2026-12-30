<?php

use App\Models\Admin;
use App\Models\Member;

return [

    /*
    | Two separate session guards: "admin" for the management panel and
    | "member" for the "Danışmanlık İzleme" member area.
    */

    'defaults' => [
        'guard' => 'member',
        'passwords' => 'members',
    ],

    'guards' => [
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
        'member' => [
            'driver' => 'session',
            'provider' => 'members',
        ],
    ],

    'providers' => [
        'admins' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],
        'members' => [
            'driver' => 'eloquent',
            'model' => Member::class,
        ],
    ],

    'passwords' => [
        'members' => [
            'provider' => 'members',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
