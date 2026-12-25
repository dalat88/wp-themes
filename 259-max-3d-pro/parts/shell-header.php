<?php
defined('ABSPATH') || exit;
?>
<header class="s165-axis">
    <div class="s165-container s165-axis-in">
        <?php echo s165_brand(); ?>
        <?php echo s165_menu_button('s165-choices'); ?>
        <div class="s165-axis-panel" id="s165-choices">
            <?php echo s165_nav('main', 's165-axis-menu', 'Menu chính'); ?>
            <?php echo s165_nav('top', 's165-axis-links', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
