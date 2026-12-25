<?php
defined('ABSPATH') || exit;
?>
<header class="s277-roof">
    <div class="s277-roof-in">
        <?php echo s277_brand(); ?>
        <?php echo s277_menu_button(); ?>
        <div class="s277-roof-menu" id="s277-choices">
            <?php echo s277_nav('main', 's277-roof-nav', 'Menu chính'); ?>
            <?php echo s277_nav('top', 's277-roof-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
