# 237-Tỷ Lệ Kèo Live

Kèo của các trận đang đá đặt cạnh tỷ số và tự làm mới khi đang xem. Nền tối tím, điểm nhấn bạc hà, menu nổi ở đáy màn hình.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/237-tylekeo-live/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tll_…`, `tll-…`, `--tll-…` |
| Chữ | Inter (nội dung), Space Grotesk (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#5b3df5`, Nổi bật `#a594ff`, Nhấn `#00e0b8`, Trực tiếp `#ff4d6d`, Đầu trang `#0c0a1d`, Nền `#f1f0fa`, Khối `#ffffff`, Chữ `#16132b` |

## Giao diện

- **Trang chủ:** bàn kèo đang đá, cột biến động, bảng kèo xem từng loại (châu Á, tài xỉu, 1X2) bằng nút chuyển.
- **Menu:** thanh nổi ở đáy trên mọi cỡ màn hình.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Trận đang đá nằm trên cùng, kèm phút, tỷ số và giá lúc này. | 60 |
| Tỷ số trực tiếp | `/ty-so/` | Tỷ số từng phút của các trận đang đá, những trận sắp bóng lăn và những trận vừa tan, tự làm mới khoảng 30 giây một lần. | 30 |
| Xem trực tiếp | `/xem-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn trên cùng một trang. | 60 |
| Lịch bóng đá | `/lich-bong-da/` | Các trận hôm nay và 6 ngày tới, gom theo giải, ghi giờ Việt Nam để bạn chọn trước những trận muốn theo dõi. | 120 |
| Kết quả bóng đá | `/ket-qua/` | Tỷ số các trận trong 7 ngày gần đây, xếp theo ngày và theo giải, kèm đường vào diễn biến và thống kê của từng trận. | 120 |
| Bảng kèo | `/bang-keo/` | Tỷ lệ của các trận từ hôm qua tới 7 ngày tới, mỗi lần xem một loại: chấp, tài xỉu, 1X2 hoặc hiệp 1. | 120 |
| Kèo trực tiếp | `/keo-truc-tiep/` | Giá chấp, tài xỉu và 1X2 của các trận đang đá, đặt ngay cạnh phút và tỷ số để bạn thấy trận đổi thì giá đổi theo. | 20 |
| So giá | `/so-gia/` | Một trận, tối đa bốn nguồn giá đặt cạnh nhau, ghi tên theo dữ liệu, đánh dấu giá cao nhất từng cửa và tính biên của mỗi nguồn. | 120 |
| Biến động | `/bien-dong/` | Những trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở bảng tới bây giờ, kèm cách đọc mũi tên và những lý do thường gặp. | 120 |
| Kèo phụ | `/keo-phu/` | Các tỷ lệ bên lề của trận đấu: hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách hiểu từng loại. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Danh sách ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và trung bình bao nhiêu phút có một bàn. | 600 |
| Xu hướng giải đấu | `/xu-huong-giai-dau/` | Số liệu mùa này của từng giải từ các trận đã xong: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội cùng ghi, chủ nhà thắng, hòa, khách thắng. | 600 |
| Video bóng đá | `/video/` | Bản tin, tóm tắt các giải và danh sách phát về bóng đá, nhúng từ YouTube để bạn xem lại sau trận. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Thứ hạng, điểm, hiệu số và phong độ của các đội ở từng giải, kèm cách hiểu khi hai đội bằng điểm nhau. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải đấu xếp theo quốc gia và khu vực, từ đây bạn mở lịch, kết quả, bảng xếp hạng riêng của từng giải. | 600 |
| Bài viết | `/bai-viet/` | Tất cả bài trên trang: soi kèo trước trận, giải thích giá trong trận, cách đọc con số và phần an toàn khi theo dõi. | 300 |
| Trang trận | `/live-match/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-bong-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc kèo trong trận | `/doc-keo-trong-tran/` |
| Thuật ngữ kèo | `/thuat-ngu-keo/` |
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
| Soi kèo | `/category/soi-keo/` | Bài xem trước từng trận: phong độ, đối đầu, lực lượng, thứ hạng và tỷ lệ tại lúc viết. |
| Trong trận | `/category/trong-tran/` | Chuyện xảy ra với bảng giá khi bóng đang lăn: bàn thắng sớm, thẻ đỏ, mười phút cuối, kèo tạm khóa và độ trễ giữa hình với con số. |
| Giải thích | `/category/giai-thich/` | Cách tính từng loại giá bằng ví dụ ngắn bạn có thể làm lại: đổi ra phần trăm, kèo 0, mốc phần tư, nửa thắng và nửa thua. |
| An toàn | `/category/an-toan/` | Giữ bình tĩnh khi bảng số chạy, đặt giới hạn cho tối xem bóng, nhận ra lời hứa bao thắng và biết tìm ai khi cần giúp. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo Live ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo Live → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 666×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo Live → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo Live và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tll/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `237-tylekeo-live/` vào `wp-content/themes/` rồi kích hoạt **237-Tỷ Lệ Kèo Live**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo Live** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLL_SMTP_HOST`, `TLL_SMTP_PORT`, `TLL_SMTP_SECURE`, `TLL_SMTP_USER`, `TLL_SMTP_PASS`, `TLL_SMTP_FROM`.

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
| `wp-content/cache/237-tylekeo-live/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeo-live-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/237-tylekeo-live/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/237-tylekeo-live/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tllc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
