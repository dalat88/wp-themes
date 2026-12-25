# 217-Keo Nha Cai

Bảng kèo gọn như ứng dụng: danh sách giải bên trái, từng giải đóng mở được. Xanh lam.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/217-keo-nha-cai/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `knk_…`, `knk-…`, `--knk-…` |
| Chữ | Source Sans 3 (nội dung), Encode Sans (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1864ab`, Nổi bật `#74c0fc`, Nhấn `#f08c00`, Trực tiếp `#e03131`, Đầu trang `#123b6d`, Nền `#eef3f8`, Khối `#ffffff`, Chữ `#15202b` |

## Giao diện

- **Trang chủ:** Danh sách giải bên trái, bảng kèo từng giải bấm để đóng mở, cột phải là biến động.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Bảng keo nha cai gọn cho màn hình nhỏ: chạm vào tên giải để mở, kèo chấp và tài xỉu nằm cùng một dòng, chạm vào trận để xem thêm. | 60 |
| Tỷ số bóng đá | `/ti-so-bong-da/` | Tỷ số các trận đang đá, sắp đá và vừa xong. | 30 |
| Xem bóng đá | `/xem-bong-da/` | Chỗ xem trận trực tiếp, chọn bình luận viên và trò chuyện. | 60 |
| Lịch thi đấu | `/lich-thi-dau-bong-da/` | Lịch thi đấu hôm nay và 6 ngày tới theo giờ Việt Nam. | 120 |
| Kết quả | `/ket-qua-thi-dau/` | Kết quả các trận trong 7 ngày gần đây. | 120 |
| Bảng kèo | `/bang-keo/` | Bảng kèo theo ngày, từ hôm qua tới 7 ngày tới. | 120 |
| Kèo đang đá | `/keo-dang-da/` | Kèo của các trận đang diễn ra, có phút và tỷ số ngay bên cạnh. | 20 |
| Kèo nguồn nào cao | `/keo-nguon-nao-cao/` | Một trận được đặt cạnh tối đa bốn nguồn giá, tên nguồn ghi đúng theo dữ liệu. | 120 |
| Kèo lên xuống | `/keo-len-xuong/` | Những trận có kèo đổi nhiều từ lúc mới mở. | 120 |
| Kèo nhỏ | `/keo-nho/` | Các kèo nằm bên cạnh kèo chính: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác. | 120 |
| Ai đang ghi bàn | `/ai-dang-ghi-ban/` | Danh sách cầu thủ ghi nhiều bàn ở các giải chính, kèm kiến tạo, số trận và số phút cho mỗi bàn. | 600 |
| Giải đấu bằng số | `/giai-dau-bang-so/` | Mỗi giải có bao nhiêu bàn một trận, bao nhiêu trận từ ba bàn, chủ nhà thắng nhiều hay ít. | 600 |
| Video | `/video-ngan/` | Video bóng đá ngắn nhúng từ YouTube: bản tin, tình huống đáng xem, danh sách theo giải. | 600 |
| Bảng thứ hạng | `/bang-thu-hang/` | Bảng thứ hạng các giải, giải thích từng chữ viết tắt. | 600 |
| Tất cả giải | `/tat-ca-giai/` | Danh sách các giải bóng đá xếp theo nước. | 600 |
| Chuyện kèo | `/chuyen-keo/` | Nơi gom mọi bài viết: soi kèo, nhận định, bài cho người mới và chuyện thường ngày quanh trái bóng. | 300 |
| Trang trận | `/keo-tran-dau/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-bong-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Kèo nhà cái cho người mới | `/keo-nha-cai-cho-nguoi-moi/` |
| Dùng bảng kèo trên điện thoại | `/dung-bang-keo-tren-dien-thoai/` |
| Kèo chấp và tài xỉu | `/keo-chap-va-tai-xiu/` |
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
| Soi kèo | `/category/soi-keo/` | Bài đọc trước trận về mức chấp, tài xỉu và số liệu hai đội, viết bằng lời dễ hiểu. |
| Nhận định | `/category/nhan-dinh/` | Bài nói chuyện về hai đội trước giờ bóng lăn: phong độ, đối đầu, thứ hạng và đội hình khi đã có. |
| Người mới | `/category/nguoi-moi/` | Góc dành cho người lần đầu mở bảng keo nha cai: từng từ, từng con số, từng ví dụ đi thật chậm, đọc tới đâu hiểu tới đó. |
| Chuyện thường ngày | `/category/chuyen-thuong-ngay/` | Chuyện quanh trái bóng ở nhà: xem cùng bạn bè, giữ trẻ xa nội dung cá cược, chỉnh màn hình cho dễ đọc, nghỉ một tối cho khỏe. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Keo Nha Cai ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Keo Nha Cai → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 746×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Keo Nha Cai → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Keo Nha Cai và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/knk/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `217-keo-nha-cai/` vào `wp-content/themes/` rồi kích hoạt **217-Keo Nha Cai**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Keo Nha Cai** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KNK_SMTP_HOST`, `KNK_SMTP_PORT`, `KNK_SMTP_SECURE`, `KNK_SMTP_USER`, `KNK_SMTP_PASS`, `KNK_SMTP_FROM`.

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
| `wp-content/cache/217-keo-nha-cai/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/keo-nha-cai-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/217-keo-nha-cai/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/217-keo-nha-cai/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/knkc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
