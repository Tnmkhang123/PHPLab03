<?php
declare(strict_types=1);

/* ---------- Whitelist cố định (L02, C01) ---------- */

const CATEGORIES = [
    'electronics' => 'Đồ điện tử',
    'documents'   => 'Giấy tờ / thẻ',
    'wallet'      => 'Ví / tiền',
    'clothing'    => 'Quần áo / balo',
    'other'       => 'Khác',
];

const STATUSES = [
    'open'     => 'Đang chờ chủ',
    'returned' => 'Đã trả lại',
];

/** Escape mọi thứ trước khi in ra HTML (chống XSS — S01). */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Chuyển hướng 303 rồi dừng hẳn (Post/Redirect/Get). */
function redirect_to(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Gọi ở đầu mọi nhánh POST. Sai token -> 403 và dừng. */
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('403 — CSRF token không hợp lệ. Hãy tải lại trang và thử lại.');
    }
}

/* ---------- Flash message (hiện 1 lần sau redirect) ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/* ---------- Format helpers ---------- */

function category_label(string $category): string
{
    return CATEGORIES[$category] ?? 'Khác';
}

function status_label(string $status): string
{
    return STATUSES[$status] ?? $status;
}

function format_date_vn(string $ymd): string
{
    $dt = DateTime::createFromFormat('Y-m-d', $ymd);
    return $dt ? $dt->format('d/m/Y') : $ymd;
}

/* ---------- Validation tin nhặt được đồ (C01 — dùng chung cho create & edit) ---------- */

function validate_item(array $input): array
{
    $errors = [];

    $title       = trim((string)($input['title'] ?? ''));
    $category    = (string)($input['category'] ?? '');
    $location    = trim((string)($input['location'] ?? ''));
    $foundDate   = trim((string)($input['found_date'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));

    $titleLen = mb_strlen($title);
    if ($titleLen < 3 || $titleLen > 120) {
        $errors['title'] = 'Tiêu đề từ 3 đến 120 ký tự.';
    }

    if (!isset(CATEGORIES[$category])) {
        $errors['category'] = 'Vui lòng chọn danh mục hợp lệ.';
    }

    $locLen = mb_strlen($location);
    if ($locLen < 2 || $locLen > 100) {
        $errors['location'] = 'Nơi nhặt được từ 2 đến 100 ký tự.';
    }

    $dt = DateTime::createFromFormat('Y-m-d', $foundDate);
    $dtErrors = DateTime::getLastErrors();
    $validDate = $dt !== false
        && $dt->format('Y-m-d') === $foundDate
        && ($dtErrors === false || ($dtErrors['warning_count'] === 0 && $dtErrors['error_count'] === 0));

    if (!$validDate) {
        $errors['found_date'] = 'Ngày nhặt được không đúng định dạng YYYY-MM-DD.';
    } elseif ($foundDate > date('Y-m-d')) {
        $errors['found_date'] = 'Ngày nhặt được không thể ở tương lai.';
    }

    $descLen = mb_strlen($description);
    if ($descLen < 10 || $descLen > 1000) {
        $errors['description'] = 'Mô tả từ 10 đến 1000 ký tự.';
    }

    return [
        'errors' => $errors,
        'data'   => [
            'title'       => $title,
            'category'    => $category,
            'location'    => $location,
            'found_date'  => $foundDate,
            'description' => $description,
        ],
    ];
}
