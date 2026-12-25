<?php
defined('ABSPATH') || exit;
?>
<header class="s121-upper">
    <div class="s121-holder s121-upper-in">
        <div class="s121-upper-brand">
            <?php echo s121_brand(); ?>
            <?php echo s121_menu_button(); ?>
        </div>
        <div class="s121-shelf" id="s121-choices">
            <?php echo s121_nav('top', 's121-minor', 'Liên kết phụ'); ?>
            <?php echo s121_nav('main', 's121-climb', 'Menu chính'); ?>
        </div>
    </div>
</header>
