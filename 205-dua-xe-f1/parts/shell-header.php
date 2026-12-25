<?php
defined('ABSPATH') || exit;
?>
<header class="s180-gantry">
    <div class="s180-gantry-in">
        <?php echo s180_brand(); ?>
        <div class="s180-gantry-lights" id="s180-menulist">
            <?php echo s180_nav('main', 's180-gantry-main', 'Menu chính'); ?>
            <?php echo s180_nav('top', 's180-gantry-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s180_menu_button('s180-menulist'); ?>
    </div>
</header>
