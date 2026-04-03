<?php
return [
    'class' => 'yii\db\Connection',
    // Override via env vars when deploying.
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=blablacar',
    'username' => getenv('DB_USER') ?: 'your_username',
    'password' => getenv('DB_PASSWORD') ?: 'your_password',
    'charset' => 'utf8',

    // Optional schema map for Postgres deployments.
    'schemaMap' => [
        'pgsql' => [
            'class' => 'yii\db\pgsql\Schema',
            'defaultSchema' => getenv('DB_SCHEMA') ?: 'public',
        ]
    ],
];
