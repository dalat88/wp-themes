<?php
defined('ABSPATH') || exit;
?>
<header class="s228-touch">
    <div class="s228-touch-in">
        <?php echo s228_brand(); ?>
        <?php echo s228_menu_button('s228-commands'); ?>
        <div class="s228-touch-menu" id="s228-commands">
            <?php echo s228_nav('main', 's228-poles', 'Menu chính'); ?>
            <?php echo s228_nav('top', 's228-touch-links', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
