<?php
defined('ABSPATH') || exit;
?>
<header class="s161-lobby">
    <div class="s161-container s161-lobby-top">
        <?php echo s161_brand(); ?>
        <?php echo s161_nav('top', 's161-lobby-links', 'Liên kết phụ'); ?>
        <?php echo s161_menu_button('s161-menulist'); ?>
    </div>
    <?php
    if (is_front_page()) {
        get_template_part('parts/vault');
    }
    ?>
    <div class="s161-container s161-lobby-boxes" id="s161-menulist">
        <?php echo s161_nav('main', 's161-boxes', 'Menu chính'); ?>
    </div>
</header>
