# Thư viện giao diện 339

Nguồn chuẩn ở theme-src/tools/gallery. Thư mục reports/edge/gallery trong WP Themes dành cho Backup Center. Dùng bảng reports/theme-order.csv, chỉ hiện sample_slug. Không sửa thư mục WordPress, không dùng lại workflow owner-release cũ cho Worker theme. GitHub Private bảo toàn source. Việc phát hành hiện chạy thủ công bằng Wrangler đã đăng nhập, không deploy khi push.

Chạy với THEMES trỏ wp-content/themes, CLOUDFLARE_ACCOUNT_ID của repo và đường dẫn OUT tới một thư mục tạm riêng bên ngoài webroot. Cần Python 3.11+, ImageMagick 7, Wrangler 4 và Playwright của dự án. build.py kiểm tra rights rỗng, dừng nếu có thay đổi phạm vi. Gói chỉ chứa ảnh bìa và metadata. Tệp media nằm ngoài site.

1. python3 build.py "$OUT" rồi python3 upload.py "$OUT". Bucket riêng theme-gallery-1gom-339, chỉ ghi hash thiếu. Không bật r2.dev.
2. python3 config.py "$OUT" review. Từ OUT chạy wrangler deploy với --secrets-file trỏ file staging-access.json hiện có ngoài repo. Chạy verify.py review "$OUT" và node test.cjs review tại thư mục báo cáo riêng. Form staging kiểm tra đầu vào và trả 204, không gửi email.
3. Kiểm tra phiên bản theme đang phục vụ đúng duy nhất demo.1gom.dev. Xác định lại đích chuyển thư đã xác minh cho admin@1gom.dev. Với DEST chỉ ở môi trường riêng, chạy config.py "$OUT" public. Không lưu cấu hình sinh ra hoặc stdout chứa địa chỉ riêng vào Git. Cấp secret DEST cùng đích qua --secrets-file tạm quyền 0600. Chỉ deploy đúng bản đã qua staging và được duyệt. Chạy verify.py public "$OUT" và node test.cjs public. Không gửi thư khách thật trong kiểm thử tự động. Chỉ 202 khi binding chấp nhận gửi.
4. Nếu lỗi, dùng wrangler rollback với version ID đã ghi nhận trước đó cho đúng Worker theme. Không xóa DNS, bucket hay phiên bản cũ. Định kỳ kiểm tra lại đích email khi thay đổi Email Routing. Nếu bản tiếp theo có quyền demo hoặc gói tải, cần nối renderer và kiểm tra phân phối riêng.

Ảnh xem trước dùng /cover/<sample_slug>.webp, ảnh lưới dùng Static Assets theo hash. Người dùng có thể yêu cầu thông báo tải. Không có ZIP hay dữ liệu API trong bản này.
