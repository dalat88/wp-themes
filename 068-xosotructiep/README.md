# 068-Xổ Số Trực Tiếp

Trường quay xổ số về đêm: đồng hồ đếm ngược tới kỳ quay kế tiếp, bảng số hiện từng giải, phòng trò chuyện ngay bên cạnh. Tím và vàng, luôn nền tối.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/068-xosotructiep/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class | `xtt_…` (PHP), `xtt-…` (CSS) |
| Chữ | Saira, Exo 2, tự lưu trên máy chủ |
| Nền mặc định | Luôn nền tối |
| Màu | Chính `#8b5cf6`, Nhấn `#ffc531`, Đậm `#12062a`, Chữ `#f5f0ff` |

## Giao diện

- **Trang chủ:** đồng hồ tới kỳ quay kế tiếp, ba ô trạng thái từng miền, bảng trực tiếp đặt cạnh phòng trò chuyện, dải Jackpot.
- **Trang trong:** nền tối, bảng số phát sáng, cột phụ bên phải.
- **Màu:** tím than, tím và vàng; luôn ở chế độ tối.
- **Điện thoại:** đồng hồ lên đầu, bảng trực tiếp rồi tới phòng trò chuyện.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung |
| --- | --- | --- |
| Trang chủ | `/` | Kết quả mới nhất ba miền |
| Miền Bắc, Trung, Nam | `/xo-so-mien-bac/`, `/xo-so-mien-trung/`, `/xo-so-mien-nam/` | Kết quả theo miền |
| Theo thứ | `/xo-so-mien-bac/xsmb-thu-2/`… | Kết quả theo thứ trong tuần |
| Từng tỉnh | `/xo-so-{tỉnh}/` | Ví dụ `/xo-so-vinh-long/` |
| Vietlott | `/vietlott/`, `/vietlott/mega-6-45/`, `/vietlott/power-6-55/`, `/vietlott/lotto-5-35/`, `/vietlott/max-3d/`, `/vietlott/max-3d-pro/`, `/vietlott/keno/`, `/vietlott/bingo18/` | Đủ 7 trò chơi: kỳ mới, cơ cấu giải, các kỳ trước, thống kê, dò vé |
| Thống kê | `/thong-ke/`, `/thong-ke/lo-gan-mien-bac/`… | Lô gan, tần suất, đầu đuôi, lô rơi, tổng, giải đặc biệt |
| Công cụ | `/do-ve-so/`, `/in-ve-so/`, `/quay-thu-xo-so/`, `/so-mo/` | Dò vé, in vé dò, quay thử, sổ mơ |
| Tra cứu | `/so-ket-qua/`, `/lich-mo-thuong/` | Sổ kết quả, lịch quay |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Dự đoán xổ số | `/category/du-doan-xo-so/` | Dự đoán trước giờ lên sóng của ba miền: số liệu 30 kỳ, cặp vắng lâu, bộ số tham khảo và đối chiếu ngay sau khi quay. |

## Bài dự đoán 60 ngày

Kích hoạt Xổ Số Trực Tiếp ngày nào thì có bài ngay ngày đó và lên lịch tiếp 60 ngày, mỗi ngày 3 bài:

| Giờ đăng | Bài | Số bài hẹn giờ |
| --- | --- | --- |
| 06:00 | Dự đoán miền Nam | 60 |
| 06:30 | Dự đoán miền Trung | 60 |
| 07:00 | Dự đoán miền Bắc | 60 |

- **Số liệu:** thống kê 30 kỳ gần nhất, lấy đúng lúc đăng bài rồi giữ nguyên. Sau giờ quay, bài có thêm bảng đối chiếu kết quả.
- **Không ghi sẵn:** ngày, đài và con số đều tính từ dữ liệu.
- **Chèn một khối vào bài khác:** `[xtt_du_doan phan="nhanh"]`, hoặc `ky-truoc`, `tan-suat`, `lo-gan`, `bo-so`, `ket-qua`.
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
| Logo | `assets/img/logo.webp` | 452×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Email liên hệ:** Cài đặt → Tổng quan → Email liên hệ công khai.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Xổ Số Trực Tiếp và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/lottery/` (ba miền, từng tỉnh, Vietlott).
- **Giờ quay:** miền Nam 16:15, miền Trung 17:15, miền Bắc 18:15. Trong giờ quay, bảng tự cập nhật từng giải.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất, không hiện số chưa xác nhận.
- **REST:** `/wp-json/xosotructieptructiep/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `068-xosotructiep/` vào `wp-content/themes/` rồi kích hoạt **068-Xổ Số Trực Tiếp**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Xổ Số Trực Tiếp** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, trang chủ, khối cột phụ |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `XTT_SMTP_HOST`, `XTT_SMTP_PORT`, `XTT_SMTP_SECURE`, `XTT_SMTP_USER`, `XTT_SMTP_PASS`, `XTT_SMTP_FROM`.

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
| `wp-content/cache/068-xosotructiep/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/xosotructiep-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/068-xosotructiep/data- { deny all; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/xttc/v1/`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Nét riêng của theme | `assets/css/shell.css`, `inc/modules/ui/frame.php` |
| Trang chủ | `inc/modules/views/home.php` |
| Nền CSS chung | `assets/css/app.css` |
| Khung, đầu trang dùng chung | `inc/modules/ui/kit.php` |
| Bảng kết quả | `inc/modules/ui/board.php` |
| Các màn hình | `inc/modules/views/` |
| Câu chữ, tiêu đề trang | `inc/modules/data/text.php` |
| Bài dự đoán | `inc/modules/site/predict.php` |
| Bài viết, chuyên mục | `single.php`, `archive.php` |
| SEO, sitemap | `inc/seo.php`, `inc/modules/seo/` |
| Trang, menu ban đầu | `content/` |
