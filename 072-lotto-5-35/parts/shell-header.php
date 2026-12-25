<?php
defined('ABSPATH') || exit;
?>
<header class="s163-both">
    <div class="s163-both-in">
        <?php echo s163_brand(); ?>
        <?php echo s163_menu_button('s163-menulist'); ?>
        <div class="s163-both-panel" id="s163-menulist">
            <?php echo s163_nav('top', 's163-both-links', 'Liên kết phụ'); ?>
            <?php echo s163_nav('main', 's163-both-menu', 'Menu chính'); ?>
        </div>
    </div>
</header>
