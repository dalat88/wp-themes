<?php
defined('ABSPATH') || exit;
?>
<div class="s162-holder s162-view s162-view-lost">
    <p class="s162-restore-code" aria-hidden="true">404</p>
    <h1 class="s162-view-title">Không tìm thấy trang này</h1>
    <p class="s162-view-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s162_search_form(); ?>
    <nav class="s162-restore-links" aria-label="Các trang chính"><?php echo s162_menu_links('main'); ?></nav>
</div>
