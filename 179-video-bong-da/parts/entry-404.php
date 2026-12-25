<?php
defined('ABSPATH') || exit;
?>
<div class="s150-envelope s150-sheetpage s150-sheetpage-lost">
    <p class="s150-missing-code" aria-hidden="true">404</p>
    <h1 class="s150-sheetpage-title">Không tìm thấy trang này</h1>
    <p class="s150-sheetpage-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s150_search_form(); ?>
    <nav class="s150-missing-links" aria-label="Các trang chính"><?php echo s150_menu_links('main'); ?></nav>
</div>
