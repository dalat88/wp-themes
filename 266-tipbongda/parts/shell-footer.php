<?php
defined('ABSPATH') || exit;
?>
<footer class="s235-tray">
    <div class="s235-tray-lip" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="s235-tray-front">
        <div class="s235-tray-in">
            <div class="s235-tray-label">
                <?php echo s235_brand(); ?>
                <p><?php echo esc_html(S235_SITE['about']); ?></p>
            </div>
            <div class="s235-tray-cols"><?php echo s235_foot_columns(); ?></div>
            <div class="s235-tray-end">
                <?php echo s235_nav('legal', 's235-tray-legal', 'Chính sách'); ?>
                <p>Bộ thẻ do <?php echo esc_html(S235_SITE['brand']); ?> soạn, <?php echo esc_html(s235_time('Y')); ?>. Trang đứng riêng, không liên quan tới giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
            </div>
        </div>
    </div>
</footer>
