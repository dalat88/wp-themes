<?php
defined('ABSPATH') || exit;
?>
<header class="s131-mast">
    <div class="s131-container s131-mast-top">
        <p class="s131-mast-date"><?php echo esc_html(s131_weekday(s131_day()) . ', ngày ' . s131_time('j') . ' tháng ' . s131_time('n') . ' năm ' . s131_time('Y')); ?></p>
        <?php echo s131_brand(); ?>
        <?php echo s131_nav('top', 's131-mast-side', 'Liên kết phụ'); ?>
        <?php echo s131_menu_button('s131-menulist'); ?>
    </div>
    <div class="s131-container s131-mast-nav" id="s131-menulist">
        <?php echo s131_nav('main', 's131-sections', 'Menu chính'); ?>
    </div>
</header>
