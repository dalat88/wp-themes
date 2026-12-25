<?php
defined('ABSPATH') || exit;
?>
<header class="s230-kiosk">
    <div class="s230-awning" aria-hidden="true"></div>
    <div class="s230-kiosk-sign">
        <?php echo s230_brand(); ?>
        <?php echo s230_menu_button('s230-menubox'); ?>
        <div class="s230-kiosk-menu" id="s230-menubox">
            <?php echo s230_nav('main', 's230-hooks', 'Menu chính'); ?>
            <?php echo s230_nav('top', 's230-kiosk-links', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
