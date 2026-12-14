<?php
// Cần có sẵn: $pdo, $pageTitle. Chỉ include SAU khi đã xử lý POST/redirect.
$me = current_user($pdo);
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'FoundIt') ?> · FoundIt</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<a class="skip-link" href="#main-content">Chuyển đến nội dung chính</a>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="index.php">
      <span class="brand-mark" aria-hidden="true">
        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="7"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>
      </span>
      <span>FoundIt</span>
    </a>
    <nav class="nav" aria-label="Điều hướng chính">
      <a href="index.php"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Tin đăng</a>
      <?php if ($me): ?>
        <a href="item_create.php"<?= $currentPage === 'item_create.php' ? ' aria-current="page"' : '' ?>>+ Đăng tin</a>
        <a href="my_items.php"<?= $currentPage === 'my_items.php' ? ' aria-current="page"' : '' ?>>Tin của tôi</a>
      <?php endif; ?>
      <?php if (is_admin($me)): ?>
        <a href="admin_users.php"<?= $currentPage === 'admin_users.php' ? ' aria-current="page"' : '' ?>>Quản lý user</a>
      <?php endif; ?>
    </nav>
    <div class="account">
      <?php if ($me): ?>
        <a class="me" href="profile.php"<?= $currentPage === 'profile.php' ? ' aria-current="page"' : '' ?>>
          <?php if ($me['avatar']): ?>
            <img class="avatar sm" src="<?= e(upload_url('avatars', $me['avatar'])) ?>" alt="">
          <?php else: ?>
            <span class="avatar sm initial" aria-hidden="true"><?= e(mb_substr($me['full_name'], 0, 1)) ?></span>
          <?php endif; ?>
          <span><?= e($me['username']) ?></span>
          <span class="role role-<?= e($me['role']) ?>"><?= e($me['role']) ?></span>
        </a>
        <form method="post" action="logout.php" class="inline">
          <?= csrf_field() ?>
          <button class="btn ghost sm">Đăng xuất</button>
        </form>
      <?php else: ?>
        <a class="btn ghost sm" href="login.php">Đăng nhập</a>
        <a class="btn sm" href="register.php">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main id="main-content" class="wrap">
<?php foreach (take_flashes() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
