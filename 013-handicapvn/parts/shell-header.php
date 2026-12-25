<?php
defined('ABSPATH') || exit;
?>
<header class="s224-lintel">
    <div class="s224-lintel-top">
        <?php echo s224_nav('top', 's224-lintel-links', 'Liên kết phụ'); ?>
        <?php echo s224_brand(); ?>
        <p class="s224-lintel-day"><?php echo esc_html(s224_weekday(s224_day()) . ' ' . s224_time('d/m/Y')); ?></p>
        <?php echo s224_menu_button('s224-choices'); ?>
    </div>
    <div class="s224-lintel-menu" id="s224-choices"><?php echo s224_nav('main', 's224-carve', 'Menu chính'); ?></div>
</header>
