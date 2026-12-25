# 192-Tỷ Số Xanh

Child theme của GeneratePress cho từ khoá “tỷ số bóng đá trực tuyến”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `192-ty-so-bong-da-truc-tuyen` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /truc-tiep/ | Tỷ số trực tiếp |
| /lich-dau/ | Lịch đấu |
| /ket-qua/ | Kết quả |
| /thu-hang/ | Thứ hạng |
| /giai-dau/ | Giải đấu |
| /giai/ | Trang giải |
| /tran-dau/ | Trận đấu |
| /doi-bong/ | Đội bóng |
| /vua-pha-luoi/ | Vua phá lưới |
| /ty-le-1x2/ | Tỷ lệ 1X2 |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Tỷ Số Xanh › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
