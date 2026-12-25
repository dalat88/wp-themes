# 240-Tin Soi Kèo

Trang nhất kiểu tòa soạn: một bài lớn, danh sách bài mới, bốn cột chuyên mục và bảng kèo gọn để đối chiếu. Đen và bạc hà, tiêu đề Bitter.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/240-tinsoikeo/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tsk_…`, `tsk-…`, `--tsk-…` |
| Chữ | Source Sans 3 (nội dung), Bitter (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#0a6e5c`, Nổi bật `#3be8b0`, Nhấn `#d9480f`, Trực tiếp `#d92d3a`, Đầu trang `#101418`, Nền `#f7f7f5`, Khối `#ffffff`, Chữ `#15191c` |

## Giao diện

- **Trang chủ:** Bài mới nhất chiếm khung lớn, bên cạnh là năm bài vừa lên, dưới là bốn cột chuyên mục.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Tin soi kèo hôm nay trên một trang: bài trước trận viết từ số liệu, bảng kèo, tỷ số đang đá và lịch đấu theo giờ Việt Nam. | 60 |
| Tỷ số cập nhật | `/ty-so-cap-nhat/` | Tỷ số các trận đang đá, trận sắp bắt đầu và trận vừa khép lại, làm mới khoảng 30 giây một lần theo giờ Việt Nam. | 30 |
| Xem trận trực tiếp | `/xem-tran-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát của nhiều môn thể thao. | 60 |
| Lịch đấu trong tuần | `/lich-dau-trong-tuan/` | Lịch đấu hôm nay và sáu ngày tới, chia theo giải, giờ Việt Nam, có lối vào trang trận và kèo khi đã mở. | 120 |
| Kết quả mới nhất | `/ket-qua-moi-nhat/` | Tỷ số chung cuộc của bảy ngày gần đây, xếp theo ngày và theo giải, bấm vào từng trận để xem diễn biến. | 120 |
| Bảng kèo trong ngày | `/bang-keo-trong-ngay/` | Kèo chấp, tài xỉu, 1X2 và kèo hiệp một của các trận từ hôm qua đến bảy ngày tới, có mũi tên so với giá lúc mở. | 120 |
| Kèo đang chạy | `/keo-dang-chay/` | Kèo của các trận đang đá, đặt cạnh phút thi đấu và tỷ số, giải thích vì sao con số đổi sau mỗi bàn thắng. | 20 |
| Kèo các nguồn | `/keo-cac-nguon/` | Đặt giá của tối đa bốn nguồn cạnh nhau cho cùng một trận, tên nguồn ghi theo nguồn dữ liệu, đánh dấu giá cao nhất và ghi biên của từng nguồn. | 120 |
| Kèo vừa đổi | `/keo-vua-doi/` | Danh sách trận có mức chấp, mốc tài xỉu hoặc giá thay đổi nhiều nhất từ lúc mở kèo, xếp theo độ lớn của thay đổi. | 120 |
| Kèo hiệp một và kèo phụ | `/keo-hiep-mot-va-phu/` | Kèo hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác của từng trận, kèm cách hiểu từng loại. | 120 |
| Chân sút hàng đầu | `/chan-sut-hang-dau/` | Danh sách ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn thắng. | 600 |
| Nhịp ghi bàn | `/nhip-ghi-ban/` | Mỗi giải ghi bao nhiêu bàn một trận, bao nhiêu phần trăm trận trên 2.5 bàn, hai đội cùng ghi và tỷ lệ chủ thắng, hòa, khách thắng. | 600 |
| Video tin thể thao | `/video-tin-the-thao/` | Video bóng đá chọn từ YouTube: bản tin, điểm lại các giải và danh sách phát, xem ngay trên trang. | 600 |
| Thứ hạng giải đấu | `/thu-hang-giai-dau/` | Bảng xếp hạng các giải với số trận, thắng, hòa, thua, hiệu số và điểm, kèm cách đọc thứ hạng trước một trận. | 600 |
| Các giải bóng đá | `/cac-giai-bong-da/` | Danh mục giải đấu theo quốc gia và khu vực, mỗi giải có lịch, kết quả và bảng xếp hạng riêng. | 600 |
| Tất cả tin soi kèo | `/tin-soi-keo/` | Toàn bộ tin soi kèo, nhận định, bài hậu trường và bài đọc tin tỉnh táo, xếp từ mới tới cũ. | 300 |
| Trang trận | `/tran-dau-tin/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-dau-trong-tuan/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Tin soi kèo viết thế nào | `/tin-soi-keo-viet-the-nao/` |
| Cách đọc một bài soi kèo | `/doc-bai-soi-keo/` |
| Từ điển kèo | `/tu-dien-keo/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo trước trận: mức chấp, tài xỉu, 1X2 và biến động giá, đặt cạnh phong độ hai đội. |
| Nhận định | `/category/nhan-dinh/` | Nhận định từng trận: phong độ gần đây, thứ hạng, đối đầu và tỷ số được mô hình tính ra. |
| Hậu trường | `/category/hau-truong/` | Phía sau một bản tin bóng đá: bài trước trận dựng từ đâu, tin chấn thương kiểm thế nào, lịch dày, đổi thầy và trận derby ảnh hưởng ra sao. |
| Đọc tin tỉnh táo | `/category/doc-tin-tinh-tao/` | Kỹ năng đọc tin và bài soi kèo với con mắt nghi ngờ: nhận ra tin cũ làm mới, lời hứa thắng, bảng thành tích giấu trận thua và tin đồn về giá. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tin Soi Kèo ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tin Soi Kèo → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 412×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tin Soi Kèo → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tin Soi Kèo và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tsk/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `240-tinsoikeo/` vào `wp-content/themes/` rồi kích hoạt **240-Tin Soi Kèo**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tin Soi Kèo** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TSK_SMTP_HOST`, `TSK_SMTP_PORT`, `TSK_SMTP_SECURE`, `TSK_SMTP_USER`, `TSK_SMTP_PASS`, `TSK_SMTP_FROM`.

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
| `wp-content/cache/240-tinsoikeo/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tinsoikeo-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/240-tinsoikeo/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/240-tinsoikeo/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tskc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
