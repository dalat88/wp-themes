<?php
defined('ABSPATH') || exit;
?>
<header class="s226-porch">
    <div class="s226-porch-in">
        <?php echo s226_brand(); ?>
        <?php echo s226_menu_button('s226-choices'); ?>
        <div class="s226-porch-menu" id="s226-choices">
            <?php echo s226_nav('main', 's226-doors', 'Menu chính'); ?>
            <?php echo s226_nav('top', 's226-porch-links', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
