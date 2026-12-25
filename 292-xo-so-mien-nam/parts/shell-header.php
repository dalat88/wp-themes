<?php
defined('ABSPATH') || exit;
?>
<header class="s154-bank">
    <div class="s154-container s154-bank-in">
        <?php echo s154_brand(); ?>
        <div class="s154-rope" id="s154-menulist">
            <?php echo s154_nav('main', 's154-rope-tags', 'Menu chính'); ?>
            <?php echo s154_nav('top', 's154-rope-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s154_menu_button(); ?>
    </div>
</header>
