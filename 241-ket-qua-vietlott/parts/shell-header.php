<?php
defined('ABSPATH') || exit;
?>
<header class="s167-spine">
    <div class="s167-spine-top">
        <?php echo s167_brand(); ?>
        <?php echo s167_menu_button('s167-dropdown'); ?>
    </div>
    <div class="s167-spine-panel" id="s167-dropdown">
        <?php echo s167_nav('main', 's167-index', 'Menu chính'); ?>
        <?php echo s167_nav('top', 's167-index-small', 'Liên kết phụ'); ?>
    </div>
</header>
