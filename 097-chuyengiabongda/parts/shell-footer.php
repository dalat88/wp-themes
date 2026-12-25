<?php
defined('ABSPATH') || exit;
?>
<footer class="s233-floor">
    <div class="s233-casing s233-floor-in">
        <div class="s233-floor-mid">
            <?php echo s233_brand(); ?>
            <p><?php echo esc_html(S233_SITE['about']); ?></p>
        </div>
        <div class="s233-floor-links"><?php echo s233_foot_columns(); ?></div>
        <p class="s233-floor-note">Không ai ngồi ghế này thay mặt một giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành. <?php echo esc_html(S233_SITE['brand']); ?> là trang độc lập, <?php echo esc_html(s233_time('Y')); ?>.</p>
        <?php echo s233_nav('legal', 's233-floor-legal', 'Chính sách'); ?>
    </div>
</footer>
