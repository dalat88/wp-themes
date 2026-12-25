<?php
defined('ABSPATH') || exit;
?>
<header class="s116-apex">
    <div class="s116-apex-in">
        <?php echo s116_brand(); ?>
        <?php echo s116_menu_button(); ?>
        <div class="s116-foyer" id="s116-navlist">
            <?php echo s116_nav('main', 's116-foyer-main', 'Menu chính'); ?>
            <?php echo s116_nav('top', 's116-foyer-side', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
