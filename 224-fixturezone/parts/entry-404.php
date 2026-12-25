<?php
defined('ABSPATH') || exit;
?>
<div class="s220-holder s220-document s220-document-lost">
    <p class="s220-restore-code" aria-hidden="true">404</p>
    <h1 class="s220-document-title">Không tìm thấy trang này</h1>
    <p class="s220-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s220_search_form(); ?>
    <nav class="s220-restore-links" aria-label="Các trang chính"><?php echo s220_menu_links('main'); ?></nav>
</div>
