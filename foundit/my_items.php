<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);

// Lấy các tin do chính người đang đăng nhập tạo (user_id từ session)
$stmt = $pdo->prepare(
    'SELECT id, title, category, location, found_date, status, photo
     FROM items
     WHERE user_id = ?
     ORDER BY found_date DESC, id DESC'
);
$stmt->execute([$me['id']]);
$items = $stmt->fetchAll();

$totalCount    = count($items);
$openCount     = 0;
$returnedCount = 0;
foreach ($items as $it) {
    if ($it['status'] === 'returned') {
        $returnedCount++;
    } else {
        $openCount++;
    }
}

$pageTitle = 'Tin của tôi';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
  <div>
    <h1>Tin của tôi</h1>
    <p class="muted">Quản lý các tin nhặt được đồ bạn đã đăng tải</p>
  </div>
  <a class="btn" href="item_create.php">+ Đăng tin mới</a>
</section>

<section class="stats-strip" aria-label="Thống kê tin của tôi">
  <div class="stat-tile">
    <span class="stat-label">Tổng tin đã đăng</span>
    <span class="stat-val"><?= $totalCount ?></span>
  </div>
  <div class="stat-tile open">
    <span class="stat-label">Đang chờ chủ</span>
    <span class="stat-val"><?= $openCount ?></span>
  </div>
  <div class="stat-tile returned">
    <span class="stat-label">Đã trả lại</span>
    <span class="stat-val"><?= $returnedCount ?></span>
  </div>
</section>

<?php if (!$items): ?>
  <div class="panel empty">
    Bạn chưa đăng tin nào. <a href="item_create.php">Đăng tin đầu tiên →</a>
  </div>
<?php else: ?>
  <section class="grid">
    <?php foreach ($items as $item): ?>
      <article class="card">
        <a class="thumb" href="item.php?id=<?= (int)$item['id'] ?>">
          <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
          <span class="badge badge-<?= e($item['status']) ?> thumb-badge"><?= e(status_label($item['status'])) ?></span>
        </a>
        <div class="card-body">
          <p class="cat-tag"><?= e(category_label($item['category'])) ?></p>
          <h3><a href="item.php?id=<?= (int)$item['id'] ?>"><?= e($item['title']) ?></a></h3>
          <p class="card-meta">
            <svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span><?= e($item['location']) ?></span>
          </p>
          <div class="card-foot">
            <span class="owner-chip">
              <span class="owner-dot" aria-hidden="true"><?= e(mb_substr($me['username'], 0, 1)) ?></span>
              <span><?= e($me['username']) ?></span>
            </span>
            <span class="num"><?= e(format_date_vn($item['found_date'])) ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
