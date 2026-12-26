# 1GOM · phát hành thủ công

GitHub Actions → 1GOM release → Run workflow trên main. Validate staging và production in cùng digest. Không có push trigger. STT quyết định URL. ID kỹ thuật quyết định quyền. rights.json rỗng khóa toàn bộ. Không chép ZIP thử nghiệm vào release.

Chỉ cập nhật bản ghi catalog của ID đã đổi sau khi build, xuất demo, kiểm QA và kiểm tra manifest từ Owner Center. Không đưa hồ sơ gốc vào Git. Dùng mã bằng chứng cho proof. Sau khi qua gate Owner Center, rights.json theo ID cần build, stt, visual_approved, proof và targets. Demo cần demo, snapshot_allowed, assets_allowed, api_demo_allowed, screenshots_allowed, pages ánh xạ URL thư mục sang SHA-256, assets là đường dẫn /assets/<hash>.<ext>, shots là hai đường dẫn desktop/mobile. ZIP cần package, redistribution, api_distribution_verified, public_sha và slug. Đưa riêng từng object đã được phép vào private Release edge-<16 ký tự đầu SHA>, tên file SHA đầy đủ. Không đưa nguyên output. Tất cả trang còn phục vụ phải nằm trong manifest. Object R2 theo hash được đọc kiểm tra và chỉ tải lên khi thiếu.

STAGING_ACCESS và CLOUDFLARE_API_TOKEN là Secrets. CLOUDFLARE_ACCOUNT_ID là variable. Chỉ đặt STAGING_SHA sau duyệt. Deploy staging với digest tương ứng, sau đó verify. Production cần PRODUCTION_SHA và DNS_CUTOVER bằng demo.1gom.dev:<digest> sau khi xác minh DNS, sao lưu cấu hình cũ, kiểm tra quyền, bucket riêng tư và duyệt thay website hiện hữu. Chạy deploy production cùng digest và verify. Không dùng --force. Xóa biến duyệt sau phát hành.

Rollback cần source manifest của bản trước đã được xác nhận lại quyền, biến SHA tương ứng, ROLLBACK_SCOPE bằng <host>:<version UUID>:<digest>, operation rollback và previous bằng UUID. Giữ các object cũ trong R2. Lần chuyển DNS đầu tiên cần khôi phục riêng DNS cũ nếu quay về website gốc. Không coi rollback Worker là phục hồi DNS.

## Production khóa toàn bộ · chỉ trong hạn mức miễn phí

Cấu hình có hiệu lực được release.py tạo trong thư mục tạm. Khi chưa phát hành demo và ZIP, production dùng Workers Static Assets thuần, route demo.1gom.dev/* trên DNS proxied hiện hữu, không thay DNS hay origin. Không có Worker tính phí theo request, không binding R2 production. 404-page báo Chưa phát hành. Chặn mọi plan có nội dung trên production cho đến khi có quyết định riêng về ngân sách và quyền. Staging giữ Worker, xác thực và hai binding riêng. Rollback về website trước lần chuyển đầu bằng cách gỡ duy nhất route demo.1gom.dev/* của owner-demo-production, không xóa record hoặc Worker khác.
