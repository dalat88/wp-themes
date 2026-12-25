# 255-Ligue1VN

Child theme của GeneratePress cho từ khoá “Ligue 1”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `255-ligue1vn` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-thi-dau/ | Lịch thi đấu Ligue 1 |
| /bang-xep-hang/ | Bảng xếp hạng Ligue 1 |
| /vua-pha-luoi/ | Vua phá lưới Ligue 1 |
| /doi-bong/ | Các đội Ligue 1 |
| /thong-ke-tran-dau/ | Thống kê Ligue 1 |
| /ky-luc-mua-giai/ | Kỷ lục Ligue 1 |
| /ty-le-keo/ | Tỷ lệ kèo |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Giải đấu |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Ligue1VN › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
