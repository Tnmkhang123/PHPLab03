<?php
declare(strict_types=1);
// Authentication (bạn là ai?) và Authorization (RBAC + Ownership).

/** Ghi người dùng vào session sau khi password_verify thành công (A03). */
function login_user(array $user): void
{
    session_regenerate_id(true);            // mã session mới: chống session fixation
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}

/** Xoá ở cả hai đầu: dữ liệu server và cookie ở trình duyệt (A03). */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Người dùng đang đăng nhập (đọc lại từ DB mỗi request).
 * Đọc lại để role/avatar luôn mới nhất, và tài khoản đã bị xoá thì coi như đăng xuất.
 */
function current_user(PDO $pdo): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    if (empty($_SESSION['user_id'])) {
        return $cache = null;
    }
    $stmt = $pdo->prepare('SELECT id, username, email, full_name, role, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        logout_user();
        return $cache = null;
    }
    $_SESSION['role'] = $user['role'];      // đồng bộ khi admin vừa đổi quyền
    return $cache = $user;
}

/** Canh cửa 1: chưa đăng nhập -> về login.php (303). */
function require_login(PDO $pdo): array
{
    $user = current_user($pdo);
    if ($user === null) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect_to('login.php');
    }
    return $user;
}

/** Canh cửa 2 (RBAC): đã đăng nhập nhưng sai vai trò -> 403 Forbidden. */
function require_role(PDO $pdo, string $role): array
{
    $user = require_login($pdo);
    if ($user['role'] !== $role) {
        render_http_error($pdo, 403, '403', 'Bạn đã đăng nhập nhưng không có quyền truy cập trang này.');
    }
    return $user;
}

function is_admin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin';
}

/**
 * Kiểm tra quyền quản lý tin (O01 — Ownership + RBAC):
 * chỉ chủ tin đăng hoặc admin mới được sửa / xoá / đổi trạng thái.
 */
function can_manage_item(?array $user, array $item): bool
{
    if ($user === null) {
        return false;
    }
    return $user['role'] === 'admin' || (int)$user['id'] === (int)$item['user_id'];
}

/** Render trang lỗi HTTP (403 / 404) dùng chung giao diện rồi dừng. */
function render_http_error(PDO $pdo, int $code, string $heading, string $message): never
{
    http_response_code($code);
    $pageTitle = (string)$code;
    require __DIR__ . '/../partials/header.php';
    echo '<section class="panel center error-box">'
        . '<h1>' . e($heading) . '</h1>'
        . '<p class="muted">' . e($message) . '</p>'
        . '<p><a class="btn" href="index.php">Về danh sách</a></p>'
        . '</section>';
    require __DIR__ . '/../partials/footer.php';
    exit;
}

/** Tìm tin theo id (JOIN users); id sai hoặc không tồn tại -> HTTP 404 (D01). */
function find_item_or_404(PDO $pdo, mixed $rawId): array
{
    $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $item = false;
    if ($id !== false) {
        $stmt = $pdo->prepare(
            'SELECT i.*, u.username AS owner_username, u.full_name AS owner_name, u.email AS owner_email
             FROM items i
             JOIN users u ON u.id = i.user_id
             WHERE i.id = ?'
        );
        $stmt->execute([$id]);
        $item = $stmt->fetch();
    }
    if (!$item) {
        render_http_error($pdo, 404, '404', 'Tin đăng không tồn tại hoặc đã bị xoá.');
    }
    return $item;
}

/**
 * Hàm gác cửa cho sửa / xoá / đổi trạng thái (O01):
 * 1) Phải đăng nhập (303 -> login)
 * 2) Tìm tin theo id (404 nếu không có)
 * 3) Kiểm tra can_manage_item() (403 nếu không phải chủ tin hoặc admin)
 */
function require_manage_item(PDO $pdo, mixed $rawId): array
{
    $me   = require_login($pdo);
    $item = find_item_or_404($pdo, $rawId);
    if (!can_manage_item($me, $item)) {
        render_http_error($pdo, 403, '403', 'Bạn chỉ được sửa hoặc xoá tin đăng của chính mình.');
    }
    return $item;
}
