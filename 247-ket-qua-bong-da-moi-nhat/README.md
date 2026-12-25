# 247-Còi Mãn Cuộc

Child theme của GeneratePress cho từ khoá “kết quả bóng đá mới nhất”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `247-ket-qua-bong-da-moi-nhat` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ty-so-truc-tuyen/ | Tỷ số trực tuyến |
| /lich-dau/ | Lịch đấu |
| /da-ket-thuc/ | Đã kết thúc |
| /thu-hang/ | Thứ hạng |
| /danh-sach-giai/ | Danh sách giải |
| /trang-giai/ | Trang giải |
| /chi-tiet-tran/ | Trận đấu |
| /cau-lac-bo/ | Đội bóng |
| /chan-sut/ | Chân sút hàng đầu |
| /con-so/ | Con số mùa giải |
| /video-bong-da/ | Video bóng đá |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Còi Mãn Cuộc › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
