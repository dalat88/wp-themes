<?php
defined('ABSPATH') || exit;
?>
<div class="s211-envelope s211-folio s211-folio-lost">
    <p class="s211-restore-code" aria-hidden="true">404</p>
    <h1 class="s211-folio-title">Không tìm thấy trang này</h1>
    <p class="s211-folio-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s211_search_form(); ?>
    <nav class="s211-restore-links" aria-label="Các trang chính"><?php echo s211_menu_links('main'); ?></nav>
</div>
