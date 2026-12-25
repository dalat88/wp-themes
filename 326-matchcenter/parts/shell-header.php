<?php
defined('ABSPATH') || exit;
?>
<header class="s210-console">
    <?php echo s210_brand(); ?>
    <div class="s210-console-keys" id="s210-dropdown">
        <?php echo s210_nav('main', 's210-switches', 'Menu chính'); ?>
        <?php echo s210_nav('top', 's210-minor', 'Liên kết phụ'); ?>
    </div>
    <?php echo s210_menu_button(); ?>
</header>
