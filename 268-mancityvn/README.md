# 268-ManCityVN

Child theme của GeneratePress cho từ khoá “Manchester City”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `268-mancityvn` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-thi-dau/ | Lịch thi đấu Man City |
| /ket-qua-bong-da/ | Kết quả Man City |
| /bang-xep-hang/ | Bảng xếp hạng của Man City |
| /doi-hinh/ | Đội hình Man City |
| /thong-ke/ | Thống kê Man City |
| /video-bong-da/ | Video Man City |
| /vua-pha-luoi/ | Danh sách ghi bàn |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Các giải |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục ManCityVN › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
