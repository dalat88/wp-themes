<?php
defined('ABSPATH') || exit;
?>
<header class="s291-apex">
    <div class="s291-apex-in">
        <div class="s291-apex-name">
            <?php echo s291_brand(); ?>
            <?php echo s291_menu_button('s291-menulist'); ?>
        </div>
        <div class="s291-frame" id="s291-menulist">
            <?php echo s291_nav('main', 's291-road', 'Menu chính'); ?>
            <?php echo s291_nav('top', 's291-lane', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
