# 245-Keo Nha Cai 5

Lịch kèo năm ngày: hôm nay và bốn ngày tới thành năm cột như tờ lịch bàn. Vàng ô liu.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/245-keo-nha-cai-5/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kni_…`, `kni-…`, `--kni-…` |
| Chữ | Nunito (nội dung), Signika (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#6b5b12`, Nổi bật `#f5e663`, Nhấn `#a1431a`, Trực tiếp `#d63a2f`, Đầu trang `#2b2608`, Nền `#f8f6ea`, Khối `#ffffff`, Chữ `#221f10` |

## Giao diện

- **Trang chủ:** Năm tờ lịch, mỗi tờ ghi số trận có kèo và chín trận đáng chú ý của ngày.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Hôm nay và bốn ngày tới thành năm cột: trận lớn lên đầu, trận nào đã mở kèo thì có giá ngay. | 60 |
| Tỷ số trực tiếp | `/ty-so-truc-tiep/` | Trận đang đá, trận kế tiếp và trận vừa xong, số làm mới khoảng 30 giây. | 30 |
| Xem theo lịch | `/xem-theo-lich/` | Lịch phát trực tiếp nhiều môn, trình phát, bình luận viên và phòng chat. | 60 |
| Lịch năm ngày | `/lich-nam-ngay/` | Lịch thi đấu từ hôm nay, xếp theo ngày và theo giải, gồm cả trận chưa mở kèo. | 120 |
| Kết quả | `/ket-qua-nam-ngay/` | Kết quả bảy ngày gần nhất, trong đó năm ngày vừa qua giúp đối chiếu với kế hoạch tuần. | 120 |
| Kèo từng ngày | `/keo-tung-ngay/` | Bảng kèo chọn theo ngày: chấp, tài xỉu, 1X2, hiệp một, từ hôm qua tới những ngày sắp tới. | 120 |
| Kèo trong trận | `/keo-trong-tran/` | Giá của các trận đang đá, cạnh phút và tỷ số. | 20 |
| Kèo nhiều nguồn | `/keo-hai-ba-nguon/` | Cùng một trận, hai tới bốn nguồn giá đặt cạnh nhau, ghi tên theo dữ liệu, kèm biên của từng nguồn. | 120 |
| Kèo từ lúc mở | `/keo-tu-luc-mo/` | Đặt giá mở cạnh giá hiện tại, xếp trận thay đổi nhiều lên đầu. | 120 |
| Kèo phụ | `/keo-phu-nam-ngay/` | Hiệp một, hai đội ghi bàn, chẵn lẻ, tỷ số chính xác: loại nào mở lúc nào và tính ra sao. | 120 |
| Danh sách chân sút | `/danh-sach-chan-sut/` | Người ghi nhiều bàn ở các giải được ghim, kèm kiến tạo, số trận và phút mỗi bàn. | 600 |
| Mùa giải bằng số | `/mua-giai-bang-so/` | Số bàn mỗi trận, tỷ lệ trên 2.5, hai đội ghi bàn và thắng hòa thua theo sân của từng giải. | 600 |
| Video trong tuần | `/video-trong-tuan/` | Bản tin, tóm tắt và danh sách phát bóng đá nhúng từ YouTube, tiện xem bù cho những trận đã bỏ. | 600 |
| BXH tuần này | `/bxh-tuan-nay/` | Bảng xếp hạng các giải có trận trong tuần: điểm, số trận, hiệu số, phong độ. | 600 |
| Giải tuần này | `/giai-tuan-nay/` | Danh sách giải đấu, giải đang có trận trong tuần và đường vào lịch, kết quả, bảng điểm. | 600 |
| Sổ tay tuần | `/so-tay-tuan/` | Toàn bộ bài viết: soi kèo, nhận định, cách sắp lịch và chuyện kèo thay đổi theo thời gian. | 300 |
| Trang trận | `/tran-keo/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-nam-ngay/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kế hoạch xem năm ngày | `/ke-hoach-xem-nam-ngay/` |
| Kèo mở sớm | `/keo-mo-som/` |
| Kèo sát giờ | `/keo-sat-gio/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo xếp theo ngày đá: mức chấp, tài xỉu, 1X2 và số liệu hai đội tại thời điểm viết. |
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận cho những ngày sắp tới: phong độ, đối đầu, số ngày nghỉ, thứ hạng, kèm các điểm cần kiểm lại sát giờ. |
| Sắp lịch | `/category/sap-lich/` | Cách xếp lịch xem bóng quanh giấc ngủ, công việc và gia đình: chọn trận, đổi múi giờ, xem lại sau mà không lộ tỷ số. |
| Kèo theo thời gian | `/category/keo-theo-thoi-gian/` | Một kèo sống ra sao từ lúc mở tới lúc bóng lăn: bốn ngày trước, hai ngày trước, ngày thi đấu, và vì sao chờ đợi không phải là mẹo. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Keo Nha Cai 5 ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Keo Nha Cai 5 → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 570×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Keo Nha Cai 5 → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Keo Nha Cai 5 và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kni/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `245-keo-nha-cai-5/` vào `wp-content/themes/` rồi kích hoạt **245-Keo Nha Cai 5**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Keo Nha Cai 5** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNI_SMTP_HOST`, `KNI_SMTP_PORT`, `KNI_SMTP_SECURE`, `KNI_SMTP_USER`, `KNI_SMTP_PASS`, `KNI_SMTP_FROM`.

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
| `wp-content/cache/245-keo-nha-cai-5/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keo-nha-cai-5-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/245-keo-nha-cai-5/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/245-keo-nha-cai-5/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/knic/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
