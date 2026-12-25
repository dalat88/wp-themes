<?php
defined('ABSPATH') || exit;
?>
<header class="s198-badge">
    <div class="s198-casing s198-badge-top">
        <p>Kết quả tính đến <?php echo esc_html(s198_time('H:i, d/m/Y')); ?></p>
        <?php echo s198_brand(); ?>
        <?php echo s198_nav('top', 's198-badge-more', 'Liên kết phụ'); ?>
        <?php echo s198_menu_button('s198-menulist'); ?>
    </div>
    <div class="s198-casing s198-ribbon" id="s198-menulist">
        <?php echo s198_nav('main', 's198-ribbon-nav', 'Trang chính'); ?>
    </div>
</header>
