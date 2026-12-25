# 145-Tỷ Lệ Kèo Số

Tỷ lệ kèo đổi ra phần trăm và vẽ thành thanh, để người chưa quen đọc kèo cũng hiểu. Nền trắng, tím hồng, chữ Manrope.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/145-tylekeo-so/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tls_…`, `tls-…`, `--tls-…` |
| Chữ | Manrope |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#a21caf`, Nổi bật `#f0abfc`, Nhấn `#f59e0b`, Trực tiếp `#e11d48`, Đầu trang `#3b0764`, Nền `#faf7fb`, Khối `#ffffff`, Chữ `#211526` |

## Giao diện

- **Trang chủ:** một trận thật được tính từng bước từ giá ra phần trăm, rồi các trận 48 giờ tới dạng thanh.
- **Thanh:** phần trăm đã bỏ biên; mũi tên là số điểm phần trăm tăng hoặc giảm so với lúc mở.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Tỷ lệ kèo của các trận hôm nay được đổi ra phần trăm và vẽ thành thanh: cửa thắng, hòa, thua và tài xỉu, kèm lịch và tỷ số theo giờ Việt Nam. | 60 |
| Tỷ số các trận | `/ty-so-cac-tran/` | Tỷ số các trận đang đá, sắp đá và vừa kết thúc, làm mới khoảng 30 giây một lần, kèm cách hiểu phút thi đấu và các ký hiệu trên dòng trận. | 30 |
| Xem trận | `/xem-tran/` | Trình phát, danh sách bình luận viên, phòng chat và lịch phát sóng nhiều môn. | 60 |
| Lịch các trận | `/lich-cac-tran/` | Lịch bóng đá hôm nay và 6 ngày tới, xếp theo giải, đã đổi sang giờ Việt Nam, kèm cách tự tính múi giờ và lưu ý với trận đá sau nửa đêm. | 120 |
| Kết quả các trận | `/ket-qua-cac-tran/` | Kết quả bóng đá 7 ngày gần nhất với tỷ số cả trận và hiệp một, kèm cách dùng một loạt kết quả để đếm thay vì chỉ nhớ trận gây ấn tượng. | 120 |
| Tỷ lệ phần trăm | `/ty-le-phan-tram/` | Tỷ lệ kèo từ hôm qua đến 7 ngày tới, đổi ra phần trăm đã bỏ biên: 1X2, tài xỉu, chấp châu Á và hiệp một, kèm ý nghĩa mũi tên xanh đỏ. | 120 |
| Tỷ lệ từng phút | `/ty-le-tung-phut/` | Tỷ lệ của các trận đang đá đặt cạnh tỷ số và phút: chấp, tài xỉu, 1X2, kèm ví dụ một bàn thắng và đồng hồ làm phần trăm đổi thế nào. | 20 |
| Đối chiếu nguồn | `/doi-chieu-nguon/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, tên nguồn ghi theo nguồn dữ liệu, đánh dấu giá cao nhất và biên của từng nguồn, kèm ví dụ tính từng bước. | 120 |
| Xác suất thay đổi | `/xac-suat-thay-doi/` | Các trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở đến hiện tại, kèm cách đổi sang điểm phần trăm và lý do giá giảm không phải là mách nước. | 120 |
| Tỷ lệ hiệp đầu | `/ty-le-hiep-dau/` | Các thị trường phụ gồm hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, mỗi loại được giải thích bằng một phép đếm ngắn và ví dụ giá. | 120 |
| Bảng ghi bàn | `/bang-ghi-ban/` | Danh sách ghi bàn của các giải được ghim: bàn thắng, kiến tạo, số trận, số phút mỗi bàn, và cách so hai cầu thủ có thời gian thi đấu khác nhau. | 600 |
| Giải đấu qua số | `/giai-dau-qua-so/` | Số liệu từng giải mùa này từ các trận đã đá: bàn mỗi trận, tỷ lệ trên 2,5 bàn, hai đội ghi bàn, đội nhà thắng, hòa và đội khách thắng. | 600 |
| Video tổng hợp | `/video-tong-hop/` | Video bóng đá nhúng từ YouTube: bản tin, tóm tắt theo giải và danh sách phát, kèm gợi ý xem tóm tắt sao cho không hiểu lệch về trận đấu. | 600 |
| Thứ hạng | `/thu-hang/` | Bảng xếp hạng các giải với số trận, thắng, hòa, thua, bàn thắng, bàn thua, hiệu số và điểm, kèm cách tính điểm mỗi trận khi số trận lệch nhau. | 600 |
| Giải và quốc gia | `/giai-va-quoc-gia/` | Danh sách giải bóng đá xếp theo quốc gia, mở vào từng giải để xem lịch, kết quả và thứ hạng, kèm cách phân biệt các giải trùng tên. | 600 |
| Đọc số | `/doc-so/` | Các bài viết ngắn về phần trăm, xác suất, số liệu mùa giải và những hiểu lầm hay gặp khi đọc tỷ lệ kèo, mỗi bài đi từ một câu hỏi đến phép tính. | 300 |
| Trang trận | `/so-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-cac-tran/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Tỷ lệ kèo thành phần trăm | `/ty-le-thanh-phan-tram/` |
| Xác suất và kỳ vọng | `/xac-suat-va-ky-vong/` |
| Mẫu nhỏ, mẫu lớn | `/mau-nho-mau-lon/` |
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
| Soi kèo | `/category/soi-keo/` | Bài trước trận đặt phong độ, đối đầu, thứ hạng và tỷ lệ phần trăm của hai đội cạnh nhau. |
| Phần trăm | `/category/phan-tram/` | Đổi giá kèo ra phần trăm, hiểu phần biên, hiểu 60% nghĩa là gì. |
| Mùa giải qua số | `/category/mua-giai-qua-so/` | Đọc bàn mỗi trận, lợi thế sân nhà và các con số đầu mùa bằng phép đếm đơn giản, để không bị một vài trận lạ dắt đi. |
| Hiểu lầm thường gặp | `/category/hieu-lam-thuong-gap/` | Những suy luận nghe hợp lý khi xem tỷ lệ kèo nhưng đếm lại thì sai: đến lượt thắng, giá giảm là mách nước, dãy thắng dài là tài năng. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo Số ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo Số → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 628×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo Số → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo Số và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tls/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `145-tylekeo-so/` vào `wp-content/themes/` rồi kích hoạt **145-Tỷ Lệ Kèo Số**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo Số** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLS_SMTP_HOST`, `TLS_SMTP_PORT`, `TLS_SMTP_SECURE`, `TLS_SMTP_USER`, `TLS_SMTP_PASS`, `TLS_SMTP_FROM`.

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
| `wp-content/cache/145-tylekeo-so/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeo-so-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/145-tylekeo-so/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/145-tylekeo-so/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tlsc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
