<?php
defined('ABSPATH') || exit;
?>
<header class="s221-facade">
    <div class="s221-facade-in">
        <div class="s221-tagtext">
            <?php echo s221_brand(); ?>
            <p class="s221-tagtext-day"><?php echo esc_html(s221_weekday(s221_day()) . ', ' . s221_time('d/m/Y')); ?></p>
        </div>
        <?php echo s221_nav('top', 's221-facade-links', 'Liên kết phụ'); ?>
        <?php echo s221_menu_button('s221-menubox'); ?>
    </div>
    <div class="s221-marks-side" id="s221-menubox">
        <?php echo s221_nav('main', 's221-index', 'Menu chính'); ?>
        <?php echo s221_nav('top', 's221-index-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
