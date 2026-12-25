# 263-Kèo Bóng Đá Hôm Nay

Kèo trong ngày chia bốn buổi: sáng, chiều, tối, đêm, có đồng hồ đếm ngược tới trận kế tiếp. Đỏ tươi.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/263-keobongdahomnay/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kbh_…`, `kbh-…`, `--kbh-…` |
| Chữ | Archivo (nội dung), Roboto Condensed (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c81e1e`, Nổi bật `#ffb02e`, Nhấn `#14746f`, Trực tiếp `#e11d1d`, Đầu trang `#2a0808`, Nền `#faf4f2`, Khối `#ffffff`, Chữ `#241312` |

## Giao diện

- **Trang chủ:** Đồng hồ đếm ngược trận kế tiếp, bốn cột theo buổi; buổi hiện tại được viền đậm, trận đã đá mờ đi.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Kèo bóng đá hôm nay chia theo sáng, chiều, tối, đêm. | 60 |
| Tỷ số hôm nay | `/ty-so-hom-nay/` | Trận đang đá, trận lát nữa bắt đầu và trận vừa xong trong hôm nay, làm mới khoảng 30 giây một lần. | 30 |
| Xem hôm nay | `/xem-truc-tiep-hom-nay/` | Lịch phát hôm nay của nhiều môn, trình phát từ bên thứ ba, bình luận viên và phòng chat. | 60 |
| Lịch hôm nay | `/lich-thi-dau-hom-nay/` | Giờ bóng lăn hôm nay và 6 ngày tới theo giờ Việt Nam, xếp theo giải, tiện để sắp buổi tối của bạn. | 120 |
| Kết quả hôm nay | `/ket-qua-hom-nay/` | Tỷ số các trận đã xong trong hôm nay và những ngày vừa qua, tối đa 7 ngày gần nhất. | 120 |
| Kèo hôm nay | `/keo-bong-da-hom-nay/` | Bảng kèo của hôm nay, hôm qua và 7 ngày tới: chấp, tài xỉu, 1X2, hiệp 1, có mũi tên tăng giảm. | 120 |
| Kèo ngay lúc này | `/keo-ngay-luc-nay/` | Kèo của những trận đang đá ngay lúc này, đi cùng phút và tỷ số trên một dòng. | 20 |
| So kèo hôm nay | `/so-keo-hom-nay/` | Chọn một trận hôm nay để xem tối đa bốn nguồn giá đứng cạnh nhau, ghi tên theo nguồn dữ liệu, có đánh dấu giá cao và biên. | 120 |
| Kèo đổi hôm nay | `/keo-doi-hom-nay/` | Những trận có mức chấp, mốc tài xỉu hoặc giá đổi nhiều so với lúc mở cửa, để bạn biết trận nào vừa có chuyện. | 120 |
| Kèo hiệp 1 hôm nay | `/keo-hiep-1-hom-nay/` | Kèo hiệp 1 của các trận hôm nay cùng ba kèo phụ: hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Cầu thủ ghi bàn | `/cau-thu-ghi-ban-hay/` | Những người đang dẫn đầu danh sách ghi bàn ở các giải, kèm kiến tạo, số trận và phút cho mỗi bàn. | 600 |
| Số bàn thắng | `/so-ban-thang-cac-giai/` | Giải nào mùa này nhiều bàn, giải nào kín? | 600 |
| Video hôm nay | `/video-moi-hom-nay/` | Bản tin, đoạn tổng hợp và danh sách phát về bóng đá, nhúng từ YouTube, để xem lại ngày vừa qua. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-hom-nay/` | Bảng xếp hạng mới nhất của các giải, cập nhật sau khi các trận trong ngày kết thúc. | 600 |
| Giải đang đá | `/giai-dang-da/` | Danh sách giải đấu theo quốc gia, để biết giải nào đang vào mùa và mở nhanh trận của giải đó hôm nay. | 600 |
| Đọc hôm nay | `/doc-hom-nay/` | Các bài mới: soi kèo, nhận định trận trong ngày, chuyện trong ngày và mẹo xem kèo. | 300 |
| Trang trận | `/doi-dau-hom-nay/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-hom-nay/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo hôm nay đọc thế nào | `/keo-hom-nay-doc-the-nao/` |
| Bốn buổi trong ngày | `/bon-buoi-trong-ngay/` |
| Trước giờ bóng lăn | `/truoc-gio-bong-lan/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo cho các trận sắp đá: mức chấp, tài xỉu, 1X2 cạnh phong độ và đối đầu, viết theo ngày. |
| Nhận định | `/category/nhan-dinh/` | Nhận định trận đấu trong ngày qua phong độ, thứ hạng và lực lượng, để bạn vào trận với vài điều cần nhìn. |
| Trong ngày | `/category/trong-ngay/` | Chuyện của một ngày bóng đá: sắp lịch khi nhiều trận, chọn trận cùng giờ, giờ đá bị dời và cách khép lại ngày trước khi ngủ. |
| Mẹo xem kèo | `/category/meo-xem-keo/` | Mẹo nhỏ để đọc thẻ trận và bảng kèo nhanh hơn, có phép tính với số tự đặt. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Bóng Đá Hôm Nay ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Bóng Đá Hôm Nay → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 753×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Bóng Đá Hôm Nay → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Bóng Đá Hôm Nay và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kbh/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `263-keobongdahomnay/` vào `wp-content/themes/` rồi kích hoạt **263-Kèo Bóng Đá Hôm Nay**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Bóng Đá Hôm Nay** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KBH_SMTP_HOST`, `KBH_SMTP_PORT`, `KBH_SMTP_SECURE`, `KBH_SMTP_USER`, `KBH_SMTP_PASS`, `KBH_SMTP_FROM`.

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
| `wp-content/cache/263-keobongdahomnay/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keobongdahomnay-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/263-keobongdahomnay/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/263-keobongdahomnay/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kbhc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Bốn buổi trong ngày, đồng hồ | `inc/modules/board.php` (hằng `KBH_SESSIONS`), `assets/js/countdown.js` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
