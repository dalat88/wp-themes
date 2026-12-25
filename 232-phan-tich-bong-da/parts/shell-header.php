<?php
defined('ABSPATH') || exit;
?>
<header class="s133-ledge">
    <div class="s133-ledge-in">
        <?php echo s133_brand(); ?>
        <div class="s133-chalks" id="s133-choices">
            <?php echo s133_nav('main', 's133-chalks-main', 'Menu chính'); ?>
            <?php echo s133_nav('top', 's133-chalks-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s133_menu_button('s133-choices'); ?>
    </div>
</header>
