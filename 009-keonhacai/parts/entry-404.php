<?php
defined('ABSPATH') || exit;
?>
<div class="s222-holder s222-document s222-document-lost">
    <p class="s222-recover-code" aria-hidden="true">404</p>
    <h1 class="s222-document-title">Không tìm thấy trang này</h1>
    <p class="s222-document-lead">Đường dẫn có thể đã đổi, hoặc dữ liệu của ngày bạn chọn không còn được giữ.</p>
    <?php echo s222_search_form(); ?>
    <nav class="s222-recover-links" aria-label="Các trang chính"><?php echo s222_menu_links('main'); ?></nav>
</div>
