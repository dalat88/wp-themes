<?php
defined('ABSPATH') || exit;
?>
<header class="s109-mast">
    <div class="s109-mast-top">
        <?php echo s109_brand(); ?>
        <p class="s109-mast-date"><?php echo esc_html(s109_weekday(s109_day())); ?><b><?php echo esc_html(s109_time('d/m/Y')); ?></b></p>
        <?php echo s109_menu_button('s109-menubox'); ?>
    </div>
    <div class="s109-mast-menu" id="s109-menubox">
        <?php echo s109_nav('main', 's109-slash', 'Menu chính'); ?>
        <?php echo s109_nav('top', 's109-mast-more', 'Liên kết phụ'); ?>
    </div>
</header>
