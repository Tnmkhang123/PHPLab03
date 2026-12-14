<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);                  // C01: phải đăng nhập mới được đăng tin

$data = [
    'title'       => '',
    'category'    => '',
    'location'    => '',
    'found_date'  => date('Y-m-d'),
    'description' => '',
];
$errors = [];

if (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $photo = null;
    if (!$errors) {
        // C03: ảnh bắt buộc khi đăng mới, kiểm tra đủ 5 cửa
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes'], true);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } else {
            $photo = $up['name'];
        }
    }

    if (!$errors) {
        try {
            // C02: user_id luôn lấy từ session ($me['id']), KHÔNG BAO GIỜ từ $_POST
            $stmt = $pdo->prepare(
                'INSERT INTO items (user_id, title, description, category, location, found_date, status, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $me['id'],
                $data['title'],
                $data['description'],
                $data['category'],
                $data['location'],
                $data['found_date'],
                'open',
                $photo,
            ]);
            $newId = (int)$pdo->lastInsertId();
            flash('success', 'Đã đăng tin. Cảm ơn bạn đã giúp tìm lại đồ!');
            redirect_to('item.php?id=' . $newId);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $photo); // DB lỗi -> dọn file vừa lưu để tránh file mồ côi
            $errors['form'] = 'Không lưu được tin đăng. Vui lòng thử lại.';
        }
    }
}

$pageTitle     = 'Đăng tin nhặt được đồ';
$submitLabel   = 'Đăng tin';
$photoRequired = true;
$cancelUrl     = 'index.php';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Đăng tin nhặt được đồ</h1></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
