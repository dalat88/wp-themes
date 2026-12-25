<?php
defined('ABSPATH') || exit;
?>
<header class="s262-porch">
    <div class="s262-porch-top">
        <?php echo s262_nav('top', 's262-sidedoor', 'Liên kết phụ'); ?>
        <?php echo s262_brand('s262-keystone'); ?>
        <p class="s262-porch-day"><?php echo esc_html(s262_weekday(s262_day()) . ', ' . s262_time('d/m/Y')); ?></p>
        <?php echo s262_menu_button('s262-navlist'); ?>
    </div>
    <div class="s262-colonnade" id="s262-navlist"><?php echo s262_nav('main', 's262-doors', 'Menu chính'); ?></div>
</header>
