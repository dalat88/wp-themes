<?php
defined('ABSPATH') || exit;
?>
<header class="s141-desk">
    <?php echo s141_brand('s141-desk-brand'); ?>
    <div class="s141-desk-nav" id="s141-menulist">
        <?php echo s141_nav('main', 's141-beatline', 'Mục chính'); ?>
        <?php echo s141_nav('top', 's141-small', 'Về trang'); ?>
    </div>
    <p class="s141-desk-date"><b><?php echo esc_html(s141_time('d/m')); ?></b><?php echo esc_html(s141_weekday(s141_day())); ?></p>
    <?php echo s141_menu_button('s141-menulist'); ?>
</header>
