<?php
defined('ABSPATH') || exit;
?>
<header class="s255-front-bar">
    <div class="s255-fascia">
        <?php echo s255_nav('top', 's255-fascia-top', 'Liên kết phụ'); ?>
        <?php echo s255_brand(); ?>
        <p><?php echo esc_html(s255_weekday(s255_day()) . ', ' . s255_time('d/m/Y')); ?></p>
        <?php echo s255_menu_button('s255-dropdown'); ?>
    </div>
    <div class="s255-beam" id="s255-dropdown">
        <?php echo s255_nav('main', 's255-beam-nav', 'Menu chính'); ?>
        <?php echo s255_nav('top', 's255-beam-more', 'Liên kết phụ trong menu'); ?>
    </div>
</header>
