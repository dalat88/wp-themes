<?php
defined('ABSPATH') || exit;
?>
<footer class="s264-plaza">
    <div class="s264-plaza-in">
        <p class="s264-plaza-big"><?php echo esc_html(get_bloginfo('description')); ?></p>
        <div class="s264-plaza-links"><?php echo s264_foot_columns(); ?></div>
        <div class="s264-plaza-end">
            <p><?php echo esc_html(S264_SITE['about']); ?></p>
            <p><?php echo esc_html(S264_SITE['brand']); ?> do người hâm mộ ở Việt Nam làm, không nhận là trang của LaLiga hay của đội bóng Tây Ban Nha nào.</p>
            <?php echo s264_nav('legal', 's264-plaza-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
