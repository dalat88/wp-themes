<?php
defined('ABSPATH') || exit;
?>
<footer class="s159-notes">
    <div class="s159-notes-in">
        <ol class="s159-notes-list">
            <li><?php echo esc_html(S159_SITE['about']); ?></li>
            <li>Đây là trang độc lập, không dính tới công ty xổ số, đại lý vé hay nhóm bán số nào.</li>
            <li>Ai bảo chắc chắn trúng đều đáng soi lại một lần nữa.</li>
        </ol>
        <div class="s159-notes-cols"><?php echo s159_foot_columns(); ?></div>
    </div>
    <div class="s159-notes-end">
        <?php echo s159_nav('legal', 's159-terms', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s159_time('Y') . ' ' . S159_SITE['brand']); ?></p>
    </div>
</footer>
