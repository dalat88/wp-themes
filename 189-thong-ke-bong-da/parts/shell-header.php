<?php
defined('ABSPATH') || exit;
?>
<header class="s125-jacket">
    <div class="s125-coil" aria-hidden="true"></div>
    <div class="s125-jacket-in">
        <?php echo s125_brand(); ?>
        <p class="s125-jacket-day">Trang ngày <?php echo esc_html(s125_time('d/m/Y')); ?></p>
        <?php echo s125_menu_button(); ?>
    </div>
    <div class="s125-module" id="s125-menulist">
        <?php echo s125_nav('main', 's125-index', 'Menu chính'); ?>
        <?php echo s125_nav('top', 's125-minor', 'Liên kết phụ'); ?>
    </div>
</header>
