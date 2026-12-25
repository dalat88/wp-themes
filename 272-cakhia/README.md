# 272-CaKhia TV

Theme CaKhia TV: xem trực tiếp bóng đá có bình luận viên tiếng Việt, kèm tỷ số, lịch, kết quả, bảng xếp hạng và bài soi kèo. Nền đen ấm, điểm nhấn cam và vàng.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/272-cakhia/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class | `ck_…` (PHP), `ck-…` (CSS) |
| Chữ | Be Vietnam Pro, tự lưu trên máy chủ |
| Nền | Nền tối |
| Màu | Chính `#ff9a1f`, Nhấn `#ffc83d`, Trực tiếp `#ff2e55`, Nền `#080607`, Chữ `#f6f1ec` |

## Giao diện

- **Trang chủ:** khung phát lớn, danh sách trận bên phải; bấm trận nào thì khung phát đổi sang trận đó.
- **Phòng trận:** khung phát, chọn bình luận viên, tỷ số cập nhật tại chỗ, thông tin trận và bảng xếp hạng.
- **Lịch, kết quả:** thanh ngày trượt ngang, đổi ngày không tải lại trang.
- **Soi kèo:** thẻ bài có ảnh; trong bài có phong độ, đối đầu và dự đoán.
- **Điện thoại:** thanh tab dưới đáy, khung phát cao theo màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung |
| --- | --- | --- |
| Trang chủ | `/` | Khung phát và trận nổi bật |
| Trực tiếp | `/truc-tiep/` | Trận đang phát, đang đá |
| Lịch thi đấu | `/lich-thi-dau/` | 10 ngày tới, theo ngày |
| Kết quả | `/ket-qua-bong-da/` | 10 ngày qua |
| Bảng xếp hạng | `/bang-xep-hang/` | Từng giải |
| Giải đấu | `/giai-dau/` | Danh sách giải |
| Video | `/video/` | Video bóng đá |
| Phòng trận | `/truc-tiep-bong-da/{giải}-{đội-nhà}-vs-{đội-khách}-{id}/` | Xem trực tiếp và số liệu |

Trang thông tin: `/gioi-thieu/`, `/lien-he/`, `/dieu-khoan-su-dung/`, `/chinh-sach-bao-mat/`, `/mien-tru-trach-nhiem/`, `/choi-co-trach-nhiem/`.

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Nhận định bóng đá | `/category/nhan-dinh-bong-da/` | Chuyên mục nhận định bóng đá tập hợp các bài phân tích chuyên sâu về đội bóng, cầu thủ, chiến thuật và cục diện của các giải đấu lớn. |
| Soi kèo bóng đá | `/soi-keo-bong-da/` | Chuyên mục soi kèo bóng đá của CaKhia TV đăng bài nhận định mỗi ngày cho trận cầu đáng chú ý nhất, ưu tiên Ngoại hạng Anh, La Liga, Serie A,… |

Theme có sẵn 6 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt CaKhia TV ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 08:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Giờ đăng:** trận đá sớm thì bài lên sớm hơn, ít nhất 1 giờ trước giờ bóng lăn.
- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **CaKhia TV → Lịch bài viết**; có nút viết bài ngay.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 552×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của CaKhia TV và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **REST:** `/wp-json/ck/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `272-cakhia/` vào `wp-content/themes/` rồi kích hoạt **272-CaKhia TV**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **CaKhia TV** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Tên thương hiệu, SEO trang chủ, luồng phát, kênh liên hệ |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `CK_SMTP_HOST`, `CK_SMTP_PORT`, `CK_SMTP_SECURE`, `CK_SMTP_USER`, `CK_SMTP_PASS`, `CK_SMTP_FROM`.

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
| `wp-content/cache/272-cakhia/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/cakhia-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/272-cakhia/data- { deny all; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ckc/v1/`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Giao diện chung | `assets/css/app.css`, `inc/modules/render.php` |
| Trang chủ | `templates/home.php` |
| Khung phát | `assets/js/app.js`, `inc/modules/video.php` |
| Phòng trận | `templates/match.php` |
| Bài soi kèo | `inc/modules/soikeo.php`, `templates/sk-single.php` |
| Bài viết, chuyên mục | `page.php`, `index.php`, `templates/sk-archive.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
