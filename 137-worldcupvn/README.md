# 137-WorldCupVN

Child theme của GeneratePress cho từ khoá “World Cup”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `137-worldcupvn` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-world-cup/ | Lịch và kết quả World Cup 2026 |
| /bang-dau-world-cup/ | Bảng đấu World Cup 2026 |
| /vua-pha-luoi/ | Vua phá lưới World Cup |
| /ky-luc-mua-giai/ | Kỷ lục World Cup 2026 |
| /lich-su-vo-dich/ | Các nhà vô địch |
| /lich-thi-dau/ | Lịch thi đấu |
| /highlight/ | Highlight bóng đá |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Các giải |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục WorldCupVN › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
