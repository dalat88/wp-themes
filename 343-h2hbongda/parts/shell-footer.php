<?php
defined('ABSPATH') || exit;
?>
<footer class="s282-river">
    <div class="s282-river-deck">
        <?php echo s282_brand(); ?>
        <p><?php echo esc_html(S282_SITE['about']); ?></p>
    </div>
    <div class="s282-river-piers"><?php echo s282_foot_columns(); ?></div>
    <div class="s282-river-bed">
        <?php echo s282_nav('legal', 's282-river-legal', 'Chính sách'); ?>
        <p><?php echo esc_html(S282_SITE['brand']); ?> đứng ở giữa hai bờ: không phải trang của đội nào, không đại diện giải đấu, công ty xổ số hay nhà phát hành nào.</p>
    </div>
</footer>
