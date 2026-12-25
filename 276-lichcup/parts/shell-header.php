<?php
defined('ABSPATH') || exit;
?>
<header class="s215-lead">
    <?php echo s215_brand(); ?>
    <?php echo s215_menu_button('s215-dropdown'); ?>
    <div class="s215-tray" id="s215-dropdown">
        <?php echo s215_nav('main', 's215-arms', 'Menu chính'); ?>
        <?php echo s215_nav('top', 's215-minor', 'Liên kết phụ'); ?>
    </div>
</header>
