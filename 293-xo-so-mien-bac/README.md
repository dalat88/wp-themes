# 293-Số Thủ Đô

Child theme của GeneratePress cho từ khoá “xổ số miền Bắc”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `293-xo-so-mien-bac` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /xo-so-mien-bac/ | Xổ số Miền Bắc |
| /thong-ke-xo-so/ | Thống kê hai số cuối |
| /do-ve/ | Dò vé |
| /xo-so-theo-tinh/ | Xổ số theo tỉnh |
| /lich-quay/ | Lịch quay |
| /ket-qua-ba-mien/ | Kết quả ba miền |
| /xo-so-mien-nam/ | Xổ số Miền Nam |
| /xo-so-mien-trung/ | Xổ số Miền Trung |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Số Thủ Đô › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
