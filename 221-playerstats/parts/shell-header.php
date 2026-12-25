<?php
defined('ABSPATH') || exit;
?>
<header class="s285-dock">
    <div class="s285-dock-top">
        <?php echo s285_brand(); ?>
        <?php echo s285_menu_button(); ?>
    </div>
    <div class="s285-dock-panel" id="s285-choices">
        <p class="s285-dock-day"><?php echo esc_html(s285_day_label(s285_day())); ?></p>
        <?php echo s285_nav('main', 's285-dock-nav', 'Menu chính'); ?>
        <?php echo s285_nav('top', 's285-dock-minor', 'Liên kết phụ'); ?>
    </div>
</header>
