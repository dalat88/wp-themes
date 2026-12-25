# 249-7MCN

Bàn dữ liệu bóng đá ba cột: giải đấu bên trái, tỷ số và tỷ lệ ở giữa, bảng xếp hạng và số liệu bên phải. Xanh dương đậm.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/249-7mcn/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `mcn_…`, `mcn-…`, `--mcn-…` |
| Chữ | Roboto (nội dung), Encode Sans (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1257b8`, Nổi bật `#5cc3ff`, Nhấn `#ff8a1f`, Trực tiếp `#e3262f`, Đầu trang `#0a2a5e`, Nền `#e9f0f8`, Khối `#ffffff`, Chữ `#101c2e` |

## Giao diện

- **Trang chủ:** Ba cột; cột trái đếm số trận hôm nay của từng giải, cột giữa có nút lọc đang đá, sắp đá, kết thúc.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | 7MCN đặt giải đấu, tỷ số cùng tỷ lệ, bảng xếp hạng cùng số liệu vào ba cột của một màn hình, theo giờ Việt Nam. | 60 |
| Tỷ số 7MCN | `/ty-so-7mcn/` | Bảng tỷ số của trận đang đá, sắp đá và vừa kết thúc, với phút thi đấu, hiệp 1, thẻ đỏ, cập nhật khoảng 30 giây một lần. | 30 |
| Trực tiếp | `/truc-tiep-7mcn/` | Trình phát luồng của bên thứ ba, danh sách bình luận viên, phòng chat và lịch phát nhiều môn theo giờ Việt Nam. | 60 |
| Lịch thi đấu | `/lich-7mcn/` | Giờ bóng lăn của hôm nay và 6 ngày tới, nhóm theo giải, quy đổi sẵn sang giờ Việt Nam. | 120 |
| Kết quả | `/ket-qua-7mcn/` | Tỷ số chung cuộc và tỷ số hiệp 1 của các trận trong 7 ngày gần nhất, nhóm theo ngày và theo giải. | 120 |
| Tỷ lệ | `/ty-le-7mcn/` | Bảng tỷ lệ từ hôm qua tới 7 ngày tới với bốn cụm cột: chấp, tài xỉu, 1X2, hiệp 1. | 120 |
| Tỷ lệ trực tiếp | `/ty-le-truc-tiep/` | Giá của trận đang đá đặt cạnh phút và tỷ số: chấp, tài xỉu, 1X2. | 20 |
| Đối chiếu tỷ lệ | `/doi-chieu-ty-le/` | Một trận, tối đa bốn nguồn giá ghi tên theo nguồn dữ liệu trên cùng một bảng, có đánh dấu giá cao nhất và biên của từng nguồn. | 120 |
| Biến động tỷ lệ | `/bien-dong-ty-le/` | Các trận sắp đá có giá hoặc mức kèo thay đổi nhiều nhất giữa lúc mở và hiện tại, chia nhóm tăng, giảm và đổi mức. | 120 |
| Tỷ lệ phụ | `/ty-le-phu/` | Bốn nhóm mục phụ của một trận: hiệp 1, hai đội ghi bàn, lẻ chẵn, tỷ số chính xác, kèm quy tắc xác định kết quả. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Bảng cầu thủ ghi nhiều bàn theo từng giải, với số bàn, kiến tạo, số trận và số phút trung bình cho mỗi bàn. | 600 |
| Phân tích giải đấu | `/phan-tich-giai-dau/` | Bảng so các giải trong mùa theo bàn mỗi trận, tỷ lệ trên 2,5 bàn, hai đội cùng ghi và kết quả chủ, hòa, khách. | 600 |
| Video | `/video/` | Video bóng đá nhúng từ YouTube: bản tin mới nhất và các danh sách phát, có ghi thời lượng trên từng video. | 600 |
| Bảng xếp hạng | `/bxh-7mcn/` | Bảng xếp hạng từng giải: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ gần nhất của mỗi đội. | 600 |
| Danh sách giải đấu | `/danh-sach-giai-dau/` | Danh mục giải bóng đá xếp theo quốc gia và châu lục, mỗi giải có trang riêng gồm lịch, kết quả, bảng và thống kê. | 600 |
| Tin tức | `/tin-tuc/` | Danh mục bài viết 7MCN: nhận định, soi kèo, đọc dữ liệu, luật và thể thức, xếp theo ngày đăng. | 300 |
| Trang trận | `/tran-7mcn/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-7mcn/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Hướng dẫn đọc tỷ số | `/huong-dan-doc-ty-so/` |
| Ý nghĩa các ký hiệu | `/y-nghia-cac-ky-hieu/` |
| Phân tích trận bằng số liệu | `/phan-tich-tran-bang-so-lieu/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu 7MCN | `/gioi-thieu/` |
| Liên hệ 7MCN | `/lien-he/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Bản quyền và yêu cầu gỡ | `/ban-quyen/` |
| Chính sách biên tập | `/chinh-sach-bien-tap/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Nhận định | `/category/nhan-dinh/` | Bản ghi trước trận: phong độ, đối đầu, thứ hạng và lực lượng của hai đội, trình bày theo từng nhóm số liệu, có ghi giới hạn của mỗi nhóm. |
| Soi kèo | `/category/soi-keo/` | Mức chấp, mốc tài xỉu và giá 1X2 của một trận, đối chiếu với số liệu hai đội. |
| Đọc dữ liệu | `/category/doc-du-lieu/` | Cách đọc từng khối số liệu của một trận: cú sút, kiểm soát bóng, phong độ, điểm cầu thủ, đối đầu, kèm giới hạn và ví dụ tính. |
| Luật và thể thức | `/category/luat-va-the-thuc/` | Cách tính điểm, chỉ số phụ, loạt trận hai lượt, vòng bảng, lên xuống hạng và ý nghĩa các trạng thái đặc biệt trên bảng tỷ số. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt 7MCN ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **7MCN → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 592×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **7MCN → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của 7MCN và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/mcn/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `249-7mcn/` vào `wp-content/themes/` rồi kích hoạt **249-7MCN**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **7MCN** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `MCN_SMTP_HOST`, `MCN_SMTP_PORT`, `MCN_SMTP_SECURE`, `MCN_SMTP_USER`, `MCN_SMTP_PASS`, `MCN_SMTP_FROM`.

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
| `wp-content/cache/249-7mcn/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/7mcn-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/249-7mcn/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/249-7mcn/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/mcnc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
