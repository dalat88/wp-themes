<?php
defined('ABSPATH') || exit;
?>
<footer class="s237-ground">
    <svg class="s237-ground-hill" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70C220 10 420 20 640 62s480 52 800-20v78H0z"/></svg>
    <div class="s237-ground-soil">
        <div class="s237-ground-in">
            <div class="s237-ground-about">
                <?php echo s237_brand(); ?>
                <p><?php echo esc_html(S237_SITE['about']); ?></p>
            </div>
            <?php echo s237_foot_columns(); ?>
            <div class="s237-ground-end">
                <p><?php echo esc_html(S237_SITE['brand']); ?> là trạm dự báo bóng đá độc lập, <?php echo esc_html(s237_time('Y')); ?>. Trạm không thuộc giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
                <?php echo s237_nav('legal', 's237-ground-legal', 'Chính sách'); ?>
            </div>
        </div>
    </div>
</footer>
