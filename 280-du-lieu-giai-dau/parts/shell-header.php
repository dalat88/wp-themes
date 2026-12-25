<?php
defined('ABSPATH') || exit;
?>
<header class="s194-jacket">
    <div class="s194-holder s194-jacket-in">
        <p class="s194-jacket-date"><b><?php echo esc_html(s194_time('d')); ?></b><span><?php echo esc_html(s194_weekday(s194_day())); ?><br><?php echo esc_html('tháng ' . s194_time('n/Y')); ?></span></p>
        <?php echo s194_brand(); ?>
        <?php echo s194_nav('top', 's194-jacket-more', 'Liên kết phụ'); ?>
        <?php echo s194_menu_button('s194-dropdown'); ?>
    </div>
    <div class="s194-spine" id="s194-dropdown">
        <?php echo s194_nav('main', 's194-holder s194-spine-nav', 'Mục lục chính'); ?>
    </div>
</header>
