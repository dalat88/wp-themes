# 305-KQBD

Trang kết quả kiểu bảng tin thể thao: các trận đã xong xếp hai cột theo giải, có số bàn và trận 0-0 trong ngày. Đỏ và đen.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/305-kqbd/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `kqb_…`, `kqb-…`, `--kqb-…` |
| Chữ | Inter (nội dung), Roboto Condensed (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#c1121f`, Nổi bật `#ff5a5f`, Nhấn `#f4a300`, Trực tiếp `#e01e2b`, Đầu trang `#16181d`, Nền `#f2f2f0`, Khối `#ffffff`, Chữ `#17181c` |

## Giao diện

- **Trang chủ:** Tờ kết quả hai cột theo giải, phía trên là số trận, số bàn, số trận hòa; cột phải là các trận nhiều bàn nhất.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | KQBD đăng kết quả bóng đá theo ngày và theo giải: tỷ số chung cuộc, hiệp 1, trận nhiều bàn và bảng điểm, theo giờ Việt Nam. | 60 |
| Đang đá | `/dang-da/` | Các trận đang diễn ra với phút và tỷ số, trận sắp bắt đầu và trận vừa có kết quả, làm mới khoảng 30 giây một lần. | 30 |
| Trực tiếp trận đấu | `/truc-tiep-tran-dau/` | Lịch phát, trình phát, bình luận viên và phòng chat. | 60 |
| Lịch thi đấu sắp tới | `/lich-thi-dau-sap-toi/` | Các trận hôm nay và sáu ngày tới, xếp theo giải và theo giờ Việt Nam, kèm mốc giờ nên nhớ khi chờ kết quả. | 120 |
| KQBD hôm nay | `/kqbd-hom-nay/` | Kết quả bóng đá hôm nay và bảy ngày gần nhất: tỷ số chung cuộc, hiệp 1, ghi chú hiệp phụ, xếp theo giải. | 120 |
| Tỷ lệ trước trận | `/ty-le-truoc-tran/` | Bảng kèo chấp, tài xỉu, 1X2 và hiệp 1 từ hôm qua đến bảy ngày tới, kèm cách chấm khi đã có kết quả. | 120 |
| Tỷ lệ trong trận | `/ty-le-trong-tran/` | Kèo chấp, tài xỉu và 1X2 của các trận đang đá, đứng cạnh phút và tỷ số. | 20 |
| Giá nhiều nguồn | `/gia-nhieu-nguon/` | Một trận, tối đa bốn nguồn giá ghi tên theo dữ liệu: giá cao nhất được đánh dấu, biên của từng nguồn được tính sẵn. | 120 |
| Giá đã đổi | `/gia-da-doi/` | Danh sách trận có giá hoặc mốc đổi nhiều nhất từ lúc mở đến hiện tại, kèm giờ bóng lăn và cách đọc chiều thay đổi. | 120 |
| Kèo hiệp 1 và kèo phụ | `/keo-hiep-1-va-phu/` | Giá hiệp 1, hai đội ghi bàn, chẵn lẻ và tỷ số chính xác, kèm bảng chấm theo tỷ số chung cuộc và tỷ số hiệp 1. | 120 |
| Danh sách vua phá lưới | `/danh-sach-vua-pha-luoi/` | Số bàn, kiến tạo, số trận và phút mỗi bàn của các chân sút ở những giải được ghim, cập nhật sau khi trận có kết quả. | 600 |
| Bàn thắng theo giải | `/ban-thang-theo-giai/` | Bàn mỗi trận, tỷ lệ trận trên 2,5 bàn, hai đội ghi bàn và tỷ lệ thắng, hòa, thua của chủ nhà ở từng giải mùa này. | 600 |
| Video kết quả | `/video-ket-qua/` | Bản tin kết quả, tóm tắt trận và danh sách phát theo giải, nhúng từ YouTube, xem sau khi đã biết tỷ số. | 600 |
| Bảng điểm các giải | `/bang-diem-cac-giai/` | Bảng điểm cập nhật sau mỗi vòng: số trận, thắng hòa thua, hiệu số, điểm và năm kết quả gần nhất của từng đội. | 600 |
| Kết quả theo giải | `/ket-qua-theo-giai/` | Chọn quốc gia, chọn giải, chọn vòng để xem kết quả, lịch, bảng điểm và số liệu của riêng giải đó. | 600 |
| Bài sau trận | `/bai-sau-tran/` | Các bài của KQBD: đọc kết quả, sau tiếng còi, cùng bài nhận định và soi kèo trước trận viết từ số liệu. | 300 |
| Trang trận | `/kqbd-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau-sap-toi/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Đọc bảng kết quả | `/doc-bang-ket-qua/` |
| Hiệp 1 và cả trận | `/hiep-1-va-ca-tran/` |
| Kết quả sau 90 phút | `/ket-qua-sau-90-phut/` |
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
| Nhận định | `/category/nhan-dinh/` | Bài trước trận nêu phong độ, đối đầu, thứ hạng và giờ bóng lăn của hai đội, viết gọn từ số liệu để đọc trước và kiểm tra lại sau trận. |
| Soi kèo | `/category/soi-keo/` | Bài đọc mức chấp, tài xỉu và 1X2 trước giờ bóng lăn, đối chiếu với số liệu hai đội. |
| Đọc kết quả | `/category/doc-ket-qua/` | Cách đọc một dòng kết quả: hiệp 1 và chung cuộc, hiệp phụ, luân lưu, trận sau nửa đêm, cặp đấu hai lượt, đều có ví dụ kèm số. |
| Sau tiếng còi | `/category/sau-tieng-coi/` | Chuyện sau khi trận kết thúc: bảng điểm đổi ra sao, hiệu số sau trận thua đậm, đối chiếu nguồn, người ghi bàn được sửa và trang trận. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt KQBD ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **KQBD → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 862×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **KQBD → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của KQBD và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá hiện đúng như nguồn dữ liệu trả về.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/kqb/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `305-kqbd/` vào `wp-content/themes/` rồi kích hoạt **305-KQBD**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **KQBD** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `KQB_SMTP_HOST`, `KQB_SMTP_PORT`, `KQB_SMTP_SECURE`, `KQB_SMTP_USER`, `KQB_SMTP_PASS`, `KQB_SMTP_FROM`.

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
| `wp-content/cache/305-kqbd/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/kqbd-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/305-kqbd/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/305-kqbd/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/kqbc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
