<?php
defined('ABSPATH') || exit;
?>
<div class="s300-outer s300-document s300-document-lost">
    <p class="s300-rescue-code" aria-hidden="true">404</p>
    <h1 class="s300-document-title">Không tìm thấy trang này</h1>
    <p class="s300-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s300_search_form(); ?>
    <nav class="s300-rescue-links" aria-label="Các trang chính"><?php echo s300_menu_links('main'); ?></nav>
</div>
