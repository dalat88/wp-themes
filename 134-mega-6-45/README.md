# 134-Sáu Bốn Lăm

Child theme của GeneratePress cho từ khoá “Mega 6/45”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `134-mega-6-45` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ket-qua-mega-6-45/ | Kết quả Mega 6/45 |
| /thong-ke-mega-6-45/ | Thống kê Mega 6/45 |
| /do-so-mega-6-45/ | Dò số Mega 6/45 |
| /lich-quay/ | Lịch quay |
| /cac-loai-ve/ | Các loại vé Vietlott |
| /ket-qua-power-6-55/ | Kết quả Power 6/55 |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Sáu Bốn Lăm › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
