<?php
defined('ABSPATH') || exit;
?>
<header class="s242-booth">
    <div class="s242-booth-sign">
        <p class="s242-booth-day"><?php echo esc_html(s242_weekday(s242_day())); ?> <b><?php echo esc_html(s242_time('d/m')); ?></b></p>
        <?php echo s242_brand(); ?>
        <?php echo s242_nav('top', 's242-booth-side', 'Liên kết phụ'); ?>
        <?php echo s242_menu_button('s242-menubox'); ?>
    </div>
    <div class="s242-booth-roll" id="s242-menubox">
        <?php echo s242_nav('main', 's242-roll', 'Cuộn vé menu'); ?>
    </div>
</header>
