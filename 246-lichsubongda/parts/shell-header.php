<?php
defined('ABSPATH') || exit;
?>
<header class="s300-hang">
    <div class="s300-rod"></div>
    <div class="s300-outer s300-hang-in">
        <?php echo s300_brand(); ?>
        <?php echo s300_menu_button('s300-commands'); ?>
        <div class="s300-hang-menu" id="s300-commands">
            <?php echo s300_nav('main', 's300-seals', 'Menu chính'); ?>
        </div>
    </div>
</header>
