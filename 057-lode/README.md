# 057-Lô Đề

Thống kê lô tô lấy từ kết quả xổ số kiến thiết ba miền: lô gan, tần suất, đầu đuôi, dò vé; kèm tỷ số bóng đá. Không nhận cược, không dự đoán số. Tím và vàng.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/057-lode/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `lde_…`, `lde-…`, `--lde-…` |
| Chữ | Nunito (nội dung), Quicksand (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#6d28a8`, Nổi bật `#ffd23f`, Nhấn `#0f9372`, Trực tiếp `#e0284a`, Đầu trang `#2a1048`, Nền `#f6f3fa`, Khối `#ffffff`, Chữ `#1e1628` |

## Giao diện

- **Trang chủ:** Kết quả ba miền chia tab, bảng tần suất 00–99, lô gan, đầu và đuôi, Vietlott, rồi tới bóng đá hôm nay.
- **Trang trong:** kết quả xổ số, thống kê lô tô và dò vé dùng cùng một khung với phần bóng đá.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Kết quả xổ số ba miền, thống kê lô tô từ các kỳ đã quay, công cụ dò vé và tỷ số bóng đá trong ngày. | 60 |
| Tỷ số bóng đá | `/ty-so-bong-da/` | Các trận đang đá, sắp đá và vừa xong, tỷ số tự làm mới khoảng 30 giây một lần, theo giờ Việt Nam. | 30 |
| Xem trực tiếp | `/xem-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch bóng đá | `/lich-bong-da/` | Lịch thi đấu hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Tỷ số các trận đã xong trong bảy ngày gần nhất, xếp theo ngày và theo giải, kèm diễn biến từng trận. | 120 |
| Tỷ lệ kèo | `/ty-le-keo/` | Bảng tỷ lệ bóng đá từ hôm qua đến bảy ngày tới: chấp, tài xỉu, 1X2, hiệp một. | 120 |
| Bảng xếp hạng | `/bang-xep-hang/` | Thứ hạng các giải bóng đá: điểm, thắng hòa thua, bàn thắng bại, hiệu số và phong độ của từng đội. | 600 |
| Giải đấu | `/giai-dau-bong-da/` | Danh sách giải bóng đá xếp theo quốc gia và khu vực. | 600 |
| Bài viết | `/bai-viet/` | Toàn bộ bài viết: hiểu thống kê lô tô, xổ số kiến thiết, nhận định và soi kèo bóng đá từ số liệu. | 300 |
| Kết quả xổ số | `/ket-qua-xo-so/` | Kết quả xổ số kiến thiết ba miền và Vietlott theo đài, theo ngày. | 120 |
| Thống kê lô | `/thong-ke-lo-de/` | Cặp số lâu chưa về, tần suất 00 đến 99 trong 30 kỳ và bảng đầu đuôi, tính từ kết quả xổ số đã quay của ba miền và từng tỉnh. | 120 |
| Dò vé số | `/do-ve-so/` | Gõ số trên vé, chọn đài và ngày mở thưởng, trang so với mọi giải kể cả giải phụ. | 120 |
| Trang trận | `/tran-dau-lode/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-bong-da/{yyyy-mm-dd}/`.

## Xổ số

| Trang | Địa chỉ |
| --- | --- |
| Kết quả ba miền | `/ket-qua-xo-so/`, `/ket-qua-xo-so/mien-bac/`, `/ket-qua-xo-so/mien-trung/`, `/ket-qua-xo-so/mien-nam/` |
| Theo tỉnh, theo ngày | `/ket-qua-xo-so/{tỉnh}/`, `/ket-qua-xo-so/{miền}/{dd-mm-yyyy}/` |
| Vietlott | `/ket-qua-xo-so/vietlott/` |
| Thống kê · Dò vé | `/thong-ke-lo-de/` · `/do-ve-so/` |

- **Giờ quay:** bảng xổ số tự làm mới 10 giây một lần, giải chưa quay hiện dấu chấm.
- **Thống kê** chỉ đếm các kỳ đã quay, không dự đoán.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Lô đề là gì? | `/lo-de-la-gi/` |
| Lô gan và tần suất | `/lo-gan-va-tan-suat/` |
| Xác suất hai số cuối | `/xac-suat-hai-so-cuoi/` |
| Lô đề và pháp luật | `/lo-de-va-phap-luat/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định các trận bóng đá sắp diễn ra: phong độ, thứ hạng, lần gặp gần đây của hai đội, viết từ số liệu và chỉ để tham khảo trước giờ bóng lăn. |
| Soi kèo | `/category/soi-keo/` | Bài đọc tỷ lệ của từng trận bóng đá: mức chấp, tài xỉu, 1X2 và ý nghĩa của các con số. |
| Hiểu thống kê | `/category/hieu-thong-ke/` | Những bài toán nhỏ giúp đọc đúng lô gan, tần suất, đầu đuôi và các kiểu cầu. |
| Xổ số kiến thiết | `/category/xo-so-kien-thiet/` | Cơ cấu giải ba miền, giờ mở thưởng, cách dò vé và việc cần làm khi cầm tờ vé trúng, kể lại bằng lời dễ hiểu cho người mới. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Lô Đề ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Lô Đề → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 652×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Lô Đề → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Lô Đề và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/lde/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `057-lode/` vào `wp-content/themes/` rồi kích hoạt **057-Lô Đề**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Lô Đề** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `LDE_SMTP_HOST`, `LDE_SMTP_PORT`, `LDE_SMTP_SECURE`, `LDE_SMTP_USER`, `LDE_SMTP_PASS`, `LDE_SMTP_FROM`.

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
| `wp-content/cache/057-lode/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/lode-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/057-lode/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/057-lode/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ldec/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
