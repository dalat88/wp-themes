# 122-BangXepHang

Child theme của GeneratePress cho từ khoá “bảng xếp hạng bóng đá”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `122-bangxephang` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /bang-xep-hang/ | BXH các giải |
| /phong-do/ | Phong độ các đội |
| /vua-pha-luoi/ | Danh sách ghi bàn |
| /ky-luc-mua-giai/ | Kỷ lục |
| /lich-thi-dau/ | Lịch bóng đá |
| /ket-qua-bong-da/ | Kết quả |
| /doi-bong/ | Các đội |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Các giải |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục BangXepHang › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
