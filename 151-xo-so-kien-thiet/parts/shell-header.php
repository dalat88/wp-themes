<?php
defined('ABSPATH') || exit;
?>
<header class="s151-part">
    <div class="s151-part-top">
        <?php echo s151_brand(); ?>
        <?php echo s151_menu_button(); ?>
    </div>
    <div class="s151-part-body" id="s151-navlist">
        <?php echo s151_nav('main', 's151-serial', 'Menu chính'); ?>
        <?php echo s151_nav('top', 's151-minor', 'Liên kết phụ'); ?>
    </div>
    <p class="s151-part-date"><b><?php echo esc_html(s151_time('d·m·Y')); ?></b><span><?php echo esc_html(s151_weekday(s151_day())); ?></span></p>
</header>
