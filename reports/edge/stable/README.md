# V1.0 · 339 child theme

STT hiển thị đi theo manifest, không suy từ tên thư mục kỹ thuật. Xem site/manifest/index.html và seal.json. Gói nội bộ và dữ liệu gốc chỉ lưu trên Mac. 139, 195, 220 vẫn có giới hạn nguồn.

## Khôi phục

Dùng checkout Private đã xác minh. Chạy PHP CLI 8.2+ với reports/recovery.php và một đường dẫn tuyệt đối mới ngoài document root để tái lập source từ các file dùng chung và tham chiếu theme. Chạy tương tự từng công cụ reports/owner-center.php, package-rc.php, package-builder-v1.php, package-center.php, static-demo-v11.php vào các thư mục mới riêng. Kiểm tra từng SHA. Không chạy trên website đang hoạt động. Ba file loại trừ của ID kỹ thuật 023, 035, 163 phải kiểm tra từ bản Local tin cậy trước khi sử dụng. Giữ bản Local riêng cho họ xoso-pro bị cảnh báo Gitleaks. Không tự thêm ngoại lệ. Khôi phục ảnh, font, nội dung, cấu hình Local, manifest đóng băng và dữ liệu được cấp quyền từ bản lưu riêng. GitHub một mình chưa đủ để dựng lại toàn bộ dữ liệu.

## Cập nhật chọn lọc

Khóa đúng ID và family. Sửa theme-src hoặc theme-100. Dựng đúng slug vào thư mục tạm bằng build.php, hoặc dùng THEME_STAGE và tools/build.php với number đọc từ site.json. Kiểm tra diff trước khi thay thế. Chạy kiểm tra WordPress, wizard, route, ảnh và fallback. Tạo lại đúng package và phần HTML liên quan khi cần. Không công bố ZIP INTERNAL_TEST_ONLY. Giữ nguyên các ZIP công khai đã duyệt cho tới khi có chứng cứ phân phối thay thế.

## Release

Dùng Mac tạo kit Local từ nguồn gallery và tài nguyên được phép, kiểm manifest, upload phiên bản bất biến bằng wrangler versions upload, giữ binding đang có. Không dùng trực tiếp public.jsonc để upload vì cấu hình mail riêng và dữ liệu dựng được giữ ngoài Git. Cập nhật seal bằng UUID Cloudflare, hash nguồn, manifest và UUID rollback. Dùng Mac Backup Center, chờ SYNC_OK. Workflow chỉ chạy bằng workflow_dispatch trên main. Chạy validate trước. Chạy verify để kiểm trạng thái bằng token giới hạn trong Actions Secrets. Khi đổi version, quản trị viên đặt biến OWNER_RELEASE_SCOPE và nhập scope giống hệt theo mẫu worker:deploy:UUID:SHA256 của seal.json. Triển khai theme-staging trước, kiểm thử và lấy phê duyệt của chủ dự án trước khi đặt scope mới cho theme. Xóa biến sau mỗi lần. Dùng rollback và previous UUID cùng quy tắc nếu cần. Công cụ chỉ chuyển phiên bản đã có, từ chối sai binding, không tạo dịch vụ, không thay DNS hay ghi R2.

## Vận hành

LaunchAgent dev.1gom.theme.owner-center chạy sau khi tài khoản Mac đăng nhập, chỉ lắng nghe 127.0.0.1:24741. Kiểm tra launchctl print và lsof trước khi khởi động lại. Agent dev.1gom.theme.dq-monitor chạy mỗi giờ. Xem cảnh báo Data Quality Center và closure/monitor.ndjson. Khi mất API giữ bản lưu có nhãn, không tự build hoặc deploy. Đổi __HOME__ trong bản sao plist theo đường dẫn máy khôi phục trước khi nạp. Sau rollback kiểm manifest, HTTP, ảnh, phát video, nhãn dữ liệu và SHA-256 gói tải.
