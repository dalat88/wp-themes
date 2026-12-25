# 160-Lịch Cỏ

Child theme của GeneratePress cho từ khoá “lịch thi đấu bóng đá”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `160-lich-thi-dau-bong-da` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-da-bong/ | Lịch đá bóng |
| /dang-da/ | Đang đá |
| /ket-qua/ | Kết quả |
| /bang-diem/ | Bảng điểm |
| /giai-dau/ | Giải đấu |
| /giai/ | Trang giải |
| /tran-dau/ | Trận đấu |
| /doi-bong/ | Đội bóng |
| /vua-pha-luoi/ | Vua phá lưới |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Lịch Cỏ › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
