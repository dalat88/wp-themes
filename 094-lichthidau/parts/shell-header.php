<?php
defined('ABSPATH') || exit;
?>
<header class="s212-sign">
    <div class="s212-sign-in">
        <?php echo s212_brand(); ?>
        <p class="s212-clock">
            <time data-clock datetime="<?php echo esc_attr(s212_time('c')); ?>"><?php echo s212_time('H:i'); ?></time>
            <span><?php echo esc_html(s212_weekday(s212_day())); ?><br><?php echo s212_time('d/m/Y'); ?></span>
        </p>
        <?php echo s212_menu_button('s212-dropdown'); ?>
    </div>
    <div class="s212-slab" id="s212-dropdown">
        <?php echo s212_nav('main', 's212-gates', 'Menu chính'); ?>
        <?php echo s212_nav('top', 's212-minor', 'Liên kết phụ'); ?>
    </div>
</header>
