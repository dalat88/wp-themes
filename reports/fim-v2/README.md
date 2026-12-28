# FIM / Movies / Streaming

Phạm vi Local. Giữ nguyên 339 mục gốc (338 KEEP, 205 cần xác minh). ID 351–362 và slug 351-fim-002 đến 362-fim-013 dành cho nhóm riêng. Không trộn số hiệu mẫu với ID blog. manifest.json đi kèm ghi SHA-256 theo từng cây file. Registry phụ được tạo bởi v2/wp-build.py từ fim-studio. Giữ các ID này khi phát triển batch khác.

## Tái tạo trong lab đã cài GeneratePress

Từ fim-studio chạy npm run build và npm run build:wp rồi python3 v2/wp-build.py --verify. Bản preview không dùng switch_theme, không chạy import và không đưa dữ liệu vào wp_posts. Core templates.php được lấy từ theme-src/families/_core. Preview dùng preview.php qua MU plugin và đọc các khóa HTTPS GET đúng thư mục của FIM. Giữ WP_HTTP_BLOCK_EXTERNAL và giới hạn ngoại lệ đúng nhánh GET fim_theme. Không sao chép wp-config hoặc secret.

Chạy python3 integrate-local.py trong đúng lab nếu đã dựng lại live-center từ mẫu ban đầu. Script chỉ nối menu, preview và allowlist trên lab. Preview Local tại http://127.0.0.1:24720/?fim_group=1 cần Studio cổng 5277. Dùng loopback, không đặt iframe này lên mạng. Các theme cũ vẫn theo registry.json và manifest gốc.

## Hoàn tác và bàn giao

Dùng python3 integrate-local.py --undo để gỡ thay đổi ở catalog, tc.php, MU và allowlist. Giữ nguyên gói child để đối chiếu. Tắt Studio sau khi dừng preview. Nguồn nhóm trong theme-src/fim-v2, các child trong live-center/site/wp-content/themes. Khi chuyển sang repo wp-themes cần đối chiếu lại ID và luồng đóng gói của Owner Center. Không ghi đè manifest 339 hay dùng file Local làm Worker public. Xác nhận quyền nội dung cho phạm vi demo trước khi phát hành.
