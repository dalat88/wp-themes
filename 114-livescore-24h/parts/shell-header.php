<?php
defined('ABSPATH') || exit;
?>
<header class="s106-tower">
    <?php echo s106_brand(); ?>
    <?php echo s106_menu_button('s106-choices'); ?>
    <div class="s106-tower-menu" id="s106-choices">
        <?php echo s106_nav('main', 's106-writings-nav', 'Menu chính'); ?>
        <?php echo s106_nav('top', 's106-tower-more', 'Liên kết phụ'); ?>
    </div>
</header>
