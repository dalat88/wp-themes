# 164-Trước Giờ G

Child theme của GeneratePress cho từ khoá “tin tức trước trận đấu”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `164-tin-tuc-truoc-tran-dau` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /doi-hinh/ | Đội hình |
| /doi-dau/ | Đối đầu |
| /kha-nang-thang/ | Khả năng thắng |
| /ty-so-truc-tuyen/ | Tỷ số trực tuyến |
| /lich-thi-dau/ | Lịch thi đấu |
| /bang-xep-hang/ | Bảng xếp hạng |
| /trang-giai/ | Trang giải |
| /chi-tiet-tran/ | Trận đấu |
| /cau-lac-bo/ | Đội bóng |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Trước Giờ G › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
