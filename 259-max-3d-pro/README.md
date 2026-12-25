# 259-Cặp Ba Số

Child theme của GeneratePress cho từ khoá “Max 3D Pro”.

## Cài đặt

1. Cài GeneratePress.
2. Chép thư mục `259-max-3d-pro` vào `wp-content/themes`.
3. Kích hoạt. Theme chỉ khởi tạo trang, chuyên mục và menu.

Không cần plugin và không cần khoá API. Máy chủ phải gọi được `https://api.383.im`.

## Trang dữ liệu

| Đường dẫn | Tên |
|---|---|
| /ket-qua-max-3d-pro/ | Kết quả Max 3D Pro |
| /thong-ke-max-3d-pro/ | Thống kê Max 3D Pro |
| /do-so-max-3d-pro/ | Dò số Max 3D Pro |
| /lich-quay/ | Lịch quay |
| /cac-loai-ve/ | Các loại vé Vietlott |
| /ket-qua-max-3d/ | Kết quả Max 3D |
| /lien-he/ | Liên hệ |
| /nguon-du-lieu/ | Nguồn dữ liệu |

## Nội dung

Bài và trang chưa có nội dung được đặt noindex và không vào sitemap. Khi có nội dung, chúng tự được mở lại.

Trong quản trị, mục Cặp Ba Số › Nội dung có nút chạy thử, cập nhật và khôi phục. Nội dung bạn đã sửa không bị ghi đè.

## Thư mục

- `inc/site.php`: cấu hình
- `inc/api.php`: đọc nguồn dữ liệu và bản lưu
- `inc/modules/look.php`: cách hiển thị riêng của theme
- `templates/home.php`: trang chủ
- `assets/css/theme.css`: giao diện
- `content/`: danh sách trang, chuyên mục, bài và menu; thân bài ở `content/posts`, thân trang ở `content/pages`
