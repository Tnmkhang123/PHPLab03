# PHPLab03 — MiniShop & FoundIt (Campus Lost & Found)

Bài thực hành **PHP / Web Back-end Fundamentals (PHPLab03)**: xây dựng ứng dụng web PHP thuần + MySQL/PDO (không framework, không ORM) áp dụng **CRUD, Prepared Statements, Authentication, Authorization (RBAC + Ownership), CSRF và File Upload an toàn 5 cửa**.

## Cấu trúc dự án

```text
PHPLab03/
├── minishop/                # Phần 1A — Ứng dụng thực hành mẫu MiniShop
│   ├── database/schema.sql
│   ├── lib/                 # bootstrap, db, functions, auth, upload
│   ├── partials/            # header, footer, product_form
│   ├── uploads/             # .htaccess chặn PHP + products/ + avatars/
│   ├── sample-images/       # ảnh kiểm thử (gồm shell.jpg & big-photo.jpg)
│   └── *.php                # index, db_test, register, login, logout, profile, product_*, admin_users
├── foundit/                 # Phần 1B — Ứng dụng chính FoundIt (Campus Lost & Found)
│   ├── database/schema.sql
│   ├── lib/                 # bootstrap, db, functions, auth (RBAC + Ownership), upload (5 cửa)
│   ├── partials/            # header, footer, item_form
│   ├── uploads/             # .htaccess chặn PHP + items/ + avatars/
│   ├── sample-images/       # ảnh kiểm thử (gồm shell.jpg & big-photo.jpg)
│   └── *.php                # index, item, item_create, item_edit, item_status, item_delete, my_items, auth, admin_users
├── PRODUCT.md               # Đặc tả ngữ cảnh sản phẩm
├── AGENTS.md                # Hướng dẫn quy trình kiểm duyệt UI/UX
└── .gitignore               # Chặn commit config.php và file upload người dùng
```

## Yêu cầu môi trường

- PHP 8.1+ (có extension `pdo_mysql`, `fileinfo`, `mbstring`)
- MySQL / MariaDB (khuyến nghị XAMPP)

## Hướng dẫn cài đặt & chạy trên Localhost

1. **Clone repository** vào thư mục `htdocs` của XAMPP:
   ```bash
   git clone https://github.com/Tnmkhang123/PHPLab03.git
   ```
2. **Khởi động Apache và MySQL** trong XAMPP.
3. **Import cơ sở dữ liệu** (qua phpMyAdmin tab SQL hoặc terminal):
   ```bash
   mysql -u root < minishop/database/schema.sql
   mysql -u root < foundit/database/schema.sql
   ```
4. **Tạo file cấu hình `config.php`** từ file mẫu (file `config.php` không được đẩy lên GitHub để bảo mật):
   ```bash
   cp minishop/config.example.php minishop/config.php
   cp foundit/config.example.php foundit/config.php
   ```
   *(Chỉnh thông số `host`, `port`, `user`, `pass` nếu khác mặc định XAMPP: `127.0.0.1`, `3306`, `root`, mật khẩu rỗng.)*
5. **Cấp quyền ghi** cho thư mục `uploads/` nếu chạy trên macOS/Linux:
   ```bash
   chmod 777 foundit/uploads/items foundit/uploads/avatars minishop/uploads/products minishop/uploads/avatars
   ```
6. **Truy cập trên trình duyệt:**
   - **FoundIt (Phần 1B):** `http://localhost/PHPLab03/foundit/index.php` (kiểm tra PDO: `.../foundit/db_test.php`)
   - **MiniShop (Phần 1A):** `http://localhost/PHPLab03/minishop/index.php` (kiểm tra PDO: `.../minishop/db_test.php`)

## Tài khoản mẫu

| Ứng dụng | Username | Mật khẩu | Vai trò |
|---|---|---|---|
| MiniShop & FoundIt | `admin` | `Admin@123` | `admin` |
| MiniShop & FoundIt | `student` | `Student@123` | `user` |
| FoundIt | `lan` | `Student@123` | `user` |

## Điểm nhấn kỹ thuật & bảo mật

- **PDO chuẩn:** `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`, bắt `PDOException` ghi `error_log` và không lộ lỗi nội bộ.
- **Chống SQL Injection:** Toàn bộ câu truy vấn có dữ liệu người dùng dùng Prepared Statements; danh mục, trạng thái, sắp xếp dùng whitelist cố định; `LIMIT/OFFSET` bind kiểu `PDO::PARAM_INT`.
- **Xác thực & Phân quyền 2 lớp:** `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, đăng xuất `POST + CSRF`, kiểm tra quyền RBAC (`admin`/`user`) và Ownership (`can_manage_item()` + hàm gác cửa `require_manage_item()` trả đúng HTTP `404` / `403` / `405`).
- **Upload ảnh an toàn 5 cửa:** Kiểm tra mã lỗi upload → dung lượng ≤ 2 MB → MIME thật bằng `finfo` (JPG/PNG/WEBP) → tên file ngẫu nhiên `random_bytes` → `move_uploaded_file()` kèm `uploads/.htaccess` chặn chạy PHP và tự xoá ảnh cũ khi thay/xoá.
- **Chống XSS & CSRF:** Mọi dữ liệu hiển thị HTML đi qua `e()` (`htmlspecialchars`); mọi thao tác thay đổi dữ liệu bắt buộc `POST` + `verify_csrf()`.
