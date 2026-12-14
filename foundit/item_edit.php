<?php
require __DIR__ . '/lib/bootstrap.php';
// O01: hàm gác cửa kiểm tra đăng nhập -> 404 -> quyền chủ tin/admin (403)
$item = require_manage_item($pdo, $_GET['id'] ?? null);

$data = [
    'title'       => $item['title'],
    'category'    => $item['category'],
    'location'    => $item['location'],
    'found_date'  => $item['found_date'],
    'description' => $item['description'],
];
$errors = [];

if (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $photo    = $item['photo'];
    $newPhoto = null;
    if (!$errors) {
        // Thay ảnh không bắt buộc khi sửa
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes'], false);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] !== null) {
            $newPhoto = $up['name'];
            $photo    = $newPhoto;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE items
                 SET title = ?, description = ?, category = ?, location = ?, found_date = ?, photo = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category'],
                $data['location'],
                $data['found_date'],
                $photo,
                $item['id'],
            ]);
            // O03: chỉ xoá ảnh cũ sau khi UPDATE thành công
            if ($newPhoto !== null && $item['photo'] !== $newPhoto) {
                delete_upload('items', $item['photo']);
            }
            flash('success', 'Đã cập nhật tin đăng.');
            redirect_to('item.php?id=' . (int)$item['id']);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $newPhoto);
            $errors['form'] = 'Không cập nhật được tin đăng. Vui lòng thử lại.';
        }
    }
}

$pageTitle     = 'Sửa tin đăng';
$submitLabel   = 'Cập nhật';
$photoRequired = false;
$currentPhoto  = $item['photo'];
$cancelUrl     = 'item.php?id=' . (int)$item['id'];
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Sửa tin #<?= (int)$item['id'] ?></h1></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
