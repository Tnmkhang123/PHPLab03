<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

// 1) Đọc tham số GET (L01, L02, L03)
$q        = trim((string)($_GET['q'] ?? ''));
$category = (string)($_GET['category'] ?? '');
$status   = (string)($_GET['status'] ?? 'open');
$page     = max(1, (int)($_GET['page'] ?? 1));

// 2) Whitelist cho category & status; giá trị lạ bị bỏ qua / về mặc định (L02, T04)
if ($category !== '' && !isset(CATEGORIES[$category])) {
    $category = '';
}
if (!in_array($status, ['open', 'returned', 'all'], true)) {
    $status = 'open';
}

// 3) Thống kê thực từ DB cho banner tổng quan
$statsRows = $pdo->query('SELECT status, COUNT(*) AS cnt FROM items GROUP BY status')->fetchAll();
$openTotal = 0;
$returnedTotal = 0;
foreach ($statsRows as $r) {
    if ($r['status'] === 'open') {
        $openTotal = (int)$r['cnt'];
    } elseif ($r['status'] === 'returned') {
        $returnedTotal = (int)$r['cnt'];
    }
}

// 4) Ghép điều kiện WHERE động; mọi giá trị người dùng qua placeholder
$conditions = [];
$params     = [];

if ($status !== 'all') {
    $conditions[]      = 'i.status = :status';
    $params[':status'] = $status;
}
if ($category !== '') {
    $conditions[]        = 'i.category = :category';
    $params[':category'] = $category;
}
if ($q !== '') {
    // Dùng 2 placeholder riêng vì ATTR_EMULATE_PREPARES => false
    $conditions[]  = '(i.title LIKE :q1 OR i.location LIKE :q2)';
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
}

$where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

// 5) Đếm tổng số tin khớp bộ lọc
$stmt = $pdo->prepare("SELECT COUNT(*) FROM items i $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

$perPage = $config['per_page'];
$pages   = max(1, (int)ceil($total / $perPage));
$page    = min($page, $pages);
$offset  = ($page - 1) * $perPage;

// 6) Lấy 1 trang (8 tin/trang), sắp xếp theo found_date mới nhất (L01, L03)
$sql = "SELECT i.id, i.title, i.category, i.location, i.found_date, i.status, i.photo, u.username
        FROM items i
        JOIN users u ON u.id = i.user_id
        $where
        ORDER BY i.found_date DESC, i.id DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$hasFilter = ($q !== '' || $category !== '' || $status !== 'open');

$pageTitle = 'Đồ thất lạc trong campus';
require __DIR__ . '/partials/header.php';
?>
<section class="hero-banner">
  <div class="hero-copy">
    <h1>Đồ thất lạc trong campus</h1>
    <p>Tìm lại đồ bị rơi trong khuôn viên trường hoặc đăng tin nhặt được để trả lại cho chủ nhân. Hiện có <strong><?= $total ?> tin đăng</strong><?= $q !== '' ? ' khớp với “' . e($q) . '”' : '' ?>.</p>
  </div>
  <div class="hero-right">
    <div class="hero-stats" aria-label="Thống kê tin đăng">
      <div class="hero-stat">
        <strong><?= $openTotal ?></strong>
        <span>Đang chờ chủ</span>
      </div>
      <div class="hero-stat">
        <strong><?= $returnedTotal ?></strong>
        <span>Đã trả lại</span>
      </div>
    </div>
    <?php if ($me): ?>
      <a class="btn btn-hero" href="item_create.php">+ Đăng tin mới</a>
    <?php else: ?>
      <a class="btn btn-hero" href="login.php">Đăng nhập để đăng tin</a>
    <?php endif; ?>
  </div>
</section>

<form class="panel toolbar" method="get" action="index.php">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên món đồ hoặc nơi nhặt (VD: Thư viện, tai nghe...)">
  <select name="category" aria-label="Danh mục">
    <option value="">Tất cả danh mục</option>
    <?php foreach (CATEGORIES as $k => $label): ?>
      <option value="<?= e($k) ?>" <?= $category === $k ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="status" aria-label="Trạng thái">
    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Đang chờ chủ</option>
    <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Đã trả lại</option>
    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Mọi trạng thái</option>
  </select>
  <button class="btn">Lọc</button>
  <?php if ($hasFilter): ?>
    <a class="btn ghost" href="index.php">Xoá lọc</a>
  <?php endif; ?>
</form>

<nav class="filter-chips" aria-label="Lọc nhanh theo danh mục">
  <?php
    $chipBase = array_filter([
        'q'      => $q !== '' ? $q : null,
        'status' => $status !== 'open' ? $status : null,
    ], static fn($v) => $v !== null);
    $allUrl = $chipBase ? ('index.php?' . http_build_query($chipBase)) : 'index.php';
  ?>
  <a class="chip<?= $category === '' ? ' active' : '' ?>" href="<?= e($allUrl) ?>">Tất cả</a>
  <?php foreach (CATEGORIES as $k => $label): ?>
    <?php $chipUrl = 'index.php?' . http_build_query(array_merge($chipBase, ['category' => $k])); ?>
    <a class="chip<?= $category === $k ? ' active' : '' ?>" href="<?= e($chipUrl) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>

<?php if (!$items): ?>
  <div class="panel empty">Không tìm thấy tin đăng nào phù hợp.</div>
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
              <span class="owner-dot" aria-hidden="true"><?= e(mb_substr($item['username'], 0, 1)) ?></span>
              <span><?= e($item['username']) ?></span>
            </span>
            <span class="num"><?= e(format_date_vn($item['found_date'])) ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <?php if ($pages > 1): ?>
    <nav class="pager" aria-label="Phân trang">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php
          $query = array_filter([
              'q'        => $q !== '' ? $q : null,
              'category' => $category !== '' ? $category : null,
              'status'   => $status !== 'open' ? $status : null,
              'page'     => $i,
          ], static fn($v) => $v !== null);
          $url = 'index.php?' . http_build_query($query);
        ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e($url) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
