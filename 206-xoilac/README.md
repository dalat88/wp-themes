# 206-XOILAC

Trang xem bóng đá trực tiếp: sân khấu lớn cho trận đang phát, danh sách kênh lên sóng, lịch phát theo môn. Nền tối, xanh sân cỏ.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/206-xoilac/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `xlc_…`, `xlc-…`, `--xlc-…` |
| Chữ | Inter (nội dung), Exo 2 (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#0f7a34`, Nổi bật `#35e06a`, Nhấn `#ffc533`, Trực tiếp `#ff3b3b`, Đầu trang `#07130c`, Nền `#eef4ef`, Khối `#ffffff`, Chữ `#0f1a13` |

## Giao diện

- **Trang chủ:** Trận đang phát nằm ở khung lớn đầu trang, bên phải là các kênh đang lên sóng, dưới là lịch phát chia tab theo môn.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | XOILAC gom lịch phát trong ngày, phòng xem có bình luận viên, phòng chat, tỷ số và tỷ lệ tham khảo của từng trận vào một trang. | 60 |
| Tỷ số trực tuyến | `/ty-so-truc-tuyen/` | Trận đang đá, trận sắp bóng lăn và trận vừa kết thúc trên cùng một màn hình, tự làm mới khoảng 30 giây một lần. | 30 |
| Xem trực tiếp | `/xem-bong-da-truc-tiep/` | Phòng xem bóng đá trực tiếp có nhiều bình luận viên, khung chat bên cạnh và lịch phát của nhiều môn ngay bên dưới. | 60 |
| Lịch trực tiếp | `/lich-truc-tiep/` | Giờ bóng lăn hôm nay và sáu ngày tới, xếp theo giải, tính sẵn theo giờ Việt Nam. | 120 |
| Kết quả vừa xong | `/ket-qua-vua-xong/` | Tỷ số chung cuộc và tỷ số hiệp 1 của các trận trong 7 ngày gần nhất, trận nào xong là có. | 120 |
| Tỷ lệ trận đấu | `/ty-le-tran-dau/` | Bảng tỷ lệ từ hôm qua đến 7 ngày tới gồm mức chấp, tài xỉu, 1X2 và hiệp 1, chỉ để tham khảo cho người từ 18 tuổi. | 120 |
| Tỷ lệ khi đá | `/ty-le-khi-da/` | Giá của những trận đang đá đặt ngay cạnh phút và tỷ số: mức chấp, tài xỉu, 1X2, chỉ để tham khảo. | 20 |
| So giá | `/so-gia/` | Một trận, tối đa bốn nguồn giá xếp cạnh nhau, ghi tên theo dữ liệu, ô cao nhất được tô nền và biên được tính sẵn. | 120 |
| Giá lên xuống | `/gia-len-xuong/` | Những trận có giá hoặc mức kèo đổi nhiều nhất từ lúc mở tới giờ, chia hai cột giảm và tăng. | 120 |
| Kèo phụ trận đấu | `/keo-phu-tran-dau/` | Các mục bên lề của một trận: hiệp 1, hai đội cùng ghi bàn, chẵn lẻ, tỷ số chính xác, kèm cách tính từng mục. | 120 |
| Top ghi bàn | `/top-ghi-ban/` | Danh sách chân sút của các giải lớn trên trang, có số bàn, kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Số liệu mùa giải | `/so-lieu-mua-giai/` | Mỗi giải một dòng: bàn mỗi trận, tỷ lệ trên 2,5 bàn, hai đội cùng ghi, chủ thắng, hòa, khách thắng. | 600 |
| Video bàn thắng | `/video-ban-thang/` | Bản tin, đoạn tóm tắt và danh sách phát theo giải, nhúng từ YouTube, bấm là xem ngay trên trang. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Thứ hạng các đội ở từng giải với số trận, thắng, hòa, thua, hiệu số, điểm và phong độ gần đây. | 600 |
| Giải đấu | `/giai-dau/` | Danh sách giải đấu xếp theo quốc gia và châu lục, mỗi giải có trang riêng với lịch, kết quả và bảng xếp hạng. | 600 |
| Tin bóng đá | `/tin-bong-da/` | Tất cả bài viết trên XOILAC: nhận định và soi kèo trước trận, mẹo xem trực tiếp, chuyện bên lề sân cỏ. | 300 |
| Trang trận | `/xem-tran-xoilac/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-truc-tiep/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Cách xem trực tiếp trên XOILAC | `/cach-xem-truc-tiep/` |
| Mạng yếu vẫn xem được | `/mang-yeu-van-xem-duoc/` |
| Phòng chat và bình luận | `/phong-chat-va-binh-luan/` |
| Chơi có trách nhiệm | `/choi-co-trach-nhiem/` |
| Giới thiệu XOILAC | `/gioi-thieu/` |
| Liên hệ XOILAC | `/lien-he/` |
| Câu hỏi thường gặp | `/cau-hoi-thuong-gap/` |
| Điều khoản sử dụng | `/dieu-khoan-su-dung/` |
| Chính sách bảo mật | `/chinh-sach-bao-mat/` |
| Chính sách cookie | `/chinh-sach-cookie/` |
| Miễn trừ trách nhiệm | `/mien-tru-trach-nhiem/` |
| Bản quyền và yêu cầu gỡ | `/ban-quyen/` |
| Chính sách biên tập | `/chinh-sach-bien-tap/` |
| Quy tắc cộng đồng | `/quy-tac-cong-dong/` |

## Chuyên mục

| Chuyên mục | Địa chỉ | Nội dung |
| --- | --- | --- |
| Nhận định | `/category/nhan-dinh/` | Bài trước trận viết từ phong độ, đối đầu, bảng xếp hạng và đội hình dự kiến, để bạn bước vào phòng xem với vài điều đáng để mắt tới. |
| Soi kèo | `/category/soi-keo/` | Mức chấp, tài xỉu và 1X2 của từng trận đặt cạnh số liệu hai đội. |
| Xem trận | `/category/xem-tran/` | Mẹo nhỏ cho lúc đang xem: chọn phòng bình luận, cứu hình bị đứng, hiểu độ trễ, tiết kiệm dữ liệu di động và thử những môn khác ngoài bóng đá. |
| Bên lề sân cỏ | `/category/ben-le-san-co/` | Chuyện quanh trận đấu kể ngắn gọn: bù giờ, video hỗ trợ trọng tài, trận bị dừng, bảng đội hình và thay người, để xem mà không phải hỏi ai. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt XOILAC ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **XOILAC → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 382×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **XOILAC → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của XOILAC và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/xlc/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `206-xoilac/` vào `wp-content/themes/` rồi kích hoạt **206-XOILAC**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **XOILAC** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `XLC_SMTP_HOST`, `XLC_SMTP_PORT`, `XLC_SMTP_SECURE`, `XLC_SMTP_USER`, `XLC_SMTP_PASS`, `XLC_SMTP_FROM`.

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
| `wp-content/cache/206-xoilac/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/xoilac-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/206-xoilac/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/206-xoilac/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/xlcc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
