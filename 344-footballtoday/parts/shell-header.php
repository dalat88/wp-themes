<?php
defined('ABSPATH') || exit;
?>
<header class="s218-crest">
    <div class="s218-crest-day">
        <?php echo s218_brand(); ?>
        <p><?php echo esc_html(s218_weekday(s218_day())); ?><br><?php echo s218_time('d/m/Y'); ?></p>
    </div>
    <div class="s218-crest-night">
        <?php echo s218_menu_button('s218-dropdown'); ?>
        <div class="s218-bay" id="s218-dropdown">
            <?php echo s218_nav('main', 's218-crest-main', 'Menu chính'); ?>
            <?php echo s218_nav('top', 's218-crest-more', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
