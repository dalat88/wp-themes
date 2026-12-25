# 266-TipBongDa

Child theme của GeneratePress cho từ khoá “tip bóng đá”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `266-tipbongda` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /tip-bong-da/ | Tip bóng đá hôm nay |
| /ty-le-keo/ | Bảng tỷ lệ kèo |
| /du-doan-bong-da/ | Xác suất thắng hoà thua |
| /phong-do/ | Phong độ các đội |
| /du-doan-ti-so/ | Tỷ số dễ xảy ra |
| /ket-qua-bong-da/ | Kết quả |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Các giải |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục TipBongDa › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
