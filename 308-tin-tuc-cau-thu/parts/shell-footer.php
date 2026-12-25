<?php
defined('ABSPATH') || exit;
?>
<footer class="s149-backprint">
    <div class="s149-holder">
        <div class="s149-backprint-name">
            <p class="s149-backprint-word"><?php echo esc_html(S149_SITE['brand']); ?></p>
            <p class="s149-backprint-year" aria-hidden="true"><?php echo esc_html(s149_time('y')); ?></p>
        </div>
        <div class="s149-backprint-text">
            <p class="s149-backprint-say"><?php echo esc_html(S149_SITE['about']); ?></p>
            <div class="s149-backprint-cols"><?php echo s149_foot_columns(); ?></div>
            <?php echo s149_nav('legal', 's149-backprint-legal', 'Điều lệ'); ?>
            <p>© <?php echo esc_html(s149_time('Y') . ' ' . S149_SITE['brand']); ?>. Trang tự lập, không do cầu thủ, người đại diện hay câu lạc bộ nào điều hành.</p>
        </div>
    </div>
</footer>
