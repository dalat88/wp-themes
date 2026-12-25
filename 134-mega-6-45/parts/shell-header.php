<?php
defined('ABSPATH') || exit;
?>
<header class="s162-upper">
    <div class="s162-holder s162-upper-in">
        <?php echo s162_brand(); ?>
        <div class="s162-upper-panel" id="s162-menulist">
            <?php echo s162_nav('main', 's162-pipe', 'Menu chính'); ?>
            <?php echo s162_nav('top', 's162-upper-links', 'Liên kết phụ'); ?>
        </div>
        <?php echo s162_menu_button('s162-menulist'); ?>
    </div>
</header>
