# 163-Xổ Số Pro

Theme xổ số chuyên về tra cứu: kết quả ba miền và Vietlott, sổ kết quả, thống kê, thống kê cầu, quay thử, sổ mơ, in vé dò. Nền trắng, đỏ và vàng, ba cột dày thông tin. Giao diện và mã riêng, không dùng chung với theme Xổ Số.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/163-xoso-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class | `generate_xoso_…` (PHP), `xp-…`, `xoso-…` (CSS) |
| Chữ | Arial, không tải font ngoài |
| Nền | Nền sáng |
| Màu | Chính `#c8161d`, Nhấn `#f5b51b`, Đầu trang `#7a0c10`, Chữ `#252525` |

## Giao diện

- **Đầu trang:** logo, menu chính có mục con theo thứ, hàng liên kết nhanh bên dưới.
- **Trang chủ:** ba thẻ Miền Bắc, Miền Nam, Miền Trung; tự mở đúng miền đang quay.
- **Cột trái:** kết quả mới nhất, dự đoán, quay thử. **Cột phải:** lịch chọn ngày và sổ mơ.
- **Nút In vé dò:** in ngay bảng đang xem.
- **Điện thoại:** tên giải rút gọn (ĐB, G1…G8), menu dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung |
| --- | --- | --- |
| Trang chủ | `/` | Kết quả ba miền hôm nay |
| Miền | `/xsmb/`, `/xsmn/`, `/xsmt/` | Kết quả theo miền |
| Từng đài | `/xs-{đài}/` | Kết quả theo tỉnh |
| Theo ngày | `/kqxs-{dd-mm-yyyy}/`, `/xsmb-{dd-mm-yyyy}/` | Kết quả một ngày |
| Theo thứ | `/xsmb-thu2/`… | Kết quả theo thứ |
| Vietlott | `/vietlott/` | Mega 6/45, Power 6/55 |
| Sổ kết quả | `/so-ket-qua/` | Bảng 15, 30, 45, 60 kỳ |
| Thống kê | `/thong-ke/`, `/thong-ke/cau/` | Lô gan, tần suất, cầu |
| Tiện ích | `/quay-thu/`, `/so-mo/`, `/tien-ich-xo-so/` | Quay thử, sổ mơ, dò vé |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Dự đoán | `/tin-tuc/chuyen-muc/du-doan/` | Dự đoán xổ số hôm nay từ dữ liệu KQXS, tổng hợp nhận định XSMB, XSMT, XSMN, cầu loto và bộ số tham khảo trước giờ mở thưởng. |
| Dự đoán XSMB | `/tin-tuc/chuyen-muc/du-doan-xsmb/` | Dự đoán XSMB hôm nay với phân tích cầu loto, bạch thủ, giải đặc biệt và bộ số miền Bắc tham khảo dựa trên dữ liệu kết quả các kỳ gần nhất. |
| Dự đoán XSMT | `/tin-tuc/chuyen-muc/du-doan-xsmt/` | Dự đoán XSMT hôm nay theo từng tỉnh mở thưởng, phân tích cầu loto, lô gan và bộ số miền Trung tham khảo từ dữ liệu kết quả gần nhất. |
| Dự đoán XSMN | `/tin-tuc/chuyen-muc/du-doan-xsmn/` | Dự đoán XSMN hôm nay theo từng tỉnh mở thưởng, phân tích cầu loto, lô gan và bộ số miền Nam tham khảo từ dữ liệu kết quả gần nhất. |
| Sổ mơ | `/tin-tuc/chuyen-muc/so-mo/` | Sổ Mơ là nơi bạn có thể tìm kiếm thông tin ý nghĩa từ những giấc mơ hàng ngày và lựa chọn con số chính xác của mình. |
| Tin tức | `/tin-tuc/chuyen-muc/tin-xo-so/` | Tin xổ số mới nhất cập nhật lịch mở thưởng, thay đổi cơ cấu giải, thông báo trả thưởng, câu chuyện trúng số và thông tin KQXS đáng chú ý. |

Theme có sẵn 6 bài nền trong `content/posts/`.

## Bài dự đoán 60 ngày

Kích hoạt Xổ Số Pro ngày nào thì có bài ngay ngày đó và lên lịch tiếp 60 ngày, mỗi ngày 3 bài:

| Giờ đăng | Bài | Số bài hẹn giờ |
| --- | --- | --- |
| 16:00 | Dự đoán XSMN | 60 |
| 17:00 | Dự đoán XSMT | 60 |
| 18:00 | Dự đoán XSMB | 60 |

- **Kỳ của bài:** mỗi bài viết cho kỳ quay ngày hôm sau, chỉ dùng số liệu các kỳ trước đó.
- **Bài trùng:** bạn đã tự viết bài cùng miền, cùng ngày thì theme không tạo thêm.
- **Ảnh:** vẽ khi bài đến lượt đăng.
- **Bài bạn đã sửa tay:** không bị ghi đè. Bài quá giờ quay thì không đăng.
- **Xem bài hẹn giờ:** Bài viết → Đã lên lịch.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Giới thiệu | `/gioi-thieu/` |
| Liên hệ | `/lien-he/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 516×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon, màu:** **Xổ Số Pro → Giao diện**; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Email liên hệ:** Cài đặt → Tổng quan → Email liên hệ công khai.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Xổ Số Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/lottery/` (ba miền, từng tỉnh, Vietlott).
- **Giờ quay:** miền Nam 16:15, miền Trung 17:15, miền Bắc 18:10. Trong giờ quay, bảng cập nhật 3 giây một lần; ngoài giờ thì dừng.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất, không hiện số chưa xác nhận.
- **REST:** `/wp-json/xoso/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `163-xoso-pro/` vào `wp-content/themes/` rồi kích hoạt **Xổ Số Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Xổ Số Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Logo, favicon, bộ màu |
| Khối Xem thêm | Liên kết dưới bảng kết quả từng miền |
| SEO | Tiêu đề, mô tả, trạng thái index của từng trang |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `XP_SMTP_HOST`, `XP_SMTP_PORT`, `XP_SMTP_SECURE`, `XP_SMTP_USER`, `XP_SMTP_PASS`, `XP_SMTP_FROM`.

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
| `wp-content/cache/163-xoso-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/xoso-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/163-xoso-pro/data- { deny all; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/xpc/v1/`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Đầu trang | `inc/modules/xoso-header.php`, `assets/css/xoso-header.css` |
| Bố cục, cột bên | `inc/modules/xoso-layout.php`, `assets/css/xoso-layout.css` |
| Trang chủ | `templates/home.php` |
| Trang miền, đài | `templates/xoso-region.php`, `inc/modules/xoso-region.php` |
| Thống kê, cầu | `inc/modules/xoso-stats.php`, `inc/modules/xoso-cau.php` |
| Bài dự đoán | `inc/modules/xoso-prediction.php` |
| Bài viết, chuyên mục | `archive.php`, `assets/css/xoso-archive.css` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
