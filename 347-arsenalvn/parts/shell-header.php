<?php
defined('ABSPATH') || exit;
?>
<header class="s273-wall">
    <div class="s273-wall-in">
        <div class="s273-wall-sign">
            <?php echo s273_brand(); ?>
            <?php echo s273_menu_button(); ?>
        </div>
        <div class="s273-wall-panel" id="s273-commands">
            <?php echo s273_nav('main', 's273-wall-nav', 'Menu chính'); ?>
            <?php echo s273_nav('top', 's273-wall-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
