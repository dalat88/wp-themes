# 034-CaKhia Arena

Lưới trận trực tiếp và khung theo dõi. Dữ liệu từ api.383.im/football, hiển thị theo giờ Việt Nam.

Cài GeneratePress và WordPress 6.8+, PHP 8.2+. Kích hoạt riêng gói cakhia-arena.zip. Theme khai báo 7 trang định tuyến rỗng và các menu, không nhập bài, không chạy lịch viết bài. Dữ liệu màn hình phụ thuộc vào phản hồi và thời gian lưu đệm của nguồn. Trận không có luồng vẫn có thể mở trang thông tin.

Mã nguồn ở theme-src/sites/cakhia-arena và families/cakhia-data. Chỉnh bố cục tại templates/home.php, giao diện tại assets/css/skin.css rồi dựng lại để cập nhật phiên bản CSS/JS.
