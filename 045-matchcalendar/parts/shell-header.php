<?php
defined('ABSPATH') || exit;
?>
<header class="s213-flank">
    <div class="s213-flank-top">
        <?php echo s213_brand(); ?>
        <?php echo s213_menu_button('s213-menulist'); ?>
    </div>
    <div class="s213-block" id="s213-menulist">
        <?php echo s213_nav('main', 's213-flank-nav', 'Menu chính'); ?>
        <p class="s213-flank-day">
            <span><?php echo esc_html(s213_weekday(s213_day())); ?></span>
            <b><?php echo s213_time('j'); ?></b>
            <span>tháng <?php echo s213_time('n, Y'); ?></span>
        </p>
        <?php echo s213_nav('top', 's213-flank-minor', 'Liên kết phụ'); ?>
    </div>
</header>
