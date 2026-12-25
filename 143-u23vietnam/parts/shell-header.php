<?php
defined('ABSPATH') || exit;
?>
<header class="s293-upper">
    <div class="s293-outer s293-upper-in">
        <?php echo s293_brand(); ?>
        <?php echo s293_nav('top', 's293-minor', 'Liên kết phụ'); ?>
        <?php echo s293_menu_button('s293-choices'); ?>
    </div>
    <div class="s293-stroke" id="s293-choices">
        <?php echo s293_nav('main', 's293-flags', 'Menu chính'); ?>
    </div>
</header>
