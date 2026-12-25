<?php
defined('ABSPATH') || exit;
?>
<header class="s278-beam">
    <div class="s278-beam-in">
        <?php echo s278_brand(); ?>
        <?php echo s278_menu_button(); ?>
        <div class="s278-beam-menu" id="s278-commands">
            <?php echo s278_nav('main', 's278-beam-nav', 'Menu chính'); ?>
            <?php echo s278_nav('top', 's278-beam-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
