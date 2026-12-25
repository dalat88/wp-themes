<?php
defined('ABSPATH') || exit;
?>
<header class="s202-tower">
    <div class="s202-tower-top">
        <?php echo s202_brand(); ?>
        <?php echo s202_menu_button(); ?>
    </div>
    <div class="s202-slab" id="s202-menulist">
        <?php echo s202_nav('main', 's202-menulist', 'Menu chính'); ?>
        <div class="s202-tower-end">
            <p class="s202-clock"><span>Giờ Việt Nam</span><time data-clock><?php echo esc_html(s202_time('H:i')); ?></time></p>
            <?php echo s202_nav('top', 's202-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
