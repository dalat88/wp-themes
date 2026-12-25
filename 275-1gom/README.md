# 275-1GOM

Một cổng gồm bốn phần: tỷ số bóng đá, kết quả xổ số, lịch esports và xem trực tiếp. Nền sáng, đầu trang xanh navy, điểm nhấn cam.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/275-1gom/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `gom_…`, `gom-…`, `--gom-…` |
| Chữ | Roboto |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c2410c`, Nổi bật `#ff7a1a`, Nhấn `#ffd166`, Trực tiếp `#d81f30`, Đầu trang `#14213d`, Nền `#f3f4f7`, Khối `#ffffff`, Chữ `#141a28` |

## Giao diện

- **Desktop:** thanh mục trên cùng (Bóng đá, Xổ số, Esports, Trực tiếp, Tin tức), bên dưới là hàng liên kết con của mục đang xem.
- **Trang chủ:** dải bốn ô tình hình (số trận đang đá, miền đang quay, esports, số kênh đang phát), rồi bảng trận hôm nay cạnh bảng xổ số.
- **Điện thoại:** thanh tab dưới đáy, cột menu mở dạng ngăn kéo, các bảng xếp một cột.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | 1GOM đặt tỷ số bóng đá, kết quả xổ số, lịch esports, kênh trực tiếp và bài viết cạnh nhau, theo giờ Việt Nam. | 60 |
| Tỷ số trực tuyến | `/ty-so-1gom/` | Danh sách các trận bóng đá đang đá, kèm phút thi đấu, tỷ số và trạng thái, tự làm mới khoảng 30 giây một lần. | 30 |
| Xem trực tiếp | `/xem-truc-tiep-1gom/` | Các kênh đang phát của nhiều môn thể thao, lịch phát sắp tới và phòng chat. | 60 |
| Lịch thi đấu bóng đá | `/lich-thi-dau/` | Giờ bóng lăn của các trận hôm nay và 6 ngày tới, xếp theo giải, tính theo giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Tỷ số các trận đã đá trong bảy ngày gần nhất, gồm tỷ số hiệp một, hiệp phụ và luân lưu. | 120 |
| Tỷ lệ kèo | `/ty-le-keo/` | Bảng tỷ lệ châu Á, tài xỉu và 1X2 của các trận sắp đá. | 120 |
| Bảng xếp hạng bóng đá | `/bang-xep-hang/` | Thứ hạng các đội theo từng giải, kèm điểm, hiệu số, phong độ năm trận và các suất dự cúp. | 600 |
| Giải đấu | `/giai-dau/` | Danh sách giải đấu xếp theo quốc gia, mỗi giải có lịch, kết quả, bảng điểm và thống kê mùa. | 600 |
| Tin tức | `/tin-tuc/` | Nhận định trận đấu, kiến thức bóng đá, cẩm nang xổ số, esports và hướng dẫn dùng trang. | 300 |
| Trang trận | `/tran-dau-1gom/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Xổ số và esports

| Trang | Địa chỉ |
| --- | --- |
| Kết quả ba miền | `/xo-so/`, `/xo-so/mien-bac/`, `/xo-so/mien-trung/`, `/xo-so/mien-nam/` |
| Theo tỉnh, theo ngày | `/xo-so/{tỉnh}/`, `/xo-so/{miền}/{dd-mm-yyyy}/` |
| Vietlott | `/xo-so/vietlott/` |
| Thống kê · Dò vé | `/thong-ke-xo-so/` · `/do-ve-so/` |
| Esports | `/esports/` |

- **Giờ quay:** bảng xổ số tự làm mới 10 giây một lần, giải chưa quay hiện dấu chấm.
- **Thống kê** chỉ đếm các kỳ đã quay, không dự đoán.
- **Esports** có lịch và kênh phát; nguồn không có bảng xếp hạng hay tỷ số từng ván.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kết quả xổ số | `/xo-so/` |
| Thống kê xổ số | `/thong-ke-xo-so/` |
| Dò vé số | `/do-ve-so/` |
| Esports trực tiếp và lịch thi đấu | `/esports/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận soạn từ dữ liệu: phong độ, đối đầu, thứ hạng và tỷ lệ tham khảo. |
| Kiến thức bóng đá | `/category/kien-thuc-bong-da/` | Giải thích luật bóng đá, bảng xếp hạng, thẻ phạt, VAR và các chỉ số thống kê bằng câu ngắn, có ví dụ để người mới xem cũng theo được. |
| Cẩm nang xổ số | `/category/cam-nang-xo-so/` | Cơ cấu giải ba miền và Vietlott, giải phụ, cách hiểu bảng thống kê theo xác suất. |
| Esports | `/category/tin-esports/` | Thể thức các giải Dota 2, Counter-Strike 2 và những trò chơi khác, giải thích cho người mới xem, kèm cách theo dõi lịch phát theo giờ Việt Nam. |
| Hướng dẫn | `/category/huong-dan/` | Cách dùng các trang của 1GOM: theo dõi nhiều trận cùng lúc, dò vé số, xem trực tiếp và đọc số liệu mà không hiểu sai ý nghĩa. |

Theme có sẵn 12 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt 1GOM ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **1GOM → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 379×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **1GOM → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của 1GOM và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/gom/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `275-1gom/` vào `wp-content/themes/` rồi kích hoạt **275-1GOM**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **1GOM** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `GOM_SMTP_HOST`, `GOM_SMTP_PORT`, `GOM_SMTP_SECURE`, `GOM_SMTP_USER`, `GOM_SMTP_PASS`, `GOM_SMTP_FROM`.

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
| `wp-content/cache/275-1gom/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/1gom-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/275-1gom/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/275-1gom/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/gomc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Esports | `inc/modules/esports.php` |
| Xổ số | `inc/modules/lottery.php`, `templates/lottery.php`, `templates/lotstats.php` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
