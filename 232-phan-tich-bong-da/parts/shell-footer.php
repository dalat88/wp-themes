<?php
defined('ABSPATH') || exit;
?>
<footer class="s133-corner">
    <div class="s133-outer s133-corner-grid">
        <div class="s133-corner-say">
            <p><?php echo esc_html(S133_SITE['about']); ?></p>
            <small>Mặt bảng độc lập, không đại diện cho ban tổ chức giải hay câu lạc bộ. © <?php echo esc_html(s133_time('Y') . ' ' . S133_SITE['brand']); ?>.</small>
        </div>
        <?php echo s133_foot_columns(); ?>
        <?php echo s133_nav('legal', 's133-corner-legal', 'Chính sách'); ?>
    </div>
</footer>
