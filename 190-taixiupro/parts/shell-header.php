<?php
defined('ABSPATH') || exit;
?>
<header class="s225-stem">
    <div class="s225-stem-top">
        <?php echo s225_brand(); ?>
        <?php echo s225_menu_button('s225-dropdown'); ?>
    </div>
    <div class="s225-stem-body" id="s225-dropdown">
        <?php echo s225_nav('main', 's225-degrees', 'Menu chính'); ?>
        <?php echo s225_nav('top', 's225-stem-links', 'Liên kết phụ'); ?>
    </div>
</header>
