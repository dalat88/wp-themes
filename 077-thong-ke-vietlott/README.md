# 077-Biểu Đồ Bóng

Child theme của GeneratePress cho từ khoá “thống kê Vietlott”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `077-thong-ke-vietlott` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /vietlott-hom-nay/ | Vietlott hôm nay |
| /thong-ke-vietlott/ | Thống kê Vietlott |
| /gio-quay/ | Giờ quay |
| /ket-qua-power-6-55/ | Kết quả Power 6/55 |
| /ket-qua-mega-6-45/ | Kết quả Mega 6/45 |
| /ket-qua-lotto-5-35/ | Kết quả Lotto 5/35 |
| /ket-qua-max-3d/ | Kết quả Max 3D |
| /ket-qua-max-3d-pro/ | Kết quả Max 3D Pro |
| /ket-qua-keno/ | Kết quả Keno |
| /ket-qua-bingo18/ | Kết quả Bingo18 |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Biểu Đồ Bóng › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
