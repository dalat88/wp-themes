<?php
defined('ABSPATH') || exit;
?>
<header class="s256-ribbon">
    <?php echo s256_brand(); ?>
    <?php echo s256_menu_button('s256-menulist'); ?>
    <div class="s256-ribbon-blocks" id="s256-menulist">
        <?php echo s256_nav('main', 's256-ribbon-main', 'Menu chính'); ?>
        <?php echo s256_nav('top', 's256-ribbon-more', 'Liên kết phụ'); ?>
    </div>
</header>
