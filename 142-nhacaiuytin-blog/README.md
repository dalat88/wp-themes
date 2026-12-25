# 142-Nhà Cái Uy Tín Blog

Tạp chí về cách tự kiểm tra một nhà cái, kèm bảng giá tham khảo. Nền ngà, xanh mực, tiêu đề chữ có chân Lora.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/142-nhacaiuytin-blog/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ncb_…`, `ncb-…`, `--ncb-…` |
| Chữ | Source Sans 3 (nội dung), Lora (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1f3a68`, Nổi bật `#e7c27d`, Nhấn `#b4532a`, Trực tiếp `#c0322b`, Đầu trang `#14233f`, Nền `#faf6ee`, Khối `#ffffff`, Chữ `#22201c` |

## Giao diện

- **Trang bìa:** một bài lớn, hai bài cạnh, bốn câu nên đọc trước, ba cột theo chuyên mục, rồi bảng giá và nhận định.
- **Bảng giá:** mỗi trận một dòng như trang in: 1X2, chấp, tài xỉu.
- **Nguồn giá:** tên nguồn ghi đúng như nguồn dữ liệu cung cấp; không dẫn link, không xếp hạng, không giới thiệu nhà cái nào.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Tạp chí nhỏ về cách tự kiểm tra một nhà cái, đọc bảng giá và nhận ra lời mời gian dối. | 60 |
| Tỷ số hôm nay | `/ty-so-hom-nay/` | Trận đang đá, trận sắp lăn bóng và trận vừa xong, xếp theo giải, làm mới khoảng 30 giây một lần theo giờ Việt Nam. | 30 |
| Trực tiếp bóng đá | `/truc-tiep-bong-da/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch thi đấu | `/lich-bong-da/` | Các trận hôm nay và 6 ngày tới, nhóm theo giải, giờ Việt Nam. | 120 |
| Kết quả | `/ket-qua-bong-da/` | Tỷ số chung cuộc của 7 ngày gần nhất theo từng giải, kèm gợi ý đọc lại một trận đã xong. | 120 |
| Tỷ lệ nhà cái | `/ty-le-nha-cai/` | Bảng tỷ lệ từ hôm qua đến 7 ngày tới: chấp châu Á, tài xỉu, 1X2 và hiệp một. | 120 |
| Tỷ lệ đang đá | `/ty-le-dang-da/` | Giá chấp, tài xỉu và 1X2 của các trận đang diễn ra, đặt cạnh tỷ số và phút thi đấu. | 20 |
| Đối chiếu giá | `/doi-chieu-gia/` | Một trận, tối đa bốn nguồn giá cạnh nhau, ghi tên theo nguồn dữ liệu, đánh dấu giá cao nhất và tính biên của từng nguồn. | 120 |
| Giá thay đổi | `/gia-thay-doi/` | Những trận có giá hoặc mức chấp dịch chuyển nhiều nhất từ lúc mở đến hiện tại. | 120 |
| Tỷ lệ hiệp một | `/ty-le-hiep-mot/` | Các thị trường phụ: hiệp một, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm ví dụ đọc từng loại. | 120 |
| Ghi bàn hàng đầu | `/ghi-ban-hang-dau/` | Danh sách cầu thủ ghi bàn nhiều nhất các giải được ghim: bàn thắng, kiến tạo, số trận, số phút mỗi bàn. | 600 |
| Số liệu giải đấu | `/so-lieu-giai-dau/` | Mỗi giải một hàng số: bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, chủ thắng, hòa, khách thắng. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, tổng hợp trận và danh sách phát nhiều giải, nhúng từ YouTube. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Thứ hạng, điểm, hiệu số và phong độ của các giải, kèm cách đọc khi các đội chưa đá đủ số trận. | 600 |
| Các giải đấu | `/cac-giai-dau/` | Danh mục giải bóng đá xếp theo quốc gia, mỗi giải có lịch, kết quả và bảng xếp hạng riêng. | 600 |
| Bài viết | `/bai-viet/` | Toàn bộ bài của tạp chí: tự kiểm tra, chuyện cảnh giác, đọc bảng giá và nhận định trước trận. | 300 |
| Trang trận | `/bai-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-bong-da/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Nhà cái uy tín là gì? | `/nha-cai-uy-tin-la-gi/` |
| Đọc bài đánh giá thế nào | `/doc-danh-gia-the-nao/` |
| Lừa đảo cá cược | `/lua-dao-ca-cuoc/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định trước trận dựa trên phong độ, đối đầu, thứ hạng và bảng giá tham khảo. |
| Tự kiểm tra | `/category/tu-kiem-tra/` | Tự kiểm tra một nhà cái: đọc giấy phép, tra tuổi tên miền, tính vòng cược, hỏi bộ phận hỗ trợ. |
| Chuyện cảnh giác | `/category/chuyen-canh-giac/` | Những khuôn mẫu gian dối quanh cá cược được kể chậm từng bước: trang đánh giá bán thứ hạng, phí đòi trước khi rút, nhóm chat tin nội bộ. |
| Đọc bảng giá | `/category/doc-bang-gia/` | Đọc bảng giá bóng đá bằng phép tính ngắn: biên, phần trăm, lý do hai nguồn lệch nhau. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Nhà Cái Uy Tín Blog ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Nhà Cái Uy Tín Blog → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 735×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Nhà Cái Uy Tín Blog → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Nhà Cái Uy Tín Blog và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ncb/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `142-nhacaiuytin-blog/` vào `wp-content/themes/` rồi kích hoạt **142-Nhà Cái Uy Tín Blog**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Nhà Cái Uy Tín Blog** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NCB_SMTP_HOST`, `NCB_SMTP_PORT`, `NCB_SMTP_SECURE`, `NCB_SMTP_USER`, `NCB_SMTP_PASS`, `NCB_SMTP_FROM`.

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
| `wp-content/cache/142-nhacaiuytin-blog/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nhacaiuytin-blog-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/142-nhacaiuytin-blog/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/142-nhacaiuytin-blog/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ncbc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
