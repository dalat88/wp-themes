<?php
defined('ABSPATH') || exit;
?>
<header class="s206-rack">
    <div class="s206-rack-in">
        <?php echo s206_brand(); ?>
        <div class="s206-tray" id="s206-menubox">
            <?php echo s206_nav('main', 's206-keys-row', 'Menu chính'); ?>
            <?php echo s206_nav('top', 's206-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s206_menu_button(); ?>
    </div>
</header>
