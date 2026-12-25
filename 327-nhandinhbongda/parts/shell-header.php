<?php
defined('ABSPATH') || exit;
?>
<header class="s231-mast">
    <div class="s231-mast-row">
        <p class="s231-mast-day"><?php echo esc_html(s231_weekday(s231_day()) . ', ngày ' . s231_time('j/n/Y')); ?></p>
        <?php echo s231_brand(); ?>
        <?php echo s231_menu_button(); ?>
        <?php echo s231_nav('top', 's231-mast-minor', 'Liên kết phụ'); ?>
    </div>
    <div class="s231-mast-panel" id="s231-dropdown">
        <?php echo s231_nav('main', 's231-mast-nav', 'Menu chính'); ?>
        <?php echo s231_nav('top', 's231-mast-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
