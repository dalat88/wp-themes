# 287-Tỷ Lệ Kèo 24h

Tỷ lệ kèo xếp theo giờ bóng lăn thay vì theo giải: 24 ô giờ, mỗi giờ là danh sách trận và giá. Nâu cà phê và cam hổ phách.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/287-tylekeo-24h/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tlh_…`, `tlh-…`, `--tlh-…` |
| Chữ | Roboto (nội dung), Roboto Condensed (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#8a4b14`, Nổi bật `#ffb454`, Nhấn `#2f7d5b`, Trực tiếp `#d9302c`, Đầu trang `#2e1c10`, Nền `#f6f1e9`, Khối `#ffffff`, Chữ `#271c14` |

## Giao diện

- **Trang chủ:** dải 24 giờ tới, cột cao là giờ nhiều trận, bấm vào giờ để tới các trận của giờ đó.
- **Bảng cả ngày:** xếp theo giờ thay vì theo giải, có cột giải.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Tỷ lệ kèo xếp theo giờ bóng lăn, từ trận buổi trưa tới trận rạng sáng, kèm giá chấp, tài xỉu và 1X2 để tham khảo. | 60 |
| Tỷ số đang đá | `/ty-so-dang-da/` | Các trận đang lăn bóng ngay lúc này, phút thi đấu, những trận sắp bắt đầu và những trận vừa kết thúc. | 30 |
| Xem trực tuyến | `/xem-truc-tuyen/` | Lịch phát trong ngày của nhiều môn thể thao, trình phát từ nguồn bên thứ ba, bình luận viên và phòng chat cho thành viên. | 60 |
| Lịch theo giờ | `/lich-theo-gio/` | Lịch thi đấu hôm nay và 6 ngày tới, chia theo giải, giờ bóng lăn đã đổi sang giờ Việt Nam. | 120 |
| Kết quả 24 giờ | `/ket-qua-24-gio/` | Kết quả các trận trong 7 ngày qua theo giờ Việt Nam, kèm tỷ số hiệp một và trang chi tiết từng trận. | 120 |
| Tỷ lệ kèo hôm nay | `/ty-le-keo-hom-nay/` | Bảng kèo từ hôm qua đến 7 ngày tới: chấp châu Á, tài xỉu, 1X2 và hiệp một, kèm mũi tên tăng giảm so với lúc mở. | 120 |
| Kèo đang diễn ra | `/keo-dang-dien-ra/` | Kèo của những trận đang đá, đặt cạnh tỷ số và phút thi đấu: chấp, tài xỉu, 1X2, chỉ để tham khảo. | 20 |
| Kèo nhiều nguồn | `/keo-nhieu-nguon/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, ghi tên theo nguồn dữ liệu, giá cao nhất được đánh dấu và biên của từng nguồn được tính sẵn. | 120 |
| Kèo thay đổi 24h | `/keo-thay-doi-24h/` | Những trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở tới lúc này, kèm cách đọc thay đổi của mức và của giá. | 120 |
| Kèo hiệp một | `/keo-hiep-mot/` | Các kèo bên cạnh kèo cả trận: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách hiểu từng loại. | 120 |
| Vua phá lưới | `/vua-pha-luoi-cac-giai/` | Danh sách ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn thắng. | 600 |
| Tổng kết giải đấu | `/tong-ket-giai-dau/` | Con số mùa này của từng giải từ các trận đã đá: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, thắng hòa thua. | 600 |
| Video hôm nay | `/video-hom-nay/` | Video bóng đá nhúng từ YouTube: bản tin, tổng hợp các giải và danh sách phát, xem vào lúc rảnh trong ngày. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-cac-giai/` | Bảng xếp hạng các giải: điểm, số trận, hiệu số, phong độ. | 600 |
| Tất cả giải đấu | `/tat-ca-giai-dau/` | Danh mục giải bóng đá xếp theo quốc gia, mỗi giải có lịch, kết quả và bảng xếp hạng riêng. | 600 |
| Đọc trước trận | `/doc-truoc-tran/` | Tất cả bài viết: soi kèo trong ngày, chuyện giờ giấc của kèo, cách tính từng mức và bài về nghỉ ngơi. | 300 |
| Trang trận | `/tran-dang-da/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-theo-gio/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Tỷ lệ kèo theo giờ | `/ty-le-keo-theo-gio/` |
| Kèo chấp từng mức | `/keo-chap-tung-muc/` |
| Kèo tài xỉu từng mức | `/keo-tai-xiu-tung-muc/` |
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
| Soi kèo | `/category/soi-keo/` | Bài đọc trước trận của từng ngày: giờ bóng lăn, phong độ, đối đầu, mức kèo đang có trên bảng. |
| Theo giờ | `/category/theo-gio/` | Những bài lần theo đồng hồ của một ngày bóng đá: kèo mở lúc nào, đổi lúc nào, trận nửa đêm tính vào ngày nào theo giờ Việt Nam. |
| Hiểu kèo | `/category/hieu-keo/` | Từng mức kèo chấp, tài xỉu, kèo hiệp một và tỷ số chính xác được giải từng bước bằng ví dụ có số, đọc xong là tự tính lại được. |
| Nghỉ ngơi | `/category/nghi-ngoi/` | Chuyện giấc ngủ, những khoảng rời màn hình và cách xem bóng đá đêm mà sáng hôm sau vẫn đi làm, đi học bình thường. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo 24h ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo 24h → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 575×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo 24h → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo 24h và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tlh/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `287-tylekeo-24h/` vào `wp-content/themes/` rồi kích hoạt **287-Tỷ Lệ Kèo 24h**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo 24h** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLH_SMTP_HOST`, `TLH_SMTP_PORT`, `TLH_SMTP_SECURE`, `TLH_SMTP_USER`, `TLH_SMTP_PASS`, `TLH_SMTP_FROM`.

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
| `wp-content/cache/287-tylekeo-24h/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeo-24h-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/287-tylekeo-24h/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/287-tylekeo-24h/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tlhc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
