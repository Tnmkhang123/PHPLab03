<?php
// Form dùng chung cho Thêm và Sửa.
// Cần có: $data (name, price, qty), $errors, $submitLabel; tuỳ chọn: $currentImage.
$fieldErrors = array_diff_key($errors, ['form' => true]);
?>
<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>

  <?php if ($fieldErrors): ?>
    <div class="alert alert-error" role="alert">
      <p class="error-summary-title">Vui lòng kiểm tra lại các thông tin sau:</p>
      <ul class="error-summary-list">
        <?php foreach ($fieldErrors as $field => $msg): ?>
          <li><a href="#prod-<?= e($field) ?>"><?= e($msg) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <label for="prod-name">Tên sản phẩm
    <input id="prod-name" name="name" value="<?= e($data['name']) ?>" required maxlength="120"
           <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="err-name"' : '' ?>>
  </label>
  <?php if (isset($errors['name'])): ?><p id="err-name" class="err"><?= e($errors['name']) ?></p><?php endif; ?>

  <div class="row2">
    <div>
      <label for="prod-price">Giá (đồng)
        <input id="prod-price" name="price" type="number" min="1000" step="1000" value="<?= e($data['price']) ?>" required
               <?= isset($errors['price']) ? 'aria-invalid="true" aria-describedby="err-price"' : '' ?>>
      </label>
      <?php if (isset($errors['price'])): ?><p id="err-price" class="err"><?= e($errors['price']) ?></p><?php endif; ?>
    </div>
    <div>
      <label for="prod-qty">Số lượng
        <input id="prod-qty" name="qty" type="number" min="0" value="<?= e($data['qty']) ?>" required
               <?= isset($errors['qty']) ? 'aria-invalid="true" aria-describedby="err-qty"' : '' ?>>
      </label>
      <?php if (isset($errors['qty'])): ?><p id="err-qty" class="err"><?= e($errors['qty']) ?></p><?php endif; ?>
    </div>
  </div>

  <label for="prod-image">Ảnh sản phẩm (JPG/PNG/WEBP, tối đa 2 MB)
    <input id="prod-image" type="file" name="image" accept="image/*"
           <?= isset($errors['image']) ? 'aria-invalid="true" aria-describedby="err-image"' : '' ?>>
  </label>
  <?php if (isset($errors['image'])): ?><p id="err-image" class="err"><?= e($errors['image']) ?></p><?php endif; ?>

  <?php if (!empty($currentImage)): ?>
    <div class="current-image">
      <img src="<?= e(upload_url('products', $currentImage)) ?>" alt="Ảnh hiện tại">
      <label class="check"><input type="checkbox" name="remove_image" value="1"> Xoá ảnh hiện tại</label>
    </div>
  <?php endif; ?>

  <div class="actions">
    <button class="btn"><?= e($submitLabel) ?></button>
    <a class="btn ghost" href="index.php">Huỷ</a>
  </div>
</form>
