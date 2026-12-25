<?php
defined('ABSPATH') || exit;
?>
<div class="s160-envelope s160-document s160-document-lost">
    <p class="s160-missing-code" aria-hidden="true">404</p>
    <h1 class="s160-document-title">Không tìm thấy trang này</h1>
    <p class="s160-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s160_search_form(); ?>
    <nav class="s160-missing-links" aria-label="Các trang chính"><?php echo s160_menu_links('main'); ?></nav>
</div>
