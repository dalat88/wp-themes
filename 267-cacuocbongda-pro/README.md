# 267-Cá Cược Bóng Đá Pro

Đọc tỷ lệ bằng phép tính: đổi giá ra xác suất và tách phần nhà cái giữ lại. Mẫu thứ hai cho từ khoá cá cược bóng đá. Không nhận cược. Xanh cổ vịt.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/267-cacuocbongda-pro/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ccp_…`, `ccp-…`, `--ccp-…` |
| Chữ | Source Sans 3 (nội dung), Saira (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#155e75`, Nổi bật `#5eead4`, Nhấn `#b45309`, Trực tiếp `#dc2626`, Đầu trang `#0b1f27`, Nền `#eef4f5`, Khối `#ffffff`, Chữ `#102027` |

## Giao diện

- **Trang chủ:** Bảng phấn có ba ô giá tự tính, bảng đọc giá thành xác suất, danh sách trận biên lời mỏng nhất và trận hai đội ngang nhau nhất.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Cá cược bóng đá dưới góc nhìn phép tính: giá đổi ra phần trăm, phần biên của nhà cái và tỷ số thật để đối chiếu. | 60 |
| Tỷ số đối chiếu | `/ty-so-doi-chieu/` | Tỷ số đang chạy của các trận, để đặt cạnh con số trước giờ đá. | 30 |
| Trực tiếp | `/truc-tiep-bong-da/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch đấu | `/lich-dau-sap-toi/` | Các trận hôm nay và sáu ngày tới theo giải, giờ Việt Nam. | 120 |
| Kết quả đối chiếu | `/ket-qua-doi-chieu/` | Tỷ số bảy ngày qua kèm hiệp 1, cùng cách dùng kết quả để kiểm tra một con số phần trăm. | 120 |
| Tỷ lệ theo ngày | `/xac-suat-va-ty-le/` | Kèo chấp, tài xỉu, 1X2, hiệp 1 từ hôm qua tới bảy ngày tới, kèm cách đổi từng giá ra phần trăm. | 120 |
| Tỷ lệ trong lúc đá | `/ty-le-trong-luc-da/` | Giá của các trận đang diễn ra cạnh tỷ số và phút, cùng cách hiểu vì sao phần trăm đổi theo thời gian. | 20 |
| Biên lời từng nguồn | `/bien-loi-tung-nguon/` | Giá của một trận ở tối đa bốn nguồn có ghi tên, biên của mỗi nguồn và ô giá cao nhất. | 120 |
| Dòng chảy tỷ lệ | `/dong-chay-ty-le/` | Những trận có giá hoặc mức kèo đi xa nhất kể từ lúc mở, đọc theo điểm phần trăm. | 120 |
| Các cửa khác | `/cac-cua-khac/` | Hiệp 1, hai đội ghi bàn, chẵn lẻ, tỷ số chính xác và biên của từng loại. | 120 |
| Chân sút | `/chan-sut/` | Danh sách ghi bàn của các giải được ghim, kèm số phút cho mỗi bàn và cách đổi sang bàn mỗi 90 phút. | 600 |
| Tần suất giải đấu | `/tan-suat-giai-dau/` | Bàn mỗi trận, trên 2.5 bàn, hai đội ghi bàn, thắng nhà, hòa, thắng khách của từng giải trong mùa này. | 600 |
| Video | `/video-phan-tich/` | Video bản tin, tóm tắt và danh sách phát về bóng đá, nhúng từ YouTube. | 600 |
| Bảng điểm | `/bang-diem/` | Bảng điểm các giải và cách đổi điểm số thành điểm mỗi trận để so hai đội đá lệch số trận. | 600 |
| Kho giải đấu | `/kho-giai-dau/` | Các giải xếp theo quốc gia và khu vực, mỗi giải có lịch, kết quả, bảng điểm riêng. | 600 |
| Phòng phân tích | `/phong-phan-tich/` | Tất cả bài viết: nhận định, soi kèo, bài giải toán và bài về tâm lý khi đọc tỷ lệ. | 300 |
| Trang trận | `/phan-tich-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-dau-sap-toi/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đổi tỷ lệ ra xác suất | `/doi-ty-le-ra-xac-suat/` |
| Biên lời nhà cái là gì | `/bien-loi-nha-cai-la-gi/` |
| Kỳ vọng âm và dài hạn | `/ky-vong-am-va-dai-han/` |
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
| Nhận định | `/category/nhan-dinh/` | Mỗi trận được đặt lên bảng bằng số liệu: phong độ, đối đầu, thứ hạng, bàn thắng. |
| Soi kèo | `/category/soi-keo/` | Bài đọc tỷ lệ của từng trận: mức chấp, tài xỉu, 1X2 và phần trăm ẩn sau giá. |
| Phép tính | `/category/phep-tinh/` | Những bài toán ngắn đứng sau tỷ lệ bóng đá: đổi kiểu giá, bỏ biên, tính mức mất trung bình. |
| Tâm lý và số đông | `/category/tam-ly-va-so-dong/` | Vì sao trí nhớ, cảm giác và đám đông làm ta tính sai xác suất, và cách dùng giấy bút để nhìn lại cho đúng. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Cá Cược Bóng Đá Pro ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Cá Cược Bóng Đá Pro → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 652×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Cá Cược Bóng Đá Pro → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Cá Cược Bóng Đá Pro và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ccp/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `267-cacuocbongda-pro/` vào `wp-content/themes/` rồi kích hoạt **267-Cá Cược Bóng Đá Pro**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Cá Cược Bóng Đá Pro** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `CCP_SMTP_HOST`, `CCP_SMTP_PORT`, `CCP_SMTP_SECURE`, `CCP_SMTP_USER`, `CCP_SMTP_PASS`, `CCP_SMTP_FROM`.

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
| `wp-content/cache/267-cacuocbongda-pro/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/cacuocbongda-pro-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/267-cacuocbongda-pro/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/267-cacuocbongda-pro/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ccpc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Bảng phấn tính biên lời | `inc/modules/board.php` (hàm `ccp_chalkboard`), `assets/js/margin.js` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
