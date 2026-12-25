<?php
defined('ABSPATH') || exit;
?>
<header class="s179-endzone">
    <div class="s179-endzone-paint">
        <?php echo s179_brand(); ?>
        <?php echo s179_menu_button('s179-menulist'); ?>
    </div>
    <div class="s179-goalline" id="s179-menulist">
        <div class="s179-goalline-in">
            <?php echo s179_nav('main', 's179-goalline-main', 'Menu chính'); ?>
            <?php echo s179_nav('top', 's179-goalline-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
