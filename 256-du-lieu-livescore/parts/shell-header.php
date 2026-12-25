<?php
defined('ABSPATH') || exit;
?>
<header class="s193-bus">
    <div class="s193-holder s193-bus-in">
        <?php echo s193_brand(); ?>
        <div class="s193-bus-panel" id="s193-choices">
            <?php echo s193_nav('main', 's193-bus-line', 'Các trạm chính'); ?>
            <?php echo s193_nav('top', 's193-bus-side', 'Liên kết phụ'); ?>
        </div>
        <?php echo s193_menu_button('s193-choices'); ?>
    </div>
</header>
