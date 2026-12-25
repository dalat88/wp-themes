# WP Themes · Quy định làm việc lâu dài

Sửa ở theme-src hoặc theme-100 rồi build đúng ID vào wp-content/themes. Kiểm tra khóa Claude trước khi sửa, giữ nguyên ID và chạy thử trên Theme Center Local. Không lấy V2 ghi đè bản chính thức.

## QUY ĐỊNH BẮT BUỘC — GITHUB AUTO BACKUP

Hệ thống Mac Backup Center đã được thiết lập để tự động sao lưu mã nguồn lên GitHub Private mỗi 5 phút.

### 1. Cấu trúc hệ thống

| Dự án | Thư mục Backup GitHub |
|---|---|
| AI | `/Users/user/Downloads/AI/github/` |
| FIM | `/Users/user/Downloads/fim/fim-github/` |
| WP Themes | `/Users/user/Public/theme/app/public/wp-content/themes/` |
| KQXS Sonic | `/Users/user/Public/news/app/public/wp-content/plugins/` |

### 2. Quy định khi phát triển

Sau mỗi lần tạo, sửa đổi, bổ sung, refactor hoặc hoàn thành một nhóm công việc:

- Bắt buộc cập nhật mã nguồn tương ứng vào thư mục Backup GitHub.
- Đồng bộ cả file mới, file thay đổi, file đổi tên và file mã nguồn không còn sử dụng.
- Không để thư mục backup chứa phiên bản code cũ.
- Không chỉ cập nhật báo cáo Markdown mà bỏ quên mã nguồn thực tế.
- Không thay đổi đường dẫn các thư mục backup đã thống nhất.

### 3. Riêng dự án AI và FIM

Xây dựng công cụ `export_github.py` để tự động tạo và cập nhật bộ source sạch từ dự án gốc.

Công cụ phải:

- Sử dụng danh sách đường dẫn và quy tắc lọc rõ ràng.
- Giữ nguyên cấu trúc bộ source sạch hiện tại.
- Chỉ đồng bộ mã nguồn, cấu hình an toàn, tài liệu, công cụ build và các thành phần cần thiết để khôi phục dự án.
- Tuyệt đối không sao chép toàn bộ dự án gốc một cách thiếu kiểm soát.
- Không đưa ảnh phim, database, RAW data, nội dung hàng loạt, cache, logs, secrets, token, API Key hay file build lên GitHub.
- Giữ nguyên phạm vi loại trừ Adult của FIM hiện tại.
- Kiểm tra file thiếu, file dư và file không còn sử dụng.
- Không xóa hoặc thay đổi dữ liệu của dự án gốc.
- Giữ nguyên `.git` hiện có trong thư mục source sạch.
- Chống xung đột với Backup Center đang chạy bằng cơ chế khóa chung tại `~/backup-system/state/run.lock` trong lúc cập nhật bộ source sạch.

Sau mỗi nhóm công việc, bắt buộc chạy công cụ export và kiểm tra kết quả trước khi báo hoàn thành.

### 4. WP Themes và KQXS Sonic

Hai dự án này được Backup Center theo dõi trực tiếp.

Chỉ cần chỉnh sửa đúng thư mục dự án hiện tại, không tạo thêm thư mục backup trùng lặp.

Nếu sửa file đang bị loại trừ vì cảnh báo bảo mật, phải báo rõ để chủ dự án xử lý.

### 5. Quy định bảo mật

Mac Backup Center chịu trách nhiệm commit, quét secrets, push và xác minh GitHub.

Claude và Codex không được:

- Tự động force push.
- Tự động pull hoặc reset dự án.
- Xóa Git history.
- Tắt Gitleaks hoặc bỏ qua cảnh báo bảo mật.
- Thay đổi quyền Private Repository.
- Deploy website, Worker, VPS hoặc R2 khi chưa được yêu cầu.

### 6. Điều kiện hoàn thành task

Một task chỉ được xem là hoàn thành khi:

1. Đã sửa mã nguồn dự án.
2. Đã kiểm thử chức năng.
3. Đã cập nhật source sạch tương ứng nếu có.
4. Đã kiểm tra không chứa dữ liệu hoặc thông tin nhạy cảm.
5. Đã báo cáo trạng thái `GITHUB_BACKUP_READY`.

Đây là quy trình bắt buộc và lâu dài, không phải yêu cầu chỉ thực hiện một lần.

Trước khi bàn giao, kiểm tra mục exclude của dự án trong ~/backup-system/projects.json. GITHUB_BACKUP_READY xác nhận bản Local sẵn sàng cho Mac Backup Center. Chỉ báo đã có trên GitHub khi Backup Center xác minh.
