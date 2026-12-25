<?php
defined('ABSPATH') || exit;
?>
<header class="s132-float">
    <div class="s132-capsule">
        <?php echo s132_brand(); ?>
        <div class="s132-sheet" id="s132-navlist">
            <?php echo s132_nav('main', 's132-capsule-nav', 'Menu chính'); ?>
            <?php echo s132_nav('top', 's132-sheet-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s132_menu_button('s132-navlist'); ?>
    </div>
</header>
