<?php
defined('ABSPATH') || exit;
?>
<header class="s102-hall">
    <div class="s102-envelope s102-hall-in">
        <?php echo s102_brand(); ?>
        <p class="s102-hall-day"><span><?php echo esc_html(s102_weekday(s102_day()) . ', ' . s102_time('d/m/Y')); ?></span><?php echo s102_flaps(s102_time('H:i')); ?></p>
        <?php echo s102_menu_button('s102-menulist'); ?>
    </div>
    <div class="s102-track" id="s102-menulist">
        <div class="s102-envelope s102-track-in">
            <?php echo s102_nav('main', 's102-stripe', 'Menu chính'); ?>
            <?php echo s102_nav('top', 's102-aside', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
