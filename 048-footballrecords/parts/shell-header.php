<?php
defined('ABSPATH') || exit;
?>
<header class="s288-foyer">
    <div class="s288-foyer-top">
        <p class="s288-foyer-open">Mở cửa cả ngày, <?php echo esc_html(mb_strtolower(s288_weekday(s288_day()))); ?> <?php echo esc_html(s288_time('d/m')); ?></p>
        <?php echo s288_brand(); ?>
        <?php echo s288_nav('top', 's288-foyer-desk', 'Liên kết phụ'); ?>
        <?php echo s288_menu_button(); ?>
    </div>
    <div class="s288-sign" id="s288-choices">
        <?php echo s288_nav('main', 's288-sign-ways', 'Menu chính'); ?>
        <?php echo s288_nav('top', 's288-sign-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
