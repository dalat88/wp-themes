<?php
defined('ABSPATH') || exit;
?>
<div class="s289-container s289-leaf s289-leaf-lost">
    <p class="s289-rescue-code" aria-hidden="true">404</p>
    <h1 class="s289-leaf-title">Không tìm thấy trang này</h1>
    <p class="s289-leaf-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s289_search_form(); ?>
    <nav class="s289-rescue-links" aria-label="Các trang chính"><?php echo s289_menu_links('main'); ?></nav>
</div>
