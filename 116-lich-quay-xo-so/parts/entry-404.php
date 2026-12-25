<?php
defined('ABSPATH') || exit;
?>
<div class="s168-holder s168-document s168-document-lost">
    <p class="s168-rescue-code" aria-hidden="true">404</p>
    <h1 class="s168-document-title">Không tìm thấy trang này</h1>
    <p class="s168-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s168_search_form(); ?>
    <nav class="s168-rescue-links" aria-label="Các trang chính"><?php echo s168_menu_links('main'); ?></nav>
</div>
