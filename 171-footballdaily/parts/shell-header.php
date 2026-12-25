<?php
defined('ABSPATH') || exit;
?>
<header class="s260-spine">
    <div class="s260-spine-in">
        <?php echo s260_brand(); ?>
        <?php echo s260_menu_button('s260-menulist'); ?>
        <div class="s260-spine-menu" id="s260-menulist">
            <?php echo s260_nav('main', 's260-spine-main', 'Menu chính'); ?>
            <?php echo s260_nav('top', 's260-spine-more', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
