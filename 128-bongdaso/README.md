# 128-Bóng Đá Số

Bóng đá nhìn qua con số: bốn ô tổng kết trong ngày, biểu đồ bàn thắng theo giải, vua phá lưới và bảng thống kê mùa giải. Xanh navy và cam.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/128-bongdaso/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `bds_…`, `bds-…`, `--bds-…` |
| Chữ | Public Sans (nội dung), Signika (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#b45309`, Nổi bật `#ffb347`, Nhấn `#1d6fa5`, Trực tiếp `#d92d20`, Đầu trang `#0e2238`, Nền `#f4f6f8`, Khối `#ffffff`, Chữ `#14202c` |

## Giao diện

- **Trang chủ:** Bốn con số lớn của ngày, biểu đồ bàn thắng mỗi trận theo giải, vua phá lưới, rồi tới thống kê từng giải.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bongdaso gom số liệu bóng đá trong ngày: bàn thắng mỗi trận của từng giải, vua ghi bàn, bảng xếp hạng, lịch và tỷ số theo giờ Việt Nam. | 60 |
| Tỷ số bóng đá | `/ty-so-bong-da/` | Tỷ số các trận đang đá, trận sắp bắt đầu và trận vừa xong, làm mới khoảng 30 giây một lần, kèm cách đọc phút, tỷ số hiệp 1 và thẻ đỏ. | 30 |
| Xem bóng đá online | `/xem-bong-da-online/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch bóng đá | `/lich-bong-da-so/` | Lịch các trận hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam, kèm cách nhìn khoảng nghỉ giữa hai trận của một đội. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da-so/` | Kết quả bảy ngày gần nhất theo từng giải, có tỷ số hiệp 1, kèm cách biến một loạt tỷ số thành con số đáng đọc. | 120 |
| Tỷ lệ bóng đá | `/ty-le-bong-da-so/` | Bảng tỷ lệ từ hôm qua đến bảy ngày tới: kèo chấp, tài xỉu, 1X2, hiệp 1. | 120 |
| Tỷ lệ đang chạy | `/ty-le-dang-chay/` | Tỷ lệ của các trận đang đá đặt cạnh tỷ số và phút, kèm giải thích vì sao giá trôi dù chưa có bàn thắng. | 20 |
| So sánh nguồn | `/so-sanh-nguon/` | Một trận, tối đa bốn nguồn giá ghi đúng tên theo nguồn dữ liệu đặt cạnh nhau, đánh dấu giá cao nhất và tính biên từng nguồn. | 120 |
| Biến động giá | `/bien-dong-gia/` | Những trận có mức chấp, mốc tài xỉu hoặc giá thay đổi nhiều nhất từ lúc mở đến hiện tại, kèm cách đo một thay đổi cho đúng. | 120 |
| Tỷ lệ hiệp 1 và kèo phụ | `/ty-le-hiep-1/` | Tỷ lệ hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách tính bằng những phép cộng đơn giản. | 120 |
| Vua ghi bàn | `/vua-ghi-ban/` | Danh sách ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho một bàn, kèm cách so hai cầu thủ cho công bằng. | 600 |
| Thống kê giải đấu | `/thong-ke-giai-dau/` | Số liệu mùa này của từng giải, tính từ các trận đã xong: bàn mỗi trận, tỷ lệ trên 2,5 bàn, hai đội ghi bàn, tỷ lệ thắng sân nhà. | 600 |
| Video bóng đá | `/video-bong-da-so/` | Bản tin, highlight giải đấu và danh sách phát bóng đá, nhúng từ YouTube, kèm gợi ý xem highlight mà không bị đánh lừa. | 600 |
| Bảng xếp hạng bóng đá | `/bang-xep-hang-bong-da/` | Bảng xếp hạng các giải với điểm, hiệu số, bàn thắng, bàn thua và năm trận gần nhất, kèm cách đọc khi các đội chưa đá đủ số trận. | 600 |
| Giải đấu thế giới | `/giai-dau-the-gioi/` | Danh sách giải bóng đá theo quốc gia, mỗi giải có lịch, kết quả, bảng xếp hạng và thống kê riêng. | 600 |
| Góc số liệu | `/goc-so-lieu/` | Tất cả bài viết của Bóng Đá Số: con số biết nói, cách đếm, cùng bài nhận định và soi kèo trước trận viết từ dữ liệu. | 300 |
| Trang trận | `/tran-bong-da/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-bong-da-so/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc thống kê bóng đá | `/doc-thong-ke-bong-da/` |
| Cách tính phong độ | `/cach-tinh-phong-do/` |
| Bàn thắng mỗi trận | `/ban-thang-moi-tran/` |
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
| Nhận định | `/category/nhan-dinh/` | Bài trước trận viết từ bảng điểm, phong độ, đối đầu và số bàn của hai đội, kèm phần nói rõ những điều dữ liệu chưa trả lời được. |
| Soi kèo | `/category/soi-keo/` | Bài đọc các bảng giá trước trận: mức chấp, tài xỉu, 1X2 và biến động, đổi ra phần trăm cho dễ hiểu. |
| Con số biết nói | `/category/con-so-biet-noi/` | Mỗi bài mở một chỉ số quen thuộc như bàn mỗi trận, sạch lưới, phút mỗi bàn, điểm mỗi trận, rồi xem nó nói gì và giấu gì. |
| Cách đếm | `/category/cach-dem/` | Trung bình, trung vị, phần trăm, làm tròn và chuỗi trận, giải thích bằng ví dụ bóng đá tính tay được, không cần nhớ công thức dài. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Bóng Đá Số ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Bóng Đá Số → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 772×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Bóng Đá Số → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Bóng Đá Số và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/bds/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `128-bongdaso/` vào `wp-content/themes/` rồi kích hoạt **128-Bóng Đá Số**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Bóng Đá Số** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `BDS_SMTP_HOST`, `BDS_SMTP_PORT`, `BDS_SMTP_SECURE`, `BDS_SMTP_USER`, `BDS_SMTP_PASS`, `BDS_SMTP_FROM`.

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
| `wp-content/cache/128-bongdaso/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/bongdaso-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/128-bongdaso/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/128-bongdaso/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/bdsc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
