<?php
require __DIR__ . '/lib/bootstrap.php';

// O02: chỉ nhận POST + CSRF; GET -> 405
if (!is_post()) {
    http_response_code(405);
    header('Allow: POST');
    exit('405 — Method Not Allowed');
}
verify_csrf();

// O01: chỉ chủ tin hoặc admin mới được xoá (404 / 403)
$item = require_manage_item($pdo, $_POST['id'] ?? null);

$stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
$stmt->execute([$item['id']]);

if ($stmt->rowCount() === 1) {
    // O03: xoá file ảnh cũ trong uploads/items/
    delete_upload('items', $item['photo']);
    flash('success', "Đã xoá tin đăng #{$item['id']}.");
} else {
    flash('error', 'Không tìm thấy tin đăng để xoá.');
}
redirect_to('index.php');
