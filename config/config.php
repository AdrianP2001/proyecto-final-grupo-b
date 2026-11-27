<?php
declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'db',
        'name' => getenv('DB_NAME') ?: 'citas_odontologicas',
        'user' => getenv('DB_USER') ?: 'citas_user',
        'pass' => getenv('DB_PASS') ?: '',
    ],
    'debug'    => getenv('APP_DEBUG') === '1',
    'timezone' => 'America/Guayaquil',
    'log_file' => __DIR__ . '/../storage/errores.log',
];
