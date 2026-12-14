<?php
// Form dùng chung cho Đăng tin (create) và Sửa tin (edit).
// Cần có: $data (title, category, location, found_date, description), $errors, $submitLabel, $photoRequired;
// tuỳ chọn: $currentPhoto, $cancelUrl.
$cancelUrl = $cancelUrl ?? 'index.php';
$fieldErrors = array_diff_key($errors, ['form' => true]);
?>
<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>

  <?php if ($fieldErrors): ?>
    <div class="alert alert-error" role="alert">
      <p class="error-summary-title">Vui lòng kiểm tra lại các thông tin sau:</p>
      <ul class="error-summary-list">
        <?php foreach ($fieldErrors as $field => $msg): ?>
          <li><a href="#field-<?= e($field) ?>"><?= e($msg) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <label for="field-title">Tiêu đề
    <input id="field-title" name="title" value="<?= e($data['title']) ?>"
           placeholder="VD: Tai nghe không dây màu hồng" required maxlength="120"
           <?= isset($errors['title']) ? 'aria-invalid="true" aria-describedby="err-title"' : '' ?>>
  </label>
  <?php if (isset($errors['title'])): ?><p id="err-title" class="err"><?= e($errors['title']) ?></p><?php endif; ?>

  <div class="row2">
    <div>
      <label for="field-category">Danh mục
        <select id="field-category" name="category" required
                <?= isset($errors['category']) ? 'aria-invalid="true" aria-describedby="err-category"' : '' ?>>
          <option value="">— Chọn —</option>
          <?php foreach (CATEGORIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $data['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php if (isset($errors['category'])): ?><p id="err-category" class="err"><?= e($errors['category']) ?></p><?php endif; ?>
    </div>
    <div>
      <label for="field-found_date">Ngày nhặt được
        <input id="field-found_date" name="found_date" type="date"
               value="<?= e($data['found_date']) ?>" max="<?= e(date('Y-m-d')) ?>" required
               <?= isset($errors['found_date']) ? 'aria-invalid="true" aria-describedby="err-found_date"' : '' ?>>
      </label>
      <?php if (isset($errors['found_date'])): ?><p id="err-found_date" class="err"><?= e($errors['found_date']) ?></p><?php endif; ?>
    </div>
  </div>

  <label for="field-location">Nơi nhặt được
    <input id="field-location" name="location" value="<?= e($data['location']) ?>"
           placeholder="VD: Thư viện tầng 2" required maxlength="100"
           <?= isset($errors['location']) ? 'aria-invalid="true" aria-describedby="err-location"' : '' ?>>
  </label>
  <?php if (isset($errors['location'])): ?><p id="err-location" class="err"><?= e($errors['location']) ?></p><?php endif; ?>

  <label for="field-description">Mô tả (đặc điểm nhận dạng, cách liên hệ nhận lại)
    <textarea id="field-description" name="description" rows="4" required maxlength="1000"
              <?= isset($errors['description']) ? 'aria-invalid="true" aria-describedby="err-description"' : '' ?>><?= e($data['description']) ?></textarea>
  </label>
  <?php if (isset($errors['description'])): ?><p id="err-description" class="err"><?= e($errors['description']) ?></p><?php endif; ?>

  <label for="field-photo">Ảnh món đồ (<?= $photoRequired ? 'bắt buộc' : 'không bắt buộc — bỏ trống để giữ ảnh cũ' ?>) — JPG/PNG/WEBP, tối đa 2 MB
    <input id="field-photo" type="file" name="photo" accept="image/*"
           <?= $photoRequired ? 'required' : '' ?>
           <?= isset($errors['photo']) ? 'aria-invalid="true" aria-describedby="err-photo"' : '' ?>>
  </label>
  <?php if (isset($errors['photo'])): ?><p id="err-photo" class="err"><?= e($errors['photo']) ?></p><?php endif; ?>

  <?php if (!empty($currentPhoto)): ?>
    <div class="current-image">
      <img src="<?= e(upload_url('items', $currentPhoto)) ?>" alt="Ảnh hiện tại của tin đăng">
      <span class="muted small">Ảnh hiện tại. Chọn ảnh mới ở trên nếu muốn thay thế.</span>
    </div>
  <?php endif; ?>

  <div class="actions">
    <button class="btn"><?= e($submitLabel) ?></button>
    <a class="btn ghost" href="<?= e($cancelUrl) ?>">Huỷ</a>
  </div>
</form>
