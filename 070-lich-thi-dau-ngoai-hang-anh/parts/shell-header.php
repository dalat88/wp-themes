<?php
defined('ABSPATH') || exit;
?>
<header class="s115-upper">
    <div class="s115-upper-in">
        <?php echo s115_brand(); ?>
        <?php echo s115_menu_button(); ?>
        <div class="s115-lineup" id="s115-navlist">
            <?php echo s115_nav('main', 's115-lineup-main', 'Menu chính'); ?>
            <?php echo s115_nav('top', 's115-lineup-side', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
