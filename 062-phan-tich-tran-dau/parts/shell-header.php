<?php
defined('ABSPATH') || exit;
?>
<header class="s134-barrel">
    <div class="s134-barrel-in">
        <?php echo s134_brand(); ?>
        <div class="s134-grip" id="s134-dropdown">
            <?php echo s134_nav('main', 's134-focal', 'Menu chính'); ?>
            <?php echo s134_nav('top', 's134-grip-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s134_menu_button('s134-dropdown'); ?>
    </div>
</header>
