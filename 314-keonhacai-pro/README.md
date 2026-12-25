# 314-Kèo Nhà Cái Pro

Cổng bóng đá hằng ngày xếp theo giải: thẻ trận có kèo và khả năng thắng, video, nhận định. Đầu trang đỏ, ba cột.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/314-keonhacai-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knp_…`, `knp-…`, `--knp-…` |
| Chữ | Inter (nội dung), Mulish (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c81e2b`, Nổi bật `#ffd23f`, Nhấn `#1d4ed8`, Trực tiếp `#e11d2e`, Đầu trang `#a3121f`, Nền `#f3f4f6`, Khối `#ffffff`, Chữ `#1b1d22` |

## Giao diện

- **Trang chủ:** cột trái là các giải, giữa là thẻ trận có thanh xác suất, phải là trận đang phát, biến động kèo và bảng xếp hạng.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Các trận hôm nay trên thẻ: hai đội, kèo chấp, tài xỉu, 1X2, thanh xác suất đã bỏ biên và phong độ gần đây, xếp theo từng giải. | 60 |
| Tỷ số trực tiếp | `/ty-so-truc-tiep/` | Trận đang đá, trận sắp bóng lăn và trận vừa xong trên cùng một màn hình, tỷ số làm mới khoảng 30 giây một lần. | 30 |
| Trực tiếp bóng đá | `/truc-tiep-bong-da/` | Trình phát, bình luận viên, phòng chat và lịch phát của nhiều môn thể thao; luồng hình do bên thứ ba cung cấp. | 60 |
| Lịch thi đấu bóng đá | `/lich-thi-dau-bong-da/` | Lịch hôm nay và sáu ngày tới, xếp theo giải, toàn bộ theo giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Kết quả bảy ngày gần nhất theo từng giải, bấm vào trận để xem bàn thắng, thống kê và điểm cầu thủ. | 120 |
| Kèo nhà cái hôm nay | `/keo-nha-cai-hom-nay/` | Bảng tỷ lệ từ hôm qua tới bảy ngày sau: chấp, tài xỉu, 1X2 và hiệp một, có mũi tên so với giá mở. | 120 |
| Kèo trong trận | `/keo-trong-tran/` | Tỷ lệ của các trận đang đá, đặt cạnh tỷ số và phút thi đấu: chấp, tài xỉu và 1X2. | 20 |
| So sánh kèo nhà cái | `/so-sanh-keo-nha-cai/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, ghi tên theo dữ liệu, đánh dấu giá cao nhất và tính biên của từng nguồn. | 120 |
| Kèo biến động | `/keo-bien-dong/` | Những trận có giá hoặc mức chấp đổi nhiều nhất từ lúc mở tới hiện tại, kèm cách đọc độ dịch chuyển. | 120 |
| Kèo hiệp 1 và kèo phụ | `/keo-hiep-1-va-keo-phu/` | Bốn loại kèo ngoài ba cột chính: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Danh sách ghi bàn của các giải được ghim: bàn thắng, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Thống kê bàn thắng | `/thong-ke-ban-thang/` | Số bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội cùng ghi và chủ thắng, hòa, khách thắng của từng giải mùa này. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, điểm lại các giải và danh sách phát về bóng đá, nhúng từ YouTube. | 600 |
| Bảng xếp hạng bóng đá | `/bang-xep-hang-bong-da/` | Thứ hạng, điểm, hiệu số và phong độ của từng giải, cập nhật sau mỗi trận đấu. | 600 |
| Giải đấu | `/giai-dau/` | Danh sách giải bóng đá theo quốc gia; mỗi giải có lịch, kết quả, bảng điểm, danh sách ghi bàn và kèo tham khảo. | 600 |
| Tin bóng đá | `/tin-bong-da/` | Tất cả bài viết: soi kèo, nhận định trước trận, bài học đọc kèo và chuyện sân cỏ. | 300 |
| Trang trận | `/tran-dau-pro/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-bong-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo chấp là gì? | `/keo-chap/` |
| Kèo tài xỉu là gì? | `/keo-tai-xiu/` |
| Kèo châu Âu và thanh xác suất | `/keo-chau-au/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu Kèo Nhà Cái Pro | `/gioi-thieu/` |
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
| Soi kèo | `/category/soi-keo/` | Soi kèo trước trận: mức chấp, mốc tài xỉu, giá 1X2 và thanh xác suất của từng cặp đấu, đặt cạnh phong độ hai đội. |
| Nhận định bóng đá | `/category/nhan-dinh-bong-da/` | Nhận định bóng đá trước giờ bóng lăn: phong độ, đối đầu, vị trí trên bảng điểm và lịch thi đấu của hai đội, rồi mới tới con số. |
| Học đọc kèo | `/category/hoc-doc-keo/` | Những bài ngắn giúp đọc thẻ trận: cửa trên, đồng banh, tài xỉu, thanh xác suất. |
| Chuyện sân cỏ | `/category/chuyen-san-co/` | Chuyện ngoài bảng số: sân nhà, derby, lịch dày, trận lượt về, thời tiết và giao hữu, viết cho người thích hiểu trận đấu trước khi xem. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Nhà Cái Pro ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Nhà Cái Pro → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 621×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Nhà Cái Pro → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Nhà Cái Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knp/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `314-keonhacai-pro/` vào `wp-content/themes/` rồi kích hoạt **314-Kèo Nhà Cái Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Nhà Cái Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNP_SMTP_HOST`, `KNP_SMTP_PORT`, `KNP_SMTP_SECURE`, `KNP_SMTP_USER`, `KNP_SMTP_PASS`, `KNP_SMTP_FROM`.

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
| `wp-content/cache/314-keonhacai-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keonhacai-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/314-keonhacai-pro/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/314-keonhacai-pro/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/knpc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
