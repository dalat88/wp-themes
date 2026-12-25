<?php
defined('ABSPATH') || exit;
?>
<header class="s156-taskbar">
    <?php echo s156_brand('s156-start'); ?>
    <div class="s156-tasks" id="s156-choices">
        <?php echo s156_nav('main', 's156-tasks-main', 'Menu chính'); ?>
        <?php echo s156_nav('top', 's156-tasks-more', 'Liên kết phụ'); ?>
    </div>
    <p class="s156-tray"><b data-clock><?php echo esc_html(s156_time('H:i')); ?></b><span><?php echo esc_html(s156_time('d/m/Y')); ?></span></p>
    <?php echo s156_menu_button(); ?>
</header>
