<?php
defined('ABSPATH') || exit;
?>
<header class="s118-upper">
    <div class="s118-mast">
        <p class="s118-mast-day"><?php echo esc_html(s118_weekday(s118_day()) . ', ' . s118_time('j') . ' tháng ' . s118_time('n, Y')); ?></p>
        <?php echo s118_brand(); ?>
        <?php echo s118_menu_button(); ?>
        <?php echo s118_nav('top', 's118-mast-side', 'Liên kết phụ'); ?>
    </div>
    <div class="s118-rule" id="s118-menulist">
        <?php echo s118_nav('main', 's118-rule-main', 'Menu chính'); ?>
    </div>
</header>
