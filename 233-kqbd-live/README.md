# 233-KQBD Live

Tường tỷ số: mỗi trận một ô lớn, chia ba ngăn Đang đá, Đã xong, Sắp đá; kèm bản đồ tỷ số hay gặp. Mẫu thứ hai cho từ khoá kqbd. Xanh cỏ và đen.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/233-kqbd-live/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kql_…`, `kql-…`, `--kql-…` |
| Chữ | Inter (nội dung), Saira (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#147a3a`, Nổi bật `#4ade80`, Nhấn `#ca8a04`, Trực tiếp `#ef4444`, Đầu trang `#0a1a10`, Nền `#edf2ee`, Khối `#ffffff`, Chữ `#101a14` |

## Giao diện

- **Trang chủ:** Tường ô tỷ số tự nhảy số, dưới là lưới đếm các tỷ số đã ra hôm qua và hôm nay, kèo đang đá và thống kê giải.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Mỗi trận một ô. Ba thẻ: Đang đá, Đã xong, Sắp đá. | 60 |
| KQBD trực tuyến | `/kqbd-truc-tuyen/` | Trận đang đá với tỷ số và phút, trận sắp bắt đầu, trận vừa có còi kết thúc. | 30 |
| Xem trận | `/kenh-xem-tran/` | Khung phát của bên thứ ba, danh sách bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Chưa đá | `/tran-chua-da/` | Lịch hôm nay và sáu ngày tới theo từng giải. | 120 |
| KQBD theo ngày | `/kqbd-theo-ngay/` | Kết quả bảy ngày gần nhất. | 120 |
| Kèo của trận | `/keo-cua-tran/` | Bảng kèo trước trận từ hôm qua tới bảy ngày sau: chấp, tài xỉu, 1X2, hiệp một. | 120 |
| Kèo trận đang đá | `/keo-tran-dang-da/` | Tỷ số ở giữa, phút bên cạnh, giá chấp, tài xỉu và 1X2 theo kèm. | 20 |
| Đặt cạnh nhau | `/dat-canh-nhau/` | Một trận, tối đa bốn nguồn giá có ghi tên. | 120 |
| Kèo vừa nhích | `/keo-vua-nhich/` | Danh sách trận có giá hoặc mức đổi nhiều nhất tính từ lúc mở. | 120 |
| Bàn thắng từng hiệp | `/ban-thang-tung-hiep/` | Kèo hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, giải thích bằng một ô tỷ số. | 120 |
| Người ghi bàn | `/nguoi-ghi-ban/` | Danh sách ghi bàn của các giải được ghim, kèm kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Giải hay nổ bàn | `/giai-hay-no-ban/` | Bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội cùng ghi, thắng hòa thua theo sân của từng giải trong mùa này. | 600 |
| Xem lại | `/xem-lai-ban-thang/` | Video bóng đá nhúng từ YouTube: tóm tắt, bản tin, danh sách phát. | 600 |
| BXH sau trận | `/bxh-sau-tran/` | Bảng xếp hạng các giải sau khi trận kết thúc: số trận, thắng hòa thua, bàn, hiệu số, điểm. | 600 |
| KQBD từng giải | `/kqbd-tung-giai/` | Chọn quốc gia, chọn giải, thấy kết quả theo vòng, lịch và bảng điểm của riêng giải đó. | 600 |
| Chuyện tỷ số | `/chuyen-ty-so/` | Bài viết về các tỷ số hay gặp, chuyện giữa hai hiệp, cùng nhận định và soi kèo trước trận. | 300 |
| Trang trận | `/ket-qua-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/tran-chua-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc tường tỷ số: mỗi ô một trận | `/doc-tuong-ty-so/` |
| Bản đồ tỷ số: cái lưới đếm những gì đã xảy ra | `/ban-do-ty-so/` |
| Tỷ số tự cập nhật: từ sân tới màn hình | `/ty-so-tu-cap-nhat/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định từng trận trước giờ bóng lăn: phong độ, lực lượng, đối đầu, vị trí trên bảng, kết bằng một tỷ số dự đoán để bạn tự so lại. |
| Soi kèo | `/category/soi-keo/` | Đọc mức chấp, tài xỉu và 1X2 của từng trận bằng số, đặt cạnh kết quả gần đây của hai đội. |
| Tỷ số hay gặp | `/category/ty-so-hay-gap/` | Vì sao có tỷ số gặp hoài, có tỷ số cả mùa mới thấy một lần: đếm, chia, xếp vào lưới và biết phép đếm dừng ở đâu. |
| Giữa hai hiệp | `/category/giua-hai-hiep/` | Hiệp một, giờ nghỉ, hiệp hai và bù giờ: đọc tỷ số từng hiệp, trận đổi chiều, thẻ đỏ và thay người qua những con số trên tường. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt KQBD Live ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **KQBD Live → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 638×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **KQBD Live → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của KQBD Live và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kql/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `233-kqbd-live/` vào `wp-content/themes/` rồi kích hoạt **233-KQBD Live**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **KQBD Live** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KQL_SMTP_HOST`, `KQL_SMTP_PORT`, `KQL_SMTP_SECURE`, `KQL_SMTP_USER`, `KQL_SMTP_PASS`, `KQL_SMTP_FROM`.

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
| `wp-content/cache/233-kqbd-live/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/kqbd-live-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/233-kqbd-live/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/233-kqbd-live/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kqlc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
