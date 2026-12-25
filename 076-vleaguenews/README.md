# 076-VLeagueNews

Child theme của GeneratePress cho từ khoá “tin V-League”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `076-vleaguenews` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /tin-v-league/ | Tin V-League |
| /lich-v-league/ | Lịch V-League |
| /bang-xep-hang/ | BXH V-League |
| /vua-pha-luoi/ | Vua phá lưới V-League |
| /doi-bong/ | Các đội V-League |
| /phong-do/ | Phong độ V-League |
| /highlight/ | Highlight |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Giải đấu |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục VLeagueNews › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
