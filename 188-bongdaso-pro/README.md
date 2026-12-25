# 188-Bóng Đá Số Pro

Mỗi giải một thẻ chỉ số: chủ thắng, hòa, khách thắng, bàn mỗi trận, trên 2,5 bàn. Mẫu thứ hai cho từ khoá bongdaso. Tím mận.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/188-bongdaso-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `bdp_…`, `bdp-…`, `--bdp-…` |
| Chữ | Public Sans (nội dung), Space Grotesk (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#6b21a8`, Nổi bật `#d8a4ff`, Nhấn `#ea8a00`, Trực tiếp `#e11d48`, Đầu trang `#170a24`, Nền `#f5f3f8`, Khối `#ffffff`, Chữ `#1a1322` |

## Giao diện

- **Trang chủ:** Bốn con số đầu bảng của mùa giải, mười hai thẻ chỉ số theo giải, rồi tới trận hôm nay của các giải đó.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bongdaso đọc mỗi giải bằng một thẻ: thắng sân nhà, hòa, thắng sân khách, bàn mỗi trận, trên 2,5 bàn và đội ghi nhiều nhất. | 60 |
| Tỷ số đang nhảy | `/ty-so-dang-nhay/` | Các trận đang đá với phút và tỷ số, trận sắp bắt đầu và trận vừa xong. | 30 |
| Phòng trực tiếp | `/phong-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch vòng đấu | `/lich-vong-dau/` | Lịch thi đấu hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả vòng đấu | `/ket-qua-vong-dau/` | Kết quả bảy ngày gần nhất theo từng giải: tỷ số chung cuộc, hiệp một, đường dẫn tới thống kê của từng trận. | 120 |
| Tỷ lệ | `/ty-le-so-hoc/` | Bảng tỷ lệ từ hôm qua đến bảy ngày tới: châu Á, tài xỉu, 1X2, hiệp một, mũi tên tăng giảm. | 120 |
| Tỷ lệ động | `/ty-le-dong/` | Giá của các trận đang đá đặt cạnh tỷ số và phút: châu Á, tài xỉu, 1X2. | 20 |
| Bốn nguồn | `/ty-le-bon-nguon/` | Một trận, tối đa bốn nguồn giá ghi tên theo nguồn dữ liệu, đặt cạnh nhau, đánh dấu giá cao nhất và ghi biên của từng nguồn. | 120 |
| Độ lệch tỷ lệ | `/do-lech-ty-le/` | Những trận có giá hoặc mốc đổi nhiều nhất từ lúc mở đến hiện tại, kèm cách đo độ lệch bằng điểm phần trăm. | 120 |
| Chỉ số phụ | `/chi-so-phu/` | Giá tham khảo cho hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách đọc từng loại. | 120 |
| Xếp hạng ghi bàn | `/xep-hang-ghi-ban/` | Người ghi bàn hàng đầu của các giải: bàn thắng, kiến tạo, số trận, số phút cho mỗi bàn. | 600 |
| Thẻ chỉ số giải | `/the-chi-so-giai-dau/` | Số liệu từng giải mùa này từ các trận đã xong: bàn mỗi trận, trên 2,5 bàn, hai đội ghi bàn, thắng sân nhà, hòa, thắng sân khách. | 600 |
| Kho video | `/kho-video/` | Video bóng đá nhúng từ YouTube: bản tin, tổng hợp bàn thắng, danh sách phát theo giải. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-chi-tiet/` | Bảng xếp hạng từng giải: số trận, thắng hòa thua, bàn thắng bại, hiệu số, điểm và phong độ gần đây. | 600 |
| Thư viện giải | `/thu-vien-giai-dau/` | Danh mục giải đấu xếp theo quốc gia và châu lục. | 600 |
| Phòng số liệu | `/phong-so-lieu/` | Tất cả bài viết: nhận định, soi kèo, so sánh giải đấu và bài tập số liệu làm từng bước. | 300 |
| Trang trận | `/so-lieu-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-vong-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc thẻ chỉ số | `/doc-the-chi-so/` |
| Lợi thế sân nhà | `/loi-the-san-nha/` |
| Trên dưới hai bàn rưỡi | `/tren-duoi-hai-ban-ruoi/` |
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
| Nhận định | `/category/nhan-dinh/` | Bài trước trận viết từ dữ liệu: phong độ, đối đầu, vị trí trên bảng và chỉ số của giải, để ta có sẵn phép đo trước giờ bóng lăn. |
| Soi kèo | `/category/soi-keo/` | Bài đọc mức chấp, tài xỉu và 1X2 của từng trận bên cạnh chỉ số giải. |
| So sánh giải đấu | `/category/so-sanh-giai-dau/` | Đặt hai giải lên cùng một bàn cân: số trận, số đội, tỷ lệ thắng sân nhà, tỷ lệ hòa, và cách so sao cho công bằng. |
| Bài tập số liệu | `/category/bai-tap-so-lieu/` | Bài tập ngắn làm bằng giấy bút: bảng phong độ, dự phóng điểm, độ phân tán, phép thử chuỗi trận. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Bóng Đá Số Pro ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Bóng Đá Số Pro → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 809×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Bóng Đá Số Pro → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Bóng Đá Số Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/bdp/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `188-bongdaso-pro/` vào `wp-content/themes/` rồi kích hoạt **188-Bóng Đá Số Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Bóng Đá Số Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `BDP_SMTP_HOST`, `BDP_SMTP_PORT`, `BDP_SMTP_SECURE`, `BDP_SMTP_USER`, `BDP_SMTP_PASS`, `BDP_SMTP_FROM`.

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
| `wp-content/cache/188-bongdaso-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/bongdaso-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/188-bongdaso-pro/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/188-bongdaso-pro/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/bdpc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
