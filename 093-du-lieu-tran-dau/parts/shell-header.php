<?php
defined('ABSPATH') || exit;
?>
<header class="s196-lid">
    <div class="s196-lid-over">
        <p>Giờ Việt Nam, ngày <?php echo esc_html(s196_time('d/m/Y')); ?></p>
        <?php echo s196_nav('top', 's196-lid-more', 'Liên kết phụ'); ?>
    </div>
    <div class="s196-lid-edge">
        <?php echo s196_brand(); ?>
        <?php echo s196_menu_button('s196-menulist'); ?>
        <div class="s196-lid-tabs" id="s196-menulist">
            <?php echo s196_nav('main', 's196-legend-nav', 'Các hộp dữ liệu'); ?>
        </div>
    </div>
</header>
