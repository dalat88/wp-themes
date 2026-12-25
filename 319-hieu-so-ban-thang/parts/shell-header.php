<?php
defined('ABSPATH') || exit;
?>
<header class="s130-zero">
    <div class="s130-zero-in">
        <?php echo s130_brand(); ?>
        <?php echo s130_menu_button(); ?>
        <div class="s130-zero-menu" id="s130-choices">
            <?php echo s130_nav('main', 's130-split', 'Menu chính'); ?>
            <?php echo s130_nav('top', 's130-zero-top', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
