<?php
defined('ABSPATH') || exit;
?>
<header class="s238-chart-top">
    <svg class="s238-clip" viewBox="0 0 260 74" aria-hidden="true"><path d="M86 30V18a18 18 0 0 1 18-18h52a18 18 0 0 1 18 18v12h62a14 14 0 0 1 14 14v30H10V44a14 14 0 0 1 14-14z"/><circle cx="130" cy="20" r="9"/></svg>
    <div class="s238-chart-line">
        <?php echo s238_brand(); ?>
        <?php echo s238_nav('top', 's238-chart-side', 'Liên kết phụ'); ?>
        <p class="s238-chart-no">Phiếu ngày <b><?php echo esc_html(s238_time('d/m/Y')); ?></b></p>
        <?php echo s238_menu_button(); ?>
    </div>
    <div class="s238-chart-menu" id="s238-menulist"><?php echo s238_nav('main', 's238-tick-nav', 'Menu chính'); ?></div>
</header>
