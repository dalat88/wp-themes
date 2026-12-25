<?php
defined('ABSPATH') || exit;
?>
<div class="s270-holder s270-leaf s270-leaf-lost">
    <p class="s270-missing-code" aria-hidden="true">404</p>
    <h1 class="s270-leaf-title">Không tìm thấy trang này</h1>
    <p class="s270-leaf-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s270_search_form(); ?>
    <nav class="s270-missing-links" aria-label="Các trang chính"><?php echo s270_menu_links('main'); ?></nav>
</div>
