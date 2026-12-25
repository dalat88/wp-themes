<?php
defined('ABSPATH') || exit;
?>
<header class="s275-stall">
    <div class="s275-stall-top">
        <?php echo s275_brand(); ?>
        <?php echo s275_nav('top', 's275-stall-minor', 'Liên kết phụ'); ?>
        <?php echo s275_menu_button(); ?>
    </div>
    <div class="s275-awning" id="s275-navlist">
        <?php echo s275_nav('main', 's275-awning-nav', 'Menu chính'); ?>
    </div>
</header>
