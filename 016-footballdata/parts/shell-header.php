<?php
defined('ABSPATH') || exit;
?>
<header class="s290-mux">
    <div class="s290-mux-title">
        <?php echo s290_brand(); ?>
        <p><?php echo esc_html(s290_time('H:i d/m/Y')); ?>, giờ Việt Nam</p>
        <?php echo s290_nav('top', 's290-mux-minor', 'Liên kết phụ'); ?>
        <?php echo s290_menu_button(); ?>
    </div>
    <div class="s290-mux-bar" id="s290-menulist">
        <?php echo s290_nav('main', 's290-mux-tabs', 'Menu chính'); ?>
        <?php echo s290_nav('top', 's290-mux-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
