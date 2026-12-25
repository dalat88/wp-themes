<?php
defined('ABSPATH') || exit;
?>
<footer class="s145-shore">
    <div class="s145-shore-blocks"><?php echo s145_foot_columns(); ?></div>
    <div class="s145-holder s145-shore-end">
        <p><?php echo esc_html(S145_SITE['about']); ?> Trang không thuộc FIFA, liên đoàn châu lục, giải đấu hay câu lạc bộ nào. © <?php echo esc_html(s145_time('Y') . ' ' . S145_SITE['brand']); ?></p>
        <?php echo s145_nav('legal', 's145-shore-legal', 'Chính sách'); ?>
    </div>
</footer>
