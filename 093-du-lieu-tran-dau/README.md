# 093-Hộp Trận

Child theme của GeneratePress cho từ khoá “dữ liệu trận đấu”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `093-du-lieu-tran-dau` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /duong-dan-du-lieu/ | Đường dẫn dữ liệu |
| /cau-truc-dong-tran/ | Cấu trúc một dòng trận |
| /tinh-trang-nguon/ | Tình trạng nguồn |
| /ket-qua-bong-da/ | Kết quả bóng đá |
| /lich-thi-dau/ | Lịch thi đấu |
| /doi-dau/ | Đối đầu |
| /doi-hinh/ | Đội hình ra sân |
| /xem-giai/ | Trang giải |
| /tran/ | Trận đấu |
| /doi/ | Đội bóng |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Hộp Trận › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
