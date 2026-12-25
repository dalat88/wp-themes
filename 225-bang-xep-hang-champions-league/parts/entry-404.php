<?php
defined('ABSPATH') || exit;
?>
<div class="s123-holder s123-sheetpage s123-sheetpage-lost">
    <p class="s123-forgot-code" aria-hidden="true">404</p>
    <h1 class="s123-sheetpage-title">Không tìm thấy trang này</h1>
    <p class="s123-sheetpage-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s123_search_form(); ?>
    <nav class="s123-forgot-links" aria-label="Các trang chính"><?php echo s123_menu_links('main'); ?></nav>
</div>
