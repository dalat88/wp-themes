<?php
defined('ABSPATH') || exit;
?>
<header class="s182-siding">
    <div class="s182-siding-top">
        <?php echo s182_brand(); ?>
        <?php echo s182_menu_button(); ?>
    </div>
    <div class="s182-siding-body" id="s182-choices">
        <?php echo s182_nav('main', 's182-route', 'Menu chính'); ?>
        <?php echo s182_nav('top', 's182-route-small', 'Liên kết phụ'); ?>
    </div>
</header>
