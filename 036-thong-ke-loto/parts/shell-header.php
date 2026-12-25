<?php
defined('ABSPATH') || exit;
?>
<header class="s158-gate">
    <div class="s158-gate-in">
        <?php echo s158_brand('s158-gate-mid'); ?>
        <div class="s158-gate-sides" id="s158-dropdown">
            <?php echo s158_nav('main', 's158-gate-main', 'Menu chính'); ?>
            <?php echo s158_nav('top', 's158-gate-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s158_menu_button(); ?>
    </div>
</header>
