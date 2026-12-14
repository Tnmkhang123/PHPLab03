# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **FoundIt (1B — ứng dụng chính):**
  - **Khách / Sinh viên bị mất đồ:** Truy cập công khai để tìm kiếm, lọc theo danh mục và trạng thái nhằm tìm lại tài sản thất lạc trong khuôn viên trường.
  - **Sinh viên nhặt được đồ (role `user`):** Đã đăng nhập để đăng tin kèm ảnh thật, theo dõi tin của mình (`my_items.php`), chỉnh sửa, đánh dấu đã trả lại hoặc xoá tin do chính mình đăng.
  - **Phòng Công tác Sinh viên (role `admin`):** Quản lý mọi tin đăng trong hệ thống và quản lý danh sách người dùng, nâng/hạ vai trò (`admin_users.php`).
- **MiniShop (1A — ứng dụng thực hành mẫu):**
  - **Khách:** Xem danh sách sản phẩm, tìm kiếm, sắp xếp, phân trang.
  - **Người dùng (`user`):** Đăng ký, đăng nhập, cập nhật hồ sơ và ảnh đại diện.
  - **Quản trị viên (`admin`):** Thêm/sửa/xoá sản phẩm kèm ảnh và quản lý vai trò người dùng.
- **Đối tượng đánh giá:** Giảng viên môn PHP / Web Back-end Fundamentals kiểm tra code, ma trận kiểm thử (T01–T16), và bằng chứng chạy thật trên localhost.

## Product Purpose

- **FoundIt:** Giúp sinh viên trong khuôn viên trường đăng tin nhặt được đồ (ví, thẻ sinh viên, chìa khoá, đồ điện tử, quần áo…) và kết nối với chủ nhân để trả lại đồ nhanh chóng, có kiểm soát quyền sở hữu và bảo mật thông tin liên hệ.
- **MiniShop:** Thực hành trọn bộ nền tảng PHP/MySQL thực tế (PDO, CRUD, Prepared Statements, Authentication, RBAC, File Upload) làm cơ sở đối chiếu cho Phần 1A của bài tập PHPLab03.
- **Thành công:** Đáp ứng 100% yêu cầu nghiệp vụ, bảo mật và ma trận kiểm thử PHPLab03, đồng thời đạt trải nghiệm sử dụng rõ ràng, đáng tin cậy như một ứng dụng web triển khai thật trong trường học.

## Positioning

- Khác với bài đăng thất lạc rời rạc trên mạng xã hội, **FoundIt** tổ chức tin nhặt được đồ theo danh mục cố định, mặc định chỉ hiển thị tin đang chờ chủ (`open`), ẩn email người nhặt với khách chưa đăng nhập để tránh spam, và áp dụng phân quyền hai lớp (RBAC + Ownership) kèm xác thực ảnh 5 cửa bằng `finfo`.

## Operating Context

- Chạy trên môi trường localhost XAMPP (Apache + MySQL/MariaDB + PHP 8.x) tại `/Applications/XAMPP/xamppfiles/htdocs/PHPLab03`:
  - FoundIt: `http://localhost/PHPLab03/foundit/` (DB `foundit`)
  - MiniShop: `http://localhost/PHPLab03/minishop/` (DB `minishop`)
- Đi kèm quy trình nộp bài PHPLab03: ảnh minh chứng màn hình, ma trận kiểm thử T01–T16, báo cáo PDF, và GitHub repository (không commit `config.php`).

## Capabilities and Constraints

- **Ràng buộc kỹ thuật bắt buộc:**
  - PHP thuần + MySQL/PDO + CSS thuần; **không dùng framework** (Laravel, CodeIgniter…) hay ORM, **không dùng thư viện frontend bên ngoài**.
  - Ngôn ngữ giao diện và thông báo lỗi: **tiếng Việt**.
  - Mọi câu SQL có dữ liệu người dùng đều dùng Prepared Statement; tên cột/bộ lọc/trạng thái dùng whitelist cố định.
  - Mọi dữ liệu xuất ra HTML đi qua `e()` (`htmlspecialchars`).
  - Đăng xuất, xoá, đổi trạng thái, đổi vai trò chỉ nhận `POST` + CSRF token (`GET` → 405, thiếu/sai CSRF → 403).
  - Upload ảnh đi qua 5 cửa kiểm tra (`error`, `size ≤ 2 MB`, MIME thật bằng `finfo` chỉ nhận JPG/PNG/WEBP, tên ngẫu nhiên `random_bytes`, `move_uploaded_file` + dọn file cũ và chặn thực thi PHP bằng `uploads/.htaccess`).
  - Giữ đầy đủ các endpoint bắt buộc:
    - FoundIt: `index.php`, `item.php`, `item_create.php`, `item_edit.php`, `item_status.php`, `item_delete.php`, `my_items.php`, `register.php`, `login.php`, `logout.php`, `profile.php`, `admin_users.php`, `db_test.php`.
    - MiniShop: `index.php`, `db_test.php`, `register.php`, `login.php`, `logout.php`, `profile.php`, `product_create.php`, `product_edit.php`, `product_delete.php`, `admin_users.php`.
- **Business rules cốt lõi của FoundIt:**
  - A01–A03: Đăng ký luôn role `user`, `password_hash`/`password_verify`, `session_regenerate_id(true)`, thông báo sai đăng nhập chung.
  - L01–L03: Mặc định lọc `open`, tìm `LIKE` theo `title` hoặc `location`, sắp xếp `found_date` mới nhất, phân trang 8 tin/trang (`PARAM_INT`), giữ nguyên bộ lọc trên link trang.
  - D01: `item.php` trả 404 không warning khi `id` sai/không tồn tại; chỉ hiện email người đăng khi đã đăng nhập.
  - C01–C03: Validate độ dài bằng `mb_strlen`, `found_date` định dạng `Y-m-d` và không ở tương lai, `user_id` lấy từ session, ảnh bắt buộc khi đăng mới.
  - O01–O03 & M01: Chỉ chủ tin hoặc admin mới được sửa/xoá/đổi trạng thái (người khác → 403); admin không tự đổi vai trò chính mình; dọn ảnh cũ khi thay hoặc xoá.

## Brand Commitments

- Tên ứng dụng: **FoundIt** (Campus Lost & Found) và **MiniShop**.
- Giọng điệu tiếng Việt trực tiếp, rõ ràng, thân thiện với sinh viên; thông báo lỗi cụ thể theo từng trường (trừ lỗi đăng nhập giữ thông báo chung vì bảo mật).

## Evidence on Hand

- Source code hoàn chỉnh và đã kiểm thử 22/22 test case trên Apache + MySQL:
  - `foundit/database/schema.sql` (3 tài khoản mẫu, 10 tin mẫu: 9 `open` + 1 `returned`)
  - `minishop/database/schema.sql` (2 tài khoản mẫu, 8 sản phẩm mẫu)
  - Ảnh mẫu kiểm thử upload: `foundit/sample-images/` và `minishop/sample-images/` (gồm ảnh hợp lệ, `shell.jpg` giả mạo PHP, `big-photo.jpg` > 2 MB)
  - Ảnh thumbnail cho dữ liệu mẫu FoundIt: `foundit/uploads/items/sample_*.png`
- Không bịa đặt số liệu thống kê người dùng thực, đánh giá hay chứng thực ngoài dữ liệu mẫu trong DB.

## Product Principles

1. **Bảo mật đi trước giao diện:** Không bao giờ chỉ ẩn nút trên UI; mọi quyền truy cập, phương thức HTTP, CSRF và file upload đều phải được kiểm tra chặt ở server.
2. **Dễ quét và tìm nhanh:** Người mất đồ đang vội cần tìm thấy món đồ theo tên, nơi nhặt, danh mục và trạng thái chỉ trong vài giây.
3. **Minh bạch quyền sở hữu & trạng thái:** Người đăng luôn biết tin nào của mình, đang chờ chủ hay đã trả lại, và thao tác quản lý rõ ràng, có xác nhận trước hành động phá huỷ.
4. **Trọn vẹn trong giới hạn thuần:** Tối ưu chất lượng trải nghiệm và cấu trúc mã nguồn trong phạm vi PHP/CSS thuần mà không phụ thuộc framework hay CDN ngoài.
