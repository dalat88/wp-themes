# 147-NOWGOAL

Một bảng tỷ số dày theo giờ bóng lăn, mỗi trận một dòng, kèm tỷ lệ cả trận và hiệp 1. Đầu trang xanh dương, chữ Roboto cỡ nhỏ để xem được nhiều trận cùng lúc.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/147-nowgoal/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `nwg_…`, `nwg-…`, `--nwg-…` |
| Chữ | Roboto |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1f5fa8`, Nổi bật `#ff9a3d`, Nhấn `#f47b20`, Trực tiếp `#d92534`, Đầu trang `#12406f`, Nền `#e9eef4`, Khối `#ffffff`, Chữ `#14202e` |

## Giao diện

- **Trang chủ:** mỗi trận một dòng, xếp theo giờ: trận đang đá lên đầu, giải được theo dõi trước; có tên giải, tỷ số hiệp 1 và giá đang chạy.
- **Bảng tỷ lệ:** mỗi trận một dòng, cả trận và hiệp 1 cạnh nhau.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng tỷ số hôm nay của NOWGOAL: mỗi trận một dòng, có giải, phút, tỷ số, tỷ số hiệp một và tỷ lệ tham khảo ở cuối dòng. | 60 |
| Tỷ số trực tuyến | `/ty-so-truc-tuyen/` | Các trận đang đá, sắp đá và vừa kết thúc. | 30 |
| Xem trực tiếp | `/xem-truc-tiep/` | Trình phát luồng của bên thứ ba, danh sách bình luận viên, lịch phát nhiều môn và phòng chat lưu tin 48 giờ. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch thi đấu 7 ngày: hôm nay và 6 ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Kết quả 7 ngày gần nhất theo giải: tỷ số cuối, tỷ số hiệp một, hiệp phụ và luân lưu, giờ Việt Nam. | 120 |
| Tỷ lệ bóng đá | `/ty-le-bong-da/` | Bảng tỷ lệ từ hôm qua đến 7 ngày tới: chấp châu Á, tài xỉu, 1X2 và hiệp một. | 120 |
| Tỷ lệ trực tuyến | `/ty-le-truc-tuyen/` | Tỷ lệ của các trận đang đá, đặt cạnh phút và tỷ số: chấp, tài xỉu và 1X2. | 20 |
| So sánh tỷ lệ | `/so-sanh-ty-le/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, tên nguồn ghi theo nguồn dữ liệu. | 120 |
| Biến động tỷ lệ | `/bien-dong-ty-le/` | Những trận có giá hoặc mức chấp đổi nhiều nhất từ lúc mở đến hiện tại, xếp theo độ lớn. | 120 |
| Tỷ lệ hiệp 1 và thị trường phụ | `/ty-le-hiep-1/` | Hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Danh sách ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Thống kê giải đấu | `/thong-ke-giai-dau/` | Mỗi giải một dòng: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội cùng ghi bàn, chủ thắng, hòa và khách thắng trong mùa. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, highlight và danh sách phát bóng đá nhúng từ YouTube. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Bảng xếp hạng các giải: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ. | 600 |
| Giải đấu | `/giai-dau/` | Danh sách giải bóng đá xếp theo quốc gia. | 600 |
| Tin tức | `/tin-tuc/` | Tất cả bài viết của NOWGOAL: nhận định trận, đọc số liệu, luật bóng đá và hướng dẫn dùng bảng. | 300 |
| Trang trận | `/nowgoal-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Cách đọc bảng tỷ số | `/cach-doc-bang-ty-so/` |
| Cách đọc tỷ lệ bóng đá | `/cach-doc-ty-le-bong-da/` |
| Giới thiệu NOWGOAL | `/gioi-thieu/` |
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
| Đọc số liệu | `/category/doc-so-lieu/` | Từng chỉ số của một trận bóng: cách tính, ví dụ bằng số và giới hạn. |
| Hướng dẫn | `/category/huong-dan/` | Cách dùng các bảng trên NOWGOAL: theo dõi nhiều trận, tra lịch và kết quả một giải, đọc ký hiệu và tìm đúng trận theo giờ Việt Nam. |
| Luật bóng đá | `/category/luat-bong-da/` | Luật bóng đá viết gọn cho người xem: bù giờ, hiệp phụ, luân lưu, việt vị. |
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận dựng từ số liệu: phong độ, đối đầu, thứ hạng, lực lượng. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt NOWGOAL ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **NOWGOAL → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 341×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **NOWGOAL → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của NOWGOAL và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/nwg/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `147-nowgoal/` vào `wp-content/themes/` rồi kích hoạt **147-NOWGOAL**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **NOWGOAL** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NWG_SMTP_HOST`, `NWG_SMTP_PORT`, `NWG_SMTP_SECURE`, `NWG_SMTP_USER`, `NWG_SMTP_PASS`, `NWG_SMTP_FROM`.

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
| `wp-content/cache/147-nowgoal/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nowgoal-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/147-nowgoal/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/147-nowgoal/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/nwgc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
