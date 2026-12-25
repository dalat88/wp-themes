<?php
defined('ABSPATH') || exit;
?>
<header class="s171-rim">
    <div class="s171-rim-in">
        <div class="s171-rim-panel" id="s171-navlist">
            <?php echo s171_nav('main', 's171-rim-main', 'Menu chính'); ?>
            <?php echo s171_nav('top', 's171-rim-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s171_brand('s171-rim-brand'); ?>
        <?php echo s171_menu_button('s171-navlist'); ?>
    </div>
</header>
