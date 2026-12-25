<?php
defined('ABSPATH') || exit;
?>
<header class="s149-tunnel">
    <div class="s149-tunnel-in">
        <?php echo s149_brand(); ?>
        <div class="s149-tunnel-menu" id="s149-menulist">
            <?php echo s149_nav('main', 's149-squadlist', 'Danh sách mục'); ?>
            <?php echo s149_nav('top', 's149-bench', 'Hàng ghế dự bị'); ?>
        </div>
        <?php echo s149_menu_button('s149-menulist'); ?>
    </div>
</header>
