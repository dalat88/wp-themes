# 046-Kèo Hôm Nay Live

Trận đang đá có kèo nằm trên cùng, trận chưa đá xếp theo bậc thang giờ tới sáng hôm sau. Mẫu thứ hai cho từ khoá kèo bóng đá hôm nay. Hồng đậm và đen.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/046-keobongdahomnay-live/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kbl_…`, `kbl-…`, `--kbl-…` |
| Chữ | Roboto (nội dung), Signika (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#be123c`, Nổi bật `#ff6b86`, Nhấn `#0369a1`, Trực tiếp `#e11d48`, Đầu trang `#17090e`, Nền `#f7f5f6`, Khối `#ffffff`, Chữ `#1c1216` |

## Giao diện

- **Trang chủ:** Thẻ trận đang đá gồm phút, tỷ số, kèo lúc này và kèo trước trận, tự làm mới mỗi phút; bên dưới mỗi giờ một bậc.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Trận đang đá nằm trên cùng với phút, tỷ số và hai mức kèo. | 60 |
| Đang đá | `/dang-da-hom-nay/` | Các trận đang lăn bóng kèm phút và tỷ số, tiếp theo là trận sắp bắt đầu và trận vừa hết giờ. | 30 |
| Xem ngay | `/xem-ngay-hom-nay/` | Khung phát, bình luận viên, phòng chat và lịch phát trong ngày của nhiều môn. | 60 |
| Lịch các ngày | `/lich-cac-ngay-toi/` | Hôm nay và sáu ngày tiếp theo, chia theo giải, giờ nào cũng là giờ Việt Nam. | 120 |
| Đã xong | `/hom-nay-da-xong/` | Tỷ số chung cuộc và tỷ số hiệp một của các trận trong bảy ngày gần nhất, trận mới hết nằm gần nhất. | 120 |
| Kèo theo giờ | `/keo-theo-gio/` | Bảng kèo xếp theo giờ bóng lăn, từ hôm qua tới bảy ngày sau: chấp châu Á, tài xỉu, 1X2 và hiệp một. | 120 |
| Kèo live | `/keo-live/` | Giá chấp, tài xỉu và 1X2 của trận đang đá, đặt ngay cạnh phút và tỷ số. | 20 |
| Kèo mấy nguồn | `/keo-may-nguon/` | Chọn một trận, đặt giá của tối đa bốn nguồn cạnh nhau, mỗi cột mang tên nguồn theo dữ liệu, có đánh dấu giá cao nhất và biên của từng nguồn. | 120 |
| Kèo nhảy | `/keo-nhay/` | Các trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở tới bây giờ, xếp theo độ lệch. | 120 |
| Kèo phụ | `/keo-phu-trong-ngay/` | Các loại kèo ngoài ba cột chính: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Ghi bàn hàng đầu | `/ghi-ban-hang-dau/` | Danh sách chân sút của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Nhịp các giải | `/nhip-cac-giai/` | Số liệu mùa này của từng giải, đếm từ trận đã kết thúc: bàn mỗi trận, trận trên 2.5 bàn, hai đội cùng ghi, thắng hòa thua theo sân. | 600 |
| Video | `/video-moi-trong-ngay/` | Bản tin, tóm tắt và danh sách phát bóng đá nhúng từ YouTube, video mới nằm trước. | 600 |
| Bảng xếp hạng | `/thu-tu-tren-bang/` | Bảng xếp hạng các giải với số trận, thắng hòa thua, hiệu số, điểm và phong độ gần nhất. | 600 |
| Giải đang diễn ra | `/giai-dang-dien-ra/` | Danh mục giải theo quốc gia và châu lục, mỗi giải có lịch, kết quả và bảng xếp hạng riêng. | 600 |
| Ghi chép | `/ghi-chep-trong-ngay/` | Tất cả bài viết: soi kèo và nhận định trước trận, ghi chép trong trận, chuyện sắp xếp giờ xem bóng. | 300 |
| Trang trận | `/tran-hom-nay/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-cac-ngay-toi/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc kèo live: phút, tỷ số và mức kèo | `/doc-keo-live/` |
| Bậc thang giờ: xem cả ngày bóng đá trong một cột | `/bac-thang-gio/` |
| Trong chín mươi phút: trận đấu qua từng mốc | `/trong-chin-muoi-phut/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu | `/gioi-thieu/` |
| Liên hệ | `/lien-he/` |
| Hỏi nhanh | `/cau-hoi-thuong-gap/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo từng trận trong ngày: mức chấp, tài xỉu, 1X2 đặt cạnh phong độ và thứ hạng hai đội, viết trước giờ bóng lăn, chỉ để tham khảo. |
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận: lực lượng, phong độ, đối đầu và hoàn cảnh của hai đội. |
| Trong trận | `/category/trong-tran/` | Những gì xảy ra với con số khi bóng đang lăn: bàn đầu tiên, giờ nghỉ, phạt đền, thẻ đỏ, bù giờ, giải thích bằng ví dụ từng phút. |
| Xem bóng trong ngày | `/category/xem-bong-trong-ngay/` | Sắp một ngày có bóng đá cho gọn: múi giờ, giải chiều và giải đêm, vòng đấu kéo dài, ngày trống trận và giới hạn thời gian xem. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Hôm Nay Live ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Hôm Nay Live → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 609×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Hôm Nay Live → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Hôm Nay Live và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kbl/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `046-keobongdahomnay-live/` vào `wp-content/themes/` rồi kích hoạt **046-Kèo Hôm Nay Live**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Hôm Nay Live** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KBL_SMTP_HOST`, `KBL_SMTP_PORT`, `KBL_SMTP_SECURE`, `KBL_SMTP_USER`, `KBL_SMTP_PASS`, `KBL_SMTP_FROM`.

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
| `wp-content/cache/046-keobongdahomnay-live/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keobongdahomnay-live-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/046-keobongdahomnay-live/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/046-keobongdahomnay-live/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kblc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Tự làm mới thẻ trận đang đá | `assets/js/now.js` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
