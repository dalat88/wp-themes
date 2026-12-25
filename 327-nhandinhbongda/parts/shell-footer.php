<?php
defined('ABSPATH') || exit;
?>
<footer class="s231-sign">
    <div class="s231-sign-in">
        <p class="s231-sign-off">Thư khép ở đây,</p>
        <?php echo s231_brand(); ?>
        <p class="s231-sign-about"><?php echo esc_html(S231_SITE['about']); ?></p>
        <div class="s231-sign-list"><?php echo s231_foot_columns(); ?></div>
        <p class="s231-sign-free">Thư do <?php echo esc_html(S231_SITE['brand']); ?> tự soạn từ số liệu công khai, không nhân danh giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào. Năm <?php echo esc_html(s231_time('Y')); ?>.</p>
        <?php echo s231_nav('legal', 's231-sign-legal', 'Chính sách'); ?>
    </div>
</footer>
