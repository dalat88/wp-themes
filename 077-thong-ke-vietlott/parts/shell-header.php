<?php
defined('ABSPATH') || exit;
?>
<header class="s170-sky">
    <div class="s170-outer s170-sky-in">
        <?php echo s170_brand(); ?>
        <div class="s170-sky-panel" id="s170-choices">
            <?php echo s170_nav('top', 's170-sky-links', 'Liên kết phụ'); ?>
            <?php echo s170_nav('main', 's170-sky-menu', 'Menu chính'); ?>
        </div>
        <?php echo s170_menu_button('s170-choices'); ?>
    </div>
</header>
