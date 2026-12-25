<?php
defined('ABSPATH') || exit;
?>
<div class="s101-container s101-folio s101-folio-lost">
    <p class="s101-restore-code" aria-hidden="true">404</p>
    <h1 class="s101-folio-title">Không tìm thấy trang này</h1>
    <p class="s101-folio-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s101_search_form(); ?>
    <nav class="s101-restore-links" aria-label="Các trang chính"><?php echo s101_menu_links('main'); ?></nav>
</div>
