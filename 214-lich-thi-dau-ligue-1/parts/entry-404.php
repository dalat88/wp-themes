<?php
defined('ABSPATH') || exit;
?>
<div class="s120-holder s120-document s120-document-lost">
    <p class="s120-restore-code" aria-hidden="true">404</p>
    <h1 class="s120-document-title">Không tìm thấy trang này</h1>
    <p class="s120-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s120_search_form(); ?>
    <nav class="s120-restore-links" aria-label="Các trang chính"><?php echo s120_menu_links('main'); ?></nav>
</div>
