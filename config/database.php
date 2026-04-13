<?php
/**
 * MySQL connection settings (XAMPP default: root, no password).
 * Override with env: FUSION_DB_HOST, FUSION_DB_PORT, FUSION_DB_NAME, FUSION_DB_USER, FUSION_DB_PASSWORD
 */
return [
    'host' => getenv('FUSION_DB_HOST') !== false && getenv('FUSION_DB_HOST') !== ''
        ? getenv('FUSION_DB_HOST')
        : '127.0.0.1',
    'port' => (int) (getenv('FUSION_DB_PORT') !== false && getenv('FUSION_DB_PORT') !== ''
        ? getenv('FUSION_DB_PORT')
        : '3306'),
    'database' => getenv('FUSION_DB_NAME') !== false && getenv('FUSION_DB_NAME') !== ''
        ? getenv('FUSION_DB_NAME')
        : 'fusion_admin',
    'user' => getenv('FUSION_DB_USER') !== false && getenv('FUSION_DB_USER') !== ''
        ? getenv('FUSION_DB_USER')
        : 'root',
    'password' => getenv('FUSION_DB_PASSWORD') !== false
        ? getenv('FUSION_DB_PASSWORD')
        : '',
    'charset' => 'utf8mb4',
];
