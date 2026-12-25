# 254-Bongdalu.id

Theme riêng cho website bongdalu.id. Đầu trang trắng, thanh menu xanh lá, mục đang xem màu cam, chữ Be Vietnam Pro.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/254-bongdalu-id/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `blu_…`, `blu-…`, `--blu-…` |
| Chữ | Be Vietnam Pro |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#2f6b12`, Nổi bật `#b5f23d`, Nhấn `#ffb020`, Trực tiếp `#ef3340`, Đầu trang `#0a1124`, Nền `#f2f4f8`, Khối `#ffffff`, Chữ `#0b1220` |

## Giao diện

- **Đầu trang:** hàng ngày giờ, hàng logo và tìm kiếm, rồi thanh menu xanh lá có icon.
- **Trang chủ:** ô ngày và số trận, dải trận đang đá trượt ngang, bảng trận trong ngày; cột phải là trận sắp diễn ra và bảng xếp hạng.
- **Điện thoại:** thanh tab dưới đáy, menu mở dạng ngăn kéo, bảng trận một cột.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Theo dõi mọi trận đang lăn bóng, xem lịch tuần này và tra lại kết quả tuần qua trên một trang gọn nhẹ, miễn phí, luôn theo giờ Việt Nam. | 60 |
| Bảng xếp hạng bóng đá | `/bang-xep-hang/` | Theo dõi thứ hạng sau từng vòng đấu của tám giải nổi bật và nhiều giải khác, đọc hiệu số cùng chuỗi phong độ để hiểu sức mạnh thật của mỗi đội. | 600 |
| Giải đấu bóng đá | `/giai-dau/` | Chọn một giải để mở lịch, kết quả, bảng điểm, thống kê và danh sách cầu thủ ghi bàn của mùa hiện tại lẫn những mùa đã qua. | 600 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Ngủ quên trận rạng sáng cũng không sao: tỷ số, diễn biến và thống kê của mọi trận trong tuần qua đều được lưu lại, sắp xếp theo giải. | 120 |
| Lịch thi đấu bóng đá | `/lich-thi-dau/` | Giờ bóng lăn của hàng trăm giải đấu trong bảy ngày, đã đổi sẵn sang giờ Việt Nam để bạn lên kế hoạch xem bóng cho cả tuần. | 120 |
| Tin tức bóng đá | `/tin-tuc/` | Bài nhận định, kiến thức luật và chiến thuật, tìm hiểu giải đấu và cẩm nang sử dụng website, đều được viết và rà soát theo chính sách biên tập. | 300 |
| Tỷ lệ kèo bóng đá | `/ty-le-keo/` | Đọc ba nhóm số liệu 1X2, châu Á và tài xỉu trong một bảng theo giờ Việt Nam, kèm mũi tên biến động, với mục đích duy nhất là tham khảo. | 120 |
| Tỷ số trực tuyến | `/ty-so-nhanh-bdl/` | Bàn thắng, thẻ đỏ và phạt góc của mọi trận đang lăn bóng hiện ra ngay trên màn hình, tự làm mới mà bạn không cần tải lại trang. | 30 |
| Xem trực tiếp | `/xem-bong-da-bdl/` | Livestream bóng đá và nhiều môn thể thao khác với bình luận tiếng Việt, đổi nguồn chỉ một chạm và phòng chat để bàn luận cùng người hâm mộ. | 60 |
| Trang trận | `/thong-tin-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Bản quyền & khiếu nại nội dung | `/ban-quyen/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách biên tập | `/chinh-sach-bien-tap/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Giới thiệu Bongdalu.id | `/gioi-thieu/` |
| Liên hệ Bongdalu.id | `/lien-he/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Cẩm nang | `/category/cam-nang/` | Cẩm nang dùng Bongdalu.id hiệu quả: cách xem tỷ số trực tiếp, đọc lịch thi đấu, bảng xếp hạng, tỷ lệ kèo và theo dõi giải đấu yêu thích nhanh nhất. |
| Giải đấu lớn | `/category/giai-dau-lon/` | Cẩm nang các giải bóng đá lớn: Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, World Cup và V-League: thể thức, lịch sử, đội… |
| Kiến thức bóng đá | `/category/kien-thuc-bong-da/` | Kiến thức bóng đá dễ hiểu: luật thi đấu, việt vị, VAR, sơ đồ chiến thuật, thuật ngữ và các chỉ số thống kê như xG, kiểm soát bóng, cú sút trúng đích. |
| Nhận định | `/category/nhan-dinh/` | Nhận định bóng đá hôm nay: phân tích phong độ, lịch sử đối đầu, lực lượng, bảng xếp hạng và tỷ lệ kèo của từng trận, kèm dự đoán tỷ số từ Bongdalu.id. |

Theme có sẵn 23 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Bongdalu.id ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Bongdalu.id → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 736×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Bongdalu.id → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Bongdalu.id và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/blu/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `254-bongdalu-id/` vào `wp-content/themes/` rồi kích hoạt **254-Bongdalu.id**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Bongdalu.id** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `BLU_SMTP_HOST`, `BLU_SMTP_PORT`, `BLU_SMTP_SECURE`, `BLU_SMTP_USER`, `BLU_SMTP_PASS`, `BLU_SMTP_FROM`.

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
| `wp-content/cache/254-bongdalu-id/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/bongdalu-id-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/254-bongdalu-id/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/254-bongdalu-id/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/bluc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
