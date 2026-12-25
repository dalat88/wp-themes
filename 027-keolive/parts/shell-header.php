<?php
defined('ABSPATH') || exit;
?>
<header class="s227-monitor">
    <?php echo s227_brand(); ?>
    <p class="s227-monitor-say">Mỗi trận một kênh sóng</p>
    <time class="s227-monitor-clock" datetime="<?php echo esc_attr(s227_time('c')); ?>" data-clock><?php echo esc_html(s227_time('H:i')); ?></time>
    <?php echo s227_menu_button('s227-dropdown'); ?>
    <div class="s227-softkeys" id="s227-dropdown">
        <?php echo s227_nav('main', 's227-softkeys-main', 'Menu chính'); ?>
        <?php echo s227_nav('top', 's227-softkeys-more', 'Liên kết phụ'); ?>
    </div>
</header>
