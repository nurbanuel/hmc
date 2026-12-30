<?php

return [

    // Initial panel account created by the database seeder.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Yönetici'),
        'email' => env('ADMIN_EMAIL', 'admin@hmc.local'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Raster images only; SVG is intentionally not allowed.
    'images' => [
        'mimes' => 'jpg,jpeg,png,webp,gif',
        'max_kb' => 5120,
        'directory' => 'uploads',
    ],

];
