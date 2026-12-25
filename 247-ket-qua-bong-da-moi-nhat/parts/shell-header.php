<?php
defined('ABSPATH') || exit;
?>
<header class="s110-upper">
    <?php echo s110_brand(); ?>
    <?php echo s110_menu_button('s110-menulist'); ?>
    <div class="s110-upper-menu" id="s110-menulist">
        <?php echo s110_nav('main', 's110-catalog', 'Menu chính'); ?>
        <?php echo s110_nav('top', 's110-catalog s110-catalog-more', 'Liên kết phụ'); ?>
    </div>
    <p class="s110-upper-day"><?php echo esc_html(s110_weekday(s110_day())); ?><br><?php echo esc_html(s110_time('d.m.Y')); ?></p>
</header>
