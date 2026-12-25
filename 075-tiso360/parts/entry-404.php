<?php
defined('ABSPATH') || exit;
?>
<div class="s204-container s204-sheetpage s204-sheetpage-lost">
    <p class="s204-restore-code" aria-hidden="true">404</p>
    <h1 class="s204-sheetpage-title">Không tìm thấy trang này</h1>
    <p class="s204-sheetpage-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s204_search_form(); ?>
    <nav class="s204-restore-links" aria-label="Các trang chính"><?php echo s204_menu_links('main'); ?></nav>
</div>
