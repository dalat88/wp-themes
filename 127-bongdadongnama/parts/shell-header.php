<?php
defined('ABSPATH') || exit;
?>
<header class="s295-apex">
    <div class="s295-casing s295-apex-in">
        <?php echo s295_brand(); ?>
        <?php echo s295_menu_button('s295-menulist'); ?>
    </div>
    <div class="s295-ferry" id="s295-menulist">
        <?php echo s295_nav('main', 's295-ferry-menu', 'Menu chính'); ?>
    </div>
</header>
