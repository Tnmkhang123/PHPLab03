<?php
require __DIR__ . '/lib/bootstrap.php';
$me   = current_user($pdo);
$item = find_item_or_404($pdo, $_GET['id'] ?? null);

$canManage = can_manage_item($me, $item);

$pageTitle = $item['title'];
require __DIR__ . '/partials/header.php';
?>
<a class="back-link" href="index.php">
  <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="m15 18-6-6 6-6"></path>
  </svg>
  <span>Danh sách tin</span>
</a>

<section class="detail">
  <div class="detail-photo">
    <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>">
  </div>

  <div class="panel detail-info">
    <p class="cat-tag"><?= e(category_label($item['category'])) ?></p>
    <h1><?= e($item['title']) ?></h1>
    <span class="badge badge-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span>

    <table class="meta-list">
      <tr>
        <th>Nơi nhặt được</th>
        <td><?= e($item['location']) ?></td>
      </tr>
      <tr>
        <th>Ngày nhặt được</th>
        <td><?= e(format_date_vn($item['found_date'])) ?></td>
      </tr>
      <tr>
        <th>Người đăng</th>
        <td><?= e($item['owner_name']) ?> (@<?= e($item['owner_username']) ?>)</td>
      </tr>
      <?php if ($me !== null): ?>
        <tr>
          <th>Liên hệ</th>
          <td><a href="mailto:<?= e($item['owner_email']) ?>"><?= e($item['owner_email']) ?></a></td>
        </tr>
      <?php endif; ?>
    </table>

    <div class="desc-box"><?= e($item['description']) ?></div>

    <?php if ($me === null): ?>
      <div class="contact-hint">
        <a href="login.php"><strong>Đăng nhập</strong></a> để xem email liên hệ của người nhặt được.
      </div>
    <?php endif; ?>

    <?php if ($canManage): ?>
      <div class="detail-actions">
        <a class="btn ghost" href="item_edit.php?id=<?= (int)$item['id'] ?>">Sửa</a>

        <form method="post" action="item_status.php" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn">
            <?php if ($item['status'] === 'open'): ?>
              <svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              <span>Đánh dấu đã trả</span>
            <?php else: ?>
              <svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5"></path></svg>
              <span>Mở lại tin</span>
            <?php endif; ?>
          </button>
        </form>

        <form method="post" action="item_delete.php" class="inline"
              onsubmit="return confirm('Bạn chắc chắn muốn xoá tin đăng này?');">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn danger">Xoá</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
