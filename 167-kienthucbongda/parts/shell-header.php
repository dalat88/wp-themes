<?php
defined('ABSPATH') || exit;
?>
<header class="s298-chest">
    <div class="s298-envelope s298-chest-in">
        <div class="s298-chest-name">
            <?php echo s298_brand(); ?>
            <?php echo s298_menu_button('s298-commands'); ?>
        </div>
        <div class="s298-chest-menu" id="s298-commands">
            <?php echo s298_nav('main', 's298-fronts', 'Menu chính'); ?>
        </div>
    </div>
</header>
