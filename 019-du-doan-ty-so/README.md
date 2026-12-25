# 019-Ma Trận Tỷ Số

Child theme của GeneratePress cho từ khoá “dự đoán tỷ số”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `019-du-doan-ty-so` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /xac-suat/ | Xác suất trận đấu |
| /bang-gia-1x2/ | Tỷ lệ 1X2 |
| /thong-ke/ | Thống kê |
| /ket-qua/ | Kết quả |
| /lich-da-bong/ | Lịch đá bóng |
| /bang-diem/ | Bảng điểm |
| /giai/ | Trang giải |
| /tran-dau/ | Trận đấu |
| /doi-bong/ | Đội bóng |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Ma Trận Tỷ Số › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
