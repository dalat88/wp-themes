<?php
defined('ABSPATH') || exit;
?>
<div class="s256-holder s256-leaf s256-leaf-lost">
    <p class="s256-missing-code" aria-hidden="true">404</p>
    <h1 class="s256-leaf-title">Không tìm thấy trang này</h1>
    <p class="s256-leaf-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s256_search_form(); ?>
    <nav class="s256-missing-links" aria-label="Các trang chính"><?php echo s256_menu_links('main'); ?></nav>
</div>
