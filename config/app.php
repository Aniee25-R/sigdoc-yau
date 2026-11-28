<?php

return [
    'name' => 'SIGDOC-YAU',
    'entity' => 'Municipalidad Provincial de Yau',
    'version' => '2.0.0',
    'debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    'url' => getenv('APP_URL') ?: 'http://localhost/Muni-IA',
    'timezone' => 'America/Lima',
    'locale' => 'es',

    'session' => [
        'lifetime' => (int)(getenv('SESSION_LIFETIME') ?: 30),
        'secure' => filter_var(getenv('SESSION_SECURE') ?: false, FILTER_VALIDATE_BOOLEAN),
    ],

    'uploads' => [
        'max_size' => 10 * 1024 * 1024,
        'allowed_types' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'],
        'path' => __DIR__ . '/../public/uploads',
    ],

    'pagination' => [
        'per_page' => 25,
    ],
];
