# AGENTS.md — Hướng dẫn kết hợp Skill cho PHPLab03

Tài liệu này hướng dẫn AI agent làm việc trong dự án **PHPLab03** (`foundit/` và `minishop/`) cách kết hợp hiệu quả 2 skill UI/UX đã cài trong `.agents/skills/`: **`impeccable`** và **`ui-ux-pro-max`**.

---

## 1. Ngữ cảnh dự án & Ràng buộc bất di bất dịch

- **Nguồn sự thật sản phẩm:** Luôn đọc [PRODUCT.md](./PRODUCT.md) trước khi thiết kế hoặc chỉnh sửa giao diện.
- **Hai ứng dụng trong workspace:**
  - `foundit/` — **FoundIt (Campus Lost & Found)**, bài toán chính Phần 1B (chế độ giao diện: **Operate**).
  - `minishop/` — **MiniShop**, bài thực hành mẫu Phần 1A (chế độ giao diện: **Operate**).
- **Ràng buộc kỹ thuật bắt buộc (không được phá vỡ khi chỉnh UI):**
  - PHP thuần + MySQL/PDO + CSS thuần; **không dùng framework** (Laravel, Tailwind CDN, Bootstrap CDN, v.v.).
  - Giao diện và thông báo lỗi bằng **tiếng Việt**.
  - Giữ nguyên toàn bộ endpoint, tên trường `name="..."`, CSRF token (`csrf_field()`), Prepared Statements, escape `e()`, và logic phân quyền 2 lớp (RBAC + Ownership) + upload 5 cửa.
  - Không commit `config.php`; giữ sạch các file kiểm thử trong `sample-images/`.

---

## 2. Phân vai giữa 2 Skill (không chồng chéo)

| Skill | Đường dẫn | Vai trò chính | Khi nào dùng |
|---|---|---|---|
| **Impeccable** | `.agents/skills/impeccable/SKILL.md` | **Design Director & Quy trình thực thi** — định hướng chất lượng craft, chế độ bề mặt (Operate), cấu trúc `PRODUCT.md`/`DESIGN.md`, và các lệnh chỉnh sửa có mục tiêu (`polish`, `critique`, `audit`, `layout`, `clarify`, `harden`, `adapt`, `document`). | Dùng cho **mọi tác vụ thiết kế, đánh giá, tinh chỉnh hoặc chuẩn hoá UI**. |
| **UI/UX Pro Max** | `.agents/skills/ui-ux-pro-max/SKILL.md` | **Kho tri thức & Tra cứu chuẩn UX/A11y** — cung cấp dữ liệu tra cứu cục bộ (141 UX guidelines, accessibility, bảng màu, typography, form feedback, responsive, SVG icons) qua script Python không cần mạng. | Dùng để **tra cứu chuẩn cụ thể** (contrast, focus state, form validation UX, touch target, responsive) và đối chiếu checklist trước khi bàn giao. |

**Nguyên tắc phân giải xung đột:**
1. **Ràng buộc của đề bài PHPLab03 & `PRODUCT.md` luôn ưu tiên cao nhất** (ví dụ: không thêm CDN/framework ngoài dù một gợi ý thiết kế đề xuất).
2. **Impeccable** quyết định **quy trình, phạm vi chỉnh sửa (refinement vs redesign) và hướng thẩm mỹ tổng thể**.
3. **UI/UX Pro Max** cung cấp **tiêu chuẩn kỹ thuật có kiểm chứng** (accessibility, trạng thái tương tác, nhịp chữ, form error UX) và **pre-delivery checklist**.

---

## 3. Quy trình kết hợp chuẩn (4 bước)

### Bước 1 — Nạp ngữ cảnh (`Impeccable`)
- Đọc `PRODUCT.md` (và `DESIGN.md` nếu đã tạo).
- Xác định phạm vi: **Refinement** (giữ bản sắc hiện tại, chỉ nâng cấp độ sắc nét/UX) hay **Redesign** (thay toàn bộ ngôn ngữ thị giác).
- Nếu sắp sửa code UI, **bắt buộc đọc** `.agents/skills/impeccable/reference/craft-floor.md`.
- Nếu người dùng gọi lệnh cụ thể (ví dụ `polish`, `audit`, `critique`, `layout`, `clarify`, `harden`), đọc đúng playbook tương ứng trong `.agents/skills/impeccable/reference/`.

### Bước 2 — Tra cứu tiêu chuẩn có mục tiêu (`UI/UX Pro Max`)
Chạy công cụ tìm kiếm cục bộ cho đúng vấn đề đang xử lý (tránh tìm chung chung):

```bash
# Tra cứu UX / Accessibility cụ thể (ví dụ: form validation, focus ring, empty state)
python3 .agents/skills/ui-ux-pro-max/scripts/search.py "error summary validation" --domain ux
python3 .agents/skills/ui-ux-pro-max/scripts/search.py "focus visible keyboard" --domain ux

# Tra cứu bảng màu / typography / style khi cần định hình hệ thống thiết kế
python3 .agents/skills/ui-ux-pro-max/scripts/search.py "minimal utilitarian clean" --domain style
python3 .agents/skills/ui-ux-pro-max/scripts/search.py "high contrast accessible" --domain color
```

- Chỉ áp dụng kết quả phù hợp với **PHP/HTML/CSS thuần** và chế độ **Operate** (quét nhanh, rõ ràng, ít nhiễu).
- Nếu cần danh sách quy tắc đầy đủ theo mức ưu tiên 1→10, đọc `.agents/skills/ui-ux-pro-max/references/quick-reference.md`.

### Bước 3 — Thực thi chỉnh sửa UI (CSS/PHP partials)
- Áp dụng đồng thời tiêu chuẩn từ `craft-floor.md` (Impeccable) và các quy tắc ưu tiên cao của UI/UX Pro Max:
  - **Accessibility (Ưu tiên #1):** Tỷ lệ tương phản ≥ 4.5:1, giữ `focus-visible` rõ ràng, đủ `alt` / `aria-label`, điều hướng bàn phím mượt.
  - **Touch & Interaction (#2):** Nút/link đủ vùng bấm, có trạng thái `:hover`, `:focus-visible`, `:active`, transition mượt và tôn trọng `prefers-reduced-motion`.
  - **Forms & Feedback (#8):** Nhãn rõ ràng, lỗi hiển thị sát từng trường (`<p class="err">`), phân biệt rõ thông báo thành công / lỗi / cảnh báo.
  - **Layout & Responsive (#5):** Không tràn ngang ở mobile/tablet/desktop; giữ lưới 8 tin/trang (FoundIt) và 6 sản phẩm/trang (MiniShop) cân đối.
  - **Icon & Polish:** Ưu tiên SVG inline gọn nhẹ thay cho emoji khi nâng cấp giao diện chuyên nghiệp.

### Bước 4 — Kiểm duyệt & Xác minh trước khi bàn giao
1. Đối chiếu checklist bàn giao trong `.agents/skills/ui-ux-pro-max/references/pro-rules.md`.
2. Kiểm tra cú pháp toàn bộ file PHP vừa sửa bằng `/Applications/XAMPP/xamppfiles/bin/php -l <file>`.
3. Đảm bảo không phá vỡ bất kỳ chức năng/bảo mật nào (CSRF, 403, 404, 405, upload 5 cửa, giữ bộ lọc khi phân trang).

---

## 4. Công thức nhanh theo tình huống

| Nhu cầu người dùng | Cách kết hợp 2 skill |
|---|---|
| **"Đánh giá giao diện FoundIt"** | Dùng `impeccable` (`reference/critique.md`) để chấm điểm UX tổng thể + `ui-ux-pro-max` (`--domain ux`) để đối chiếu các lỗi A11y/form cụ thể. |
| **"Làm đẹp / polish giao diện trước khi chụp báo cáo"** | Đọc `impeccable/reference/polish.md` + `craft-floor.md`; tra `ui-ux-pro-max/references/pro-rules.md` để chốt contrast, focus ring, spacing và responsive. |
| **"Chuẩn hoá hệ thống thiết kế (DESIGN.md)"** | Dùng `impeccable` (`reference/document.md`) để trích xuất token từ `assets/style.css` sang `DESIGN.md`, kết hợp kiểm tra token ngữ nghĩa bằng `ui-ux-pro-max`. |
| **"Cải thiện form đăng tin & thông báo lỗi"** | Dùng `impeccable` (`reference/clarify.md` + `harden.md`) + `ui-ux-pro-max` query `"form validation error"` (`--domain ux`). |
| **"Tối ưu responsive cho mobile"** | Dùng `impeccable` (`reference/adapt.md`) + `ui-ux-pro-max` query `"responsive mobile layout"` (`--domain ux`). |
| **"Chỉ sửa logic PHP / SQL / bảo mật"** | **Bỏ qua cả 2 skill** — tập trung trực tiếp vào backend PHP/PDO và chạy kiểm thử. |
