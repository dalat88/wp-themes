<?php
defined('ABSPATH') || exit;
?>
<div class="s215-holder s215-leaf s215-leaf-lost">
    <p class="s215-rescue-code" aria-hidden="true">404</p>
    <h1 class="s215-leaf-title">Không tìm thấy trang này</h1>
    <p class="s215-leaf-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s215_search_form(); ?>
    <nav class="s215-rescue-links" aria-label="Các trang chính"><?php echo s215_menu_links('main'); ?></nav>
</div>
