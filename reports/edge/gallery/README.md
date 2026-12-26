# demo.1gom.dev · Worker theme

Thư mục nguồn chính thức là theme-src/tools/gallery.

Giữ duy nhất Worker hiện hữu theme và tên miền demo.1gom.dev. Không tạo Worker hoặc bucket. Chỉ dùng R2 img/screenshot/001 đến 339 và data/theme/<STT>-<tên>.zip. Các phần HTML và asset được phục vụ bởi Workers Static Assets cùng phiên bản theme. Không sử dụng workflow phát hành cũ hoặc tài nguyên staging trên Cloudflare. STT lấy từ reports/theme-order.csv. Chứng cứ quyền là xác nhận của chủ dự án ngày 26/12/2026 cho giao diện, dữ liệu và phân phối. Không thay sổ QA nội bộ của ứng viên cũ.

## Tạo bản phát hành riêng

Dùng Python 3.11+, FontTools, Brotli, ImageMagick, Node và Wrangler đã đăng nhập đúng chủ tài khoản. Chọn thư mục OUT mới ngoài webroot. THEMES trỏ tới wp-content/themes, TOOLS trỏ theme-src/tools, STATIC trỏ static-demo-v1/current, CAPTURES trỏ thư mục nguồn của bản xuất chứa <ID>/routes.json, PACKAGES trỏ package-center/current. Bản đi kèm dùng dữ liệu ngày 26/12/2026. Không tự cập nhật nếu thay manifest, phiên bản hoặc giấy phép. Xác nhận lại quyền cho từng thay đổi.

1. Chạy pack.py với OUT để kiểm SHA và lấy lại href trong bản gốc. Tạo keys.json từ sample_slug theo STT và hash của 339 WebP bằng build.py OUT --images-only. Chạy packages.py với OUT để xác minh ZIP gốc qua Package Builder và tạo gói phân phối mới có thông báo bản quyền. Mã cài giữ nguyên từng byte. Nếu thiếu quyền hoặc bằng chứng font thì giữ khóa.
2. Chạy build.py với OUT. Kiểm Gitleaks cho mã nguồn và ZIP với max-archive-depth=1. Nếu cảnh báo chỉ ở các dòng checksum manifest, xác minh từng dòng bằng checkfindings.py OUT đường-dẫn-báo-cáo. Dừng khi có bất kỳ trường hợp nào chưa xác minh.
3. upload.py, distribute.py nhận OUT và CLOUDFLARE_ACCOUNT_ID. Chỉ ghi object mới, dừng nếu trùng tên khác nội dung. images.py xác minh SHA công khai. Không đưa secrets, output hay kho ảnh vào repo. Khi cập nhật phải duyệt phạm vi ghi riêng.
4. config.py OUT review và wrangler dev --local --ip 127.0.0.1 --port 24906 trong OUT. Kiểm tra với qa.py review, qa.py review all, test.cjs review, navigate.cjs review. Chỉ lúc thử tải Local dùng site/qa/005-bongda-tv.zip từ packages rồi chuyển hẳn thư mục qa ra ngoài site. Không phát hành site nếu chứa ZIP, dữ liệu riêng hoặc tệp ngoài danh sách. Thư ở Local chỉ kiểm đầu vào.
5. Trước khi triển khai phải xác minh Worker theme tồn tại, tên miền, bản đang chạy, kết quả staging, quyền và các tuyến email. config.py OUT public cần DEST của tuyến admin@1gom.dev. Chỉ tạo cấu hình riêng ngoài repo. Giữ secret DEST, không ghi địa chỉ chuyển tiếp vào báo cáo. Dùng Wrangler cho chính theme, không dùng workers.dev. Kiểm lại với verify.py OUT, qa.py public, test.cjs public và navigate.cjs public. Rollback theo version đã ghi trước khi triển khai.

Trạng thái STATIC dùng HTML lưu, API và API_DETAIL cập nhật phần được hỗ trợ, UNAVAILABLE báo thiếu dữ liệu. Không coi phản hồi 200 là đủ bằng chứng API toàn bộ. Giới hạn tốc độ theo IP, không cho khách chỉ định upstream. Khi cập nhật cần kiểm cả API, 404, thao tác UI, menu, fallback, ngày và hash ZIP.

Kiểm tra sau sửa tỷ lệ và BXH ngày 26/12/2026 bằng market-test.cjs review rồi market-test.cjs public từ thư mục bằng chứng. Đối chiếu ngày ở dòng đầu 7M, thao tác chuyển ngày, logo giải và đội đã giải mã, CSP và cảnh báo sandbox. Toolbar dùng Shadow DOM trên trang trực tiếp. Adapter chỉ đọc JSON hợp lệ theo contract từ binding PACKAGES của bucket data, sau đó dùng api.383.im khi thiếu bản mới. Không đồng bộ ZIP hoặc ghi dataset vào R2 khi sửa renderer.

## Shared Live · RC Local 26/12/2026

Dùng assemble.py cùng contracts.json và fixture-index.json đã đối chiếu với route WordPress. Hai tệp chứa cấu hình định tuyến và ID, không chứa nội dung trận. fixture-index.py chỉ trích xuất một phần từ cache, không ghi đè chỉ mục phát hành bằng kết quả chưa đối chiếu. Khi đổi catalog, xác minh lại ID giải, hai đội, ngày và mùa theo nguồn trước khi thay chỉ mục.

Kiểm tra Local qua qa.py review all, qa.py review và verify-live.py với thư mục bằng chứng. API_SUMMARY bao gồm lịch, cache còn hiệu lực, thông tin đang đấu hoặc bảng mùa trước. Đọc nhãn thời gian trên từng khối. Chỉ dùng bản sạch để phát hành sau khi duyệt, không đưa site/samples, cache, tệp kiểm thử hoặc dữ liệu gốc lên GitHub. Chỉ mục và nội dung API tách riêng. Không chạy upload.py hoặc distribute.py để cập nhật bộ đọc.

## Bản vá ZIP 1.6.2

Sau khi tạo gói 1.6.1 đã xác minh, chạy patch162.py với thư mục ZIP gốc, thư mục vá mới và đường dẫn packages.json gốc. Công cụ chỉ xử lý 119 gói dùng bộ đọc hậu tố cũ. Chỉ mục chỉ chứa ID và ngày. Giữ nguyên quyền API, yêu cầu bật API trong WordPress và giấy phép từng tài nguyên. Kiểm thử kích hoạt, cache trống, lịch thay thế và chi tiết trận trong WordPress riêng. Đối chiếu checksum và quét Gitleaks trước khi phát hành.

Chạy package-overlay.py với thư mục Worker sạch gốc, thư mục vá và đích mới. Chỉ chuyển bản phân phối sau khi kiểm chứng 119 object mới dưới data/theme. Gói 1.6.1 ban đầu dùng để phục hồi, không trộn manifest cũ vào lần phát hành mới.
