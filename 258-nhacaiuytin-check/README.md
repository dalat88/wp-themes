# 258-Nhà Cái Uy Tín Check

Công cụ tự kiểm tra: mười câu hỏi Có / Không và máy tính biên giá. Câu trả lời chỉ nằm trên máy người xem, không gửi về máy chủ.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/258-nhacaiuytin-check/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ncc_…`, `ncc-…`, `--ncc-…` |
| Chữ | Manrope (nội dung), Bricolage Grotesque (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#0b7285`, Nổi bật `#7ee0d0`, Nhấn `#f08c00`, Trực tiếp `#d6336c`, Đầu trang `#083d47`, Nền `#eef7f7`, Khối `#ffffff`, Chữ `#10282c` |

## Giao diện

- **Trang chủ:** mười câu hỏi Có / Không / Chưa rõ và máy tính biên (`assets/js/check.js`); mọi câu trả lời chỉ nằm trên máy người xem.
- **Bảng giá:** có cột "Biên thấp": nguồn có biên 1X2 thấp nhất của trận.
- **Sửa mười câu hỏi:** hằng `NCC_QUESTIONS` trong `inc/modules/board.php`, rồi sửa trang "Mười câu kiểm tra" cho khớp.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng kiểm mười câu và máy tính biên giá để bạn tự kiểm tra một nhà cái. | 60 |
| Tỷ số | `/ty-so/` | Các trận đang đá, sắp bóng lăn và vừa kết thúc trên một màn hình, giờ Việt Nam. | 30 |
| Xem bóng đá | `/xem-bong-da/` | Trình phát, bình luận viên, phòng chat và lịch phát của nhiều môn. | 60 |
| Lịch đấu | `/lich-dau/` | Lịch đấu hôm nay và sáu ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả trận đấu | `/ket-qua-tran-dau/` | Tỷ số cuối trận của bảy ngày gần nhất, gom theo giải. | 120 |
| Bảng giá hôm nay | `/bang-gia-hom-nay/` | Giá chấp châu Á, tài xỉu, 1X2 và hiệp một của các trận từ hôm qua đến bảy ngày tới. | 120 |
| Giá trong trận | `/gia-trong-tran/` | Giá chấp, tài xỉu và 1X2 của các trận đang đá, đặt cạnh tỷ số và số phút. | 20 |
| Bốn nguồn giá | `/bon-nguon-gia/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, giá cao nhất được đánh dấu, biên của từng nguồn được tính sẵn. | 120 |
| Giá biến động | `/gia-bien-dong/` | Những trận có giá hoặc mức chấp thay đổi nhiều nhất từ lúc mở đến hiện tại. | 120 |
| Giá hiệp 1 | `/gia-hiep-1/` | Giá hiệp 1 và các loại giá phụ: hai đội ghi bàn, chẵn lẻ, tỷ số chính xác. | 120 |
| Cầu thủ ghi bàn | `/cau-thu-ghi-ban/` | Danh sách cầu thủ ghi bàn nhiều nhất ở các giải chính: bàn thắng, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Thống kê mùa giải | `/thong-ke-mua-giai/` | Mỗi giải một dòng: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội cùng ghi bàn, chủ nhà thắng, hòa, khách thắng. | 600 |
| Video | `/video/` | Video bóng đá gom theo loại: bản tin, điểm lại các giải và danh sách phát. | 600 |
| Xếp hạng giải đấu | `/xep-hang-giai-dau/` | Bảng điểm các giải: số trận, thắng, hòa, thua, hiệu số và điểm. | 600 |
| Danh sách giải | `/danh-sach-giai/` | Các giải bóng đá xếp theo quốc gia và khu vực, mỗi giải có trang riêng. | 600 |
| Học cách kiểm tra | `/hoc-cach-kiem-tra/` | Toàn bộ bài viết của trang, chia thành cách kiểm tra, tính biên, an toàn tài khoản và nhận định trận đấu. | 300 |
| Trang trận | `/kiem-tra-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Mười câu kiểm tra | `/muoi-cau-kiem-tra/` |
| Cách tính biên | `/cach-tinh-bien/` |
| Dấu hiệu giả mạo | `/dau-hieu-gia-mao/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định các trận sắp đá dựng từ số liệu: phong độ, đối đầu, bảng điểm và giá. |
| Cách kiểm tra | `/category/cach-kiem-tra/` | Từng bước tự kiểm tra một trang: tra giấy phép ở nơi cấp, đọc tên miền, đọc quy định rút tiền, thử bộ phận hỗ trợ bằng câu hỏi viết. |
| Tính biên | `/category/tinh-bien/` | Phép tính biên có ví dụ và đáp án: bộ ba giá 1X2, cặp giá tài xỉu, so giải lớn với giải nhỏ. |
| An toàn tài khoản | `/category/an-toan-tai-khoan/` | Việc cần làm để giữ tài khoản: mật khẩu riêng, xác thực hai bước, không đưa mã OTP và cách yêu cầu một trang xóa dữ liệu cá nhân. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Nhà Cái Uy Tín Check ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Nhà Cái Uy Tín Check → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 616×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Nhà Cái Uy Tín Check → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Nhà Cái Uy Tín Check và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ncc/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `258-nhacaiuytin-check/` vào `wp-content/themes/` rồi kích hoạt **258-Nhà Cái Uy Tín Check**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Nhà Cái Uy Tín Check** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NCC_SMTP_HOST`, `NCC_SMTP_PORT`, `NCC_SMTP_SECURE`, `NCC_SMTP_USER`, `NCC_SMTP_PASS`, `NCC_SMTP_FROM`.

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
| `wp-content/cache/258-nhacaiuytin-check/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nhacaiuytin-check-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/258-nhacaiuytin-check/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/258-nhacaiuytin-check/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/nccc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Máy tính biên giá | `assets/js/check.js` |
| Mười câu hỏi | `inc/modules/board.php` (hằng `NCC_QUESTIONS`) |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
