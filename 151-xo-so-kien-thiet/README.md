# 151-Vé Kiến Thiết

Child theme của GeneratePress cho từ khoá “xổ số kiến thiết”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `151-xo-so-kien-thiet` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ket-qua-theo-ngay/ | Kết quả theo ngày |
| /cac-dai/ | Các đài |
| /tra-ve-so/ | Tra vé số |
| /tan-suat/ | Tần suất |
| /lich-mo-thuong/ | Lịch mở thưởng |
| /ket-qua-vietlott/ | Kết quả Vietlott |
| /xsmn/ | XSMN mới nhất |
| /xsmt/ | XSMT mới nhất |
| /xsmb/ | XSMB mới nhất |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Vé Kiến Thiết › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
