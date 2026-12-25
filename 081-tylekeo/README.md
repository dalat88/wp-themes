# 081-Tỷ Lệ Kèo

Sổ tỷ lệ kèo theo ngày: mỗi trận ghi giá mở và giá hiện tại, cả trận và hiệp 1. Nền kem, đầu trang đỏ rượu canh giữa.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/081-tylekeo/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tlk_…`, `tlk-…`, `--tlk-…` |
| Chữ | Noto Sans (nội dung), Oswald (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#8a1538`, Nổi bật `#f2b84b`, Nhấn `#c9871f`, Trực tiếp `#c8102e`, Đầu trang `#5e0f27`, Nền `#f7f3ec`, Khối `#ffffff`, Chữ `#2a1a1a` |

## Giao diện

- **Bảng kèo:** mỗi trận ba dòng (chủ nhà, đội khách, hòa); mức chấp ghi ở đội chấp, chữ "xỉu" ở dòng đội khách.
- **Trang chủ:** sổ kèo trong ngày, kèo đang đá, kèo thay đổi nhiều.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng kèo hôm nay với cả trận và hiệp 1 nằm cạnh nhau, mỗi trận ba dòng: chủ nhà, khách, hòa. | 60 |
| Tỷ số trực tiếp | `/ty-so-truc-tiep/` | Các trận đang đá, sắp đá và vừa xong, tỷ số làm mới khoảng 30 giây một lần, kèm cách đọc cột phút và cột hiệp 1. | 30 |
| Xem trực tiếp | `/xem-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát của nhiều môn. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Kết quả bảy ngày gần nhất, có tỷ số hiệp một, kèm cách đem một tỷ số đối chiếu lại với các cột kèo. | 120 |
| Tỷ lệ kèo | `/ty-le-keo/` | Bảng giá từ hôm qua tới bảy ngày tới. | 120 |
| Kèo đang đá | `/keo-dang-da/` | Kèo chấp, tài xỉu và 1X2 của trận đang đá, nằm cạnh tỷ số và số phút. | 20 |
| So sánh kèo | `/so-sanh-keo/` | Một trận, tối đa bốn nguồn giá, tên nguồn ghi theo nguồn dữ liệu. | 120 |
| Biến động kèo | `/bien-dong-keo/` | Những trận có giá hoặc mốc dời nhiều nhất từ lúc mở. | 120 |
| Kèo hiệp 1 và kèo phụ | `/keo-hiep-1/` | Hiệp 1, hai đội ghi bàn, chẵn lẻ, tỷ số chính xác: mỗi cột hỏi một câu riêng và dùng một tỷ số riêng. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Bàn thắng, kiến tạo, số trận và số phút mỗi bàn của các giải được chọn, kèm cách dùng cột cuối để so cho công bằng. | 600 |
| Thống kê tài xỉu | `/thong-ke-tai-xiu/` | Số liệu mùa này của từng giải: bàn mỗi trận, tỷ lệ trên 2.5, hai đội cùng ghi và kết quả sân nhà, sân khách. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, highlight và danh sách phát nhúng từ YouTube, kèm gợi ý cách xem highlight cho có ích. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Thứ hạng, hiệu số, điểm và phong độ của các giải, kèm cách dùng hai cột hiệu số và số trận. | 600 |
| Giải đấu | `/giai-dau/` | Các giải xếp theo quốc gia. | 600 |
| Tin tức | `/tin-tuc/` | Toàn bộ bài viết, chia bốn mục: soi kèo, cách đọc kèo, số liệu kèo và an toàn. | 300 |
| Trang trận | `/ty-le-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo chấp châu Á | `/keo-chap-chau-a/` |
| Kèo tài xỉu | `/keo-tai-xiu/` |
| Kèo 1X2 | `/keo-1x2/` |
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
| Soi kèo | `/category/soi-keo/` | Soi kèo trước trận: phong độ, đối đầu, thứ hạng và bảng giá của từng cặp đấu, kèm nhận xét dựa trên số liệu. |
| Cách đọc kèo | `/category/cach-doc-keo/` | Giải thích từng cột trên bảng kèo: chấp, tài xỉu, 1X2, hiệp 1 và kèo phụ. |
| Số liệu kèo | `/category/so-lieu-keo/` | Phần tính toán phía sau bảng giá: giá mở, giá hiện tại, biên, xác suất ngầm định và lý do mốc kèo dời trước giờ bóng lăn. |
| An toàn | `/category/an-toan/` | Nhận ra lời mời đáng ngờ, giữ tài khoản và đặt giới hạn cho bản thân khi xem bảng giá. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 526×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tlk/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `081-tylekeo/` vào `wp-content/themes/` rồi kích hoạt **081-Tỷ Lệ Kèo**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLK_SMTP_HOST`, `TLK_SMTP_PORT`, `TLK_SMTP_SECURE`, `TLK_SMTP_USER`, `TLK_SMTP_PASS`, `TLK_SMTP_FROM`.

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
| `wp-content/cache/081-tylekeo/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeo-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/081-tylekeo/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/081-tylekeo/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tlkc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
