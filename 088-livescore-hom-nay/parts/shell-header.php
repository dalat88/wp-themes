<?php
defined('ABSPATH') || exit;
?>
<header class="s105-casing s105-tray">
    <div class="s105-tray-brand"><?php echo s105_brand(); ?></div>
    <div class="s105-tray-nav" id="s105-menubox">
        <?php echo s105_nav('main', 's105-tabsline', 'Menu chính'); ?>
        <?php echo s105_nav('top', 's105-tray-more', 'Liên kết phụ'); ?>
    </div>
    <p class="s105-tray-day"><b><?php echo esc_html(s105_time('d')); ?></b><span><?php echo esc_html(s105_weekday(s105_day())); ?><small>tháng <?php echo esc_html(s105_time('n')); ?></small></span></p>
    <?php echo s105_menu_button('s105-menubox'); ?>
</header>
