<?php
defined('ABSPATH') || exit;
?>
<header class="s120-upper">
    <?php echo s120_brand(); ?>
    <?php echo s120_menu_button(); ?>
    <div class="s120-wings" id="s120-menulist">
        <?php echo s120_nav('main', 's120-wings-main', 'Menu chính'); ?>
        <?php echo s120_nav('top', 's120-wings-side', 'Liên kết phụ'); ?>
    </div>
</header>
