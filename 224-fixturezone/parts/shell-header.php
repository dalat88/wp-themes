<?php
defined('ABSPATH') || exit;
?>
<header class="s220-beam">
    <div class="s220-beam-top">
        <?php echo s220_brand(); ?>
        <?php echo s220_nav('top', 's220-beam-more', 'Liên kết phụ'); ?>
        <span class="s220-beam-day"><?php echo esc_html(s220_weekday(s220_day())) . ', ' . s220_time('d/m'); ?></span>
        <?php echo s220_menu_button('s220-menulist'); ?>
    </div>
    <div class="s220-compartment" id="s220-menulist">
        <?php echo s220_nav('main', 's220-beam-main', 'Menu chính'); ?>
    </div>
</header>
<?php echo s220_dock(); ?>
