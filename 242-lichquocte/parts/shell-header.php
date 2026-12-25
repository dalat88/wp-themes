<?php
defined('ABSPATH') || exit;
?>
<header class="s217-gate">
    <div class="s217-gate-cover">
        <?php echo s217_brand(); ?>
        <?php echo s217_menu_button('s217-navlist'); ?>
    </div>
    <div class="s217-bay" id="s217-navlist">
        <?php echo s217_nav('top', 's217-gate-top', 'Liên kết phụ'); ?>
        <?php echo s217_nav('main', 's217-gate-main', 'Menu chính'); ?>
    </div>
</header>
