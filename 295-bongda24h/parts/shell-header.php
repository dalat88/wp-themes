<?php
defined('ABSPATH') || exit;
?>
<header class="s203-summit">
    <div class="s203-holder s203-summit-in">
        <?php echo s203_brand(); ?>
        <div class="s203-block" id="s203-menubox">
            <?php echo s203_nav('main', 's203-menubox', 'Menu chính'); ?>
            <?php echo s203_nav('top', 's203-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s203_menu_button(); ?>
    </div>
</header>
