# 226-Đêm Cúp Tai

Child theme của GeneratePress cho từ khoá “lịch thi đấu Champions League”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `226-lich-thi-dau-champions-league` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /vong-dau/ | Lịch Champions League từng vòng |
| /tong-quan-giai/ | Toàn cảnh Champions League |
| /bang-xep-hang/ | Bảng xếp hạng Champions League |
| /chan-sut/ | Vua phá lưới Champions League |
| /con-so/ | Thống kê Champions League |
| /phong-do/ | Phong độ Champions League |
| /cau-lac-bo/ | Đội bóng |
| /chi-tiet-tran/ | Trận đấu |
| /video-bong-da/ | Video bóng đá |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Đêm Cúp Tai › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
