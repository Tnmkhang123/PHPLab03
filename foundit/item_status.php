<?php
require __DIR__ . '/lib/bootstrap.php';

// O02: chỉ nhận POST + CSRF; GET -> 405
if (!is_post()) {
    http_response_code(405);
    header('Allow: POST');
    exit('405 — Method Not Allowed');
}
verify_csrf();

// O01: chỉ chủ tin hoặc admin mới được đổi trạng thái (404 / 403)
$item = require_manage_item($pdo, $_POST['id'] ?? null);

$newStatus = $item['status'] === 'open' ? 'returned' : 'open';
$stmt = $pdo->prepare('UPDATE items SET status = ? WHERE id = ?');
$stmt->execute([$newStatus, $item['id']]);

flash('success', $newStatus === 'returned'
    ? 'Đã đánh dấu món đồ là đã trả lại cho chủ nhân.'
    : 'Đã mở lại tin đăng về trạng thái đang chờ chủ.');
redirect_to('item.php?id=' . (int)$item['id']);
