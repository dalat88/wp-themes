# 073-1GOM Live

Theme ưu tiên phần xem trực tiếp: bóng đá, esports, bóng rổ, quần vợt, kèm lịch lên sóng, tỷ số và xổ số đang quay. Nền than, điểm nhấn xanh chanh. Dùng độc lập với 1GOM.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/073-1gomlive/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `gml_…`, `gml-…`, `--gml-…` |
| Chữ | Inter (nội dung), Lexend (tiêu đề) |
| Nền mặc định | Nền tối, người xem đổi được |
| Màu | Chính `#4d7c0f`, Nổi bật `#c6f135`, Nhấn `#ff8a3d`, Trực tiếp `#f0283c`, Đầu trang `#0e1116`, Nền `#f1f3f0`, Khối `#ffffff`, Chữ `#12161c` |

## Giao diện

- **Desktop:** dải icon cố định bên trái; trang chủ mở bằng khung trận đang phát, cạnh đó là các trận sắp lên sóng.
- **Trang chủ:** Đang phát → Lịch phát sóng → Tỷ số hôm nay → Xổ số (trong giờ quay hiện luôn bảng đang quay) → Bài viết. Chưa có trận nào phát thì khung lớn chuyển sang trận gần nhất sắp lên sóng.
- **Điện thoại:** thanh tab dưới đáy, dải icon thành ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Trang chủ 1GOM Live mở ra bằng các trận đang phát theo từng môn, tiếp theo là lịch phát sóng, tỷ số bóng đá hôm nay và kết quả xổ số. | 60 |
| Xem trực tiếp | `/truc-tiep/` | Phòng xem của 1GOM Live: trình phát, danh sách bình luận viên, khung chat, các trận đang lên sóng và lịch phát có bộ lọc theo môn. | 60 |
| Tỷ số | `/ty-so/` | Các trận bóng đá đang đá, nhóm theo giải, làm mới khoảng 30 giây một lần. | 30 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch bóng đá hôm nay và sáu ngày tới theo giờ Việt Nam, chia theo giải, kèm cách đọc giờ rạng sáng và cách xử lý khi trận đổi giờ. | 120 |
| Kết quả | `/ket-qua/` | Tỷ số các trận bóng đá đã kết thúc trong bảy ngày gần nhất, kèm giải thích tỷ số hiệp một, hiệp phụ, luân lưu và tổng tỷ số hai lượt. | 120 |
| Tỷ lệ kèo | `/ty-le/` | Bảng tỷ lệ bóng đá để tham khảo: châu Á, tài xỉu, 1X2, mũi tên tăng giảm so với lúc mở và những điều con số không nói lên. | 120 |
| Bảng xếp hạng | `/bang-xep-hang/` | Bảng điểm các giải bóng đá, cách hiểu từng cột, vì sao hai đội bằng điểm lại xếp khác nhau và những lúc bảng chưa phản ánh đúng cuộc đua. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải bóng đá theo quốc gia. | 600 |
| Bài viết | `/tin-tuc/` | Nơi tập hợp bài của 1GOM Live: nhận định trước trận, hướng dẫn xem, giới thiệu luật các môn, esports và cách theo dõi xổ số. | 300 |
| Kết quả xổ số | `/ket-qua-xo-so/` | Kết quả xổ số ba miền và Vietlott, giờ quay của từng miền, cách đọc bảng giải và những điều nên kiểm tra trước khi mang vé đi đổi thưởng. | 120 |
| Thống kê lô tô | `/thong-ke-lo-to/` | Thống kê hai chữ số cuối của các kỳ đã quay: cặp số lâu chưa về, số lần xuất hiện trong 30 kỳ, đầu và đuôi. | 120 |
| Trang trận | `/live-tran-dau/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Xổ số và esports

| Trang | Địa chỉ |
| --- | --- |
| Kết quả ba miền | `/ket-qua-xo-so/`, `/ket-qua-xo-so/mien-bac/`, `/ket-qua-xo-so/mien-trung/`, `/ket-qua-xo-so/mien-nam/` |
| Theo tỉnh, theo ngày | `/ket-qua-xo-so/{tỉnh}/`, `/ket-qua-xo-so/{miền}/{dd-mm-yyyy}/` |
| Vietlott | `/ket-qua-xo-so/vietlott/` |
| Thống kê · Dò vé | `/thong-ke-lo-to/` · `/do-ve-so/` |
| Esports | `/esports/` |

- **Giờ quay:** bảng xổ số tự làm mới 10 giây một lần, giải chưa quay hiện dấu chấm.
- **Thống kê** chỉ đếm các kỳ đã quay, không dự đoán.
- **Esports** có lịch và kênh phát; nguồn không có bảng xếp hạng hay tỷ số từng ván.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Dò vé số | `/do-ve-so/` |
| Esports | `/esports/` |
| Giới thiệu 1GOM Live | `/gioi-thieu/` |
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
| Nhận định | `/category/nhan-dinh/` | Thông tin trước trận bóng đá: phong độ, thứ hạng, lịch sử gặp nhau và đội hình khi có. |
| Hướng dẫn xem | `/category/huong-dan-xem/` | Cách xem trực tiếp đỡ gặp trục trặc: chọn bình luận viên, xử lý hình giật, tiết kiệm dữ liệu di động và trò chuyện lịch sự trong phòng chat. |
| Các môn thể thao | `/category/cac-mon-the-thao/` | Luật và cách tính điểm của quần vợt, bóng rổ, cầu lông, bóng chuyền, viết cho người mới xem và có ví dụ đọc bảng điểm trên màn hình. |
| Esports | `/category/tin-esports/` | Bài cho người mới xem esports: mục tiêu của trận, cách đọc màn hình và các từ bình luận viên hay dùng trong Dota 2, Counter-Strike 2. |
| Xổ số | `/category/xo-so-hom-nay/` | Lịch quay ba miền và Vietlott, thứ tự các giải, cách đọc bảng kết quả và dò vé. |

Theme có sẵn 12 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt 1GOM Live ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **1GOM Live → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 536×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **1GOM Live → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của 1GOM Live và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/gml/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `073-1gomlive/` vào `wp-content/themes/` rồi kích hoạt **073-1GOM Live**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **1GOM Live** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `GML_SMTP_HOST`, `GML_SMTP_PORT`, `GML_SMTP_SECURE`, `GML_SMTP_USER`, `GML_SMTP_PASS`, `GML_SMTP_FROM`.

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
| `wp-content/cache/073-1gomlive/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/1gomlive-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/073-1gomlive/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/073-1gomlive/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/gmlc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
- **Cron:** nên gọi `wp-cron.php` mỗi phút để bài đăng đúng giờ khi web ít người xem.

## Sửa ở đâu

| Muốn sửa | File |
| --- | --- |
| Màu, chữ, bố cục mặc định | `inc/site.php` (mục `design`), hoặc màn **Giao diện** |
| CSS riêng của theme | `assets/css/app.css` |
| Khung đầu trang, chân trang, menu | `inc/modules/shell.php`, `parts/` |
| Trang chủ | `templates/home.php` |
| Esports | `inc/modules/esports.php` |
| Xổ số | `inc/modules/lottery.php`, `templates/lottery.php`, `templates/lotstats.php` |
| Các trang dữ liệu | `templates/` |
| Bài viết, trang, chuyên mục | `single.php`, `page.php`, `archive.php`, `parts/entry*.php` |
| Bài tự sinh | `inc/modules/series.php` (lịch), `articles.php` (số liệu), `writer.php` (câu chữ) |
| Ảnh bài viết | `inc/modules/cover.php`, `post-image.php` |
| SEO | `inc/seo.php` |
| Trang, bài, menu ban đầu | `content/` |
