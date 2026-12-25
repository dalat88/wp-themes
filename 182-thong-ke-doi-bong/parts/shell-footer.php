<?php
defined('ABSPATH') || exit;
?>
<div class="s128-seat" aria-hidden="true"></div>
<footer class="s128-floor">
    <div class="s128-floor-in">
        <div class="s128-mat">
            <p class="s128-mat-name"><?php echo esc_html(S128_SITE['brand']); ?></p>
            <p><?php echo esc_html(S128_SITE['about']); ?></p>
        </div>
        <?php echo s128_foot_columns(); ?>
        <div class="s128-floor-end">
            <?php echo s128_nav('legal', 's128-floor-legal', 'Chính sách'); ?>
            <p>Năm <?php echo esc_html(s128_time('Y')); ?>, trang độc lập cho người hâm mộ, không trực thuộc câu lạc bộ nào.</p>
        </div>
    </div>
</footer>
