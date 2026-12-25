<?php
defined('ABSPATH') || exit;
?>
<footer class="s140-shutdown">
    <?php echo s140_foot_columns(); ?>
    <div class="s140-shutdown-say">
        <p><?php echo esc_html(S140_SITE['about']); ?></p>
        <small>Không phải trang của câu lạc bộ, liên đoàn hay ban tổ chức giải nào. © <?php echo esc_html(s140_time('Y')); ?></small>
    </div>
    <?php echo s140_nav('legal', 's140-shutdown-legal', 'Chính sách'); ?>
</footer>
