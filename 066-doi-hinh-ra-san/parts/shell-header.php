<?php
defined('ABSPATH') || exit;
?>
<header class="s139-squadbar">
    <div class="s139-outer s139-squadbar-in">
        <?php echo s139_brand(); ?>
        <div class="s139-squadbar-menu" id="s139-menulist">
            <?php echo s139_nav('main', 's139-shirts', 'Menu chính'); ?>
            <?php echo s139_nav('top', 's139-squadbar-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s139_menu_button('s139-menulist'); ?>
    </div>
</header>
