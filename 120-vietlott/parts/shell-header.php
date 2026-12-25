<?php
defined('ABSPATH') || exit;
?>
<header class="s160-wire">
    <div class="s160-wire-in">
        <?php echo s160_brand(); ?>
        <div class="s160-wire-menu" id="s160-menulist">
            <?php echo s160_nav('main', 's160-wire-beads', 'Menu chính'); ?>
            <?php echo s160_nav('top', 's160-wire-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s160_menu_button(); ?>
    </div>
</header>
