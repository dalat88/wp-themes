<?php
defined('ABSPATH') || exit;
?>
<header class="s237-air">
    <div class="s237-air-in">
        <?php echo s237_brand(); ?>
        <div class="s237-air-menu" id="s237-commands">
            <?php echo s237_nav('main', 's237-air-nav', 'Menu chính'); ?>
            <?php echo s237_nav('top', 's237-air-side', 'Liên kết phụ'); ?>
        </div>
        <time class="s237-air-day" datetime="<?php echo esc_attr(s237_time('Y-m-d')); ?>"><?php echo esc_html(s237_weekday(s237_day()) . ' ' . s237_time('d/m')); ?></time>
        <?php echo s237_menu_button(); ?>
    </div>
</header>
