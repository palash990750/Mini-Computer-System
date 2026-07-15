<?php
return [
    'app_name' => 'Mini Computer Center',
    'base_url' => 'http://localhost:8000',
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'mini_computer_center',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'upload_max_bytes' => 8 * 1024 * 1024,
    'allowed_uploads' => ['pdf', 'jpg', 'jpeg', 'png', 'docx'],
];
