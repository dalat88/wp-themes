# 154-7M

Theme 7M: cổng dữ liệu bóng đá trình bày như bảng điện tử, nền xám nhạt, thanh đầu trang than đậm, điểm nhấn xanh lá. Có tỷ số, tỷ lệ kèo nhiều thị trường, bảng xếp hạng, video và tin tức.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/154-7m/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class | `sm_…` (PHP), `m7-…` (CSS) |
| Chữ | Inter, tự lưu trên máy chủ |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#00a36c`, Nhấn `#f59e0b`, Trực tiếp `#e5383b`, Đầu trang `#0c1626`, Nền `#f3f5f8` |

## Giao diện

- **Đầu trang:** menu ngang, trận đang đá hiện ngay dưới menu.
- **Bảng trận:** gom theo giải, mỗi trận một dòng có phút, tỷ số, hiệp 1 và kèo.
- **Trang giải:** vòng đấu, bảng xếp hạng, thống kê, cầu thủ, đội bóng trong các thẻ chuyển nhanh.
- **Bài viết, chuyên mục:** khung 1080px, có ảnh đại diện, mục lục và bài liên quan.
- **Điện thoại:** bảng thu gọn cột, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung |
| --- | --- | --- |
| Trang chủ | `/` | Tỷ số trực tiếp và trận trong ngày |
| Trực tiếp | `/truc-tiep-bong-da/` | Lịch phát sóng, phòng xem từng trận |
| Lịch thi đấu | `/lich-thi-dau-bong-da/` | Hôm nay và 7 ngày tới |
| Kết quả | `/ket-qua-bong-da/` | Tỷ số cả trận, hiệp 1, luân lưu |
| Tỷ lệ kèo | `/ty-le-keo-bong-da/` | Châu Á, tài xỉu, 1X2, chẵn lẻ, hai đội ghi bàn |
| Bảng xếp hạng | `/bang-xep-hang/` | Các giải, theo mùa |
| Giải đấu | `/giai-dau/` | Danh sách giải theo quốc gia |
| Video | `/video/` | Tổng hợp trận đấu |
| Trang trận | `/tran-dau/{đội-nhà}-{đội-khách}-{giải}-{id}/` | Diễn biến, đội hình, thống kê, kèo |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Tin tức bóng đá | `/category/tin-tuc-bong-da/` | Tin tức bóng đá trong nước và quốc tế, cập nhật hằng ngày. |
| Nhận định bóng đá | `/category/nhan-dinh-bong-da/` | Nhận định, phân tích phong độ và đội hình trước các trận đấu đáng chú ý. |
| Chuyển nhượng | `/category/chuyen-nhuong/` | Tin chuyển nhượng, tin đồn và các bản hợp đồng chính thức. |

Theme có sẵn 9 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt 7M ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **7M → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 464×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon, màu:** **7M → Giao diện**; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Email liên hệ:** Cài đặt → Tổng quan → Email liên hệ công khai.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của 7M và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **REST:** `/wp-json/7m/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `154-7m/` vào `wp-content/themes/` rồi kích hoạt **154-7M**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **7M** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Logo, favicon, bộ màu |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `SM_SMTP_HOST`, `SM_SMTP_PORT`, `SM_SMTP_SECURE`, `SM_SMTP_USER`, `SM_SMTP_PASS`, `SM_SMTP_FROM`.

## Thành viên

Mọi màn hình là giao diện riêng của theme, không dùng trang đăng nhập gốc của WordPress. Bấm Đăng nhập thì mở cửa sổ ngay trên trang; mở thẳng địa chỉ thì có trang riêng.

| Địa chỉ | Dùng để |
| --- | --- |
| `/dang-nhap/` | Đăng nhập bằng mật khẩu |
| `/dang-nhap-email/` | Đăng nhập bằng mã 6 số |
| `/dang-ky/` | Đăng ký, xác nhận bằng mã 6 số |
| `/quen-mat-khau/` | Nhận mã để đặt lại mật khẩu |
| `/dat-mat-khau/` | Đặt mật khẩu mới, link dùng một lần trong 10 phút |
| `/tai-khoan/` | Hồ sơ, ảnh đại diện, đổi mật khẩu |

- **Tài khoản:** là người dùng WordPress thật, vai trò Người đăng ký, chỉ được tạo sau khi mã đúng. Mỗi email một tài khoản.
- **Tên đăng nhập:** 4 đến 24 ký tự, chữ không dấu, số, dấu chấm hoặc gạch dưới; không dùng tên của ban quản trị.
- **Mật khẩu:** từ 8 ký tự, có cả chữ và số, không trùng tên đăng nhập hoặc email.
- **Đồng ý:** phải đánh dấu đủ 18 tuổi và đồng ý với điều khoản.
- **Chống dò mật khẩu:** sai 5 lần thì khóa 15 phút; trong lúc đó vẫn vào được bằng mã email.
- **Gửi mã:** dịch vụ `otp.1gom.dev`. Máy chủ phải gọi ra được địa chỉ này; tình trạng xem ở màn **Thành viên**.

## Máy chủ

| Thư mục | Nội dung |
| --- | --- |
| `wp-content/cache/154-7m/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/7m-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/154-7m/(data-|search/) { deny all; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/smc/v1/`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Giao diện chung | `assets/css/app.css`, `inc/modules/layout.php` |
| Trang chủ | `templates/home.php` |
| Bảng trận | `parts/matches.php` |
| Trang trận, trang giải | `templates/match.php`, `templates/leagues.php` |
| Bài viết, chuyên mục | `single.php`, `archive.php` |
| Bài tự sinh | `inc/modules/series.php`, `inc/modules/articles.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
