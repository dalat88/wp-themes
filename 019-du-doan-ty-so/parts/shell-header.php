<?php
defined('ABSPATH') || exit;
?>
<header class="s135-axis">
    <?php echo s135_brand(); ?>
    <div class="s135-axis-cells" id="s135-menubox">
        <?php echo s135_nav('main', 's135-axis-main', 'Menu chính'); ?>
        <?php echo s135_nav('top', 's135-axis-more', 'Liên kết phụ'); ?>
    </div>
    <?php echo s135_menu_button('s135-menubox'); ?>
</header>
