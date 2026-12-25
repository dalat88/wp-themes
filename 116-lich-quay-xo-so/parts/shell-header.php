<?php
defined('ABSPATH') || exit;
?>
<header class="s168-binder">
    <div class="s168-holder s168-binder-top">
        <?php echo s168_brand(); ?>
        <p class="s168-binder-date"><?php echo esc_html(s168_weekday(s168_day())); ?> <b><?php echo esc_html(s168_time('d/m')); ?></b></p>
        <?php echo s168_menu_button('s168-dropdown'); ?>
    </div>
    <div class="s168-holder s168-binder-panel" id="s168-dropdown">
        <?php echo s168_nav('main', 's168-dividers', 'Menu chính'); ?>
        <?php echo s168_nav('top', 's168-binder-links', 'Liên kết phụ'); ?>
    </div>
</header>
