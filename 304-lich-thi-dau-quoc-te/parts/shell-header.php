<?php
defined('ABSPATH') || exit;
?>
<header class="s114-upper">
    <div class="s114-upper-in">
        <?php echo s114_brand(); ?>
        <?php echo s114_menu_button(); ?>
        <div class="s114-gates" id="s114-navlist">
            <?php echo s114_nav('top', 's114-gates-side', 'Liên kết phụ'); ?>
            <?php echo s114_nav('main', 's114-gates-main', 'Menu chính'); ?>
        </div>
    </div>
</header>
