# 004-TiSoOnline

Child theme của GeneratePress cho từ khoá “tỷ số online”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `004-tisoonline` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /livescore/ | Livescore bóng đá |
| /lich-thi-dau/ | Lịch thi đấu bóng đá |
| /ket-qua-bong-da/ | Kết quả bóng đá |
| /bang-xep-hang/ | Bảng xếp hạng bóng đá |
| /ty-le-keo/ | Tỷ lệ trước trận |
| /phong-do/ | Phong độ các đội bóng |
| /tran-dau/ | Diễn biến trận đấu |
| /cau-lac-bo/ | Câu lạc bộ |
| /giai-dau/ | Giải đấu bóng đá |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục TiSoOnline › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
