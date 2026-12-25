<?php
defined('ABSPATH') || exit;
?>
<header class="s251-mast">
    <div class="s251-mast-in">
        <div class="s251-mast-name"><?php echo s251_brand(); ?></div>
        <div class="s251-mast-ear">
            <p><?php echo esc_html(s251_weekday(s251_day()) . ', ' . s251_time('d/m/Y')); ?> <span>Số <?php echo (int) s251_time('z') + 1; ?>, giờ Việt Nam</span></p>
            <?php echo s251_nav('top', 's251-mast-top', 'Liên kết phụ'); ?>
            <?php echo s251_menu_button('s251-choices'); ?>
        </div>
        <div class="s251-mast-menu" id="s251-choices">
            <?php echo s251_nav('main', 's251-mast-nav', 'Menu chính'); ?>
            <?php echo s251_nav('top', 's251-mast-more', 'Liên kết phụ trong menu'); ?>
        </div>
    </div>
</header>
