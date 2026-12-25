<?php
defined('ABSPATH') || exit;
?>
<div class="s181-container s181-canvas s181-canvas-lost">
    <p class="s181-missing-code" aria-hidden="true">404</p>
    <h1 class="s181-canvas-title">Không tìm thấy trang này</h1>
    <p class="s181-canvas-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s181_search_form(); ?>
    <nav class="s181-missing-links" aria-label="Các trang chính"><?php echo s181_menu_links('main'); ?></nav>
</div>
