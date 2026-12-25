<?php
defined('ABSPATH') || exit;
?>
<footer class="s152-end">
    <div class="s152-holder">
        <div class="s152-end-sign">
            <?php echo s152_brand(); ?>
            <p><?php echo esc_html(S152_SITE['about']); ?></p>
        </div>
        <div class="s152-end-lines"><?php echo s152_foot_columns(); ?></div>
        <div class="s152-end-small">
            <p>© <?php echo esc_html(s152_time('Y') . ' ' . S152_SITE['brand']); ?>. Trang đọc kết quả độc lập, không trực thuộc công ty xổ số hay hội đồng quay số của tỉnh nào.</p>
            <?php echo s152_nav('legal', 's152-lawbox', 'Chính sách'); ?>
        </div>
    </div>
</footer>
