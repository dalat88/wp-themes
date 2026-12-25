<?php
defined('ABSPATH') || exit;
?>
<div class="s201-outer s201-canvas s201-canvas-lost">
    <p class="s201-restore-code" aria-hidden="true">404</p>
    <h1 class="s201-canvas-title">Không tìm thấy trang này</h1>
    <p class="s201-canvas-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s201_search_form(); ?>
    <nav class="s201-restore-links" aria-label="Các trang chính"><?php echo s201_menu_links('main'); ?></nav>
</div>
