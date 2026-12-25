<?php
defined('ABSPATH') || exit;
?>
<header class="s223-app">
    <div class="s223-app-top">
        <?php echo s223_brand(); ?>
        <p class="s223-app-file"><?php echo esc_html('ty-le-' . s223_time('d-m-Y')); ?></p>
        <?php echo s223_nav('top', 's223-app-links', 'Liên kết phụ'); ?>
        <?php echo s223_menu_button('s223-menulist'); ?>
    </div>
    <div class="s223-ribbon" id="s223-menulist"><?php echo s223_nav('main', 's223-ribbon-tabs', 'Menu chính'); ?></div>
</header>
