# 012-Kèo Nhà Cái TV

Lịch phát sóng bóng đá và nhiều môn, phòng chat cho thành viên và kèo ngay trên thẻ trận. Sọc sân cỏ xanh, điểm nhấn vàng chanh.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/012-keonhacai-tv/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knt_…`, `knt-…`, `--knt-…` |
| Chữ | Source Sans 3 (nội dung), Montserrat (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#15803d`, Nổi bật `#d4f24a`, Nhấn `#e4572e`, Trực tiếp `#e11d2e`, Đầu trang `#0c4a27`, Nền `#eff5ec`, Khối `#ffffff`, Chữ `#14231a` |

## Giao diện

- **Trang chủ:** màn hình lớn cho trận đang phát (ưu tiên bóng đá), chương trình trong ngày bên cạnh, dưới là thẻ trận theo giải.
- **Thẻ trận:** logo hai đội hai bên giờ bóng lăn, ba loại kèo ở đáy thẻ.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Lịch phát bóng đá và nhiều môn, thẻ trận có sẵn kèo nhà cái, phòng chat cho thành viên. | 60 |
| Tỉ số trực tiếp | `/ti-so-truc-tiep/` | Các trận đang đá, sắp đá và vừa kết thúc, có số phút và tỉ số, tự làm mới khoảng 30 giây một lần theo giờ Việt Nam. | 30 |
| Phòng trực tiếp | `/phong-truc-tiep/` | Khung phát, danh sách bình luận viên, phòng chat và lịch phát nhiều môn trên một trang. | 60 |
| Lịch các trận | `/lich-phat-song/` | Lịch bóng đá hôm nay và 6 ngày tới, xếp theo giải, giờ Việt Nam. | 120 |
| Kết quả trận | `/ket-qua-tran/` | Tỉ số các trận đã xong trong 7 ngày gần nhất, xếp theo ngày và giải đấu, bấm vào để xem bàn thắng, thẻ và thống kê. | 120 |
| Kèo các trận | `/keo-cac-tran/` | Bảng kèo chấp, tài xỉu, 1X2 và hiệp 1 từ hôm qua đến 7 ngày tới, mũi tên xanh đỏ cho biết giá tăng hay giảm. | 120 |
| Kèo khi đang đá | `/keo-khi-dang-da/` | Kèo của những trận đang diễn ra, đặt cạnh tỉ số và số phút: kèo chấp, tài xỉu, 1X2 đổi theo từng pha bóng. | 20 |
| Bảng so kèo | `/bang-so-keo/` | Một trận, tối đa bốn nguồn giá có ghi tên đặt cạnh nhau, giá cao nhất được đánh dấu và phần biên của từng nguồn được tính sẵn. | 120 |
| Kèo đổi giá | `/keo-doi-gia/` | Những trận có giá hoặc mức chấp thay đổi nhiều nhất từ lúc mở cửa đến bây giờ, kèm cách đọc để không vội kết luận. | 120 |
| Kèo phụ | `/keo-phu/` | Các kèo ngoài ba cột chính: hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm cách hiểu ngắn gọn từng loại. | 120 |
| Chân sút | `/chan-sut/` | Bảng người ghi bàn của các giải được ghim: số bàn, kiến tạo, số trận và số phút cho mỗi bàn, cùng cách so sánh cho công bằng. | 600 |
| Báo cáo giải đấu | `/bao-cao-giai-dau/` | Mỗi giải một dòng số của mùa này: bàn mỗi trận, tỉ lệ trên 2.5 bàn, hai đội ghi bàn, chủ thắng, hòa và khách thắng. | 600 |
| Xem lại | `/xem-lai/` | Video bóng đá: bản tin, tóm tắt các giải và danh sách phát, nhúng từ YouTube. | 600 |
| Bảng điểm | `/bang-diem/` | Bảng xếp hạng các giải: trận, thắng, hòa, thua, hiệu số và điểm, kèm cách đọc khi các đội chưa đá cùng số trận. | 600 |
| Giải bóng đá | `/giai-bong-da/` | Danh sách giải theo quốc gia và châu lục. | 600 |
| Góc bình luận | `/goc-binh-luan/` | Tất cả bài viết: đọc trước giờ bóng lăn, học kèo qua ví dụ, chuyện phòng chat và bài soi kèo dựa trên dữ liệu trận. | 300 |
| Trang trận | `/tran-tv/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-phat-song/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Xem trận và đọc kèo | `/xem-tran-va-doc-keo/` |
| Kèo chấp dễ hiểu | `/keo-chap-de-hieu/` |
| Kèo tài xỉu dễ hiểu | `/keo-tai-xiu-de-hieu/` |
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
| Soi kèo | `/category/soi-keo/` | Bài trước trận dựng từ dữ liệu: phong độ, đối đầu, thứ hạng và kèo lúc viết bài. |
| Trước giờ bóng lăn | `/category/truoc-gio-bong-lan/` | Những việc nên xem khi sắp tới giờ: tờ đội hình, thời tiết, mặt sân, giờ Việt Nam và cách nghe bình luận viên mà vẫn giữ ý kiến riêng. |
| Học kèo | `/category/hoc-keo/` | Mỗi bài một loại kèo, kể qua trận ví dụ và tính từng bước: kèo chấp, tài xỉu, hai đội ghi bàn, chẵn lẻ. |
| Chuyện phòng chat | `/category/chuyen-phong-chat/` | Cách giữ phòng chat dễ chịu cho người xem bóng cùng nhau, và cách nhận ra tài khoản vào phòng để bán kèo hoặc xin thông tin của bạn. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Kèo Nhà Cái TV ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Kèo Nhà Cái TV → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 644×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Kèo Nhà Cái TV → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Kèo Nhà Cái TV và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knt/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `012-keonhacai-tv/` vào `wp-content/themes/` rồi kích hoạt **012-Kèo Nhà Cái TV**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Kèo Nhà Cái TV** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNT_SMTP_HOST`, `KNT_SMTP_PORT`, `KNT_SMTP_SECURE`, `KNT_SMTP_USER`, `KNT_SMTP_PASS`, `KNT_SMTP_FROM`.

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
| `wp-content/cache/012-keonhacai-tv/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keonhacai-tv-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/012-keonhacai-tv/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/012-keonhacai-tv/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kntc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
