# 061-Top Nhà Cái Uy Tín

Mười tiêu chí để người đọc tự đánh giá một nhà cái. Trang xếp thứ tự tiêu chí, không xếp hạng và không nêu tên đơn vị nào. Lục đậm và vàng.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/061-topnhacaiuytin/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tnu_…`, `tnu-…`, `--tnu-…` |
| Chữ | Mulish (nội dung), Bitter (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#0e7a45`, Nổi bật `#f2c94c`, Nhấn `#b7791f`, Trực tiếp `#d64545`, Đầu trang `#0a3320`, Nền `#f5f7f2`, Khối `#ffffff`, Chữ `#13221a` |

## Giao diện

- **Trang chủ:** Danh sách mười tiêu chí đánh số, kế bên là bảng biên của các nguồn giá, dưới là bảng giá tham khảo.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Mười tiêu chí giúp bạn tự xét một nhà cái, kèm bảng giá tham khảo của nhiều nguồn để đối chiếu. | 60 |
| Tỷ số trận đấu | `/ty-so-tran-dau/` | Các trận đang đá, sắp bắt đầu và vừa kết thúc, với phút thi đấu và thẻ đỏ, làm mới khoảng 30 giây một lần theo giờ Việt Nam. | 30 |
| Xem trực tiếp | `/xem-truc-tiep-bong-da/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch trong tuần | `/lich-thi-dau-tuan/` | Lịch các trận hôm nay và 6 ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả trong ngày | `/ket-qua-trong-ngay/` | Kết quả các trận hôm nay và 7 ngày gần nhất theo giải, có tỷ số hiệp một, kèm cách đối chiếu khi hai nơi ghi khác nhau. | 120 |
| Bảng giá tham khảo | `/bang-gia-tham-khao/` | Mức chấp, tài xỉu, 1X2 và hiệp một của các trận từ hôm qua đến 7 ngày tới. | 120 |
| Giá trong lúc đá | `/gia-trong-luc-da/` | Mức chấp, tài xỉu và 1X2 của các trận đang diễn ra, đặt cạnh tỷ số và phút thi đấu để bạn hiểu vì sao giá đổi nhanh. | 20 |
| So biên các nguồn | `/so-bien-cac-nguon/` | Giá của tối đa bốn nguồn cho cùng một trận, ghi tên theo dữ liệu, đánh dấu giá cao nhất và tính sẵn biên của từng nguồn. | 120 |
| Giá đổi nhiều nhất | `/gia-doi-nhieu-nhat/` | Những trận có giá hoặc mức chấp thay đổi nhiều nhất từ lúc mở tới hiện tại, cùng cách đọc biến động mà không suy diễn. | 120 |
| Thị trường phụ | `/thi-truong-phu/` | Giá hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm giải thích vì sao các mục này thường có biên cao hơn. | 120 |
| Ghi bàn nhiều nhất | `/ghi-ban-nhieu-nhat/` | Danh sách cầu thủ ghi nhiều bàn nhất ở các giải được theo dõi, kèm kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Giải nhiều bàn | `/giai-dau-nhieu-ban/` | Số bàn mỗi trận, tỷ lệ trận trên 2,5 bàn, hai đội cùng ghi bàn và tỷ lệ thắng hoà thua theo từng giải trong mùa. | 600 |
| Video tổng hợp | `/video-tong-hop-bong-da/` | Video bản tin, điểm lại các giải và danh sách phát về bóng đá, nhúng từ YouTube. | 600 |
| Xếp hạng các giải | `/xep-hang-cac-giai/` | Bảng xếp hạng của các giải bóng đá với số trận, thắng hoà thua, hiệu số, điểm và phong độ gần nhất của từng đội. | 600 |
| Giải theo quốc gia | `/giai-dau-theo-quoc-gia/` | Danh sách giải đấu xếp theo quốc gia và khu vực. | 600 |
| Bài hướng dẫn | `/bai-huong-dan/` | Toàn bộ bài viết của trang: từng tiêu chí đánh giá, các bẫy xếp hạng thường gặp, cùng bài nhận định và soi kèo từ số liệu. | 300 |
| Trang trận | `/top-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-tuan/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Mười tiêu chí hàng đầu | `/muoi-tieu-chi-hang-dau/` |
| Vì sao không xếp hạng | `/vi-sao-khong-xep-hang/` |
| Cách tự chấm điểm | `/cach-tu-cham-diem/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu | `/gioi-thieu/` |
| Liên hệ | `/lien-he/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Bản quyền | `/ban-quyen/` |
| Cách viết bài | `/chinh-sach-bien-tap/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Nhận định | `/category/nhan-dinh/` | Bài đọc trước trận viết từ số liệu: phong độ, đối đầu, thứ hạng và mức giá tham khảo. |
| Soi kèo | `/category/soi-keo/` | Mức chấp, tài xỉu và 1X2 của từng trận sắp đá, đặt cạnh số liệu hai đội. |
| Từng tiêu chí | `/category/tung-tieu-chi/` | Mỗi bài mở một tiêu chí trong bộ mười: vì sao nó quan trọng, tìm thông tin ở đâu và cách tự kiểm tra mà không phải tin lời ai. |
| Bẫy xếp hạng | `/category/bay-xep-hang/` | Những danh sách “top 10”, điểm sao và bình luận giống nhau được dựng lên ra sao, cùng các dấu hiệu để bạn nhận ra trước khi tin. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Top Nhà Cái Uy Tín ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Top Nhà Cái Uy Tín → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 1040×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Top Nhà Cái Uy Tín → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Top Nhà Cái Uy Tín và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tnu/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `061-topnhacaiuytin/` vào `wp-content/themes/` rồi kích hoạt **061-Top Nhà Cái Uy Tín**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Top Nhà Cái Uy Tín** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TNU_SMTP_HOST`, `TNU_SMTP_PORT`, `TNU_SMTP_SECURE`, `TNU_SMTP_USER`, `TNU_SMTP_PASS`, `TNU_SMTP_FROM`.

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
| `wp-content/cache/061-topnhacaiuytin/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/topnhacaiuytin-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/061-topnhacaiuytin/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/061-topnhacaiuytin/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tnuc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Mười tiêu chí | `inc/modules/board.php` (hằng `TNU_CRITERIA`) |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
