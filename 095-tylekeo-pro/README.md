# 095-Tỷ Lệ Kèo Pro

Bảng tỷ lệ kèo dày như bảng tính, dành cho người quen đọc số. Xám đá và vàng, chữ IBM Plex Sans, menu là các thẻ bảng tính.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/095-tylekeo-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tlp_…`, `tlp-…`, `--tlp-…` |
| Chữ | IBM Plex Sans |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#275d8c`, Nổi bật `#ffdf6b`, Nhấn `#b45309`, Trực tiếp `#d11f2a`, Đầu trang `#33475b`, Nền `#e4e9ee`, Khối `#ffffff`, Chữ `#18222c` |

## Giao diện

- **Bảng chính:** mỗi trận hai hàng, "Mở" và "Nay"; cả trận và hiệp 1 cạnh nhau, 18 cột giá.
- **Thanh trạng thái:** số trận, số giải, số trận đổi giá, đổi mức và biên trung bình.
- **Điện thoại:** bảng cuộn ngang, cột tên đội đứng yên.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng tỷ lệ kèo dạng bảng tính: giá mở và giá hiện tại của từng trận, cả trận và hiệp 1, theo giờ Việt Nam. | 60 |
| Tỷ số trực tuyến | `/ty-so-truc-tuyen/` | Danh sách trận đang đá, sắp đá và vừa kết thúc. | 30 |
| Trực tiếp trận đấu | `/truc-tiep-tran-dau/` | Trình phát luồng của bên thứ ba, danh sách bình luận viên, phòng chat và lịch phát sóng nhiều môn. | 60 |
| Lịch thi đấu | `/lich-thi-dau-bong-da/` | Lịch thi đấu bóng đá hôm nay và 6 ngày tới, nhóm theo giải, giờ bóng lăn đã đổi sang giờ Việt Nam. | 120 |
| Kết quả chi tiết | `/ket-qua-chi-tiet/` | Kết quả bóng đá 7 ngày qua, có tỷ số chung cuộc, tỷ số hiệp 1 và đường dẫn tới thống kê từng trận. | 120 |
| Bảng tỷ lệ kèo | `/bang-ty-le-keo/` | Bảng tỷ lệ kèo từ hôm qua đến 7 ngày tới: chấp, tài xỉu, 1X2, cả trận và hiệp 1, dòng giá mở đặt trên dòng giá hiện tại. | 120 |
| Tỷ lệ kèo trực tuyến | `/ty-le-keo-truc-tuyen/` | Giá của các trận đang đá đặt cạnh tỷ số và phút: chấp, tài xỉu, 1X2. | 20 |
| Tỷ lệ các nguồn | `/ty-le-cac-nguon/` | Một trận, tối đa bốn nguồn giá có ghi tên đặt cạnh nhau, đánh dấu giá cao nhất mỗi cửa và biên của từng nguồn. | 120 |
| Tỷ lệ biến động | `/ty-le-bien-dong/` | Danh sách trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở đến hiện tại, kèm cách đo biến động bằng điểm phần trăm. | 120 |
| Tỷ lệ kèo phụ | `/ty-le-keo-phu/` | Các loại kèo ngoài ba nhóm chính: hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm bảng xác định kết quả. | 120 |
| Danh sách ghi bàn | `/danh-sach-ghi-ban/` | Cầu thủ ghi bàn nhiều nhất của các giải được ghim: bàn thắng, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Chỉ số bàn thắng | `/chi-so-ban-thang/` | Số liệu mùa này theo từng giải: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn và phân bố thắng hòa thua của đội nhà. | 600 |
| Thư viện video | `/thu-vien-video/` | Video bóng đá nhúng từ YouTube: bản tin, tình huống chính của các giải và danh sách phát. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-chi-tiet/` | Bảng xếp hạng các giải: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ. | 600 |
| Mục lục giải | `/muc-luc-giai/` | Danh mục giải bóng đá xếp theo quốc gia và khu vực. | 600 |
| Ghi chép | `/ghi-chep/` | Toàn bộ bài viết, chia bốn nhóm: soi kèo, bảng và cột, phép tính, kỷ luật. | 300 |
| Trang trận | `/tran-pro/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-bong-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc bảng tỷ lệ | `/doc-bang-ty-le/` |
| Quy đổi tỷ lệ | `/quy-doi-ty-le/` |
| Bảng tra kèo chấp | `/bang-tra-keo-chap/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu | `/gioi-thieu/` |
| Liên hệ | `/lien-he/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Bản quyền | `/ban-quyen/` |
| Chính sách biên tập | `/chinh-sach-bien-tap/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Soi kèo | `/category/soi-keo/` | Soi kèo từng trận bằng số liệu: phong độ, đối đầu, thứ hạng, giá mở, giá hiện tại. |
| Bảng và cột | `/category/bang-va-cot/` | Giải thích từng cột của bảng tỷ lệ kèo: mức chấp, mốc tổng bàn, giá mở, giá hiện tại, hiệp 1, mũi tên, ô trống. |
| Phép tính | `/category/phep-tinh/` | Công thức và bảng tính: đổi kiểu giá, kết toán kèo chấp, lọc biên, tần suất kỳ vọng. |
| Kỷ luật | `/category/ky-luat/` | Cách dùng bảng tỷ lệ có chừng mực: ghi lại quyết định, đặt giờ đóng trang, nhận ra lúc cần dừng. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo Pro ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo Pro → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 632×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo Pro → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tlp/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `095-tylekeo-pro/` vào `wp-content/themes/` rồi kích hoạt **095-Tỷ Lệ Kèo Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLP_SMTP_HOST`, `TLP_SMTP_PORT`, `TLP_SMTP_SECURE`, `TLP_SMTP_USER`, `TLP_SMTP_PASS`, `TLP_SMTP_FROM`.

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
| `wp-content/cache/095-tylekeo-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeo-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/095-tylekeo-pro/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/095-tylekeo-pro/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tlpc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
