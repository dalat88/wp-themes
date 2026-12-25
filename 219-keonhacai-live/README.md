# 219-Kèo Nhà Cái Live

Bàn kèo ba khung cho người theo dõi trận đang đá: trận sắp đá, bảng kèo và biến động hiện cùng lúc. Xanh hải quân, mở ra ở nền tối.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/219-keonhacai-live/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knl_…`, `knl-…`, `--knl-…` |
| Chữ | Inter (nội dung), Saira (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#0b66c3`, Nổi bật `#35d0ff`, Nhấn `#ffb020`, Trực tiếp `#ff4757`, Đầu trang `#06182b`, Nền `#edf3f9`, Khối `#ffffff`, Chữ `#0e1c2b` |

## Giao diện

- **Trang chủ:** khung trái là trận sắp đá, giữa là kèo đang đá và bảng kèo, phải là kèo chạy, mức kèo đổi, kênh phát. Mỗi khung cuộn riêng.
- **Bảng kèo:** mỗi giá là một ô, ba loại kèo trên một dòng.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bàn kèo trực của Kèo Nhà Cái Live: trận đang đá bên trái, bảng kèo ở giữa, biến động bên phải, tỷ số và giá tự làm mới khi bạn đang xem. | 60 |
| Tỷ số live | `/ty-so-live/` | Tỷ số các trận đang đá làm mới khoảng 30 giây một lần, kèm trận sắp bóng lăn và trận vừa kết thúc, tất cả theo giờ Việt Nam. | 30 |
| Xem live | `/xem-live/` | Phòng xem live có trình phát, bình luận viên, phòng chat và lịch phát của nhiều môn. | 60 |
| Lịch hôm nay | `/lich-hom-nay/` | Lịch bóng đá hôm nay và sáu ngày tới, gom theo từng giải, giờ Việt Nam. | 120 |
| Kết quả mới | `/ket-qua-moi/` | Kết quả bóng đá bảy ngày qua, trận mới nhất lên trước, gom theo giải. | 120 |
| Kèo hôm nay | `/keo-hom-nay/` | Bảng kèo từ hôm qua tới bảy ngày tới: chấp châu Á, tài xỉu, 1X2 và hiệp một, kèm mũi tên so với giá mở. | 120 |
| Kèo live | `/keo-live/` | Kèo của các trận đang đá đặt cạnh phút và tỷ số: chấp, tài xỉu, 1X2, cùng mức kèo trước trận để so. | 20 |
| So kèo | `/so-keo/` | Đặt cạnh nhau tối đa bốn nguồn giá của cùng một trận, ghi tên theo nguồn dữ liệu, tô giá cao nhất và tính biên của từng nguồn. | 120 |
| Kèo chạy | `/keo-chay/` | Danh sách trận có giá hoặc mức kèo lệch nhiều nhất từ lúc mở tới bây giờ, tách riêng giá giảm, giá tăng và mức đã đổi. | 120 |
| Kèo hiệp 1 | `/keo-hiep-1/` | Kèo hiệp 1 và các thị trường phụ: hai đội ghi bàn, lẻ chẵn, tỷ số chính xác. | 120 |
| Top ghi bàn | `/top-ghi-ban/` | Bảng cầu thủ ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn, kèm cách so cho công bằng. | 600 |
| Số liệu giải | `/so-lieu-giai/` | Mỗi giải một hàng số: bàn mỗi trận, tỷ lệ trận trên 2.5 bàn, hai đội cùng ghi, chủ thắng, hòa, khách thắng, tính từ trận đã đá. | 600 |
| Video mới | `/video-moi/` | Bản tin, video tổng hợp và danh sách phát bóng đá, nhúng từ YouTube. | 600 |
| BXH | `/bxh/` | Bảng xếp hạng các giải: trận, thắng, hòa, thua, hiệu số, điểm. | 600 |
| Các giải | `/cac-giai/` | Danh mục giải bóng đá xếp theo quốc gia và khu vực. | 600 |
| Soi kèo mới | `/soi-keo-moi/` | Bài xem trước trận và bài hướng dẫn đọc kèo của Kèo Nhà Cái Live, bài mới lên trước. | 300 |
| Trang trận | `/live-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-hom-nay/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Cách đọc kèo live | `/cach-doc-keo-live/` |
| Kèo chấp châu Á | `/keo-chap-chau-a/` |
| Kèo tài xỉu châu Á | `/keo-tai-xiu-chau-a/` |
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
| Soi kèo | `/category/soi-keo/` | Bài xem trước từng trận: phong độ, đối đầu, bảng xếp hạng và mức kèo tham khảo trước giờ bóng lăn, dành cho người từ 18 tuổi. |
| Kèo trong trận | `/category/keo-trong-tran/` | Chuyện của bảng kèo khi bóng đang lăn: sau bàn thắng, lúc nghỉ giữa giờ, phút bù giờ và cách đọc mũi tên, kèm ví dụ từng phút. |
| Cơ bản về kèo | `/category/co-ban-ve-keo/` | Học đọc từng loại kèo bằng ví dụ có số: mức một phần tư, tài xỉu, kèo chấp 0 và 1X2. |
| Giữ an toàn | `/category/giu-an-toan/` | Giữ cái đầu nguội trước bảng kèo chạy từng phút: nhận ra cảm giác vội, hiểu độ trễ của dữ liệu và biết dừng đúng lúc. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Nhà Cái Live ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Nhà Cái Live → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 660×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Nhà Cái Live → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Nhà Cái Live và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knl/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `219-keonhacai-live/` vào `wp-content/themes/` rồi kích hoạt **219-Kèo Nhà Cái Live**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Nhà Cái Live** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNL_SMTP_HOST`, `KNL_SMTP_PORT`, `KNL_SMTP_SECURE`, `KNL_SMTP_USER`, `KNL_SMTP_PASS`, `KNL_SMTP_FROM`.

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
| `wp-content/cache/219-keonhacai-live/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keonhacai-live-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/219-keonhacai-live/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/219-keonhacai-live/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/knlc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
