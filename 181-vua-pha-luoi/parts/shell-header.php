<?php
defined('ABSPATH') || exit;
?>
<header class="s129-sign">
    <div class="s129-sign-in">
        <?php echo s129_brand(); ?>
        <?php echo s129_menu_button(); ?>
        <div class="s129-sign-menu" id="s129-menulist">
            <?php echo s129_nav('top', 's129-sign-top', 'Liên kết phụ'); ?>
            <?php echo s129_nav('main', 's129-sign-main', 'Menu chính'); ?>
        </div>
    </div>
    <div class="s129-bulbs" aria-hidden="true"></div>
</header>
