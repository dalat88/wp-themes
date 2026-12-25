# 297-Nhà Cái Uy Tín

Cẩm nang giúp người đọc tự đánh giá một nhà cái: tiêu chí, dấu hiệu lừa đảo và số liệu của các nguồn giá. Không quảng bá, không xếp hạng đơn vị nào.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/297-nhacaiuytin/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `ncu_…`, `ncu-…`, `--ncu-…` |
| Chữ | Nunito (nội dung), Lexend (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#1c6b3f`, Nổi bật `#8fd694`, Nhấn `#e0a33a`, Trực tiếp `#cf2e2e`, Đầu trang `#14402a`, Nền `#f5f1e6`, Khối `#ffffff`, Chữ `#1d2a22` |

## Giao diện

- **Trang chủ:** đoạn mở đầu, sáu câu hỏi tự kiểm tra, bảng số liệu các nguồn cạnh một trận mẫu, chủ đề bài viết, bảng giá, kèo đang đá.
- **Nguồn giá:** ghi tên đúng như nguồn dữ liệu cung cấp; không giới thiệu, không xếp hạng nhà cái nào.
- **Điện thoại:** bảng giá thu gọn theo chiều ngang màn hình, menu mở dạng ngăn kéo.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Trang thông tin độc lập cho người tìm cụm từ "nhà cái uy tín": tiêu chí tự kiểm tra, dấu hiệu cảnh báo, bảng giá tham khảo và dữ liệu bóng đá. | 60 |
| Tỷ số trực tiếp | `/ty-so-truc-tiep/` | Các trận đang đá, sắp bắt đầu và vừa kết thúc theo giờ Việt Nam, cùng giải thích về độ trễ và những lúc tỷ số có thể bị sửa lại. | 30 |
| Xem trực tiếp | `/xem-truc-tiep/` | Trình phát, bình luận viên, phòng chat và lịch phát nhiều môn thể thao. | 60 |
| Lịch thi đấu | `/lich-thi-dau/` | Lịch bóng đá hôm nay và sáu ngày tới, chia theo giải, giờ Việt Nam. | 120 |
| Kết quả bóng đá | `/ket-qua-bong-da/` | Kết quả bảy ngày gần nhất theo giải: tỷ số chung cuộc, hiệp một, hiệp phụ, cùng cách đối chiếu kết quả với từng loại tỷ lệ. | 120 |
| Tỷ lệ kèo nhà cái | `/ty-le-keo-nha-cai/` | Bảng tỷ lệ từ hôm qua tới bảy ngày tới: chấp châu Á, tài xỉu, 1X2, hiệp một. | 120 |
| Tỷ lệ trong trận | `/ty-le-trong-tran/` | Giá chấp, tài xỉu và 1X2 của các trận đang đá, đặt cạnh tỷ số và phút thi đấu. | 20 |
| So sánh nguồn giá | `/so-sanh-nguon-gia/` | Một trận, tối đa bốn nguồn giá có ghi tên đặt cạnh nhau, đánh dấu giá cao nhất và tính biên của từng nguồn. | 120 |
| Tỷ lệ thay đổi | `/ty-le-thay-doi/` | Những trận có giá hoặc mức chấp đổi nhiều nhất từ lúc mở tới hiện tại, cùng các lý do thông thường đằng sau. | 120 |
| Tỷ lệ phụ | `/ty-le-phu/` | Các loại tỷ lệ ngoài bảng chính: hiệp một, hai đội ghi bàn, chẵn lẻ, tỷ số chính xác. | 120 |
| Vua phá lưới | `/vua-pha-luoi/` | Danh sách ghi bàn của các giải được ghim: bàn thắng, kiến tạo, số trận, số phút cho mỗi bàn, và cách so sánh công bằng. | 600 |
| Thống kê giải đấu | `/thong-ke-giai-dau/` | Số liệu theo giải trong mùa này: bàn mỗi trận, tỷ lệ trận trên 2.5 bàn, hai đội ghi bàn, chủ thắng, hòa, khách thắng. | 600 |
| Video bóng đá | `/video-bong-da/` | Bản tin, video tổng hợp của các giải và danh sách phát, nhúng từ YouTube. | 600 |
| Bảng xếp hạng | `/bang-xep-hang/` | Bảng điểm các giải theo mùa hiện tại, cách đọc từng cột và những điều bảng điểm không cho biết trước một trận đấu. | 600 |
| Giải đấu | `/giai-dau/` | Danh mục giải bóng đá theo quốc gia. | 600 |
| Cẩm nang | `/cam-nang/` | Tất cả bài viết: tiêu chí chọn lọc, cảnh báo, cách hiểu bảng giá và nhận định trận đấu. | 300 |
| Trang trận | `/dien-bien-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-thi-dau/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Tiêu chí nhà cái uy tín | `/tieu-chi-nha-cai-uy-tin/` |
| Dấu hiệu lừa đảo | `/dau-hieu-lua-dao/` |
| Biên lợi nhuận | `/bien-loi-nhuan/` |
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
| Nhận định | `/category/nhan-dinh/` | Nhận định từng trận dựa trên phong độ, đối đầu, lực lượng và bảng điểm. |
| Tiêu chí chọn lọc | `/category/chon-loc/` | Cách tự kiểm tra một dịch vụ: tính hợp pháp, giấy phép, pháp nhân, điều khoản khuyến mãi, quy định rút tiền. |
| Cảnh báo | `/category/canh-bao/` | Các kịch bản lừa đảo thường gặp: website giả, nhóm bán kèo, phí rút tiền, lấy mã OTP và giấy tờ, kèm việc cần làm ngay. |
| Hiểu bảng giá | `/category/hieu-bang-gia/` | Giải thích các con số trên bảng tỷ lệ: biên, xác suất, mức chấp, lý do các nguồn khác nhau, với ví dụ giả định có lời giải. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Nhà Cái Uy Tín ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Nhà Cái Uy Tín → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 707×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Nhà Cái Uy Tín → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Nhà Cái Uy Tín và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/ncu/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `297-nhacaiuytin/` vào `wp-content/themes/` rồi kích hoạt **297-Nhà Cái Uy Tín**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Nhà Cái Uy Tín** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `NCU_SMTP_HOST`, `NCU_SMTP_PORT`, `NCU_SMTP_SECURE`, `NCU_SMTP_USER`, `NCU_SMTP_PASS`, `NCU_SMTP_FROM`.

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
| `wp-content/cache/297-nhacaiuytin/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/nhacaiuytin-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/297-nhacaiuytin/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/297-nhacaiuytin/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/ncuc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
