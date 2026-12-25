<?php
defined('ABSPATH') || exit;
?>
<div class="s280-envelope s280-leaf s280-leaf-lost">
    <p class="s280-recover-code" aria-hidden="true">404</p>
    <h1 class="s280-leaf-title">Không tìm thấy trang này</h1>
    <p class="s280-leaf-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s280_search_form(); ?>
    <nav class="s280-recover-links" aria-label="Các trang chính"><?php echo s280_menu_links('main'); ?></nav>
</div>
