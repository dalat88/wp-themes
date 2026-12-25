<?php
defined('ABSPATH') || exit;
?>
<header class="s142-mast">
    <div class="s142-casing">
        <div class="s142-mast-ear">
            <p><?php echo esc_html(s142_weekday(s142_day()) . ', ngày ' . s142_time('j') . ' tháng ' . s142_time('n') . ' năm ' . s142_time('Y')); ?></p>
            <?php echo s142_nav('top', 's142-mast-small', 'Toà soạn'); ?>
        </div>
        <div class="s142-mast-name">
            <?php echo s142_brand(); ?>
            <?php echo s142_menu_button('s142-menubox'); ?>
        </div>
        <div class="s142-mast-index" id="s142-menubox">
            <?php echo s142_nav('main', 's142-index', 'Mục lục'); ?>
        </div>
    </div>
</header>
