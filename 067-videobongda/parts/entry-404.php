<?php
defined('ABSPATH') || exit;
?>
<div class="s245-casing s245-sheetpage s245-sheetpage-lost">
    <p class="s245-rescue-code" aria-hidden="true">404</p>
    <h1 class="s245-sheetpage-title">Không tìm thấy trang này</h1>
    <p class="s245-sheetpage-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s245_search_form(); ?>
    <nav class="s245-rescue-links" aria-label="Các trang chính"><?php echo s245_menu_links('main'); ?></nav>
</div>
