<?php
defined('ABSPATH') || exit;
?>
<header class="s289-gauge-top">
    <div class="s289-gauge-in">
        <?php echo s289_brand(); ?>
        <?php echo s289_nav('top', 's289-gauge-minor', 'Liên kết phụ'); ?>
        <?php echo s289_menu_button(); ?>
    </div>
    <div class="s289-ruler" id="s289-choices">
        <?php echo s289_nav('main', 's289-ruler-nav', 'Menu chính'); ?>
        <?php echo s289_nav('top', 's289-ruler-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
