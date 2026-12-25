# 290-KEONHACAI

Theme KEONHACAI đặt bảng kèo lên trước: kèo châu Á, tài xỉu, 1X2 với giá mở và giá hiện tại, kèm tỷ số, lịch, kết quả và bài kiến thức kèo. Nội dung chỉ để tham khảo, dành cho người từ 18 tuổi.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/290-keonhacai/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knc_…`, `knc-…`, `--knc-…` |
| Chữ | Inter (nội dung), Plus Jakarta Sans (tiêu đề) |
| Nền mặc định | Theo máy người xem, người xem đổi được |
| Màu | Chính `#0e9f6e`, Nổi bật `#34d399`, Nhấn `#fbbf24`, Trực tiếp `#ef4444`, Đầu trang `#0a0f1e`, Nền `#eef2f7`, Khối `#ffffff`, Chữ `#0b1220` |

## Giao diện

- **Desktop (từ 1100px):** thanh thông tin (ngày, số trận có kèo, Hỏi đáp · Chơi có trách nhiệm · Liên hệ, 18+); masthead tối với menu ngang (Kèo nhà cái · Tỷ lệ kèo · Soi kèo · Nhận định · Tỷ số · Lịch · Kết quả · BXH · Trực tiếp), tìm kiếm có gợi ý, sáng/tối, tài khoản; **thanh kèo chạy** các trận sắp đá kèm kèo châu Á và tài xỉu (dừng khi rê chuột; tắt chạy nếu người dùng chọn giảm chuyển động).
- **Trang chủ:** hero có H1 "Kèo nhà cái hôm nay" + số trận có kèo / số giải / đang đá / tổng trận; **Kèo hot hôm nay** (giải hàng đầu trước, Châu Á · Tài xỉu · 1X2 bung cạnh nhau); trận đấu hôm nay cập nhật trực tiếp; thẻ kiến thức kèo; Soi kèo, Nhận định; lưu ý 18+; nội dung trang `trang-chu` + JSON-LD FAQPage.
- **Tỷ lệ kèo:** chú thích cách đọc bảng, 9 ngày (hôm qua → +7), giá dạng số đơn cách, màu tăng/giảm; khối kiến thức kèo, nội dung trang + FAQ.
- **Mobile / tablet:** thanh tab dưới đáy (Kèo · Tỷ lệ · Tỷ số · Trực tiếp · Menu); menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | KEONHACAI tổng hợp kèo nhà cái hôm nay: kèo châu Á, tài xỉu, 1X2 kèm mũi tên biến động so với giá mở, cạnh tỷ số trực tiếp và lịch thi đấu. | 60 |
| Tỷ lệ kèo | `/ty-le-keo/` | Bảng tỷ lệ kèo từ hôm qua đến 7 ngày tới với kèo châu Á, tài xỉu, 1X2 và mũi tên so với giá mở cửa. | 120 |
| Tỷ số trực tiếp | `/ty-so-truc-tiep/` | Livescore tự làm mới mọi trận đang đá: phút thi đấu, tỷ số, tỷ số hiệp một, thẻ đỏ, kèm bảng mã trạng thái HT, FT, AET, PEN và mẹo theo dõi. | 30 |
| Xem trực tiếp | `/truc-tiep-bong-da-247/` | Lịch phát sóng các trận đang và sắp diễn ra, trình phát gọn nhẹ và phòng chat theo trận. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch thi đấu bóng đá hôm nay và những ngày tới theo giờ Việt Nam, nhóm theo giải, mỗi trận dẫn tới phong độ, đối đầu và tỷ lệ tham khảo. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Kết quả bóng đá những ngày vừa qua xếp theo giải: tỷ số cả trận, hiệp một, mã AET, PEN và tỷ lệ trước trận để đối chiếu. | 120 |
| Bảng xếp hạng | `/xep-hang-bong-da/` | Bảng xếp hạng bóng đá các giải lớn và giải theo quốc gia: điểm, hiệu số, phong độ, kèm cách đọc bảng điểm cạnh tỷ lệ kèo. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải đấu bóng đá có dữ liệu trên KEONHACAI: châu Âu, cúp châu lục, đội tuyển, châu Á và Việt Nam, mỗi giải có lịch, kết quả, bảng điểm. | 600 |
| Tin tức | `/tin-tuc/` | Bài nhận định, soi kèo, kiến thức kèo và tin bóng đá của KEONHACAI, tách bạch số liệu với quan điểm, không có kèo chắc thắng. | 300 |
| Trang trận | `/match/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Dạng địa chỉ

- **Giải đấu:** `/giai-dau/{tên-giải-tiếng-Anh}-{quốc-gia}/`, ví dụ `/giai-dau/premier-league-england/`.
- **Bảng xếp hạng một giải:** `/xep-hang-bong-da/{tên-giải}/`.
- **Trận đấu:** `/match/{đội-nhà}-vs-{đội-khách}-{id}/`; `/match/` là danh sách trận hôm nay.

Địa chỉ giữ giống plugin Sonic Football, nên link cũ đã có trên Google vẫn mở được.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo châu Á | `/keo-chau-a/` |
| Kèo tài xỉu | `/keo-tai-xiu/` |
| Kèo châu Âu | `/keo-chau-au/` |
| Cách đọc kèo bóng đá | `/cach-doc-keo-bong-da/` |
| Nhà cái uy tín | `/nha-cai-uy-tin/` |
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
| Trận đấu hôm nay | `/match/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Nhận định bóng đá | `/category/nhan-dinh-bong-da/` | Phương pháp nhận định bóng đá bằng dữ liệu: phong độ, đối đầu, xG, lực lượng, lịch thi đấu và lợi thế sân nhà, luôn tách bạch số liệu với ý kiến. |
| Soi kèo | `/category/soi-keo/` | Soi kèo như đọc dữ liệu: biến động tỷ lệ so với giá mở, xu hướng tài xỉu và cách dùng bảng kèo, trang trận đấu của KEONHACAI. |
| Kiến thức kèo | `/category/kien-thuc-keo/` | Kiến thức kèo nền tảng: quy ước kèo chấp, biên lợi nhuận trong giá, những sai lầm thường gặp và cách đặt giới hạn ngân sách giải trí. |
| Tin bóng đá | `/category/tin-bong-da/` | Câu chuyện bóng đá có giá trị lâu dài: phong cách các giải vô địch châu Âu, tâm lý trận derby, trận cúp và những yếu tố khó đo đếm trên sân. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt KEONHACAI ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **KEONHACAI → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 632×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **KEONHACAI → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của KEONHACAI và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knc/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `290-keonhacai/` vào `wp-content/themes/` rồi kích hoạt **290-KEONHACAI**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **KEONHACAI** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNC_SMTP_HOST`, `KNC_SMTP_PORT`, `KNC_SMTP_SECURE`, `KNC_SMTP_USER`, `KNC_SMTP_PASS`, `KNC_SMTP_FROM`.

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
| `wp-content/cache/290-keonhacai/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keonhacai-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/290-keonhacai/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/290-keonhacai/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kncc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Đường dẫn các trang | `inc/site.php` (mục `paths`) |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
