<?php
defined('ABSPATH') || exit;
?>
<header class="s137-halves">
    <?php echo s137_brand(); ?>
    <div class="s137-halves-menu" id="s137-dropdown">
        <?php echo s137_nav('main', 's137-halves-main', 'Menu chính'); ?>
        <?php echo s137_nav('top', 's137-halves-more', 'Liên kết phụ'); ?>
    </div>
    <?php echo s137_menu_button('s137-dropdown'); ?>
</header>
