<?php
defined('ABSPATH') || exit;
?>
<header class="s257-hive-top">
    <?php echo s257_brand(); ?>
    <?php echo s257_menu_button('s257-menulist'); ?>
    <div class="s257-hive-menu" id="s257-menulist">
        <?php echo s257_nav('main', 's257-hive-main', 'Menu chính'); ?>
        <?php echo s257_nav('top', 's257-hive-more', 'Liên kết phụ'); ?>
    </div>
</header>
