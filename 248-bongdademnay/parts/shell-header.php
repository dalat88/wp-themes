<?php
defined('ABSPATH') || exit;
?>
<header class="s214-high">
    <?php echo s214_brand(); ?>
    <?php echo s214_menu_button('s214-menulist'); ?>
    <div class="s214-compartment" id="s214-menulist">
        <?php echo s214_nav('main', 's214-menulist', 'Menu chính'); ?>
        <?php echo s214_nav('top', 's214-minor', 'Liên kết phụ'); ?>
    </div>
</header>
