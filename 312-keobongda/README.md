# 312-Kèo Bóng Đá

Kèo xếp theo từng giải: bấm biểu tượng giải là thấy các trận sắp đá của giải đó. Lục đậm và vàng.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/312-keobongda/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kbo_…`, `kbo-…`, `--kbo-…` |
| Chữ | Mulish (nội dung), Exo 2 (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#047857`, Nổi bật `#ffd54a`, Nhấn `#c2571a`, Trực tiếp `#dc2626`, Đầu trang `#052e25`, Nền `#eff6f3`, Khối `#ffffff`, Chữ `#10221c` |

## Giao diện

- **Trang chủ:** Thanh chọn tám giải, mỗi giải một bảng chấp, tài xỉu, 1X2 cho 72 giờ tới.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Kèo bóng đá xếp theo từng giải: chọn một giải để xem trận sắp đá, mức chấp, tài xỉu, 1X2 và bảng xếp hạng ở cùng một chỗ. | 60 |
| Tỷ số các giải | `/ty-so-cac-giai/` | Tỷ số trận đang đá, sắp đá và vừa xong, gom theo từng giải để bạn theo dõi cả một vòng đấu trên cùng màn hình. | 30 |
| Trực tiếp | `/truc-tiep-cac-giai/` | Phòng xem trực tiếp với luồng của bên thứ ba, bình luận viên, phòng chat và lịch phát nhiều môn thể thao. | 60 |
| Lịch các giải | `/lich-cac-giai/` | Lịch bóng đá hôm nay và 6 ngày tới, chia theo giải, để biết giải nào có vòng đấu và giải nào đang nghỉ. | 120 |
| Kết quả các giải | `/ket-qua-cac-giai/` | Kết quả 7 ngày gần nhất chia theo giải, có tỷ số chung cuộc và lối vào trang chi tiết của từng trận. | 120 |
| Kèo theo giải | `/keo-theo-giai/` | Bảng kèo bóng đá từ hôm qua đến 7 ngày tới, nhóm theo giải: chấp, tài xỉu, 1X2, hiệp 1 và mũi tên tăng giảm. | 120 |
| Kèo đang lăn bóng | `/keo-dang-lan-bong/` | Kèo của các trận đang đá, đặt cạnh tỷ số và phút thi đấu, gom theo giải. | 20 |
| Kèo bốn nguồn | `/keo-bon-nguon/` | Một trận, tối đa bốn nguồn giá cạnh nhau, tên nguồn ghi đúng như nguồn dữ liệu cung cấp, có đánh dấu giá cao và phần biên của từng nguồn. | 120 |
| Kèo dịch chuyển | `/keo-dich-chuyen/` | Các trận có mức chấp hoặc giá thay đổi nhiều nhất từ lúc mở cửa đến hiện tại, kèm cách đọc theo từng giải. | 120 |
| Kèo hiệp 1, tỷ số | `/keo-hiep-1-ti-so/` | Các kèo phụ của từng trận: hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách hiểu từng loại. | 120 |
| Vua phá lưới | `/vua-pha-luoi-tung-giai/` | Danh sách ghi bàn của từng giải: số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Đặc điểm từng giải | `/dac-diem-tung-giai/` | Số liệu mùa này của mỗi giải: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, chủ nhà thắng, hòa, khách thắng. | 600 |
| Video | `/video-cac-giai/` | Video bóng đá nhúng từ YouTube: bản tin, tổng hợp của các giải và danh sách phát để xem lại sau vòng đấu. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-tung-giai/` | Bảng xếp hạng của từng giải, kèm cách dùng thứ hạng bên cạnh kèo mà không bị vị trí đánh lừa. | 600 |
| Mọi giải bóng đá | `/moi-giai-bong-da/` | Danh mục giải đấu theo quốc gia và khu vực. | 600 |
| Bài về kèo | `/bai-ve-keo/` | Toàn bộ bài viết: soi kèo, nhận định trước trận, kèo từng giải và luật tính các loại kèo. | 300 |
| Trang trận | `/tran-dau-keo/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-cac-giai/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo bóng đá gồm những gì | `/keo-bong-da-gom-nhung-gi/` |
| Kèo chấp bóng đá | `/keo-chap-bong-da/` |
| Kèo tài xỉu bóng đá | `/keo-tai-xiu-bong-da/` |
| Kèo 1X2 bóng đá | `/keo-1x2-bong-da/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo trước trận xếp theo giải: mức chấp, tài xỉu, 1X2 đặt cạnh phong độ và thứ hạng của hai đội. |
| Nhận định | `/category/nhan-dinh/` | Nhận định từng trận theo giải đấu: phong độ, đối đầu, vị trí trên bảng và những điều cần để ý trước giờ bóng lăn. |
| Kèo từng giải | `/category/keo-tung-giai/` | Vì sao kèo ở giải chặt, giải nhiều bàn, cúp, đội tuyển và giao hữu không giống nhau, giải thích bằng thể thức và ví dụ dễ kiểm tra. |
| Luật kèo | `/category/luat-keo/` | Cách tính kết quả từng loại kèo: 90 phút, trận hoãn, mốc tròn được hoàn, chấp 0 và cơ hội kép, kèm ví dụ bằng số tự đặt. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Bóng Đá ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Bóng Đá → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 777×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Bóng Đá → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Bóng Đá và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kbo/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `312-keobongda/` vào `wp-content/themes/` rồi kích hoạt **312-Kèo Bóng Đá**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Bóng Đá** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KBO_SMTP_HOST`, `KBO_SMTP_PORT`, `KBO_SMTP_SECURE`, `KBO_SMTP_USER`, `KBO_SMTP_PASS`, `KBO_SMTP_FROM`.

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
| `wp-content/cache/312-keobongda/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keobongda-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/312-keobongda/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/312-keobongda/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kboc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
