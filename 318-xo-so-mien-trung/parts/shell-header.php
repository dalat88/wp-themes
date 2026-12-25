<?php
defined('ABSPATH') || exit;
?>
<header class="s155-shore">
    <div class="s155-outerwrap">
        <?php echo s155_brand(); ?>
        <div class="s155-outerwrap-body" id="s155-commands">
            <?php echo s155_nav('main', 's155-outerwrap-menu', 'Menu chính'); ?>
            <?php echo s155_nav('top', 's155-outerwrap-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s155_menu_button(); ?>
    </div>
</header>
