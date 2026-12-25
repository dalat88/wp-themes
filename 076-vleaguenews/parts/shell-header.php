<?php
defined('ABSPATH') || exit;
?>
<header class="s294-pole">
    <div class="s294-pole-top">
        <?php echo s294_brand(); ?>
        <?php echo s294_menu_button('s294-menulist'); ?>
    </div>
    <div class="s294-pole-arm" aria-hidden="true">
        <?php echo s294_horn(); ?>
        <?php echo s294_horn(); ?>
    </div>
    <div class="s294-pole-menu" id="s294-menulist">
        <?php echo s294_nav('main', 's294-plates', 'Menu chính'); ?>
        <?php echo s294_nav('top', 's294-minor', 'Liên kết phụ'); ?>
    </div>
</header>
