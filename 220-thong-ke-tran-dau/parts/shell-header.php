<?php
defined('ABSPATH') || exit;
?>
<header class="s126-appbar">
    <?php echo s126_brand(); ?>
    <?php echo s126_menu_button(); ?>
    <div class="s126-appbar-menu" id="s126-commands">
        <?php echo s126_nav('main', 's126-menubar', 'Menu chính'); ?>
        <?php echo s126_nav('top', 's126-appbar-top', 'Liên kết phụ'); ?>
    </div>
</header>
