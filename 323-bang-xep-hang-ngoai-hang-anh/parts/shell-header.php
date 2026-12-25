<?php
defined('ABSPATH') || exit;
?>
<header class="s122-lobby">
    <div class="s122-lobby-top">
        <?php echo s122_brand(); ?>
        <?php echo s122_menu_button(); ?>
    </div>
    <div class="s122-unit" id="s122-commands">
        <?php echo s122_nav('main', 's122-calls', 'Menu chính'); ?>
        <?php echo s122_nav('top', 's122-minor', 'Liên kết phụ'); ?>
    </div>
</header>
