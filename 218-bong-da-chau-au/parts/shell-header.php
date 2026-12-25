<?php
defined('ABSPATH') || exit;
?>
<header class="s147-aisle">
    <div class="s147-aisle-top">
        <?php echo s147_brand(); ?>
        <?php echo s147_menu_button('s147-menulist'); ?>
    </div>
    <div class="s147-aisle-menu" id="s147-menulist">
        <?php echo s147_nav('main', 's147-aisle-line', 'Các ga chính'); ?>
        <?php echo s147_nav('top', 's147-aisle-desk', 'Quầy thông tin'); ?>
    </div>
</header>
