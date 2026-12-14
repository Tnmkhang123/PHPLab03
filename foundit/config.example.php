<?php
// Sao chép file này thành config.php và cập nhật thông số MySQL trên máy bạn.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'foundit',
        'user' => 'root',
        'pass' => '',
    ],
    'upload_max_bytes' => 2 * 1024 * 1024,
    'per_page'         => 8,
];
