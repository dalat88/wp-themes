# 072-Năm Ba Lăm

Child theme của GeneratePress cho từ khoá “Lotto 5/35”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `072-lotto-5-35` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ket-qua-lotto-5-35/ | Kết quả Lotto 5/35 |
| /thong-ke-lotto-5-35/ | Thống kê Lotto 5/35 |
| /do-so-lotto-5-35/ | Dò số Lotto 5/35 |
| /lich-mo-thuong/ | Lịch mở thưởng |
| /ket-qua-vietlott/ | Kết quả Vietlott |
| /ket-qua-power-6-55/ | Kết quả Power 6/55 |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Năm Ba Lăm › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
