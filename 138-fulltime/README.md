# 138-Fulltime

Theme tỷ số và dữ liệu bóng đá: tỷ số trực tuyến, lịch, kết quả, bảng xếp hạng, tỷ lệ kèo, xem trực tiếp kèm chat. Đầu trang trắng, menu ngang, điểm nhấn xanh mòng két.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/138-fulltime/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ft_…`, `ft-…`, `--ft-…` |
| Chữ | Nunito (nội dung), Montserrat (tiêu đề) |
| Nền mặc định | Theo máy người xem, người xem đổi được |
| Màu | Chính `#0f766e`, Nổi bật `#2dd4bf`, Nhấn `#facc15`, Trực tiếp `#dc2626`, Đầu trang `#111827`, Nền `#f1f3f5`, Khối `#ffffff`, Chữ `#111827` |

## Giao diện

- **Đầu trang:** logo, menu ngang, ô tìm kiếm trên một hàng trắng; hàng dưới là 8 giải hàng đầu có logo.
- **Trang chủ:** ô ngày và số trận, dải trận đang đá trượt ngang, bảng trận trong ngày; cột phải là trận sắp diễn ra và bảng xếp hạng.
- **Điện thoại:** thanh tab dưới đáy, menu mở dạng ngăn kéo, bảng trận một cột.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | FULLTIME là trang tỷ số bóng đá trực tuyến dành cho người hâm mộ Việt Nam: mọi trận đấu đang diễn ra, lịch thi đấu, kết quả bóng đá, bảng xếp hạng. | 60 |
| Tỷ số trực tuyến | `/ty-so-full-time/` | Trang tỷ số trực tiếp của FULLTIME hiển thị toàn bộ các trận bóng đá đang diễn ra trên thế giới ngay tại thời điểm bạn mở trang: phút thi đấu, tỷ. | 30 |
| Xem trực tiếp | `/xem-full-tran/` | Kênh xem trực tiếp của FULLTIME phát các trận bóng đá cùng bóng rổ, bóng chuyền, quần vợt, esports và nhiều môn thể thao khác với chất lượng HD, bình… | 60 |
| Lịch thi đấu bóng đá | `/lich-thi-dau/` | Trang lịch thi đấu của FULLTIME tổng hợp giờ bóng lăn của tất cả các giải: Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League,… | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Trang kết quả bóng đá của FULLTIME lưu tỷ số chung cuộc, tỷ số hiệp một, hiệp phụ và loạt sút luân lưu của mọi giải đấu trong 7 ngày gần nhất. | 120 |
| Tỷ lệ kèo bóng đá | `/ty-le-keo/` | Trang tỷ lệ kèo của FULLTIME tổng hợp tỷ lệ của các trận bóng đá từ hôm qua đến 7 ngày tới trong một bảng duy nhất. | 120 |
| Bảng xếp hạng bóng đá | `/bang-xep-hang/` | Trang bảng xếp hạng của FULLTIME cập nhật thứ hạng các giải vô địch quốc gia và cúp châu lục ngay sau mỗi vòng đấu. | 600 |
| Giải đấu bóng đá | `/giai-dau/` | Trang giải đấu của FULLTIME tập hợp các giải bóng đá trên thế giới, chia theo quốc gia và khu vực. | 600 |
| Tin tức bóng đá | `/tin-tuc/` | Trang tin tức của FULLTIME là nơi tập hợp mọi bài viết của chúng tôi về bóng đá trong nước và quốc tế: bài nhận định trước trận, bài kiến thức về. | 300 |
| Trang trận | `/match-centre/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Giới thiệu Fulltime | `/gioi-thieu/` |
| Liên hệ Fulltime | `/lien-he/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Bản quyền & khiếu nại nội dung | `/ban-quyen/` |
| Chính sách biên tập | `/chinh-sach-bien-tap/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Cẩm nang | `/category/cam-nang/` | Cẩm nang dùng Fulltime hiệu quả: cách xem tỷ số trực tiếp, đọc lịch thi đấu, bảng xếp hạng, tỷ lệ kèo và theo dõi giải đấu yêu thích nhanh nhất. |
| Giải đấu lớn | `/category/giai-dau-lon/` | Cẩm nang các giải bóng đá lớn: Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, World Cup và V-League: thể thức, lịch sử, đội… |
| Kiến thức bóng đá | `/category/kien-thuc-bong-da/` | Kiến thức bóng đá dễ hiểu: luật thi đấu, việt vị, VAR, sơ đồ chiến thuật, thuật ngữ và các chỉ số thống kê như xG, kiểm soát bóng, cú sút trúng đích. |
| Nhận định | `/category/nhan-dinh/` | Nhận định bóng đá hôm nay: phân tích phong độ, lịch sử đối đầu, lực lượng, bảng xếp hạng và tỷ lệ kèo của từng trận, kèm dự đoán tỷ số từ Fulltime. |

Theme có sẵn 22 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Fulltime ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Fulltime → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 589×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Fulltime → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Fulltime và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ft/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `138-fulltime/` vào `wp-content/themes/` rồi kích hoạt **138-Fulltime**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Fulltime** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `FT_SMTP_HOST`, `FT_SMTP_PORT`, `FT_SMTP_SECURE`, `FT_SMTP_USER`, `FT_SMTP_PASS`, `FT_SMTP_FROM`.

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
| `wp-content/cache/138-fulltime/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/fulltime-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/138-fulltime/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/138-fulltime/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ftc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
