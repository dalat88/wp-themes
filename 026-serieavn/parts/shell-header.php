<?php
defined('ABSPATH') || exit;
?>
<header class="s265-scoreboard-wall">
    <div class="s265-scoreboard-top">
        <?php echo s265_brand('s265-plank-sign'); ?>
        <?php echo s265_menu_button('s265-menulist'); ?>
    </div>
    <div class="s265-scoreboard-list" id="s265-menulist">
        <p class="s265-scoreboard-day"><?php echo esc_html(s265_weekday(s265_day()) . ', ' . s265_time('j') . ' tháng ' . s265_time('n')); ?></p>
        <?php echo s265_nav('main', 's265-courses', 'Menu chính'); ?>
        <?php echo s265_nav('top', 's265-sides', 'Liên kết phụ'); ?>
    </div>
</header>
