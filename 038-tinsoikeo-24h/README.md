# 038-Tin Soi Kèo 24h

Dòng thời gian của một ngày bóng đá: bài soi kèo, giờ bóng lăn và tỷ số nằm chung một cột, xếp theo từng giờ. Mẫu thứ hai cho từ khoá tin soi kèo. Cam đất.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/038-tinsoikeo-24h/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tsh_…`, `tsh-…`, `--tsh-…` |
| Chữ | Manrope (nội dung), Archivo (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c2410c`, Nổi bật `#ffa24a`, Nhấn `#0e7490`, Trực tiếp `#dc2626`, Đầu trang `#1b1410`, Nền `#faf6f2`, Khối `#ffffff`, Chữ `#1d1714` |

## Giao diện

- **Trang chủ:** Phần “Vài giờ tới” ở trên, rồi tới giờ hiện tại và các giờ đã qua; mỗi giờ gồm bài vừa đăng và trận đá trong giờ đó.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Tin soi kèo 24h xếp theo giờ: bài mới đăng, trận vừa khai cuộc, tỷ số vừa xong. | 60 |
| Diễn biến | `/dien-bien-tran-dau/` | Các trận đang đá, sắp khai cuộc và vừa xong, kèm phút thi đấu. | 30 |
| Phát sóng | `/phat-song-hom-nay/` | Lịch phát trong ngày của bóng đá và nhiều môn khác, trình phát, bình luận viên và phòng chat. | 60 |
| Giờ bóng lăn | `/gio-bong-lan/` | Giờ khai cuộc hôm nay và sáu ngày tới, gom theo giải, đã đổi sang giờ Việt Nam. | 120 |
| Vừa kết thúc | `/tran-vua-ket-thuc/` | Tỷ số các trận trong bảy ngày qua, trận mới xong lên trước, kèm tỷ số hiệp 1. | 120 |
| Kèo 24h | `/keo-24h/` | Bảng kèo chấp, tài xỉu, 1X2 và hiệp 1 từ hôm qua tới bảy ngày tới, có dấu tăng giảm so với giá mở. | 120 |
| Kèo khi bóng lăn | `/keo-khi-bong-lan/` | Kèo chấp, tài xỉu và 1X2 của các trận đang đá, đứng cạnh tỷ số và phút. | 20 |
| Một trận nhiều nguồn | `/mot-tran-nhieu-nguon/` | Giá của một trận ở tối đa bốn nguồn, ghi tên theo nguồn dữ liệu, đánh dấu ô cao nhất và tính biên từng nguồn. | 120 |
| Kèo mới đổi | `/keo-moi-doi/` | Những trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở tới bây giờ. | 120 |
| Kèo bên lề | `/keo-ben-le/` | Kèo hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác của các trận sắp đá. | 120 |
| Cây ghi bàn | `/cay-ghi-ban/` | Những chân sút dẫn đầu các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Mùa giải qua con số | `/mua-giai-qua-con-so/` | Mỗi giải một hàng: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, thắng sân nhà, hòa, thắng sân khách. | 600 |
| Video 24h | `/video-24h/` | Bản tin, đoạn tóm tắt của các giải và danh sách phát về bóng đá, nhúng từ YouTube. | 600 |
| Bảng điểm | `/bang-diem-24h/` | Bảng điểm các giải cập nhật sau mỗi trận: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ gần đây. | 600 |
| Mục lục giải | `/muc-luc-giai-dau/` | Danh sách giải đấu theo quốc gia và khu vực. | 600 |
| Tin 24h | `/tin-24h/` | Toàn bộ bài viết theo thứ tự thời gian: nhận định, soi kèo, bài giải thích và hộp thư bạn đọc. | 300 |
| Trang trận | `/tin-tran-dau/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/gio-bong-lan/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc dòng thời gian của Tin Soi Kèo 24h | `/doc-dong-thoi-gian/` |
| Trước giờ bóng lăn: điều gì tới lúc nào | `/truoc-gio-bong-lan/` |
| Sau tiếng còi mãn: đọc lại một trận đã xong | `/sau-tieng-coi-man/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận xếp theo giờ đăng: phong độ, đối đầu, thứ hạng và tỷ lệ tham khảo của hai đội, ghi rõ điều đã biết và điều còn chờ. |
| Soi kèo | `/category/soi-keo/` | Bài soi kèo theo từng trận: mức chấp, tài xỉu, 1X2 tại thời điểm viết, đặt cạnh số liệu của hai đội. |
| Theo dòng thời gian | `/category/theo-dong-thoi-gian/` | Những bài đi theo chiếc đồng hồ của một ngày bóng đá: giờ chót trước trận, đêm nhiều trận, bảng điểm đổi từng giờ, trận bị hoãn. |
| Hộp thư bạn đọc | `/category/hop-thu-ban-doc/` | Trả lời những thắc mắc hay gặp khi đọc trang: giá đổi sau bài viết, kèo bị khóa, điện thoại hiện tỷ số cũ, dùng số liệu cho blog riêng. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tin Soi Kèo 24h ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tin Soi Kèo 24h → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 533×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tin Soi Kèo 24h → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tin Soi Kèo 24h và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tsh/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `038-tinsoikeo-24h/` vào `wp-content/themes/` rồi kích hoạt **038-Tin Soi Kèo 24h**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tin Soi Kèo 24h** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TSH_SMTP_HOST`, `TSH_SMTP_PORT`, `TSH_SMTP_SECURE`, `TSH_SMTP_USER`, `TSH_SMTP_PASS`, `TSH_SMTP_FROM`.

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
| `wp-content/cache/038-tinsoikeo-24h/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tinsoikeo-24h-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/038-tinsoikeo-24h/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/038-tinsoikeo-24h/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tshc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
