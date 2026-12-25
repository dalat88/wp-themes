# 342-Soi Kèo Nhà Cái

Kèo của tối đa bốn nguồn có ghi tên đặt cạnh nhau cho từng trận, đánh dấu giá cao nhất và tính sẵn biên. Lam đậm và cam.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/342-soikeonhacai/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `skn_…`, `skn-…`, `--skn-…` |
| Chữ | Noto Sans (nội dung), Montserrat (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1d4ed8`, Nổi bật `#ffa94d`, Nhấn `#0f766e`, Trực tiếp `#dc2626`, Đầu trang `#0b1533`, Nền `#eef2fa`, Khối `#ffffff`, Chữ `#111a30` |

## Giao diện

- **Trang chủ:** Tám thẻ so giá xếp hai cột, cột phải liệt kê những trận mà các nguồn lệch nhau nhất.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Trang đối chiếu giá của tối đa bốn nguồn cho từng trận bóng đá, ghi tên nguồn theo dữ liệu: giá cao nhất được đánh dấu, biên của mỗi nguồn được tính sẵn, kèm tỷ số và… | 60 |
| Điểm số trực tiếp | `/diem-so-truc-tiep/` | Các trận đang đá, sắp đá và vừa xong, với phút thi đấu và tỷ số làm mới khoảng 30 giây một lần, để đối chiếu với giá kèo của cùng trận. | 30 |
| Kênh trực tiếp | `/kenh-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn thể thao. | 60 |
| Lịch chờ soi | `/lich-cho-soi/` | Lịch thi đấu hôm nay và sáu ngày tới, xếp theo giải và theo giờ Việt Nam, cho biết trận nào sắp đá để mở bảng giá mà đối chiếu. | 120 |
| Kết quả đối chiếu | `/ket-qua-doi-chieu/` | Kết quả bảy ngày gần nhất theo giải, gồm tỷ số chung cuộc và hiệp một, dùng để kiểm lại mức chấp và tài xỉu trước trận. | 120 |
| Kèo nhà cái theo ngày | `/keo-nha-cai-theo-ngay/` | Bảng kèo từ hôm qua tới bảy ngày sau: chấp châu Á, tài xỉu và 1X2, giá lấy theo mức giữa của các nguồn, có mũi tên so với lúc mở. | 120 |
| Kèo nhà cái đang đá | `/keo-nha-cai-dang-da/` | Giá chấp, tài xỉu và 1X2 của các trận đang đá, đặt cạnh phút, tỷ số và mức kèo trước trận để thấy phần đã đổi. | 20 |
| Soi bốn nguồn | `/soi-keo-bon-nguon/` | Mỗi trận một bảng, mỗi nguồn một dòng mang tên theo dữ liệu: giá 1X2, tài xỉu, hai đội ghi bàn, biên tính sẵn và giá cao nhất được đánh dấu. | 120 |
| Kèo thay đổi | `/keo-nha-cai-thay-doi/` | Danh sách trận có giá hoặc mức kèo đổi nhiều nhất kể từ lúc mở, tách riêng nhóm giảm, nhóm tăng và nhóm đổi mức. | 120 |
| Kèo hiệp 1 | `/keo-nha-cai-hiep-1/` | Các kèo phụ của trận sắp đá: chấp, tài xỉu và 1X2 hiệp một, hai đội ghi bàn, lẻ chẵn và tỷ số chính xác. | 120 |
| Ai ghi bàn nhiều | `/ai-ghi-ban-nhieu/` | Danh sách cầu thủ ghi nhiều bàn ở các giải được ghim, có số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Con số các giải | `/con-so-cac-giai/` | Mỗi giải một dòng: bàn mỗi trận, tỷ lệ trận trên 2.5 bàn, hai đội cùng ghi bàn, chủ thắng, hòa, khách thắng trong mùa này. | 600 |
| Video | `/video-nhan-dinh/` | Bản tin và video tổng hợp của các giải đấu, nhúng từ YouTube, xếp theo ngày đăng và theo danh sách phát. | 600 |
| BXH các giải | `/bxh-cac-giai/` | Bảng xếp hạng các giải bóng đá: số trận, thắng, hòa, thua, hiệu số, điểm và phong độ gần đây của từng đội. | 600 |
| Giải có kèo | `/giai-co-keo/` | Danh mục giải bóng đá theo quốc gia và khu vực, dẫn tới lịch, kết quả, bảng điểm và kèo của từng giải. | 600 |
| Bài phân tích | `/bai-phan-tich/` | Nơi gom mọi bài viết: soi kèo và nhận định trước trận, bài về so nguồn giá và các bài tính có số cụ thể. | 300 |
| Trang trận | `/tran-doi-chieu/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-cho-soi/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Soi kèo nhà cái là gì | `/soi-keo-nha-cai-la-gi/` |
| Vì sao các nguồn lệch nhau | `/vi-sao-cac-nguon-lech/` |
| Đọc biên nhà cái | `/doc-bien-nha-cai/` |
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
| Soi kèo | `/category/soi-keo/` | Soi kèo từng trận trước giờ bóng lăn: mức chấp, tài xỉu, 1X2 và phần giá đã đổi, viết từ số liệu, chỉ để tham khảo, 18+. |
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận dựa trên thứ hạng, phong độ, đối đầu và lịch đấu của hai đội, đặt cạnh mức kèo để đối chiếu, không phải lời khuyên đặt cược. |
| So nguồn giá | `/category/so-nguon-gia/` | Cách đọc bảng có nhiều nguồn: giá cao nhất, giá giữa, nguồn chậm, nguồn vắng mặt và trường hợp hai mức khác nhau không so được. |
| Tính cho kỹ | `/category/tinh-cho-ky/` | Các bài tính từng bước với số tự đặt: biên 1X2, chênh lệch giá trên 100 đơn vị, hoàn tiền kèo phần tư, làm tròn và kết quả dài hạn. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Soi Kèo Nhà Cái ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Soi Kèo Nhà Cái → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 754×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Soi Kèo Nhà Cái → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Soi Kèo Nhà Cái và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/skn/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `342-soikeonhacai/` vào `wp-content/themes/` rồi kích hoạt **342-Soi Kèo Nhà Cái**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Soi Kèo Nhà Cái** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `SKN_SMTP_HOST`, `SKN_SMTP_PORT`, `SKN_SMTP_SECURE`, `SKN_SMTP_USER`, `SKN_SMTP_PASS`, `SKN_SMTP_FROM`.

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
| `wp-content/cache/342-soikeonhacai/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/soikeonhacai-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/342-soikeonhacai/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/342-soikeonhacai/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/sknc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
