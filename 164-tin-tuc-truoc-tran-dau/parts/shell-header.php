<?php
defined('ABSPATH') || exit;
?>
<header class="s140-console">
    <?php echo s140_brand(); ?>
    <div class="s140-console-menu" id="s140-choices">
        <?php echo s140_nav('main', 's140-console-main', 'Menu chính'); ?>
        <?php echo s140_nav('top', 's140-console-more', 'Liên kết phụ'); ?>
        <p class="s140-console-clock">Giờ Việt Nam <time data-clock><?php echo esc_html(s140_time('H:i:s')); ?></time></p>
    </div>
    <?php echo s140_menu_button('s140-choices'); ?>
</header>
