<?php
defined('ABSPATH') || exit;
?>
<header class="s183-sign">
    <div class="s183-sign-name">
        <?php echo s183_brand(); ?>
        <?php echo s183_menu_button(); ?>
    </div>
    <div class="s183-banner" id="s183-menubox">
        <?php echo s183_nav('main', 's183-upright', 'Menu chính'); ?>
        <?php echo s183_nav('top', 's183-upright-small', 'Liên kết phụ'); ?>
    </div>
</header>
