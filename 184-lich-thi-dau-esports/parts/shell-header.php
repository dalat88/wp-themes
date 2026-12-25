<?php
defined('ABSPATH') || exit;
?>
<header class="s190-appbar">
    <?php echo s190_brand(); ?>
    <div class="s190-appbar-menu" id="s190-menubox">
        <?php echo s190_nav('main', 's190-segments', 'Menu chính'); ?>
        <?php echo s190_nav('top', 's190-appbar-side', 'Liên kết phụ'); ?>
    </div>
    <a class="s190-appbar-day" href="<?php echo esc_url(s190_url('es-day')); ?>">Hôm nay <b><?php echo esc_html(s190_time('d/m')); ?></b></a>
    <?php echo s190_menu_button(); ?>
</header>
