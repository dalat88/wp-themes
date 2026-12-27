# WP Themes · 339 website

Repo Private theo dõi trực tiếp wp-content/themes trên Mac. STT demo và ID kỹ thuật có thể khác. Tra reports/theme-order.csv, theme-ids.json và contracts.json trước khi sửa. Xem AGENTS.md. Không dùng nhánh thử nghiệm để ghi đè bản đang chạy.

## Khôi phục mã nguồn trên máy mới

Từ bản clone Private tin cậy, dùng Python 3.11+ trong thư mục gốc. Chọn đích mới ngoài checkout và ngoài webroot, trống tối thiểu 3 GB.

```sh
python3 reports/restore.py "$HOME/theme-work"
cd "$HOME/theme-work"
export H="$PWD" R="$PWD/app/public" T="$PWD/app/public/wp-content/themes"
export LAB="$H/phase2-local" Q="$H/doi-soat/data-quality-339-20261227"
export V="$Q/video/stable/public" L="$H/package-center/releases/dq-20261227-110903"
cd theme-src/phase2/branch/smart-articles
python3 -c "import inventory; print(len(inventory.sites),len(inventory.ids))"
php -l engine.php
node --check "$LAB/production/deploy/worker.mjs"
```

Kết quả mong đợi 339 và 308. Công cụ đọc dữ liệu từ các bộ nguồn PHP dạng CLI, kiểm tra hash, sao chép cây theme và ghi restored-source.json. Không khởi động website, không deploy. Cần PHP CLI 8.2+, Node 22+, Wrangler và các phụ thuộc kiểm thử khi chạy công cụ tương ứng.

## Tiếp tục công việc

- theme-src/families, lib, sites và theme-100/core, engine, engine2, sites là nguồn chỉnh sửa. Kiểm tra đường dẫn tuyệt đối, đặc biệt LIVE, STAGE trong theme-100/tools/build.php, trước khi build vào sandbox. Không chạy build hàng loạt.
- theme-src/phase2/branch/smart-articles chứa engine, adapter, registry, QA, build và release. phase2-local/production/deploy là mã Worker đang phát hành. phase2-local/filters/worker chứa riêng bốn tệp thay đổi Local, chưa deploy. Dùng filters.py trên bản sao để kết hợp khi đã có đủ metadata. Không lấy bản Local làm bản phát hành.
- live-center chứa source Theme Center. Đọc README.md của công cụ, đổi đường dẫn Mac và cấp lại cấu hình riêng trước khi khởi động. Hai CSV phục hồi chỉ có cột cần cho prepare.py. Không dùng làm báo cáo lịch sử.
- static-demo-v1/exporter và tools, package-local-v1/tools, package-center/tools, rc-manager và owner-center chứa bộ xuất demo, đóng gói, kiểm thử và quản lý. reports/edge/stable là baseline V1. Kiểm tra workflow trước mọi thao tác phát hành.
- Không tự khởi chạy các lệnh ghi database, update, deploy hay rollback. Kiểm tra quyền phân phối riêng. Xem phase2-local/production/release-manifest.json và tracker.csv.

## Phần lưu riêng

Ba ngoại lệ bảo mật theo ID kỹ thuật 023, 035, 163 được liệt kê khi khôi phục. Phải xử lý bằng nguồn Local tin cậy, gồm module thống kê dùng chung xoso-pro. Không tắt Gitleaks hay tự gỡ ngoại lệ. Một số ảnh và font gốc phải khôi phục riêng.

Các tệp sinh tự động có cảnh báo Gitleaks được giữ ngoài Git. Để kiểm tra đủ import Worker khi có bản bàn giao Local tin cậy, chạy từ gốc clone với đích mới khác.

```sh
python3 reports/restore.py "$HOME/theme-with-metadata" --artifacts /path/to/phase2-local/production
```

Lệnh này chỉ đọc manifest.json và deploy/{routes.json,keys.json,site/index.html}, đối chiếu SHA-256 với bản khóa. Có thể tạo lại các đầu vào từ theme-src/tools/gallery khi đủ nguồn. Các bundle HTML, bài viết, dữ liệu API thô, ảnh phân phối, ZIP, MySQL, cấu hình mật, token, logs, cache và WordPress Core không nằm trong bộ phục hồi mã nguồn. Cài lại hoặc phục hồi riêng trước khi dựng website đầy đủ.

## Duy trì

Mac Backup Center chịu trách nhiệm commit, kiểm tra bảo mật, push và xác minh. Sau khi xuất lại các bộ nguồn thành phần, chạy theme-src/tools/recovery/export.py để kiểm tra và dùng --publish để cập nhật bộ phục hồi tại đúng thư mục theme trên máy gốc. Đối chiếu kết quả với checkout đã SYNC_OK. Công cụ này không thay thế Backup Center.

