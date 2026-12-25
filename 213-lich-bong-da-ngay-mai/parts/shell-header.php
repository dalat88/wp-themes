<?php
defined('ABSPATH') || exit;
?>
<header class="s113-summit">
    <div class="s113-float">
        <?php echo s113_brand(); ?>
        <div class="s113-drop" id="s113-menulist">
            <?php echo s113_nav('main', 's113-drop-main', 'Menu chính'); ?>
            <?php echo s113_nav('top', 's113-drop-side', 'Liên kết phụ'); ?>
        </div>
        <?php echo s113_menu_button(); ?>
    </div>
</header>
