<?php
defined('ABSPATH') || exit;
?>
<header class="s249-desk">
    <div class="s249-desk-in">
        <div class="s249-desk-clock" data-clock><?php echo s249_led(s249_time('H:i')); ?><small>giờ Việt Nam</small></div>
        <div class="s249-desk-top">
            <?php echo s249_brand(); ?>
            <?php echo s249_nav('top', 's249-desk-aside', 'Liên kết phụ'); ?>
            <?php echo s249_menu_button('s249-menubox'); ?>
        </div>
        <div class="s249-desk-menu" id="s249-menubox"><?php echo s249_nav('main', 's249-desk-nav', 'Bảng điều khiển'); ?></div>
    </div>
</header>
