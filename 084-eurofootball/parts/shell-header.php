<?php
defined('ABSPATH') || exit;
?>
<header class="s269-gantry">
    <div class="s269-outer s269-gantry-in">
        <div class="s269-gantry-panel">
            <?php echo s269_brand('s269-gantry-brand'); ?>
            <?php echo s269_menu_button('s269-menubox'); ?>
            <div class="s269-gantry-menu" id="s269-menubox">
                <?php echo s269_nav('main', 's269-gantry-main', 'Menu chính'); ?>
                <?php echo s269_nav('top', 's269-gantry-top', 'Liên kết phụ'); ?>
            </div>
        </div>
    </div>
</header>
