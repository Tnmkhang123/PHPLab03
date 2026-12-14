# FoundIt — Campus Lost & Found (PHPLab03)

Ứng dụng web PHP thuần (PDO + MySQL, không framework) cho sinh viên đăng tin nhặt được đồ trong khuôn viên trường, phân quyền 2 lớp (RBAC + Ownership) và upload ảnh an toàn 5 cửa.

## Cấu trúc thư mục

- `database/schema.sql` — Tạo CSDL `foundit`, bảng `users`, `items` và dữ liệu mẫu.
- `config.example.php` — Mẫu cấu hình DB (sao chép thành `config.php`, file `config.php` nằm trong `.gitignore`).
- `lib/` — `bootstrap.php`, `db.php`, `functions.php`, `auth.php`, `upload.php`.
- `partials/` — `header.php`, `footer.php`, `item_form.php`.
- `uploads/` — `items/`, `avatars/` và `.htaccess` chặn thực thi PHP.
- `sample-images/` — Ảnh mẫu để kiểm thử upload (gồm cả `shell.jpg` giả mạo).

## Cách chạy trên localhost (XAMPP)

1. Khởi động **Apache** và **MySQL** trong XAMPP.
2. Import file `database/schema.sql` vào MySQL (qua phpMyAdmin tab SQL hoặc lệnh CLI `mysql -u root < database/schema.sql`).
3. Sao chép `config.example.php` thành `config.php` và chỉnh thông số kết nối DB nếu khác mặc định XAMPP (`root` / mật khẩu rỗng).
4. Mở trình duyệt truy cập:
   - `http://localhost/PHPLab03/foundit/db_test.php` (kiểm tra PDO)
   - `http://localhost/PHPLab03/foundit/index.php` (ứng dụng chính)

## Tài khoản mẫu

| Username | Mật khẩu | Vai trò |
|---|---|---|
| `admin` | `Admin@123` | `admin` |
| `student` | `Student@123` | `user` |
| `lan` | `Student@123` | `user` |
