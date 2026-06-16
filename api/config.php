<?php
/**
 * Database / application configuration.
 *
 * Values can be overridden by environment variables (handy for Docker or CI)
 * and otherwise fall back to typical XAMPP / MAMP defaults.
 */

declare(strict_types=1);

return [
    'db' => [
        'host'    => getenv('DB_HOST')    ?: '127.0.0.1',
        'port'    => getenv('DB_PORT')    ?: '3306',
        'name'    => getenv('DB_NAME')    ?: 'delphianlogic',
        'user'    => getenv('DB_USER')    ?: 'root',
        // XAMPP default root password is empty; MAMP default is 'root'.
        'pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],

    // When false, error responses omit internal details. Set DEBUG=1 locally.
    'debug' => (bool) (getenv('APP_DEBUG') ?: false),
];
