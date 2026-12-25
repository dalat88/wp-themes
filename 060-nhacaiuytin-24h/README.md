# 060-Nhà Cái Uy Tín 24h

Bàn tin cảnh báo, bảng giá tham khảo và tỷ số cập nhật cả ngày. Đen và vàng, tiêu đề Archivo, mở ra ở nền tối.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/060-nhacaiuytin-24h/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `nch_…`, `nch-…`, `--nch-…` |
| Chữ | Roboto (nội dung), Archivo (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#946200`, Nổi bật `#ffd21f`, Nhấn `#2f7ff2`, Trực tiếp `#ff3b30`, Đầu trang `#0c0c0d`, Nền `#f3f3f1`, Khối `#ffffff`, Chữ `#161616` |

## Giao diện

- **Trang chủ:** dòng giá vừa đổi, bài cảnh báo, "Dòng tin" theo ngày giờ, trận đang đá, bảng giá 24 giờ tới.
- **Bảng giá:** cột cuối là mức đổi lớn nhất của trận so với lúc mở.
- **Nguồn giá:** ghi đúng tên như nguồn dữ liệu cung cấp; không liên kết, không xếp hạng, không giới thiệu nhà cái nào.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bàn tin cả ngày theo giờ Việt Nam: bài cảnh báo, giá tham khảo và tỷ số bóng đá, không kèm bảng xếp hạng nhà cái. | 60 |
| Tỷ số 24h | `/ty-so-24h/` | Ba nhóm trận trên một trang: đang đá, sắp bóng lăn và vừa kết thúc. | 30 |
| Trực tiếp 24h | `/truc-tiep-24h/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn thể thao. | 60 |
| Lịch thi đấu | `/lich-thi-dau-24h/` | Trận hôm nay và sáu ngày tới, nhóm theo giải, tất cả theo giờ Việt Nam. | 120 |
| Kết quả 24h | `/ket-qua-24h/` | Kết quả các trận trong bảy ngày gần nhất, xếp theo ngày và theo giải. | 120 |
| Bảng giá 24h | `/bang-gia-24h/` | Giá chấp, tài xỉu, 1X2 và hiệp một của các trận từ hôm qua đến bảy ngày tới. | 120 |
| Giá đang chạy | `/gia-dang-chay/` | Giá của các trận đang đá, đặt cạnh tỷ số và số phút. | 20 |
| So giá các nguồn | `/so-gia-cac-nguon/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, tên nguồn ghi theo nguồn dữ liệu. | 120 |
| Giá vừa đổi | `/gia-vua-doi/` | Những trận có giá hoặc mốc thay đổi nhiều nhất từ lúc mở tới hiện tại, và cách đọc biến động mà không suy diễn. | 120 |
| Kèo phụ 24h | `/keo-phu-24h/` | Giá hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách hiểu từng loại qua một tỷ số mẫu. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Cầu thủ ghi bàn nhiều nhất ở các giải được ghim, kèm kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Con số giải đấu | `/con-so-giai-dau/` | Số liệu từng giải trong mùa, tính từ các trận đã kết thúc: bàn mỗi trận, trên 2.5 bàn, hai đội ghi bàn, thắng hòa thua. | 600 |
| Video 24h | `/video-24h/` | Bản tin bóng đá, video điểm lại của các giải và danh sách phát, nhúng từ YouTube. | 600 |
| BXH bóng đá | `/bxh-bong-da/` | Bảng xếp hạng các giải với số trận, thắng hòa thua, hiệu số và điểm. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải đấu xếp theo quốc gia và khu vực. | 600 |
| Tin 24h | `/tin-24h/` | Toàn bộ bài viết của trang, bài mới nằm trên: nhận định trận đấu, cảnh báo, thị trường và hướng dẫn. | 300 |
| Trang trận | `/tran-24h/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-24h/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Bộ lọc nhà cái uy tín | `/bo-loc-nha-cai-uy-tin/` |
| Nhận diện trang giả | `/nhan-dien-trang-gia/` |
| Bảo mật tài khoản | `/bao-mat-tai-khoan/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận từ số liệu: phong độ, đối đầu, thứ hạng và giá tham khảo. |
| Cảnh báo | `/category/canh-bao/` | Các kiểu lừa hay lặp lại quanh cá cược trực tuyến: tên miền giả, xin mã OTP, đòi nạp thêm, ứng dụng lạ. |
| Thị trường | `/category/thi-truong/` | Giá bóng đá vận hành ra sao: vì sao giá đổi, khi nào tạm khóa, biên tính thế nào. |
| Hướng dẫn | `/category/huong-dan/` | Việc làm từng bước, có danh sách và mẫu ghi: kiểm tra một trang web, lưu bằng chứng khi gặp chuyện, đặt giới hạn thời gian và tiền. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Nhà Cái Uy Tín 24h ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Nhà Cái Uy Tín 24h → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 551×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Nhà Cái Uy Tín 24h → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Nhà Cái Uy Tín 24h và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/nch/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `060-nhacaiuytin-24h/` vào `wp-content/themes/` rồi kích hoạt **060-Nhà Cái Uy Tín 24h**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Nhà Cái Uy Tín 24h** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NCH_SMTP_HOST`, `NCH_SMTP_PORT`, `NCH_SMTP_SECURE`, `NCH_SMTP_USER`, `NCH_SMTP_PASS`, `NCH_SMTP_FROM`.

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
| `wp-content/cache/060-nhacaiuytin-24h/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nhacaiuytin-24h-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/060-nhacaiuytin-24h/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/060-nhacaiuytin-24h/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/nchc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
