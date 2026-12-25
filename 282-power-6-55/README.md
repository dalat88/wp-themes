# 282-Sáu Năm Lăm

Child theme của GeneratePress cho từ khoá “Power 6/55”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `282-power-6-55` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ket-qua-power-6-55/ | Kết quả Power 6/55 |
| /thong-ke-power-6-55/ | Thống kê Power 6/55 |
| /do-so-power-6-55/ | Dò số Power 6/55 |
| /gio-quay/ | Giờ quay |
| /vietlott-hom-nay/ | Vietlott hôm nay |
| /ket-qua-mega-6-45/ | Kết quả Mega 6/45 |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Sáu Năm Lăm › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
