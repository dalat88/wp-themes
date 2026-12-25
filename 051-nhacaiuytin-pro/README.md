# 051-Nhà Cái Uy Tín Pro

Bảng số đo về các nguồn giá: biên, số lần có giá tốt nhất, mức thay đổi. Tên nguồn ghi đúng như nguồn dữ liệu cung cấp; không xếp hạng đơn vị nào.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/051-nhacaiuytin-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ncp_…`, `ncp-…`, `--ncp-…` |
| Chữ | Plus Jakarta Sans |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c2410c`, Nổi bật `#fb923c`, Nhấn `#0ea5a4`, Trực tiếp `#e11d48`, Đầu trang `#1e293b`, Nền `#eef1f5`, Khối `#ffffff`, Chữ `#111a28` |

## Giao diện

- **Trang chủ:** ô chỉ số, biểu đồ thanh từng nguồn, kèo đang đá, giá tốt nhất theo trận, biến động, xu hướng giải đấu.
- **Nguồn giá:** ghi tên đúng như nguồn dữ liệu cung cấp; không giới thiệu, không xếp hạng nhà cái nào.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng số liệu đo các nguồn giá bóng đá, ghi tên nguồn theo dữ liệu: số trận có giá, biên trung bình, tỷ lệ có giá tốt nhất và các trận biến động mạnh trong ngày. | 60 |
| Tỷ số trực tuyến | `/ty-so-truc-tuyen/` | Ba nhóm trận trên một màn hình: đang đá, sắp bóng lăn và vừa kết thúc. | 30 |
| Trực tiếp | `/truc-tiep/` | Trình phát, danh sách bình luận viên, phòng chat và lịch phát sóng nhiều môn. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch bóng đá hôm nay và sáu ngày tới, nhóm theo giải, giờ Việt Nam. | 120 |
| Kết quả | `/ket-qua/` | Kết quả bóng đá bảy ngày gần nhất, nhóm theo giải, có tỷ số hiệp một. | 120 |
| Bảng tỷ lệ | `/bang-ty-le/` | Bảng giá từ hôm qua tới bảy ngày tới: chấp châu Á, tổng bàn, 1X2 và hiệp một. | 120 |
| Tỷ lệ đang chạy | `/ty-le-dang-chay/` | Giá của các trận đang đá, đặt cạnh tỷ số và phút thi đấu: chấp, tổng bàn và 1X2. | 20 |
| So giá tốt nhất | `/so-gia-tot-nhat/` | Một trận, tối đa bốn nguồn giá có ghi tên đặt cạnh nhau. | 120 |
| Biến động giá | `/bien-dong-gia/` | Danh sách trận có giá hoặc mốc thay đổi nhiều nhất từ lúc mở tới hiện tại. | 120 |
| Thị trường phụ | `/thi-truong-phu/` | Giá các thị trường phụ: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Danh sách ghi bàn của các giải được ghim: bàn thắng, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Chỉ số giải đấu | `/chi-so-giai-dau/` | Các con số của từng giải trong mùa này, tính từ trận đã đá xong: bàn mỗi trận, tỷ lệ trên 2,5 bàn, hai đội ghi bàn, thắng sân nhà, hòa, thắng sân… | 600 |
| Video | `/video/` | Video bóng đá nhúng từ YouTube: bản tin, tình huống nổi bật của các giải và danh sách phát. | 600 |
| Bảng xếp hạng | `/xep-hang/` | Bảng xếp hạng các giải với trận, thắng, hòa, thua, hiệu số, điểm. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải bóng đá theo quốc gia. | 600 |
| Phân tích | `/phan-tich/` | Toàn bộ bài viết của trang: nhận định trận đấu, ghi chú phương pháp, cách đọc dữ liệu giá và các bài bảo vệ người dùng. | 300 |
| Trang trận | `/tran-dau-chi-tiet/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Phương pháp đo | `/phuong-phap-do/` |
| Minh bạch là gì? | `/minh-bach-la-gi/` |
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
| Nhận định | `/category/nhan-dinh/` | Bài trước trận tổng hợp phong độ, đối đầu, thứ hạng và giá thị trường, ghi rõ dự báo là ước lượng để tham khảo, dành cho người từ 18 tuổi. |
| Phương pháp | `/category/phuong-phap/` | Ghi chú về công thức sau các con số: cách tính biên, bỏ biên để lấy xác suất, gộp giá nhiều nguồn, kèm ví dụ làm từng bước. |
| Dữ liệu | `/category/du-lieu/` | Cách đọc bảng giá, biến động và chỉ số giải đấu: con số cho thấy điều gì, cỡ mẫu bao nhiêu thì đủ, và khi nào nên dừng kết luận. |
| Bảo vệ người dùng | `/category/nguoi-dung/` | Câu hỏi kiểm tra bài đánh giá, dấu hiệu quảng cáo trá hình và cách giữ dữ liệu cá nhân, mật khẩu, mã OTP khi dùng dịch vụ trực tuyến. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Nhà Cái Uy Tín Pro ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Nhà Cái Uy Tín Pro → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 781×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Nhà Cái Uy Tín Pro → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Nhà Cái Uy Tín Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ncp/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `051-nhacaiuytin-pro/` vào `wp-content/themes/` rồi kích hoạt **051-Nhà Cái Uy Tín Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Nhà Cái Uy Tín Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NCP_SMTP_HOST`, `NCP_SMTP_PORT`, `NCP_SMTP_SECURE`, `NCP_SMTP_USER`, `NCP_SMTP_PASS`, `NCP_SMTP_FROM`.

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
| `wp-content/cache/051-nhacaiuytin-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nhacaiuytin-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/051-nhacaiuytin-pro/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/051-nhacaiuytin-pro/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ncpc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
