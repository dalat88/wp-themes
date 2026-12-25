<?php
defined('ABSPATH') || exit;
?>
<footer class="s249-booking">
    <div class="s249-yellow">
        <p class="s249-yellow-about"><?php echo esc_html(S249_SITE['about']); ?></p>
        <div class="s249-yellow-cols"><?php echo s249_foot_columns(); ?></div>
        <div class="s249-yellow-end">
            <p><?php echo esc_html(S249_SITE['brand']); ?> không phải trang của liên đoàn, giải đấu hay tổ trọng tài. Số liệu đọc tự động nên có thể chậm hơn diễn biến trên sân. <?php echo esc_html(s249_time('Y')); ?>.</p>
            <?php echo s249_nav('legal', 's249-yellow-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
