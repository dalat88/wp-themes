<?php
defined('ABSPATH') || exit;
?>
<header class="s208-appbar">
    <div class="s208-appbar-in">
        <?php echo s208_brand(); ?>
        <?php echo s208_menu_button(); ?>
        <div class="s208-folders" id="s208-menulist">
            <?php echo s208_nav('top', 's208-minor', 'Liên kết phụ'); ?>
            <?php echo s208_nav('main', 's208-folder-tabs', 'Menu chính'); ?>
        </div>
    </div>
</header>
