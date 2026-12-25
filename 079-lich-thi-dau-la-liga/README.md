# 079-Nắng La Liga

Child theme của GeneratePress cho từ khoá “lịch thi đấu La Liga”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `079-lich-thi-dau-la-liga` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-tung-vong/ | Lịch La Liga từng vòng |
| /toan-canh-mua/ | Toàn cảnh La Liga |
| /bxh/ | Bảng xếp hạng La Liga |
| /vua-pha-luoi/ | Vua phá lưới La Liga |
| /thong-ke/ | Thống kê La Liga |
| /phong-do-doi/ | Phong độ La Liga |
| /doi-bong/ | Đội bóng |
| /tran-dau/ | Trận đấu |
| /video/ | Video |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Nắng La Liga › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
