<?php
defined('ABSPATH') || exit;
?>
<header class="s264-fiesta">
    <div class="s264-fiesta-top">
        <?php echo s264_brand('s264-fiesta-name'); ?>
        <?php echo s264_nav('top', 's264-fiesta-side', 'Liên kết phụ'); ?>
        <?php echo s264_menu_button('s264-menubox'); ?>
    </div>
    <div class="s264-bunting" id="s264-menubox"><?php echo s264_nav('main', 's264-flags', 'Menu chính'); ?></div>
</header>
