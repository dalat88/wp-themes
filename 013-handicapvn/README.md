# 013-HandicapVN

Child theme của GeneratePress cho từ khoá “kèo châu Á”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `013-handicapvn` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /keo-chau-a/ | Kèo châu Á |
| /keo-hiep-1/ | Kèo hiệp 1 |
| /keo-live/ | Tỷ lệ kèo trực tuyến |
| /soi-keo/ | Soi kèo bóng đá |
| /phong-do/ | Phong độ gần đây |
| /ket-qua-bong-da/ | Kết quả các trận |
| /thuat-ngu-bong-da/ | Thuật ngữ |
| /tran-dau/ | Trận đấu |
| /cau-lac-bo/ | Trang đội bóng |
| /giai-dau/ | Danh sách giải |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục HandicapVN › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
