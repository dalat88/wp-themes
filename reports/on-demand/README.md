# On-demand · Local 339

Cần Theme Center 24720, cache 24721, Static Demo V1.0 và công cụ publish.py v11, Miniflare trong Wrangler và thư mục hybrid-pilot cùng cấp. Chạy từ ~/Public/theme/theme-src/tools/on-demand bằng `node run.cjs`. Mở http://127.0.0.1:24896/ và dừng bằng Ctrl+C của đúng tiến trình. Không thêm reverse proxy công khai. Chỉ dùng nội bộ. Không đưa các kết quả test, bộ cache hay tệp HTML lên GitHub.

Từ thư mục lưu bằng chứng riêng bên ngoài webroot, chạy lần lượt

```sh
src="$HOME/Public/theme/theme-src/tools/on-demand"
node "$src/check.cjs"
node "$src/matrix.cjs" >matrix.ndjson
node "$src/browser.cjs" >browser.ndjson
node "$src/edge-check.cjs"
python3 "$src/report.py"
```

Worker chính dùng PAGES để chuyển GET hợp lệ sang WordPress Local theo slug và kiểm X-Child, X-Build. FEED chỉ đọc lịch và live bóng đá qua 24721. STATIC cung cấp asset theo SHA-256. SNAPSHOT chỉ đọc trang có checksum đúng vào R2 BASELINE mô phỏng khi renderer lỗi. Không thay trang truy vấn bằng trang chủ. Xem trạng thái ở X-Render-Mode, X-Render-Cache và X-Data-As-Of. Cờ CHECK_URL yêu cầu xem xét thủ công chuỗi URL.

edge.mjs là thử nghiệm riêng cho năm pilot dùng HTMLRewriter, FEED và R2 không có PAGES. edge-check.cjs nạp chín HTML kiểm checksum vào bộ nhớ Local. Không có quyền public. Rate limit, cache và single flight trong Worker áp dụng theo isolate, chưa kiểm tra phân tán. Không đổi MODE để mở public.
