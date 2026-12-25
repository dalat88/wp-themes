<?php
defined('ABSPATH') || exit;
?>
<header class="s209-binding">
    <div class="s209-binding-in">
        <?php echo s209_brand(); ?>
        <p class="s209-binding-day"><?php echo esc_html(s209_day_label(s209_day()) . '/' . s209_time('Y', time())); ?></p>
        <?php echo s209_nav('top', 's209-minor', 'Liên kết phụ'); ?>
        <?php echo s209_menu_button(); ?>
    </div>
    <div class="s209-dividers" id="s209-dropdown">
        <?php echo s209_nav('main', 's209-divider-tabs', 'Menu chính'); ?>
    </div>
</header>
