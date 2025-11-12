<?php
return [
    'db' => [
        'dsn' => 'mysql:host=128.0.0.1;dbname=apiphp;charset=utf8mb4',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'env' => 'local',
        'base_url' => 'http://localhost/api-php-native-johsua/public',
        'jwt_secret' => 'Johsua_ME_to_a_log_random_secret_>=32_chars',
        'allowed_origins' => ['http://localhost:3000', 'http://localhost']
    ]
];
