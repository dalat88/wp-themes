# 050-Tỷ Lệ Kèo Nhà Cái

Ma trận giá: mỗi trận ba cửa, mỗi cột một nguồn, ô cao nhất được tô và biên thấp nhất được ghi. Thép xanh và vàng.

## Nhận diện

| Mục | Giá trị |
| --- | --- |
| Thư mục | `wp-content/themes/050-tylekeonhacai/` |
| Theme cha | GeneratePress |
| Yêu cầu | PHP 8.2 trở lên, WordPress 6.8 trở lên (đã chạy với 7.2) |
| Tên hàm, class, biến CSS | `tln_…`, `tln-…`, `--tln-…` |
| Chữ | Manrope (nội dung), Saira (tiêu đề) |
| Nền mặc định | Nền sáng, người xem đổi được |
| Màu | Chính `#00695c`, Nổi bật `#ffc857`, Nhấn `#5b4bb7`, Trực tiếp `#d32f2f`, Đầu trang `#17262d`, Nền `#edf2f3`, Khối `#ffffff`, Chữ `#14212a` |

## Giao diện

- **Trang chủ:** Ma trận 1X2 của các nguồn, bên cạnh là mười giá thay đổi nhiều nhất.
- **Trang trong:** bảng chấp, tài xỉu, 1X2 theo ngày; giá tăng màu xanh, giảm màu đỏ.
- **Điện thoại:** cột bên xuống dưới, bảng giá cuộn ngang và giữ tên trận, menu mở dạng ngăn kéo, thanh nút ở đáy màn hình.

## Trang dữ liệu

| Trang | Địa chỉ | Nội dung | Lưu đệm (giây) |
| --- | --- | --- | --- |
| Trang chủ | `/` | Ma trận giá bóng đá: trận xếp theo hàng, nguồn xếp theo cột. | 60 |
| Tỷ số | `/ty-so-va-ty-le/` | Tỷ số các trận đang đá, sắp đá và mới xong theo giờ Việt Nam. | 30 |
| Xem trực tiếp | `/xem-cung-ty-le/` | Xem trận đấu từ luồng của bên thứ ba, có bình luận viên, phòng chat và lịch phát nhiều môn. | 60 |
| Lịch có tỷ lệ | `/lich-co-ty-le/` | Lịch thi đấu hôm nay và sáu ngày tới theo giải, theo giờ Việt Nam, kèm giải thích vì sao trận gần có giá còn trận xa thường trống. | 120 |
| Kết quả | `/ket-qua-va-ty-le/` | Kết quả bóng đá bảy ngày gần nhất. | 120 |
| Tỷ lệ hôm nay | `/ty-le-keo-nha-cai-hom-nay/` | Bảng tỷ lệ của ngày: chấp châu Á, tài xỉu, 1X2. | 120 |
| Tỷ lệ trực tiếp | `/ty-le-keo-nha-cai-truc-tiep/` | Tỷ lệ của các trận đang đá: phút, tỷ số, chấp, tài xỉu, 1X2 và mức kèo trước trận để thấy thị trường đã tính lại bao nhiêu. | 20 |
| Ma trận nguồn giá | `/ma-tran-nguon-gia/` | Bảng nhiều nguồn cho từng trận: giá 1X2, tài xỉu, hai đội ghi bàn và biên của mỗi nguồn. | 120 |
| Tỷ lệ thay đổi | `/ty-le-thay-doi/` | Những trận có tỷ lệ đổi nhiều nhất từ lúc mở: nhóm giảm, nhóm tăng, nhóm đổi mức kèo, và cơ chế điều chỉnh đứng sau. | 120 |
| Tỷ lệ hiệp 1 và phụ | `/ty-le-hiep-1-va-phu/` | Tỷ lệ hiệp một, hai đội ghi bàn, lẻ chẵn và tỷ số chính xác của các trận sắp đá, kèm lý do các kèo này có biên rộng hơn. | 120 |
| Bảng chân sút | `/bang-chan-sut/` | Cầu thủ ghi nhiều bàn ở các giải được ghim: bàn, kiến tạo, trận, phút mỗi bàn, và cách một chân sút đi vào giá của trận. | 600 |
| Tỷ lệ bàn thắng | `/ty-le-ban-thang-giai/` | Số bàn mỗi trận, tỷ lệ trên 2.5 bàn, hai đội ghi bàn, chủ thắng, hòa, khách thắng của từng giải, tính từ các trận đã đá. | 600 |
| Kho video | `/kho-video/` | Bản tin và video tổng hợp trận đấu nhúng từ YouTube, sắp theo ngày đăng và danh sách phát của từng giải. | 600 |
| Bảng xếp hạng | `/bang-xep-hang-day-du/` | Bảng xếp hạng đầy đủ của các giải: trận, thắng, hòa, thua, bàn thắng bại, hiệu số, điểm và cách thị trường nhìn thứ hạng. | 600 |
| Kho giải đấu | `/kho-giai-dau/` | Danh mục giải bóng đá theo quốc gia, kèm cách nhận ra giải có thị trường sâu và giải có thị trường mỏng. | 600 |
| Chuyện tỷ lệ | `/chuyen-ty-le/` | Toàn bộ bài viết: soi kèo, nhận định trước trận, bài giải thích cơ chế giá và các bảng tính mẫu có đáp số. | 300 |
| Trang trận | `/ma-tran-tran/{đội-nhà}-vs-{đội-khách}-{id}/` | Diễn biến, đội hình, thống kê, đối đầu, tỷ lệ kèo, kèo phụ | 30 |

Lịch, kết quả và tỷ lệ kèo xem được theo ngày: thêm ngày vào cuối địa chỉ, ví dụ `/lich-co-ty-le/{yyyy-mm-dd}/`.

## Trang thông tin

| Trang | Địa chỉ |
| --- | --- |
| Tỷ lệ kèo nhà cái là gì | `/ty-le-keo-nha-cai-la-gi/` |
| Cách đọc ma trận | `/cach-doc-ma-tran/` |
| Biên và giá công bằng | `/bien-va-gia-cong-bang/` |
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
| Soi kèo | `/category/soi-keo/` | Bài soi kèo trước trận: mức chấp, mốc tài xỉu, giá 1X2 và hướng điều chỉnh từ lúc mở, dựng từ dữ liệu của từng trận, tham khảo, 18+. |
| Nhận định | `/category/nhan-dinh/` | Nhận định về hai đội trước giờ bóng lăn: phong độ, thứ hạng, lịch đấu, đối đầu, kèm cách thị trường đang định giá trận đó, chỉ để tham khảo. |
| Chuyện của giá | `/category/chuyen-cua-gia/` | Cơ chế đứng sau một mức giá: giá ra đời thế nào, vì sao ngừng chào, vì sao trận nhỏ có biên rộng và giá phản ứng với tin tức ra sao. |
| Bảng tính mẫu | `/category/bang-tinh-mau/` | Năm bảng tính có số tự đặt để chép và thay số: giá công bằng, biên ghép, chi phí trên 100 đơn vị và trung bình có trọng số. |

Theme có sẵn 10 bài nền trong `content/posts/`.

## Bài tự sinh 60 ngày

Kích hoạt Tỷ Lệ Kèo Nhà Cái ngày nào thì tính 60 ngày từ ngày đó. Trong khoảng 15 phút đầu theme lên lịch đủ 120 bài:

| Giờ đăng | Loại bài | Số bài |
| --- | --- | --- |
| 09:00 | Soi kèo | 60 |
| 15:00 | Nhận định | 60 |

- **Chọn trận:** lấy từ lịch thi đấu của nguồn dữ liệu, giải lớn trước. Theme không ghi sẵn đội hay ngày nào.
- **Cập nhật bài:** bài còn xa có nội dung khung. Từ 3 ngày trước giờ đăng, bài viết lại theo phong độ, đối đầu và giá mới; trận hoãn thì đổi trận khác.
- **Bài bạn đã sửa tay:** không bị ghi đè.
- **Xem tiến độ:** **Tỷ Lệ Kèo Nhà Cái → Lịch bài viết**; có nút **Chạy ngay**, nút tính lại 60 ngày từ hôm nay và lựa chọn 1 hoặc 2 bài mỗi ngày.

## Logo, favicon, ảnh

| Loại | File | Cỡ (px) | Dùng ở |
| --- | --- | --- | --- |
| Logo | `assets/img/logo.webp` | 472×120 | Đầu trang, chân trang, trang đăng nhập |
| Favicon | `favicon.ico` | 16, 32, 48 | Thẻ trình duyệt, kết quả tìm kiếm |
| Icon | `favicon-192.png`, `favicon-512.png` | 192×192, 512×512 | Android, dữ liệu Organization |
| Icon Apple | `favicon-180.png` | 180×180 | Màn hình chính iPhone, iPad |
| Ảnh chia sẻ | `og-default.jpg` | 1200×630 | Trang không có ảnh riêng |

- **Đổi logo, favicon:** tải ảnh lên ở **Tỷ Lệ Kèo Nhà Cái → Giao diện** hoặc Giao diện → Tùy biến → Nhận dạng website; ảnh của bạn được ưu tiên hơn ảnh của theme.
- **Ảnh bài viết:** theme tự vẽ ảnh đại diện 1200×675 (JPEG) theo màu của Tỷ Lệ Kèo Nhà Cái và lưu vào Thư viện. WordPress cắt thêm cỡ nhỏ và in `srcset`.
- **Thuộc tính ảnh:** tên file lấy từ tiêu đề không dấu; `alt`, `title`, `width`, `height` được điền tự động. Logo đội ghi `alt="Logo …"`, cờ ghi `alt="Cờ …"`.
- **Bài đã có ảnh đại diện:** theme giữ nguyên, không vẽ đè.

## Nguồn dữ liệu

- **Nguồn:** `https://api.383.im/football/` (tỷ số, lịch, kết quả, tỷ lệ kèo, bảng xếp hạng, video); ảnh đội, giải, cờ từ `https://img.383.im/`. Đổi nguồn ở **Giao diện → Nguồn dữ liệu**.
- **Làm mới:** trận đang đá 30 giây, lịch 10 phút, bảng xếp hạng 15 phút. Hết hạn thì trang vẫn hiện bản cũ ngay và tải bản mới ngầm.
- **Khi nguồn lỗi:** dùng bản lưu gần nhất; chưa có bản lưu thì báo “tạm thời gián đoạn”.
- **Mức kèo:** lấy mức chấp và mức tài xỉu mà nhiều nguồn dùng nhất; trận chưa có mức hợp lệ hiện “—”. Tên nguồn giá ghi đúng như nguồn dữ liệu cung cấp.
- **Màu giá:** tăng xanh, giảm đỏ. Tỷ lệ chỉ để tham khảo, 18+.
- **REST:** `/wp-json/tln/v1/`

## Cài đặt

1. Cài theme cha **GeneratePress**, không cần kích hoạt.
2. Chép thư mục `050-tylekeonhacai/` vào `wp-content/themes/` rồi kích hoạt **050-Tỷ Lệ Kèo Nhà Cái**.
3. Cài đặt → Đường dẫn tĩnh: chọn **Tên bài viết**.
4. Cài đặt → Tổng quan: đặt tên website, múi giờ Việt Nam. Đăng ký thành viên đang bật sẵn, tắt ở màn **Thành viên** của theme.
5. Cho phép máy chủ ghi vào `wp-content/`.

Trang, chuyên mục, bài nền và menu được tạo ngay khi kích hoạt. Nội dung của theme trước được cất lại và trở về khi bạn kích hoạt lại theme đó.

## Quản trị

Mọi màn hình nằm trong menu **Tỷ Lệ Kèo Nhà Cái** ở wp-admin:

| Màn hình | Dùng để |
| --- | --- |
| Tổng quan | Tình trạng website, lối vào các phần |
| Giao diện | Màu, chữ, bố cục, logo, SEO các trang chính, nguồn dữ liệu, mã chèn |
| Lịch bài viết | 60 ngày bài tự sinh |
| Thành viên | Đăng ký, đăng nhập bằng mã 6 số, bình luận, chat |
| Email | Trạng thái gửi thư, gửi thử |
| Nội dung | Trang, bài, chuyên mục và menu đi kèm theme |
| Dữ liệu | Kết nối nguồn, xóa bản lưu |

SMTP riêng (không bắt buộc) khai báo trong `wp-config.php`: `TLN_SMTP_HOST`, `TLN_SMTP_PORT`, `TLN_SMTP_SECURE`, `TLN_SMTP_USER`, `TLN_SMTP_PASS`, `TLN_SMTP_FROM`.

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
| `wp-content/cache/050-tylekeonhacai/` | Bản lưu dữ liệu, xóa lúc nào cũng được |
| `wp-content/tylekeonhacai-data/avatars/` | Ảnh đại diện thành viên, **cần sao lưu** |

```nginx
location ~ ^/wp-content/cache/050-tylekeonhacai/(data-|search/|scores/) { deny all; }
location ^~ /wp-content/cache/050-tylekeonhacai/chat/ { add_header Cache-Control "no-cache"; }
```

- **Cache trang, CDN:** giữ thời gian theo header theme gửi. Không cache `/wp-json/tlnc/v1/`, `/wp-admin/admin-ajax.php`, `/tai-khoan/` và các trang đăng nhập, đăng ký, mật khẩu.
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
