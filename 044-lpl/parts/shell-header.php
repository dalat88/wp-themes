<?php
defined('ABSPATH') || exit;
?>
<header class="s184-eave">
    <div class="s184-eave-strip">
        <p><?php echo esc_html(get_bloginfo('description')); ?></p>
        <?php echo s184_nav('top', 's184-eave-small', 'Liên kết phụ'); ?>
    </div>
    <div class="s184-eave-main">
        <?php echo s184_brand(); ?>
        <?php echo s184_menu_button(); ?>
        <div class="s184-eave-menu" id="s184-menulist"><?php echo s184_nav('main', 's184-wings', 'Menu chính'); ?></div>
    </div>
</header>
