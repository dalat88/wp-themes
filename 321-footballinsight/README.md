# 321-FootballInsight

Child theme của GeneratePress cho từ khoá “phân tích bóng đá”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `321-footballinsight` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /thong-ke-tran-dau/ | Thống kê |
| /so-do-chien-thuat/ | Sơ đồ chiến thuật |
| /cau-thu-hay-nhat/ | Cầu thủ hay nhất |
| /phan-tich-tran-dau/ | Phân tích trước trận |
| /ky-luc-mua-giai/ | Kỷ lục mùa giải |
| /phong-do/ | Phong độ |
| /bang-xep-hang/ | Bảng xếp hạng |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Giải đấu |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục FootballInsight › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
