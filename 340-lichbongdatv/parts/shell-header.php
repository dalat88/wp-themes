<?php
defined('ABSPATH') || exit;
?>
<header class="s219-mast">
    <div class="s219-holder s219-mast-top">
        <p><?php echo esc_html(s219_weekday(s219_day())); ?><br><b><?php echo s219_time('d/m/Y'); ?></b></p>
        <?php echo s219_brand(); ?>
        <p class="s219-mast-say">Tuần báo giờ bóng đá trên truyền hình</p>
        <?php echo s219_menu_button('s219-choices'); ?>
    </div>
    <div class="s219-module" id="s219-choices">
        <?php echo s219_nav('main', 's219-mast-main', 'Menu chính'); ?>
        <?php echo s219_nav('top', 's219-mast-more', 'Liên kết phụ'); ?>
    </div>
</header>
