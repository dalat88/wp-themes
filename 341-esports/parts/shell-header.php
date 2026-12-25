<?php
defined('ABSPATH') || exit;
?>
<header class="s181-deck">
    <div class="s181-deck-top">
        <?php echo s181_brand(); ?>
        <p class="s181-deck-say"><?php echo esc_html(get_bloginfo('description')); ?></p>
        <?php echo s181_menu_button(); ?>
    </div>
    <div class="s181-keys-panel" id="s181-dropdown">
        <?php echo s181_nav('main', 's181-channels', 'Menu chính'); ?>
        <?php echo s181_nav('top', 's181-aside-links', 'Liên kết phụ'); ?>
    </div>
</header>
