# 070-Sương London

Child theme của GeneratePress cho từ khoá “lịch thi đấu ngoại hạng Anh”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `070-lich-thi-dau-ngoai-hang-anh` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /cac-vong-dau/ | Lịch Ngoại hạng Anh từng vòng |
| /toan-canh-mua/ | Toàn cảnh Ngoại hạng Anh |
| /bang-diem/ | Bảng xếp hạng Ngoại hạng Anh |
| /ghi-ban/ | Vua phá lưới Ngoại hạng Anh |
| /so-lieu/ | Thống kê Ngoại hạng Anh |
| /phong-do-doi/ | Phong độ Ngoại hạng Anh |
| /doi/ | Đội bóng |
| /tran/ | Trận đấu |
| /xem-video/ | Xem video |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Sương London › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
