<?php
defined('ABSPATH') || exit;
?>
<footer class="s247-speaker">
    <div class="s247-speaker-in">
        <div class="s247-plate">
            <p class="s247-plate-about"><?php echo esc_html(S247_SITE['about']); ?></p>
            <?php echo s247_foot_columns(); ?>
        </div>
        <div class="s247-plate s247-plate-low">
            <p><?php echo esc_html(S247_SITE['brand']); ?> là trang riêng, không phải đài phát sóng và không đại diện cho đài nào. Giờ hiển thị là giờ Việt Nam, <?php echo esc_html(s247_time('Y')); ?>.</p>
            <?php echo s247_nav('legal', 's247-plate-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
