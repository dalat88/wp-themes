<?php
defined('ABSPATH') || exit;
?>
<header class="s152-fascia">
    <div class="s152-holder s152-fascia-in">
        <?php echo s152_brand(); ?>
        <?php echo s152_nav('top', 's152-fascia-more', 'Liên kết phụ'); ?>
        <p class="s152-clock"><span class="s152-sr">Giờ Việt Nam </span><b data-clock><?php echo esc_html(s152_time('H:i')); ?></b><span><?php echo esc_html(s152_weekday(s152_day()) . ' ' . s152_time('d/m')); ?></span></p>
        <?php echo s152_menu_button(); ?>
    </div>
    <div class="s152-route" id="s152-commands">
        <div class="s152-holder"><?php echo s152_nav('main', 's152-route-map', 'Menu chính'); ?></div>
    </div>
</header>
