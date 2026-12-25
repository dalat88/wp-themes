<?php
defined('ABSPATH') || exit;
?>
<header class="s229-bench">
    <div class="s229-bench-left">
        <?php echo s229_brand(); ?>
        <?php echo s229_menu_button('s229-dropdown'); ?>
    </div>
    <div class="s229-bench-right" id="s229-dropdown">
        <?php echo s229_nav('main', 's229-slots', 'Menu chính'); ?>
        <?php echo s229_nav('top', 's229-bench-links', 'Liên kết phụ'); ?>
    </div>
</header>
