<?php
defined('ABSPATH') || exit;
?>
<header class="s207-envelope">
    <div class="s207-envelope-in">
        <div class="s207-sender">
            <?php echo s207_brand(); ?>
            <p><?php echo esc_html(get_bloginfo('description')); ?></p>
        </div>
        <?php echo s207_cancel(s207_time('d/m', time()), s207_time('Y', time()), 's207-envelope-mark'); ?>
        <?php echo s207_menu_button(); ?>
        <div class="s207-address" id="s207-menubox">
            <?php echo s207_nav('main', 's207-strokes', 'Menu chính'); ?>
            <?php echo s207_nav('top', 's207-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
