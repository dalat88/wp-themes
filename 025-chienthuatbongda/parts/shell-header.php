<?php
defined('ABSPATH') || exit;
?>
<header class="s299-tray">
    <div class="s299-holder s299-tray-in">
        <?php echo s299_brand(); ?>
        <?php echo s299_menu_button('s299-dropdown'); ?>
        <div class="s299-tray-menu" id="s299-dropdown">
            <?php echo s299_nav('main', 's299-numbered', 'Menu chính'); ?>
        </div>
    </div>
</header>
