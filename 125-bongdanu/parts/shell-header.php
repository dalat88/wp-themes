<?php
defined('ABSPATH') || exit;
?>
<header class="s297-quilt">
    <div class="s297-quilt-brand">
        <?php echo s297_brand(); ?>
        <?php echo s297_menu_button('s297-menulist'); ?>
    </div>
    <div class="s297-quilt-menu" id="s297-menulist">
        <?php echo s297_nav('main', 's297-patches', 'Menu chính'); ?>
    </div>
</header>
