<?php
defined('ABSPATH') || exit;
?>
<footer class="s290-tree">
    <div class="s290-tree-in">
        <div class="s290-tree-about">
            <p><?php echo esc_html(S290_SITE['about']); ?></p>
            <p><?php echo esc_html(S290_SITE['brand']); ?> chỉ đọc và sắp lại dữ liệu, không vận hành giải đấu, không làm việc cho câu lạc bộ, công ty xổ số hay nhà phát hành.</p>
        </div>
        <?php echo s290_foot_columns(); ?>
    </div>
    <?php echo s290_nav('legal', 's290-tree-legal', 'Chính sách'); ?>
</footer>
