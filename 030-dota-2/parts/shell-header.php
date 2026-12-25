<?php
defined('ABSPATH') || exit;
?>
<header class="s185-banks">
    <div class="s185-bank-green">
        <?php echo s185_brand(); ?>
        <?php echo s185_menu_button(); ?>
    </div>
    <div class="s185-bank-red" id="s185-dropdown">
        <?php echo s185_nav('main', 's185-stream', 'Menu chính'); ?>
        <?php echo s185_nav('top', 's185-stream-small', 'Liên kết phụ'); ?>
    </div>
</header>
