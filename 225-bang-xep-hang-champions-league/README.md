# 225-Bảng Phân Hạng

Child theme của GeneratePress cho từ khoá “bảng xếp hạng Champions League”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `225-bang-xep-hang-champions-league` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /lich-tung-vong/ | Lịch Champions League từng vòng |
| /toan-canh-mua/ | Toàn cảnh Champions League |
| /bang-diem/ | Bảng xếp hạng Champions League |
| /vua-pha-luoi/ | Vua phá lưới Champions League |
| /thong-ke/ | Thống kê Champions League |
| /phong-do-doi/ | Phong độ Champions League |
| /doi-bong/ | Đội bóng |
| /tran-dau/ | Trận đấu |
| /ty-so-dang-chay/ | Tỷ số đang chạy |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Bảng Phân Hạng › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
