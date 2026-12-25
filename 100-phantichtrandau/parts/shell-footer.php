<?php
defined('ABSPATH') || exit;
?>
<footer class="s234-legend">
    <div class="s234-legend-in">
        <div class="s234-legend-about">
            <?php echo s234_brand(); ?>
            <p><?php echo esc_html(S234_SITE['about']); ?></p>
        </div>
        <div class="s234-legend-keys"><?php echo s234_foot_columns(); ?></div>
        <div class="s234-legend-end">
            <p>Bản vẽ do <?php echo esc_html(S234_SITE['brand']); ?> tự dựng, <?php echo esc_html(s234_time('Y')); ?>. Không phải ấn phẩm của giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
            <?php echo s234_nav('legal', 's234-legend-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
