<?php
defined('ABSPATH') || exit;
?>
<header class="s159-cabinet">
    <div class="s159-cabinet-top">
        <?php echo s159_brand(); ?>
        <?php echo s159_menu_button(); ?>
    </div>
    <div class="s159-cabinet-files" id="s159-navlist">
        <?php echo s159_nav('top', 's159-cabinet-more', 'Liên kết phụ'); ?>
        <?php echo s159_nav('main', 's159-cabinet-tabs', 'Menu chính'); ?>
    </div>
</header>
