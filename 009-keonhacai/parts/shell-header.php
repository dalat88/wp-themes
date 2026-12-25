<?php
defined('ABSPATH') || exit;
?>
<header class="s222-upperbar">
    <?php echo s222_tape(); ?>
    <div class="s222-beam">
        <?php echo s222_brand(); ?>
        <div class="s222-block" id="s222-dropdown">
            <?php echo s222_nav('main', 's222-dropdown', 'Menu chính'); ?>
            <?php echo s222_nav('top', 's222-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s222_menu_button('s222-dropdown'); ?>
    </div>
</header>
