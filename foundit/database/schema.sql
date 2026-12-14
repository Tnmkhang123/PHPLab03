-- FoundIt — Campus Lost & Found (PHPLab03 - Part 1B)
-- Chạy toàn bộ file này trong phpMyAdmin (tab SQL) hoặc:
--   mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS foundit
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foundit;

DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- Bảng người dùng: chỉ lưu password_hash, không lưu mật khẩu thô.
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  full_name     VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  avatar        VARCHAR(100) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bảng tin nhặt được đồ (items)
CREATE TABLE items (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  title       VARCHAR(120) NOT NULL,
  description TEXT         NOT NULL,
  category    ENUM('electronics','documents','wallet','clothing','other') NOT NULL DEFAULT 'other',
  location    VARCHAR(100) NOT NULL,
  found_date  DATE         NOT NULL,
  status      ENUM('open','returned') NOT NULL DEFAULT 'open',
  photo       VARCHAR(100) NOT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_items_status_cat_date (status, category, found_date),
  INDEX idx_items_user (user_id)
) ENGINE=InnoDB;

-- Tài khoản mẫu:
--   admin   / Admin@123   (role admin)
--   student / Student@123 (role user)
--   lan     / Student@123 (role user)
INSERT INTO users (username, email, full_name, password_hash, role) VALUES
('admin',   'admin@foundit.local',   'Phòng Công tác SV', '$2y$10$OtTZQpnIwc0XB6fdDQa4P.fhbCoRJLh087rhg7.c.qvTO3MC1fvoS', 'admin'),
('student', 'student@foundit.local', 'Nguyễn Văn An',     '$2y$10$KoZRav1uYTsw9A76guL5MO299B2oR4S2dI919ZTijbfml8nh7m0wq', 'user'),
('lan',     'lan@foundit.local',     'Lê Thị Lan',        '$2y$10$KoZRav1uYTsw9A76guL5MO299B2oR4S2dI919ZTijbfml8nh7m0wq', 'user');

-- Dữ liệu mẫu: 9 tin open (để kiểm thử phân trang > 8 tin/trang) và 1 tin returned
INSERT INTO items (user_id, title, description, category, location, found_date, status, photo) VALUES
(3, 'Tai nghe không dây hồng',       'Hộp tai nghe không dây màu hồng, còn đủ 2 bên tai nghe. Nhặt được trên bàn tự học.',          'electronics', 'Thư viện tầng 1',    '2026-12-01', 'open',     'sample_earbuds.png'),
(3, 'Áo khoác xanh rêu',             'Áo khoác gió màu xanh rêu size L, trong túi áo không có giấy tờ. Đang gửi tại quầy bảo vệ.',   'clothing',    'Nhà thi đấu',        '2026-11-29', 'open',     'sample_jacket.png'),
(2, 'Sạc laptop 65W',                'Củ sạc laptop USB-C 65W màu đen kèm dây dài 1.5m, để quên ở ổ điện dãy bàn số 3.',            'electronics', 'Phòng máy C3.05',    '2026-11-28', 'open',     'sample_charger.png'),
(3, 'Bình nước giữ nhiệt xanh',      'Bình giữ nhiệt màu xanh dương nhạt dung tích 500ml, có dán sticker hình mèo ở đáy bình.',      'other',       'Phòng học A2.01',    '2026-11-27', 'open',     'sample_bottle.png'),
(2, 'Ô gấp màu tím',                 'Ô gấp gọn màu tím pastel, tay cầm nhựa trắng, bỏ quên ở hàng ghế cuối hội trường.',            'other',       'Hội trường B',       '2026-11-26', 'open',     'sample_umbrella.png'),
(2, 'Chùm chìa khoá 3 chiếc',        'Chùm 3 chìa khoá gồm 1 chìa xe máy và 2 chìa phòng trọ, có móc khoá hình tròn màu vàng.',       'other',       'Bãi xe máy cổng 2',  '2026-11-24', 'open',     'sample_keys.png'),
(3, 'Thẻ sinh viên khoa CNTT',       'Thẻ sinh viên ngành Công nghệ thông tin, có bọc nhựa trong suốt kèm dây đeo màu xanh.',         'documents',   'Thư viện tầng 2',    '2026-11-22', 'open',     'sample_card.png'),
(2, 'Ví da màu nâu có thẻ ATM',      'Ví da nam màu nâu gập đôi, bên trong có 1 thẻ ATM và ít tiền lẻ. Liên hệ để đối chiếu tên.',   'wallet',      'Căng tin khu A',     '2026-11-20', 'open',     'sample_wallet.png'),
(3, 'Balo laptop màu xám',           'Balo vải màu xám đậm, bên trong có vở ghi chép môn Cơ sở dữ liệu và bút bi.',                  'clothing',    'Hành lang nhà B1',   '2026-11-18', 'open',     'sample_backpack.png'),
(2, 'Chuột không dây Logitech đen',  'Chuột không dây màu đen kèm đầu thu USB, chủ nhân đã đến nhận lại tại phòng CTSV.',             'electronics', 'Phòng máy C2.02',    '2026-11-15', 'returned', 'sample_mouse.png');
