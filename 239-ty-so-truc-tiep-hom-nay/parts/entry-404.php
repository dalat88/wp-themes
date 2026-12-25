<?php
defined('ABSPATH') || exit;
?>
<div class="s104-holder s104-canvas s104-canvas-lost">
    <p class="s104-rescue-code" aria-hidden="true">404</p>
    <h1 class="s104-canvas-title">Không tìm thấy trang này</h1>
    <p class="s104-canvas-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s104_search_form(); ?>
    <nav class="s104-rescue-links" aria-label="Các trang chính"><?php echo s104_menu_links('main'); ?></nav>
</div>
