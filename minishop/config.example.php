<?php
// Sao chép file này thành config.php và sửa phần 'db' cho đúng máy của bạn.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'minishop',
        'user' => 'root',
        'pass' => '',
    ],
    'upload_max_bytes' => 2 * 1024 * 1024,
    'per_page'         => 6,
];
