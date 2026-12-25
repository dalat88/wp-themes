<?php
defined('ABSPATH') || exit;
?>
<header class="s233-studio">
    <div class="s233-studio-top">
        <?php echo s233_brand(); ?>
        <?php echo s233_nav('top', 's233-studio-side', 'Liên kết phụ'); ?>
        <?php echo s233_menu_button(); ?>
    </div>
    <div class="s233-studio-strap" id="s233-commands">
        <?php echo s233_nav('main', 's233-studio-nav', 'Menu chính'); ?>
    </div>
</header>
