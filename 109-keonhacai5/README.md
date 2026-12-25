# 109-KEONHACAI5

Năm trận đáng chú ý nhất đưa lên đầu, dưới là bảng kèo đầy đủ. Xanh đêm và vàng, mở ra ở nền tối.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/109-keonhacai5/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knm_…`, `knm-…`, `--knm-…` |
| Chữ | Roboto (nội dung), Exo 2 (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#1d6fe8`, Nổi bật `#ffcc29`, Nhấn `#16a34a`, Trực tiếp `#ff3b3b`, Đầu trang `#071a3d`, Nền `#eef3fb`, Khối `#ffffff`, Chữ `#0f1a2e` |

## Giao diện

- **Trang chủ:** Năm thẻ trận đánh số, rồi tới bảng kèo của các trận tiếp theo.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Năm trận nổi bật trong ngày đứng đầu trang, bảng kèo nhà cái đầy đủ ở ngay dưới, rồi tới kèo đang đá và các mức giá vừa đổi. | 60 |
| Tỷ số | `/ti-so/` | Trận đang đá, trận sắp bắt đầu và trận vừa kết thúc trên một màn hình, số tự làm mới khoảng 30 giây một lần. | 30 |
| Xem trận hay | `/xem-tran-hay/` | Trình phát trận đấu, lựa chọn bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch hôm nay và sáu ngày tới, xếp theo giải, toàn bộ theo giờ Việt Nam. | 120 |
| Kết quả | `/ket-qua-bong-da/` | Kết quả bảy ngày gần nhất theo giải: tỷ số chung cuộc, hiệp một, hiệp phụ và luân lưu nếu có. | 120 |
| Kèo nhà cái hôm nay | `/keo-nha-cai-5-hom-nay/` | Bảng kèo từ hôm qua tới bảy ngày nữa: chấp châu Á, tài xỉu, 1X2 và hiệp một, có mũi tên so với giá mở. | 120 |
| Kèo trực tiếp | `/keo-truc-tiep/` | Giá của các trận đang đá đặt cạnh tỷ số và phút: kèo chấp, tài xỉu, 1X2. | 20 |
| So sánh kèo | `/so-sanh-keo/` | Một trận, tối đa bốn nguồn giá cạnh nhau, tên nguồn ghi theo nguồn dữ liệu, đánh dấu giá cao nhất và ghi biên của từng nguồn. | 120 |
| Biến động kèo | `/bien-dong-keo/` | Danh sách trận có giá hoặc mức chấp thay đổi nhiều nhất tính từ lúc mở kèo tới hiện tại. | 120 |
| Kèo hiệp 1 | `/keo-hiep-1/` | Các kèo ngoài bảng chính: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Bảng ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Thống kê giải | `/thong-ke-giai/` | Các con số của từng giải mùa này: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, thắng sân nhà, hòa, thắng sân khách. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, tóm tắt trận và danh sách phát bóng đá, nhúng từ YouTube. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Bảng điểm các giải: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ gần đây. | 600 |
| Giải đấu | `/giai-dau/` | Danh sách giải theo quốc gia, mỗi giải có lịch, kết quả, bảng điểm và danh sách ghi bàn. | 600 |
| Soi kèo năm trận | `/soi-keo-nam-tran/` | Toàn bộ bài viết: soi kèo, nhận định trước trận, bài học năm phút và các góc nhìn. | 300 |
| Trang trận | `/xem-tran-dau/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| KEONHACAI5 là gì? | `/keonhacai5-la-gi/` |
| Năm trận được chọn thế nào? | `/nam-tran-duoc-chon-the-nao/` |
| Đọc kèo nhà cái | `/doc-keo-nha-cai/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo trước trận: mức chấp, tài xỉu, 1X2 và số liệu của hai đội, đặt cạnh nhau để bạn tự đọc. |
| Nhận định | `/category/nhan-dinh/` | Nhận định các trận sắp đá: phong độ, đối đầu, thứ hạng và những điểm cần để ý trước giờ bóng lăn, viết từ dữ liệu của trận. |
| Năm phút học kèo | `/category/nam-phut-hoc-keo/` | Mỗi bài một loại kèo, đọc trong năm phút: cách ghi, cách tính và một ví dụ có số. |
| Góc nhìn | `/category/goc-nhin/` | Những bài ngắn về cách nhìn trận lớn, độ nổi tiếng và giá, điều bảng kèo không cho thấy và thói quen xem bóng không cần cược. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt KEONHACAI5 ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **KEONHACAI5 → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 800×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **KEONHACAI5 → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của KEONHACAI5 và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knm/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `109-keonhacai5/` vào `wp-content/themes/` rồi kích hoạt **109-KEONHACAI5**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **KEONHACAI5** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNM_SMTP_HOST`, `KNM_SMTP_PORT`, `KNM_SMTP_SECURE`, `KNM_SMTP_USER`, `KNM_SMTP_PASS`, `KNM_SMTP_FROM`.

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
| `wp-content/cache/109-keonhacai5/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keonhacai5-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/109-keonhacai5/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/109-keonhacai5/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/knmc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
