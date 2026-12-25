<?php
defined('ABSPATH') || exit;
?>
<header class="s235-crate">
    <div class="s235-crate-in">
        <?php echo s235_brand(); ?>
        <?php echo s235_nav('top', 's235-crate-side', 'Liên kết phụ'); ?>
        <?php echo s235_menu_button(); ?>
        <div class="s235-crate-tabs" id="s235-menulist"><?php echo s235_nav('main', 's235-crate-nav', 'Menu chính'); ?></div>
    </div>
</header>
