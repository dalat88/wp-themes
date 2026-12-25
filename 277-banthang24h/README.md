# 277-BanThang24h

Child theme của GeneratePress cho từ khoá “bàn thắng đẹp”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `277-banthang24h` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ban-thang-dep/ | Bàn thắng đẹp |
| /vua-pha-luoi/ | Vua phá lưới |
| /xem-lai-bong-da/ | Xem lại bóng đá |
| /cau-thu-hay-nhat/ | Cầu thủ hay nhất |
| /ket-qua-bong-da/ | Kết quả bóng đá |
| /ky-luc-mua-giai/ | Kỷ lục mùa giải |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Giải đấu |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục BanThang24h › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
