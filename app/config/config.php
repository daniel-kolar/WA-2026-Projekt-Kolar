<?php
// Application configuration. Adjust DB credentials to match your XAMPP setup.
return [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'music_app',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'  => 'TabStock',
        'debug' => true, // turn off in production
    ],
    'uploads' => [
        'guitars_dir'   => __DIR__ . '/../../public/uploads/guitars',
        'max_bytes'     => 2 * 1024 * 1024,
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
    ],
];
