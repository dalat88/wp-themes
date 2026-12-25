# 177-Cá Cược Bóng Đá

Sổ tay giải thích các loại kèo, có máy tính kèo theo tỷ số và phần rủi ro, pháp luật. Không nhận cược. Màu chàm.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/177-cacuocbongda/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ccb_…`, `ccb-…`, `--ccb-…` |
| Chữ | Public Sans (nội dung), Bricolage Grotesque (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#3730a3`, Nổi bật `#fde047`, Nhấn `#0d9488`, Trực tiếp `#dc2626`, Đầu trang `#1e1b4b`, Nền `#f5f5fb`, Khối `#ffffff`, Chữ `#191833` |

## Giao diện

- **Trang chủ:** Bài học đánh số bên trái, máy tính kèo bên phải, rồi tới bảng năm loại kèo có giá lấy từ trận thật.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Sổ tay học cách đọc các loại kèo, máy tính kết quả kèo theo tỷ số và bảng tỷ lệ tham khảo. | 60 |
| Tỷ số đang diễn ra | `/ty-so-dang-dien-ra/` | Trận đang đá, trận sắp đá và trận vừa xong trên một trang, làm mới khoảng 30 giây một lần. | 30 |
| Xem bóng đá | `/xem-bong-da-tai-nha/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch trong tuần | `/lich-bong-da-trong-tuan/` | Các trận hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả trận đấu | `/ket-qua-tran-dau/` | Tỷ số các trận trong bảy ngày gần nhất theo ngày và theo giải, kèm cách dùng kết quả để chấm lại bài tập kèo. | 120 |
| Bảng tỷ lệ tham khảo | `/bang-ty-le-tham-khao/` | Tỷ lệ chấp, tài xỉu, 1X2 và hiệp một của các trận từ hôm qua đến bảy ngày tới. | 120 |
| Tỷ lệ khi bóng lăn | `/ty-le-khi-bong-lan/` | Tỷ lệ của trận đang đá đặt cạnh tỷ số và phút. | 20 |
| Giá giữa các nguồn | `/gia-giua-cac-nguon/` | Một trận, tối đa bốn nguồn giá cạnh nhau, ghi tên theo dữ liệu, đánh dấu giá cao nhất và tính biên của từng nguồn. | 120 |
| Tỷ lệ tăng giảm | `/ty-le-tang-giam/` | Những trận có giá hoặc mức kèo đổi nhiều nhất so với lúc mở. | 120 |
| Các loại kèo phụ | `/cac-loai-keo-phu/` | Kèo hiệp một, hai đội ghi bàn, lẻ chẵn và tỷ số chính xác: luật của từng loại, ví dụ và lý do biên thường cao. | 120 |
| Cầu thủ ghi nhiều bàn | `/cau-thu-ghi-nhieu-ban/` | Danh sách chân sút hàng đầu của các giải lớn: bàn thắng, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Thống kê các giải | `/thong-ke-cac-giai/` | Bàn thắng mỗi trận, tỷ lệ trận trên 2,5 bàn, hai đội cùng ghi, chủ thắng, hòa, khách thắng của từng giải trong mùa. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, tóm tắt trận đấu của các giải và danh sách phát, nhúng từ YouTube. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-giai/` | Điểm, thắng hòa thua, bàn thắng bại, hiệu số và phong độ của từng đội, kèm bài tập tự tính điểm. | 600 |
| Giải quốc tế | `/giai-bong-da-quoc-te/` | Danh mục các giải bóng đá theo quốc gia và khu vực. | 600 |
| Sổ tay | `/so-tay/` | Tất cả bài viết của sổ tay: sáu bài học về kèo, các bài về điểm dừng, nhận định và soi kèo từng trận. | 300 |
| Trang trận | `/truc-tiep-bong-da-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-bong-da-trong-tuan/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Các loại kèo bóng đá | `/cac-loai-keo-bong-da/` |
| Cách tính tiền thắng thua | `/cach-tinh-tien-thang-thua/` |
| Rủi ro và pháp luật | `/rui-ro-va-phap-luat/` |
| Từ điển cá cược | `/tu-dien-ca-cuoc/` |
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
| Nhận định | `/category/nhan-dinh/` | Bài nhận định từng trận bóng đá dựa trên phong độ, thứ hạng, lần đối đầu và lịch thi đấu. |
| Soi kèo | `/category/soi-keo/` | Bài đọc bảng tỷ lệ của từng trận: mức chấp, tài xỉu, 1X2 và phần trăm tính từ giá. |
| Bài học | `/category/bai-hoc/` | Sáu bài học theo thứ tự, từ giá thập phân tới biên và khoản lỗ trung bình. |
| Biết điểm dừng | `/category/biet-diem-dung/` | Nhận ra lúc cá cược không còn là trò vui, cách nói chuyện với người thân, bước đầu khi mang nợ và các công cụ tự chặn mình. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Cá Cược Bóng Đá ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Cá Cược Bóng Đá → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 586×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Cá Cược Bóng Đá → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Cá Cược Bóng Đá và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ccb/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `177-cacuocbongda/` vào `wp-content/themes/` rồi kích hoạt **177-Cá Cược Bóng Đá**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Cá Cược Bóng Đá** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `CCB_SMTP_HOST`, `CCB_SMTP_PORT`, `CCB_SMTP_SECURE`, `CCB_SMTP_USER`, `CCB_SMTP_PASS`, `CCB_SMTP_FROM`.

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
| `wp-content/cache/177-cacuocbongda/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/cacuocbongda-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/177-cacuocbongda/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/177-cacuocbongda/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ccbc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Máy tính kèo | `inc/modules/board.php` (hàm `ccb_trial`), `assets/js/settle.js` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
