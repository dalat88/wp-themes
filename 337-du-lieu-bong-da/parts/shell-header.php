<?php
defined('ABSPATH') || exit;
?>
<header class="s191-coverart">
    <div class="s191-holder s191-coverart-in">
        <?php echo s191_brand(); ?>
        <p class="s191-coverart-tag"><?php echo esc_html(s191_weekday(s191_day()) . ', ' . s191_time('d/m/Y')); ?></p>
        <?php echo s191_nav('top', 's191-coverart-more', 'Liên kết phụ'); ?>
        <?php echo s191_menu_button('s191-navlist'); ?>
    </div>
    <div class="s191-holder s191-dividers" id="s191-navlist">
        <?php echo s191_nav('main', 's191-divider-nav', 'Các ngăn chính'); ?>
    </div>
</header>
<div class="s191-folder">
