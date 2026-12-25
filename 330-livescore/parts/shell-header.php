<?php
defined('ABSPATH') || exit;
?>
<header class="s101-summit">
    <div class="s101-summit-in">
        <?php echo s101_brand(); ?>
        <div class="s101-compartment" id="s101-menulist">
            <?php echo s101_nav('main', 's101-menulist', 'Menu chính'); ?>
            <?php echo s101_nav('top', 's101-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s101_menu_button(); ?>
    </div>
</header>
