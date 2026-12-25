<?php
defined('ABSPATH') || exit;
?>
<header class="s270-street-top">
    <div class="s270-holder s270-street-in">
        <?php echo s270_brand('s270-shop-sign'); ?>
        <?php echo s270_menu_button('s270-choices'); ?>
        <div class="s270-street-menu" id="s270-choices">
            <?php echo s270_nav('main', 's270-street-main', 'Menu chính'); ?>
            <?php echo s270_nav('top', 's270-street-side', 'Liên kết phụ'); ?>
        </div>
    </div>
    <?php echo s270_wires(); ?>
</header>
