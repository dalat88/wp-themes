<?php
defined('ABSPATH') || exit;
?>
<header class="s187-edge">
    <div class="s187-edge-brand"><?php echo s187_brand(); ?></div>
    <?php echo s187_menu_button(); ?>
    <div class="s187-edge-menu" id="s187-menulist">
        <?php echo s187_nav('main', 's187-hang', 'Menu chính'); ?>
        <?php echo s187_nav('top', 's187-edge-side', 'Liên kết phụ'); ?>
    </div>
</header>
