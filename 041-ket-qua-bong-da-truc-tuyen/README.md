# 041-Chốt Trận

Child theme của GeneratePress cho từ khoá “kết quả bóng đá trực tuyến”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `041-ket-qua-bong-da-truc-tuyen` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ty-so-dang-chay/ | Tỷ số đang chạy |
| /lich-da-bong/ | Lịch đá bóng |
| /ket-qua-bong-da/ | Kết quả bóng đá |
| /bang-diem/ | Bảng điểm |
| /cac-giai/ | Các giải |
| /xem-giai/ | Trang giải |
| /tran/ | Trận đấu |
| /doi/ | Đội bóng |
| /ghi-ban/ | Danh sách ghi bàn |
| /phong-do-doi/ | Phong độ các đội |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Chốt Trận › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
